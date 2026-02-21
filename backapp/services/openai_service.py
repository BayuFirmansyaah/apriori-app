"""
OpenAI Service
Wrapper untuk semua interaksi dengan OpenAI API.
"""
import json
import logging
from openai import OpenAI
from dotenv import load_dotenv
import os

load_dotenv()
logger = logging.getLogger(__name__)

client = OpenAI(api_key=os.getenv("OPENAI_API_KEY"))

MODEL = "gpt-4o"


def _call_openai(system_prompt: str, user_prompt: str, temperature: float = 0.3) -> str:
    """
    Helper internal untuk memanggil OpenAI API.
    """
    try:
        response = client.chat.completions.create(
            model=MODEL,
            messages=[
                {"role": "system", "content": system_prompt},
                {"role": "user", "content": user_prompt}
            ],
            temperature=temperature,
            max_tokens=4096
        )
        return response.choices[0].message.content.strip()
    except Exception as e:
        logger.error(f"OpenAI API error: {str(e)}")
        raise


def normalize_format(data_preview: str) -> str:
    """
    Step 1: Minta OpenAI untuk menganalisis dan menghasilkan kode Python
    untuk menormalisasi format data menjadi format transaksi standar.
    
    Format standar yang diharapkan:
    - Kolom 'transaction_id': ID transaksi
    - Kolom 'items': list item per transaksi
    
    Returns:
        Kode Python yang siap dieksekusi
    """
    system_prompt = """Kamu adalah data engineer. Tugasmu adalah menganalisis preview data berikut
dan membuat kode Python untuk menormalisasi data menjadi format transaksi standar.

Format output yang WAJIB dihasilkan:
- DataFrame dengan kolom 'transaction_id' dan 'item'
- Setiap baris = satu item dalam satu transaksi
- Jika data sudah berupa format transaksi (misal: kolom tanggal + nama barang), konversi ke format di atas

ATURAN KETAT:
1. Kode HARUS berupa Python yang valid dan siap dieksekusi
2. Variabel input adalah 'df' (pandas DataFrame)
3. Variabel output HARUS bernama 'df_normalized'
4. Hanya gunakan library: pandas, numpy
5. JANGAN gunakan print() atau display()
6. JANGAN buat fungsi, tulis langsung sebagai script
7. Output HANYA kode Python, TANPA markdown code block, TANPA penjelasan

Contoh output:
import pandas as pd
df_normalized = df.copy()
df_normalized = df_normalized.rename(columns={'No': 'transaction_id', 'Barang': 'item'})
df_normalized = df_normalized[['transaction_id', 'item']]
"""

    user_prompt = f"Berikut adalah preview data yang perlu dinormalisasi:\n\n{data_preview}"
    
    response = _call_openai(system_prompt, user_prompt)
    
    # Clean up markdown code blocks if present
    response = response.replace("```python", "").replace("```", "").strip()
    
    logger.info("Kode normalisasi berhasil di-generate dari OpenAI")
    return response


def clean_data(data_preview: str) -> str:
    """
    Step 2: Minta OpenAI untuk menghasilkan kode Python data cleaning.
    
    Returns:
        Kode Python yang siap dieksekusi untuk cleaning
    """
    system_prompt = """Kamu adalah data engineer. Tugasmu adalah menganalisis data yang sudah dinormalisasi
dan membuat kode Python untuk membersihkan data.

Yang perlu dicek dan dibersihkan:
1. Missing values (hapus atau isi)
2. Duplikasi
3. Format yang tidak konsisten (huruf besar/kecil, spasi berlebih)
4. Karakter aneh atau tidak valid
5. Data type yang salah

ATURAN KETAT:
1. Kode HARUS berupa Python yang valid dan siap dieksekusi
2. Variabel input adalah 'df_normalized' (pandas DataFrame dengan kolom 'transaction_id' dan 'item')
3. Variabel output HARUS bernama 'df_clean'
4. Hanya gunakan library: pandas, numpy
5. JANGAN gunakan print() atau display()
6. JANGAN buat fungsi, tulis langsung sebagai script
7. Output HANYA kode Python, TANPA markdown code block, TANPA penjelasan
"""

    user_prompt = f"Berikut adalah preview data yang sudah dinormalisasi dan perlu dibersihkan:\n\n{data_preview}"
    
    response = _call_openai(system_prompt, user_prompt)
    response = response.replace("```python", "").replace("```", "").strip()
    
    logger.info("Kode cleaning berhasil di-generate dari OpenAI")
    return response


