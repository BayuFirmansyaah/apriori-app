"""
File Reader Service
Membaca file Excel (xls/xlsx) dan CSV menjadi pandas DataFrame.
"""
import pandas as pd
import os
import logging

logger = logging.getLogger(__name__)


def read_file(file_path: str) -> pd.DataFrame:
    """
    Membaca file Excel atau CSV dan mengembalikan DataFrame.
    
    Args:
        file_path: Path ke file yang akan dibaca
        
    Returns:
        pandas DataFrame dari file
        
    Raises:
        ValueError: Jika format file tidak didukung
        FileNotFoundError: Jika file tidak ditemukan
    """
    if not os.path.exists(file_path):
        raise FileNotFoundError(f"File tidak ditemukan: {file_path}")
    
    extension = os.path.splitext(file_path)[1].lower()
    
    try:
        if extension == '.csv':
            logger.info(f"Membaca file CSV: {file_path}")
            # Coba beberapa encoding umum
            encodings = ['utf-8', 'latin-1', 'cp1252', 'iso-8859-1']
            for enc in encodings:
                try:
                    df = pd.read_csv(file_path, encoding=enc)
                    logger.info(f"File berhasil dibaca dengan encoding: {enc}")
                    break
                except (UnicodeDecodeError, UnicodeError):
                    continue
            else:
                # Fallback: latin-1 accepts any byte
                df = pd.read_csv(file_path, encoding='latin-1')
        elif extension in ['.xls', '.xlsx']:
            logger.info(f"Membaca file Excel: {file_path}")
            df = pd.read_excel(file_path, engine='openpyxl')
        else:
            raise ValueError(f"Format file tidak didukung: {extension}. Gunakan .csv, .xls, atau .xlsx")
        
        logger.info(f"File berhasil dibaca: {len(df)} baris, {len(df.columns)} kolom")
        logger.info(f"Kolom: {list(df.columns)}")
        
        return df
        
    except Exception as e:
        logger.error(f"Gagal membaca file: {str(e)}")
        raise


def get_data_preview(df: pd.DataFrame, max_rows: int = 10) -> str:
    """
    Membuat preview data untuk dikirim ke OpenAI.
    
    Args:
        df: DataFrame yang akan di-preview
        max_rows: Jumlah baris maksimum untuk preview
        
    Returns:
        String preview data
    """
    preview = f"Shape: {df.shape}\n"
    preview += f"Columns: {list(df.columns)}\n"
    preview += f"Data types:\n{df.dtypes.to_string()}\n\n"
    preview += f"First {min(max_rows, len(df))} rows:\n"
    preview += df.head(max_rows).to_string()
    preview += f"\n\nNull values per column:\n{df.isnull().sum().to_string()}"
    
    return preview
