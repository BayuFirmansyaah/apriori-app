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
from services import pipeline_logger as plog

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
        plog.info("apriori", f"Rules berhasil disimpan ke database", count=len(rules_data))
    except Exception as e:
        plog.error("apriori", f"Gagal menyimpan rules: {str(e)}")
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
        plog.info("report", "Report berhasil disimpan ke database")
    except Exception as e:
        plog.error("report", f"Gagal menyimpan report: {str(e)}")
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
    
    allowed_modules = {
        'pandas': pd_lib,
        'numpy': np_lib,
        're': re_lib,
    }
    
    def _safe_import(name, *args, **kwargs):
        if name in allowed_modules:
            return allowed_modules[name]
        raise ImportError(f"Import '{name}' tidak diizinkan")
    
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
            '__import__': _safe_import,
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
    # Initialize pipeline logger
    plog.init(activity_id)
    plog.info("system", "Pipeline dimulai", activity_id=activity_id, file_path=file_path)
    
    try:
        # ========================================
        # STEP 1: Membaca File
        # ========================================
        _update_status(activity_id, "processing", "Membaca file...")
        
        with plog.timed_operation("read_file", f"Membaca file: {os.path.basename(file_path)}"):
            df = read_file(file_path)
            total_transactions_raw = len(df)
            columns = list(df.columns)
            data_preview = get_data_preview(df)
        
        plog.log_data_stats("read_file", "Data mentah berhasil dibaca", rows=total_transactions_raw, cols=len(columns))
        plog.debug("read_file", "Kolom yang terdeteksi", columns=columns)
        plog.debug("read_file", "Preview data", preview=data_preview[:1000])
        plog.flush_partial()
        
        # ========================================
        # STEP 2: Normalisasi Format (via OpenAI)
        # ========================================
        _update_status(activity_id, "processing", "Menyesuaikan format data...")
        
        with plog.timed_operation("normalize", "OpenAI: Generate kode normalisasi"):
            normalize_code = normalize_format(data_preview)
        
        plog.log_code("normalize", "Kode normalisasi dari OpenAI", normalize_code)
        
        with plog.timed_operation("normalize", "Eksekusi kode normalisasi"):
            result = _safe_exec(normalize_code, {'df': df})
            df_normalized = result.get('df_normalized')
        
        if df_normalized is None:
            raise ValueError("Normalisasi gagal: variabel 'df_normalized' tidak ditemukan di output")
        
        plog.log_data_stats("normalize", "Data setelah normalisasi", rows=len(df_normalized), cols=len(df_normalized.columns))
        plog.flush_partial()
        
        # ========================================
        # STEP 3: Data Cleaning (via OpenAI)
        # ========================================
        _update_status(activity_id, "processing", "Membersihkan data...")
        
        normalized_preview = get_data_preview(df_normalized)
        
        with plog.timed_operation("clean", "OpenAI: Generate kode pembersihan"):
            clean_code = clean_data(normalized_preview)
        
        plog.log_code("clean", "Kode cleaning dari OpenAI", clean_code)
        
        with plog.timed_operation("clean", "Eksekusi kode pembersihan"):
            result = _safe_exec(clean_code, {'df_normalized': df_normalized})
            df_clean = result.get('df_clean')
        
        if df_clean is None:
            raise ValueError("Cleaning gagal: variabel 'df_clean' tidak ditemukan di output")
        
        rows_removed = len(df_normalized) - len(df_clean)
        plog.log_data_stats("clean", "Data setelah pembersihan", rows=len(df_clean), cols=len(df_clean.columns))
        plog.info("clean", f"Data yang dihapus: {rows_removed} baris", 
                  rows_before=len(df_normalized), rows_after=len(df_clean), rows_removed=rows_removed)
        plog.flush_partial()
        
        # ========================================
        # STEP 4: Apriori Processing
        # ========================================
        _update_status(activity_id, "processing", "Menjalankan analisa Apriori...")
        
        with plog.timed_operation("apriori", "Algoritma Apriori"):
            rules_df = run_apriori(df_clean)
            total_transactions = df_clean['transaction_id'].nunique()
            total_rules = len(rules_df)
            rules_summary = get_rules_summary(rules_df)
        
        plog.info("apriori", f"Apriori selesai: {total_rules} rules dari {total_transactions:,} transaksi",
                  total_transactions=total_transactions, total_rules=total_rules)
        
        if total_rules > 0:
            top_rule = rules_df.iloc[0]
            plog.debug("apriori", "Top rule dengan confidence tertinggi",
                      antecedents=str(top_rule.get('antecedents', '')),
                      consequents=str(top_rule.get('consequents', '')),
                      support=float(top_rule.get('support', 0)),
                      confidence=float(top_rule.get('confidence', 0)),
                      lift=float(top_rule.get('lift', 0)))
        
        # Store rules to Laravel
        with plog.timed_operation("apriori", "Menyimpan rules ke database"):
            _store_rules(activity_id, rules_df)
        
        plog.flush_partial()
        
        # ========================================
        # STEP 5: Generate Report (via OpenAI)
        # ========================================
        _update_status(activity_id, "processing", "Membuat laporan analisa...")
        
        # Get insights
        with plog.timed_operation("report", "OpenAI: Generate insights bisnis"):
            insights = generate_insights(rules_summary)
        
        plog.info("report", f"Insights berhasil di-generate",
                  num_top_rules=len(insights.get('top_rules', [])),
                  num_insights=len(insights.get('insights', [])),
                  num_recommendations=len(insights.get('recommendations', [])))
        
        # Build analysis summary for report
        analysis_summary = f"""
Total data awal: {total_transactions_raw} baris
Total transaksi setelah cleaning: {total_transactions}
Total association rules ditemukan: {total_rules}

{rules_summary}
"""
        
        # Generate narrative report
        with plog.timed_operation("report", "OpenAI: Generate laporan naratif"):
            report_text = generate_report(analysis_summary, insights)
        
        plog.info("report", f"Laporan naratif berhasil di-generate", 
                  report_length=len(report_text), report_html_tags=report_text.count('<'))
        
        # Store report to Laravel
        with plog.timed_operation("report", "Menyimpan report ke database"):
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
        
        plog.info("system", f"✅ Pipeline selesai sukses",
                  total_transactions=total_transactions,
                  total_rules=total_rules,
                  total_raw_rows=total_transactions_raw)
        
        # Final flush — send all remaining logs
        plog.flush()
        
        return {
            "success": True,
            "activity_id": activity_id,
            "total_transactions": total_transactions,
            "total_rules": total_rules,
        }
        
    except Exception as e:
        error_msg = f"{str(e)}\n{traceback.format_exc()}"
        logger.error(f"Pipeline gagal untuk activity {activity_id}: {error_msg}")
        
        plog.critical("system", f"❌ Pipeline gagal: {str(e)}",
                      error_type=type(e).__name__,
                      error_message=str(e),
                      traceback=traceback.format_exc())
        
        _update_status(activity_id, "failed", "Gagal", error=str(e))
        
        # Flush error logs
        plog.flush()
        
        return {
            "success": False,
            "activity_id": activity_id,
            "error": str(e),
        }
