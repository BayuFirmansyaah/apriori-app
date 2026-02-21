<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Rule;
use App\Models\Report;
use App\Models\PipelineLog;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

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

        // ---- Pipeline Logs untuk Aktivitas 1 ----
        $baseTime = Carbon::now()->subMinutes(5);
        $this->seedPipelineLogs($activity1->id, $baseTime);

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

        // ---- Pipeline Logs untuk Aktivitas 2 ----
        $baseTime2 = Carbon::now()->subMinutes(10);
        $this->seedPipelineLogs($activity2->id, $baseTime2, 3420, 8);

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
        $this->command->info("   - 2 aktivitas selesai (dengan rules, report & pipeline logs)");
        $this->command->info("   - 1 aktivitas sedang diproses (demo status)");
        $this->command->info("   - Total 20 association rules");
    }

    /**
     * Seed realistic pipeline logs for an activity.
     */
    private function seedPipelineLogs(int $activityId, Carbon $baseTime, int $transactions = 1250, int $rules = 12): void
    {
        $t = clone $baseTime;

        $logs = [
            // System start
            ['level' => 'info', 'step' => 'system', 'message' => 'Pipeline dimulai', 'duration_ms' => null, 'memory_mb' => 45.2, 'context' => ['activity_id' => $activityId, 'file_path' => 'uploads/sample.xlsx']],

            // Step 1: Read file
            ['level' => 'info', 'step' => 'read_file', 'message' => '▶ Mulai: Membaca file: sample.xlsx', 'duration_ms' => null, 'memory_mb' => 45.8, 'context' => null],
            ['level' => 'info', 'step' => 'read_file', 'message' => '✓ Selesai: Membaca file: sample.xlsx', 'duration_ms' => 342.5, 'memory_mb' => 68.4, 'context' => ['duration_formatted' => '342ms', 'memory_delta_mb' => 22.6]],
            ['level' => 'info', 'step' => 'read_file', 'message' => "📊 Data mentah berhasil dibaca: {$transactions} baris, 5 kolom", 'duration_ms' => null, 'memory_mb' => 68.4, 'context' => ['rows' => $transactions, 'columns' => 5]],
            ['level' => 'debug', 'step' => 'read_file', 'message' => 'Kolom yang terdeteksi', 'duration_ms' => null, 'memory_mb' => 68.4, 'context' => ['columns' => ['No', 'Tanggal', 'Nama Barang', 'Jumlah', 'Total']]],

            // Step 2: Normalize
            ['level' => 'info', 'step' => 'normalize', 'message' => '▶ Mulai: OpenAI: Generate kode normalisasi', 'duration_ms' => null, 'memory_mb' => 68.4, 'context' => null],
            ['level' => 'info', 'step' => 'normalize', 'message' => '✓ Selesai: OpenAI: Generate kode normalisasi', 'duration_ms' => 2847.3, 'memory_mb' => 69.1, 'context' => ['duration_formatted' => '2.85s', 'memory_delta_mb' => 0.7]],
            ['level' => 'info', 'step' => 'normalize', 'message' => '🤖 AI Generated Code: Kode normalisasi dari OpenAI', 'duration_ms' => null, 'memory_mb' => 69.1, 'context' => ['code' => "import pandas as pd\ndf_normalized = df.copy()\ndf_normalized = df_normalized.rename(columns={'No': 'transaction_id', 'Nama Barang': 'item'})\ndf_normalized = df_normalized[['transaction_id', 'item']]", 'code_lines' => 4]],
            ['level' => 'info', 'step' => 'normalize', 'message' => '▶ Mulai: Eksekusi kode normalisasi', 'duration_ms' => null, 'memory_mb' => 69.1, 'context' => null],
            ['level' => 'info', 'step' => 'normalize', 'message' => '✓ Selesai: Eksekusi kode normalisasi', 'duration_ms' => 156.8, 'memory_mb' => 72.3, 'context' => ['duration_formatted' => '157ms', 'memory_delta_mb' => 3.2]],
            ['level' => 'info', 'step' => 'normalize', 'message' => "📊 Data setelah normalisasi: {$transactions} baris, 2 kolom", 'duration_ms' => null, 'memory_mb' => 72.3, 'context' => ['rows' => $transactions, 'columns' => 2]],

            // Step 3: Clean
            ['level' => 'info', 'step' => 'clean', 'message' => '▶ Mulai: OpenAI: Generate kode pembersihan', 'duration_ms' => null, 'memory_mb' => 72.3, 'context' => null],
            ['level' => 'info', 'step' => 'clean', 'message' => '✓ Selesai: OpenAI: Generate kode pembersihan', 'duration_ms' => 1923.6, 'memory_mb' => 72.8, 'context' => ['duration_formatted' => '1.92s', 'memory_delta_mb' => 0.5]],
            ['level' => 'info', 'step' => 'clean', 'message' => '🤖 AI Generated Code: Kode cleaning dari OpenAI', 'duration_ms' => null, 'memory_mb' => 72.8, 'context' => ['code' => "import pandas as pd\ndf_clean = df_normalized.copy()\ndf_clean = df_clean.dropna()\ndf_clean['item'] = df_clean['item'].str.strip().str.title()\ndf_clean = df_clean.drop_duplicates()", 'code_lines' => 5]],
            ['level' => 'info', 'step' => 'clean', 'message' => '▶ Mulai: Eksekusi kode pembersihan', 'duration_ms' => null, 'memory_mb' => 72.8, 'context' => null],
            ['level' => 'info', 'step' => 'clean', 'message' => '✓ Selesai: Eksekusi kode pembersihan', 'duration_ms' => 89.2, 'memory_mb' => 73.1, 'context' => ['duration_formatted' => '89ms', 'memory_delta_mb' => 0.3]],
            ['level' => 'info', 'step' => 'clean', 'message' => "📊 Data setelah pembersihan: " . ($transactions - 18) . " baris, 2 kolom", 'duration_ms' => null, 'memory_mb' => 73.1, 'context' => ['rows' => $transactions - 18, 'columns' => 2]],
            ['level' => 'info', 'step' => 'clean', 'message' => 'Data yang dihapus: 18 baris', 'duration_ms' => null, 'memory_mb' => 73.1, 'context' => ['rows_before' => $transactions, 'rows_after' => $transactions - 18, 'rows_removed' => 18]],

            // Step 4: Apriori
            ['level' => 'info', 'step' => 'apriori', 'message' => '▶ Mulai: Algoritma Apriori', 'duration_ms' => null, 'memory_mb' => 73.1, 'context' => null],
            ['level' => 'info', 'step' => 'apriori', 'message' => '✓ Selesai: Algoritma Apriori', 'duration_ms' => 4521.7, 'memory_mb' => 89.6, 'context' => ['duration_formatted' => '4.52s', 'memory_delta_mb' => 16.5]],
            ['level' => 'info', 'step' => 'apriori', 'message' => "Apriori selesai: {$rules} rules dari " . number_format($transactions) . " transaksi", 'duration_ms' => null, 'memory_mb' => 89.6, 'context' => ['total_transactions' => $transactions, 'total_rules' => $rules]],
            ['level' => 'debug', 'step' => 'apriori', 'message' => 'Top rule dengan confidence tertinggi', 'duration_ms' => null, 'memory_mb' => 89.6, 'context' => ['antecedents' => 'Roti Tawar', 'consequents' => 'Mentega', 'support' => 0.0824, 'confidence' => 0.78, 'lift' => 3.25]],
            ['level' => 'info', 'step' => 'apriori', 'message' => '▶ Mulai: Menyimpan rules ke database', 'duration_ms' => null, 'memory_mb' => 89.6, 'context' => null],
            ['level' => 'info', 'step' => 'apriori', 'message' => '✓ Selesai: Menyimpan rules ke database', 'duration_ms' => 234.1, 'memory_mb' => 89.8, 'context' => ['duration_formatted' => '234ms']],
            ['level' => 'info', 'step' => 'apriori', 'message' => "Rules berhasil disimpan ke database", 'duration_ms' => null, 'memory_mb' => 89.8, 'context' => ['count' => $rules]],

            // Step 5: Report
            ['level' => 'info', 'step' => 'report', 'message' => '▶ Mulai: OpenAI: Generate insights bisnis', 'duration_ms' => null, 'memory_mb' => 89.8, 'context' => null],
            ['level' => 'info', 'step' => 'report', 'message' => '✓ Selesai: OpenAI: Generate insights bisnis', 'duration_ms' => 5234.9, 'memory_mb' => 90.2, 'context' => ['duration_formatted' => '5.23s', 'memory_delta_mb' => 0.4]],
            ['level' => 'info', 'step' => 'report', 'message' => 'Insights berhasil di-generate', 'duration_ms' => null, 'memory_mb' => 90.2, 'context' => ['num_top_rules' => 3, 'num_insights' => 4, 'num_recommendations' => 5]],
            ['level' => 'info', 'step' => 'report', 'message' => '▶ Mulai: OpenAI: Generate laporan naratif', 'duration_ms' => null, 'memory_mb' => 90.2, 'context' => null],
            ['level' => 'info', 'step' => 'report', 'message' => '✓ Selesai: OpenAI: Generate laporan naratif', 'duration_ms' => 8156.2, 'memory_mb' => 91.0, 'context' => ['duration_formatted' => '8.16s', 'memory_delta_mb' => 0.8]],
            ['level' => 'info', 'step' => 'report', 'message' => 'Laporan naratif berhasil di-generate', 'duration_ms' => null, 'memory_mb' => 91.0, 'context' => ['report_length' => 2847, 'report_html_tags' => 32]],
            ['level' => 'info', 'step' => 'report', 'message' => '▶ Mulai: Menyimpan report ke database', 'duration_ms' => null, 'memory_mb' => 91.0, 'context' => null],
            ['level' => 'info', 'step' => 'report', 'message' => '✓ Selesai: Menyimpan report ke database', 'duration_ms' => 45.3, 'memory_mb' => 91.1, 'context' => ['duration_formatted' => '45ms']],
            ['level' => 'info', 'step' => 'report', 'message' => 'Report berhasil disimpan ke database', 'duration_ms' => null, 'memory_mb' => 91.1, 'context' => null],

            // System done
            ['level' => 'info', 'step' => 'system', 'message' => '✅ Pipeline selesai sukses', 'duration_ms' => null, 'memory_mb' => 91.1, 'context' => ['total_transactions' => $transactions, 'total_rules' => $rules, 'total_raw_rows' => $transactions]],
        ];

        foreach ($logs as $i => $log) {
            PipelineLog::create([
                'activity_id' => $activityId,
                'level' => $log['level'],
                'step' => $log['step'],
                'message' => $log['message'],
                'context' => $log['context'],
                'duration_ms' => $log['duration_ms'],
                'memory_mb' => $log['memory_mb'],
                'logged_at' => $t->copy()->addMilliseconds($i * 800),
            ]);
        }
    }
}
