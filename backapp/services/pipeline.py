"""
Pipeline Service
Orchestrator yang menjalankan seluruh alur analisis secara sequential:
Step 1: File reading → Step 2: Format normalization → Step 3: Data cleaning 
→ Step 4: Apriori → Step 5: Report generation
"""
import pandas as pd
import requests
import logging
import json
import traceback
from typing import Optional
from dotenv import load_dotenv
import os

from services.file_reader import read_file, get_data_preview
from services.openai_service import normalize_format, clean_data, generate_insights, generate_report
from services.apriori_service import run_apriori, get_rules_summary

load_dotenv()
logger = logging.getLogger(__name__)

LARAVEL_API_URL = os.getenv("LARAVEL_API_URL", "http://localhost:8000")


def _update_status(activity_id: int, status: str, step: str, error: Optional[str] = None):
    """Kirim status update ke Laravel."""
    try:
        payload = {
            "status": status,
            "current_step": step,
        }
        if error:
            payload["error_message"] = error
            
        response = requests.post(
            f"{LARAVEL_API_URL}/api/activity/{activity_id}/status",
            json=payload,
            timeout=10
        )
        response.raise_for_status()
        logger.info(f"Status updated: activity={activity_id}, step={step}, status={status}")
    except Exception as e:
        logger.error(f"Failed to update status: {str(e)}")


def _store_rules(activity_id: int, rules_df: pd.DataFrame):
    """Kirim association rules ke Laravel untuk disimpan."""
    try:
        rules_data = rules_df.to_dict(orient='records')
        response = requests.post(
            f"{LARAVEL_API_URL}/api/activity/{activity_id}/rules",
            json={"rules": rules_data},
            timeout=30
        )
        response.raise_for_status()
        logger.info(f"Rules stored: activity={activity_id}, count={len(rules_data)}")
    except Exception as e:
        logger.error(f"Failed to store rules: {str(e)}")
        raise


def _store_report(activity_id: int, report_text: str, insights: dict):
    """Kirim report ke Laravel untuk disimpan."""
    try:
        response = requests.post(
            f"{LARAVEL_API_URL}/api/activity/{activity_id}/report",
            json={
                "report_text": report_text,
                "insights": insights
            },
            timeout=30
        )
        response.raise_for_status()
        logger.info(f"Report stored: activity={activity_id}")
    except Exception as e:
        logger.error(f"Failed to store report: {str(e)}")
        raise


def _safe_exec(code: str, local_vars: dict) -> dict:
    """
    Eksekusi kode Python dari OpenAI dalam environment yang terkontrol.
    Hanya mengizinkan library pandas dan numpy.
    """
    allowed_imports = {'pandas', 'numpy', 'pd', 'np', 're'}
    
    # Build safe globals
    import pandas as pd_lib
    import numpy as np_lib
    import re as re_lib
    
    safe_globals = {
        '__builtins__': {
            'len': len,
            'range': range,
            'list': list,
            'dict': dict,
            'str': str,
            'int': int,
            'float': float,
            'bool': bool,
            'set': set,
            'tuple': tuple,
            'print': lambda *args, **kwargs: None,  # Disable print
            'isinstance': isinstance,
            'enumerate': enumerate,
            'zip': zip,
            'map': map,
            'filter': filter,
            'sorted': sorted,
            'min': min,
            'max': max,
            'sum': sum,
            'abs': abs,
            'round': round,
            'type': type,
            'ValueError': ValueError,
            'TypeError': TypeError,
            'KeyError': KeyError,
            '__import__': lambda name, *args, **kwargs: {
                'pandas': pd_lib,
                'numpy': np_lib,
                're': re_lib,
            }.get(name, (_ for _ in ()).throw(ImportError(f"Import '{name}' tidak diizinkan")))
        },
        'pd': pd_lib,
        'np': np_lib,
        'pandas': pd_lib,
        'numpy': np_lib,
        're': re_lib,
    }
    
    # Merge with local variables
    exec_locals = {**local_vars}
    
    try:
        exec(code, safe_globals, exec_locals)
        return exec_locals
    except Exception as e:
        logger.error(f"Code execution error: {str(e)}")
        logger.error(f"Code:\n{code}")
        raise


