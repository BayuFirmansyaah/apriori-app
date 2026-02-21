<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Rule;
use App\Models\Report;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Seed sample data untuk demo aplikasi.
     */
    public function run(): void
    {
        // ============================================
        // Aktivitas 1: Analisa Penjualan Toko Sembako
        // ============================================
        $activity1 = Activity::create([
            'title' => 'Analisa Penjualan Toko Sembako Januari 2026',
            'file_name' => 'penjualan_sembako_jan2026.xlsx',
            'file_path' => 'uploads/sample1.xlsx',
            'status' => 'completed',
            'current_step' => 'Selesai',
            'total_transactions' => 1250,
            'total_rules' => 12,
        ]);

        $rules1 = [
            ['antecedents' => 'Roti Tawar', 'consequents' => 'Mentega', 'support' => 0.082400, 'confidence' => 0.780000, 'lift' => 3.250000],
            ['antecedents' => 'Susu Kotak', 'consequents' => 'Roti Tawar', 'support' => 0.064000, 'confidence' => 0.720000, 'lift' => 2.880000],
            ['antecedents' => 'Mie Instan', 'consequents' => 'Telur Ayam', 'support' => 0.120000, 'confidence' => 0.650000, 'lift' => 2.450000],
            ['antecedents' => 'Beras 5kg', 'consequents' => 'Minyak Goreng', 'support' => 0.096000, 'confidence' => 0.620000, 'lift' => 2.380000],
            ['antecedents' => 'Gula Pasir', 'consequents' => 'Teh Celup', 'support' => 0.073600, 'confidence' => 0.590000, 'lift' => 2.210000],
            ['antecedents' => 'Sabun Mandi', 'consequents' => 'Shampo', 'support' => 0.056000, 'confidence' => 0.680000, 'lift' => 2.750000],
            ['antecedents' => 'Kopi Sachet', 'consequents' => 'Gula Pasir', 'support' => 0.088000, 'confidence' => 0.550000, 'lift' => 2.050000],
            ['antecedents' => 'Telur Ayam, Mie Instan', 'consequents' => 'Kecap Manis', 'support' => 0.044800, 'confidence' => 0.480000, 'lift' => 1.920000],
            ['antecedents' => 'Deterjen', 'consequents' => 'Pewangi Pakaian', 'support' => 0.040000, 'confidence' => 0.710000, 'lift' => 3.100000],
            ['antecedents' => 'Roti Tawar, Mentega', 'consequents' => 'Selai', 'support' => 0.032000, 'confidence' => 0.450000, 'lift' => 1.850000],
            ['antecedents' => 'Beras 5kg, Minyak Goreng', 'consequents' => 'Gula Pasir', 'support' => 0.048000, 'confidence' => 0.520000, 'lift' => 1.950000],
            ['antecedents' => 'Susu Kotak, Roti Tawar', 'consequents' => 'Mentega', 'support' => 0.035200, 'confidence' => 0.690000, 'lift' => 2.870000],
        ];

        foreach ($rules1 as $rule) {
            Rule::create(array_merge($rule, ['activity_id' => $activity1->id]));
        }

        Report::create([
            'activity_id' => $activity1->id,
            'report_text' => '<h3>Ringkasan Eksekutif</h3>
<p>Berdasarkan analisis terhadap <strong>1.250 transaksi</strong> penjualan Toko Sembako selama bulan Januari 2026, ditemukan <strong>12 pola asosiasi</strong> yang signifikan. Analisis ini mengungkapkan beberapa hubungan menarik antara produk yang sering dibeli bersamaan oleh pelanggan.</p>

<h3>Temuan Utama</h3>
<ul>
<li><strong>Roti Tawar & Mentega</strong> adalah kombinasi terkuat — 78% pelanggan yang membeli roti tawar juga membeli mentega. Ini menunjukkan kedua produk ini adalah "pasangan alami" yang sangat erat.</li>
<li><strong>Deterjen & Pewangi Pakaian</strong> memiliki lift tertinggi (3.10), artinya pelanggan yang membeli deterjen memiliki kemungkinan 3x lebih besar untuk juga membeli pewangi pakaian dibanding pelanggan rata-rata.</li>
<li><strong>Mie Instan & Telur Ayam</strong> adalah kombinasi dengan support tertinggi (12%), menunjukkan ini adalah pola pembelian yang paling umum terjadi.</li>
</ul>

<h3>Pola Pembelian Konsumen</h3>
<p>Terdapat tiga kelompok pola pembelian utama:</p>
<ul>
<li><strong>Kebutuhan Sarapan:</strong> Roti Tawar → Mentega → Selai, serta Susu Kotak → Roti Tawar</li>
<li><strong>Kebutuhan Pokok:</strong> Beras → Minyak Goreng → Gula Pasir, dan Mie Instan → Telur → Kecap</li>
<li><strong>Kebutuhan Rumah Tangga:</strong> Deterjen → Pewangi, Sabun Mandi → Shampo</li>
</ul>

<h3>Rekomendasi Strategi</h3>
<ul>
<li><strong>Penempatan Produk:</strong> Letakkan Roti Tawar berdekatan dengan Mentega dan Selai untuk memudahkan pelanggan dan meningkatkan cross-selling.</li>
<li><strong>Bundling Promo:</strong> Buat paket hemat "Sarapan Lengkap" (Roti + Mentega + Susu) dan "Paket Masak" (Mie Instan + Telur + Kecap).</li>
<li><strong>Stok Bersamaan:</strong> Pastikan saat restok Deterjen, juga restok Pewangi Pakaian karena 71% pembeli deterjen juga membeli pewangi.</li>
<li><strong>Diskon Cross-sell:</strong> Berikan kupon diskon Mentega saat pelanggan membeli Roti Tawar.</li>
</ul>

<h3>Kesimpulan</h3>
<p>Data menunjukkan pelanggan Toko Sembako memiliki pola pembelian yang sangat terstruktur. Dengan menerapkan strategi penempatan dan bundling yang tepat, diperkirakan dapat meningkatkan rata-rata nilai belanja per transaksi sebesar <strong>15-25%</strong>.</p>',
            'insights' => [
                'top_rules' => [
                    ['rule' => 'Jika membeli Roti Tawar, kemungkinan besar juga membeli Mentega', 'support' => 0.0824, 'confidence' => 0.78, 'lift' => 3.25, 'interpretation' => 'Pasangan produk sarapan paling kuat'],
                    ['rule' => 'Jika membeli Deterjen, kemungkinan besar juga membeli Pewangi Pakaian', 'support' => 0.04, 'confidence' => 0.71, 'lift' => 3.10, 'interpretation' => 'Produk rumah tangga yang sangat terkait'],
                    ['rule' => 'Jika membeli Mie Instan, kemungkinan juga membeli Telur Ayam', 'support' => 0.12, 'confidence' => 0.65, 'lift' => 2.45, 'interpretation' => 'Pola pembelian paling umum di toko'],
                ],
                'insights' => [
                    'Produk sarapan (Roti, Mentega, Susu, Selai) membentuk cluster pembelian yang sangat kuat',
                    'Pelanggan cenderung membeli kebutuhan pokok secara bersamaan — Beras, Minyak Goreng, dan Gula sering dibeli dalam satu transaksi',
                    'Produk kebersihan (Deterjen + Pewangi, Sabun + Shampo) memiliki asosiasi tinggi yang bisa dimanfaatkan untuk bundling',
                    'Mie Instan adalah produk "anchor" yang sering memicu pembelian Telur dan Kecap',
                ],
                'recommendations' => [
                    'Letakkan produk Roti Tawar berdekatan dengan Mentega dan Selai untuk meningkatkan impulse buying',
                    'Buat paket promo "Sarapan Lengkap" dan "Paket Masak Praktis" berdasarkan pola pembelian',
                    'Berikan diskon 10% untuk Pewangi Pakaian saat pelanggan membeli Deterjen',
                    'Pastikan stok Telur Ayam selalu tersedia karena sering dibeli bersamaan dengan Mie Instan',
                    'Pertimbangkan program loyalitas untuk pelanggan Beras yang sering membeli kebutuhan pokok dalam jumlah banyak',
                ],
            ],
        ]);

        // ============================================
        // Aktivitas 2: Analisa Minimarket
        // ============================================
        $activity2 = Activity::create([
            'title' => 'Analisa Transaksi Minimarket ABC Desember 2025',
            'file_name' => 'transaksi_minimarket_des2025.csv',
            'file_path' => 'uploads/sample2.csv',
            'status' => 'completed',
            'current_step' => 'Selesai',
            'total_transactions' => 3420,
            'total_rules' => 8,
        ]);

        $rules2 = [
            ['antecedents' => 'Air Mineral', 'consequents' => 'Snack Ringan', 'support' => 0.145000, 'confidence' => 0.620000, 'lift' => 2.150000],
            ['antecedents' => 'Minuman Bersoda', 'consequents' => 'Keripik Kentang', 'support' => 0.089000, 'confidence' => 0.710000, 'lift' => 2.890000],
            ['antecedents' => 'Rokok', 'consequents' => 'Korek Api', 'support' => 0.132000, 'confidence' => 0.850000, 'lift' => 4.120000],
            ['antecedents' => 'Kopi Kemasan', 'consequents' => 'Roti Isi', 'support' => 0.076000, 'confidence' => 0.540000, 'lift' => 1.980000],
            ['antecedents' => 'Permen', 'consequents' => 'Cokelat Batang', 'support' => 0.058000, 'confidence' => 0.480000, 'lift' => 1.750000],
            ['antecedents' => 'Es Krim', 'consequents' => 'Minuman Bersoda', 'support' => 0.043000, 'confidence' => 0.560000, 'lift' => 2.240000],
            ['antecedents' => 'Tisu', 'consequents' => 'Sabun Cuci Tangan', 'support' => 0.037000, 'confidence' => 0.490000, 'lift' => 1.870000],
            ['antecedents' => 'Susu UHT', 'consequents' => 'Sereal', 'support' => 0.052000, 'confidence' => 0.630000, 'lift' => 2.560000],
        ];

        foreach ($rules2 as $rule) {
            Rule::create(array_merge($rule, ['activity_id' => $activity2->id]));
        }

        Report::create([
            'activity_id' => $activity2->id,
            'report_text' => '<h3>Ringkasan Eksekutif</h3>
<p>Analisis terhadap <strong>3.420 transaksi</strong> Minimarket ABC selama Desember 2025 menghasilkan <strong>8 pola asosiasi</strong> yang signifikan. Bulan Desember menunjukkan pola belanja yang khas terkait musim liburan dan akhir tahun.</p>

<h3>Temuan Utama</h3>
<ul>
<li><strong>Rokok & Korek Api</strong> memiliki asosiasi paling kuat dengan lift 4.12 dan confidence 85%. Ini adalah pasangan produk yang hampir selalu dibeli bersamaan.</li>
<li><strong>Air Mineral & Snack Ringan</strong> adalah kombinasi dengan support tertinggi (14.5%), menunjukkan ini adalah pola pembelian paling umum di minimarket.</li>
<li><strong>Susu UHT & Sereal</strong> menunjukkan pola sarapan yang kuat dengan confidence 63%.</li>
</ul>

<h3>Rekomendasi Strategi</h3>
<ul>
<li><strong>End-cap Display:</strong> Tempatkan Keripik Kentang di dekat area minuman bersoda untuk meningkatkan impulse buying.</li>
<li><strong>Bundle Promo Akhir Tahun:</strong> Buat paket "Nonton Bareng" (Minuman Bersoda + Keripik + Es Krim) untuk momentum liburan.</li>
<li><strong>Planogram Kasir:</strong> Letakkan Permen dan Cokelat di area kasir untuk meningkatkan transaksi terakhir.</li>
</ul>

<h3>Kesimpulan</h3>
<p>Minimarket ABC memiliki peluang besar untuk meningkatkan cross-selling melalui penempatan produk yang strategis dan promo bundling, terutama pada kategori snack dan minuman.</p>',
            'insights' => [
                'insights' => [
                    'Pola pembelian minimarket didominasi oleh kombinasi snack dan minuman',
                    'Produk convenience (Rokok + Korek) memiliki asosiasi paling kuat',
                    'Terdapat pola sarapan cepat (Kopi Kemasan + Roti, Susu + Sereal) yang bisa dioptimalkan',
                ],
                'recommendations' => [
                    'Buat promo bundling minuman + snack di area display depan',
                    'Optimalkan area kasir dengan produk impulse buying (Permen, Cokelat)',
                    'Sediakan paket sarapan cepat (Kopi + Roti Isi) dengan harga spesial pagi hari',
                ],
            ],
        ]);

        // ============================================
        // Aktivitas 3: Sedang Diproses (demo status)
        // ============================================
        Activity::create([
            'title' => 'Analisa Penjualan Online Shop Februari 2026',
            'file_name' => 'penjualan_online_feb2026.xlsx',
            'file_path' => 'uploads/sample3.xlsx',
            'status' => 'processing',
            'current_step' => 'Menjalankan analisa Apriori...',
            'total_transactions' => 0,
            'total_rules' => 0,
        ]);

        $this->command->info('✅ Sample data berhasil di-seed!');
        $this->command->info("   - 2 aktivitas selesai (dengan rules & report)");
        $this->command->info("   - 1 aktivitas sedang diproses (demo status)");
        $this->command->info("   - Total 20 association rules");
    }
}
