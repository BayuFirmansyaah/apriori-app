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

Format response HARUS berupa JSON valid dengan TEPAT struktur berikut:
{
    "top_rules": [
        {
            "rule": "Jika membeli Roti Tawar, kemungkinan besar juga membeli Mentega",
            "support": 0.0824,
            "confidence": 0.78,
            "lift": 3.25,
            "interpretation": "Pasangan produk sarapan paling kuat"
        }
    ],
    "insights": [
        "Produk sarapan (Roti, Mentega, Susu, Selai) membentuk cluster pembelian yang sangat kuat",
        "Pelanggan cenderung membeli kebutuhan pokok secara bersamaan — Beras, Minyak Goreng, dan Gula sering dibeli dalam satu transaksi"
    ],
    "recommendations": [
        "Letakkan produk Roti Tawar berdekatan dengan Mentega dan Selai untuk meningkatkan impulse buying",
        "Buat paket promo \"Sarapan Lengkap\" dan \"Paket Masak Praktis\" berdasarkan pola pembelian"
    ]
}

ATURAN PENTING:
1. Gunakan Bahasa Indonesia
2. Tulis dengan gaya yang mudah dipahami pemilik usaha (non-teknis)
3. Fokus pada actionable insights yang bisa langsung diterapkan
4. top_rules: pilih 3-5 rules terpenting, WAJIB sertakan nilai support, confidence, lift (sebagai angka desimal, bukan persen)
5. insights: 3-5 insight bisnis berupa kalimat deskriptif lengkap
6. recommendations: 3-5 rekomendasi strategi yang konkret dan bisa langsung dilakukan
7. Output HARUS JSON valid, TANPA markdown code block, TANPA penjelasan di luar JSON
8. Setiap item di insights dan recommendations HARUS berupa string kalimat lengkap yang informatif
"""

    user_prompt = f"Berikut adalah ringkasan hasil analisis Apriori:\n\n{rules_summary}"
    
    response = _call_openai(system_prompt, user_prompt, temperature=0.5)
    response = response.replace("```json", "").replace("```", "").strip()
    
    try:
        result = json.loads(response)
        
        # Validasi dan pastikan semua key ada
        if "top_rules" not in result:
            result["top_rules"] = []
        if "insights" not in result:
            result["insights"] = []
        if "recommendations" not in result:
            result["recommendations"] = []
        
        # Validasi format top_rules
        validated_top_rules = []
        for rule in result["top_rules"]:
            validated_rule = {
                "rule": str(rule.get("rule", "")),
                "support": float(rule.get("support", 0)),
                "confidence": float(rule.get("confidence", 0)),
                "lift": float(rule.get("lift", 0)),
                "interpretation": str(rule.get("interpretation", ""))
            }
            validated_top_rules.append(validated_rule)
        result["top_rules"] = validated_top_rules
        
        # Pastikan insights dan recommendations berupa list of strings
        result["insights"] = [str(i) for i in result["insights"]]
        result["recommendations"] = [str(r) for r in result["recommendations"]]
        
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
    Step 4: Minta OpenAI untuk membuat laporan naratif dalam format HTML.
    
    Format output harus menggunakan tag HTML sederhana:
    - <h3> untuk judul bagian
    - <p> untuk paragraf  
    - <ul><li> untuk daftar
    - <strong> untuk teks penting
    
    Returns:
        Laporan naratif dalam Bahasa Indonesia (HTML format)
    """
    system_prompt = """Kamu adalah konsultan bisnis profesional.
Tugasmu adalah membuat laporan analisis market basket yang lengkap dan informatif.

ATURAN FORMAT WAJIB:
1. Gunakan HANYA tag HTML berikut: <h3>, <p>, <ul>, <li>, <strong>
2. JANGAN gunakan tag lain seperti <h1>, <h2>, <div>, <span>, <table>, <br>, dll
3. JANGAN gunakan CSS inline atau atribut style
4. JANGAN gunakan markdown, hanya HTML murni
5. JANGAN bungkus output dalam code block

STRUKTUR LAPORAN WAJIB (5 bagian, masing-masing diawali <h3>):
1. <h3>Ringkasan Eksekutif</h3> — Paragraf singkat tentang jumlah transaksi, jumlah rules, dan temuan umum
2. <h3>Temuan Utama</h3> — 3-5 poin temuan utama dalam <ul><li>, setiap poin menyebutkan nama produk dan angka (support/confidence/lift)
3. <h3>Pola Pembelian Konsumen</h3> — Kelompokkan pola pembelian menjadi kategori (misal: Kebutuhan Sarapan, Kebutuhan Pokok, dll)
4. <h3>Rekomendasi Strategi</h3> — 4-5 strategi konkret dalam <ul><li>, setiap poin diawali dengan judul tebal <strong>Judul:</strong>
5. <h3>Kesimpulan</h3> — Satu paragraf yang merangkum dan memberikan estimasi dampak

FORMAT PENULISAN:
- Bahasa Indonesia, profesional tapi mudah dipahami
- Seperti laporan dari konsultan bisnis untuk pemilik usaha
- Tidak terlalu teknis, hindari istilah statistik yang rumit
- Fokus pada cerita data dan aksi kongkret
- Gunakan angka dan nama produk spesifik dari data

CONTOH FORMAT OUTPUT YANG BENAR:
<h3>Ringkasan Eksekutif</h3>
<p>Berdasarkan analisis terhadap <strong>1.250 transaksi</strong> penjualan selama bulan Januari 2026, ditemukan <strong>12 pola asosiasi</strong> yang signifikan.</p>

<h3>Temuan Utama</h3>
<ul>
<li><strong>Roti Tawar & Mentega</strong> adalah kombinasi terkuat — 78% pelanggan yang membeli roti tawar juga membeli mentega.</li>
<li><strong>Deterjen & Pewangi Pakaian</strong> memiliki lift tertinggi (3.10), artinya pelanggan yang membeli deterjen memiliki kemungkinan 3x lebih besar membeli pewangi.</li>
</ul>

<h3>Pola Pembelian Konsumen</h3>
<p>Terdapat tiga kelompok pola pembelian utama:</p>
<ul>
<li><strong>Kebutuhan Sarapan:</strong> Roti Tawar → Mentega → Selai, serta Susu Kotak → Roti Tawar</li>
<li><strong>Kebutuhan Pokok:</strong> Beras → Minyak Goreng → Gula Pasir</li>
</ul>

<h3>Rekomendasi Strategi</h3>
<ul>
<li><strong>Penempatan Produk:</strong> Letakkan Roti Tawar berdekatan dengan Mentega dan Selai untuk memudahkan pelanggan.</li>
<li><strong>Bundling Promo:</strong> Buat paket hemat "Sarapan Lengkap" (Roti + Mentega + Susu).</li>
</ul>

<h3>Kesimpulan</h3>
<p>Data menunjukkan pelanggan memiliki pola pembelian yang terstruktur. Dengan menerapkan strategi yang tepat, diperkirakan dapat meningkatkan nilai belanja sebesar <strong>15-25%</strong>.</p>

Output HANYA HTML seperti contoh di atas, tanpa kata pembuka atau penutup."""

    insights_text = json.dumps(insights, ensure_ascii=False, indent=2)
    user_prompt = f"""Buat laporan naratif berdasarkan informasi berikut:

RINGKASAN ANALISIS:
{analysis_summary}

INSIGHT DAN REKOMENDASI:
{insights_text}
"""
    
    response = _call_openai(system_prompt, user_prompt, temperature=0.6)
    
    # Clean up any markdown code block wrappers
    response = response.replace("```html", "").replace("```", "").strip()
    
    # Remove any leading text before the first <h3>
    h3_index = response.find("<h3>")
    if h3_index > 0:
        response = response[h3_index:]
    
    logger.info("Laporan naratif berhasil di-generate dari OpenAI")
    return response