def run_pipeline(activity_id: int, file_path: str):
    """
    Menjalankan seluruh pipeline analisis.
    
    Args:
        activity_id: ID aktivitas di database Laravel
        file_path: Path ke file yang diupload
    """
    try:
        # ========================================
        # STEP 1: Membaca File
        # ========================================
        _update_status(activity_id, "processing", "Membaca file...")
        
        df = read_file(file_path)
        total_transactions_raw = len(df)
        data_preview = get_data_preview(df)
        
        logger.info(f"Step 1 selesai: {total_transactions_raw} baris data dibaca")
        
        # ========================================
        # STEP 2: Normalisasi Format (via OpenAI)
        # ========================================
        _update_status(activity_id, "processing", "Menyesuaikan format data...")
        
        normalize_code = normalize_format(data_preview)
        result = _safe_exec(normalize_code, {'df': df})
        df_normalized = result.get('df_normalized')
        
        if df_normalized is None:
            raise ValueError("Normalisasi gagal: variabel 'df_normalized' tidak ditemukan")
        
        logger.info(f"Step 2 selesai: data dinormalisasi ke {len(df_normalized)} baris")
        
        # ========================================
        # STEP 3: Data Cleaning (via OpenAI)
        # ========================================
        _update_status(activity_id, "processing", "Membersihkan data...")
        
        normalized_preview = get_data_preview(df_normalized)
        clean_code = clean_data(normalized_preview)
        result = _safe_exec(clean_code, {'df_normalized': df_normalized})
        df_clean = result.get('df_clean')
        
        if df_clean is None:
            raise ValueError("Cleaning gagal: variabel 'df_clean' tidak ditemukan")
        
        logger.info(f"Step 3 selesai: {len(df_clean)} baris data bersih")
        
        # ========================================
        # STEP 4: Apriori Processing
        # ========================================
        _update_status(activity_id, "processing", "Menjalankan analisa Apriori...")
        
        rules_df = run_apriori(df_clean)
        total_transactions = df_clean['transaction_id'].nunique()
        total_rules = len(rules_df)
        rules_summary = get_rules_summary(rules_df)
        
        logger.info(f"Step 4 selesai: {total_rules} rules ditemukan dari {total_transactions} transaksi")
        
        # Store rules to Laravel
        _store_rules(activity_id, rules_df)
        
        # ========================================
        # STEP 5: Generate Report (via OpenAI)
        # ========================================
        _update_status(activity_id, "processing", "Membuat laporan analisa...")
        
        # Get insights
        insights = generate_insights(rules_summary)
        
        # Build analysis summary for report
        analysis_summary = f"""
Total data awal: {total_transactions_raw} baris
Total transaksi setelah cleaning: {total_transactions}
Total association rules ditemukan: {total_rules}

{rules_summary}
"""
        
        # Generate narrative report
        report_text = generate_report(analysis_summary, insights)
        
        # Store report to Laravel
        _store_report(activity_id, report_text, insights)
        
        # ========================================
        # DONE
        # ========================================
        _update_status(activity_id, "completed", "Selesai")
        
        # Update totals
        try:
            requests.post(
                f"{LARAVEL_API_URL}/api/activity/{activity_id}/status",
                json={
                    "status": "completed",
                    "current_step": "Selesai",
                    "total_transactions": total_transactions,
                    "total_rules": total_rules,
                },
                timeout=10
            )
        except Exception:
            pass
        
        logger.info(f"Pipeline selesai untuk activity {activity_id}")
        
        return {
            "success": True,
            "activity_id": activity_id,
            "total_transactions": total_transactions,
            "total_rules": total_rules,
        }
        
    except Exception as e:
        error_msg = f"{str(e)}\n{traceback.format_exc()}"
        logger.error(f"Pipeline gagal untuk activity {activity_id}: {error_msg}")
        _update_status(activity_id, "failed", "Gagal", error=str(e))
        
        return {
            "success": False,
            "activity_id": activity_id,
            "error": str(e),
        }