def generate_insights(rules_summary: str) -> dict:
    """
    Step 3b: Minta OpenAI untuk menganalisis hasil Apriori dan memberikan insight bisnis.
    
    Returns:
        Dict dengan keys: 'top_rules', 'insights', 'recommendations'
    """
    system_prompt = """Kamu adalah konsultan bisnis yang ahli dalam analisis market basket.
Tugasmu adalah menganalisis hasil association rules dari algoritma Apriori
dan memberikan insight serta rekomendasi bisnis.

Format response HARUS berupa JSON valid dengan struktur:
{
    "top_rules": [
        {
            "rule": "Jika membeli X, kemungkinan juga membeli Y",
            "support": 0.xx,
            "confidence": 0.xx,
            "lift": 0.xx,
            "interpretation": "Penjelasan singkat"
        }
    ],
    "insights": [
        "Insight bisnis 1",
        "Insight bisnis 2"
    ],
    "recommendations": [
        "Rekomendasi strategi 1",
        "Rekomendasi strategi 2"
    ]
}

ATURAN:
1. Gunakan Bahasa Indonesia
2. Tulis dengan gaya yang mudah dipahami pemilik usaha (non-teknis)
3. Fokus pada actionable insights
4. Maksimal 5 top rules, 5 insights, 5 rekomendasi
5. Output HANYA JSON, tanpa penjelasan tambahan
"""

    user_prompt = f"Berikut adalah ringkasan hasil analisis Apriori:\n\n{rules_summary}"
    
    response = _call_openai(system_prompt, user_prompt, temperature=0.5)
    response = response.replace("```json", "").replace("```", "").strip()
    
    try:
        result = json.loads(response)
    except json.JSONDecodeError:
        logger.warning("Failed to parse insights JSON, returning raw text")
        result = {
            "top_rules": [],
            "insights": [response],
            "recommendations": []
        }
    
    logger.info("Insights berhasil di-generate dari OpenAI")
    return result


def generate_report(analysis_summary: str, insights: dict) -> str:
    """
    Step 4: Minta OpenAI untuk membuat laporan naratif.
    
    Returns:
        Laporan naratif dalam Bahasa Indonesia (HTML format)
    """
    system_prompt = """Kamu adalah konsultan bisnis profesional.
Tugasmu adalah membuat laporan analisis market basket yang lengkap dan informatif.

ATURAN:
1. Gunakan Bahasa Indonesia
2. Gaya penulisan: profesional tapi mudah dipahami
3. Seperti laporan dari konsultan bisnis untuk pemilik usaha
4. Tidak terlalu teknis — hindari istilah statistik yang rumit
5. Fokus pada cerita data, insight, dan rekomendasi aksi
6. Format output: HTML sederhana (gunakan <h3>, <p>, <ul>, <li>, <strong>)
7. Struktur laporan:
   - Ringkasan Eksekutif
   - Temuan Utama
   - Pola Pembelian Konsumen
   - Rekomendasi Strategi
   - Kesimpulan

Output HANYA HTML, tanpa markdown code block.
"""

    insights_text = json.dumps(insights, ensure_ascii=False, indent=2)
    user_prompt = f"""Buat laporan naratif berdasarkan informasi berikut:

RINGKASAN ANALISIS:
{analysis_summary}

INSIGHT DAN REKOMENDASI:
{insights_text}
"""
    
    response = _call_openai(system_prompt, user_prompt, temperature=0.6)
    response = response.replace("```html", "").replace("```", "").strip()
    
    logger.info("Laporan naratif berhasil di-generate dari OpenAI")
    return response
