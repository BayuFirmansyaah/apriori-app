@extends('layouts.app')

@section('title', 'Analisa Baru')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Analisa Baru</li>
            </ol>
        </nav>
        <h1>Buat Analisa Baru</h1>
    </div>

    <div class="page-content">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <!-- Upload Form -->
                <div class="atl-card" id="uploadSection">
                    <div class="card-header">
                        <span><i class="bi bi-cloud-arrow-up me-2"></i>Upload File Data</span>
                    </div>
                    <div class="card-body" style="padding: 24px;">
                        <form id="uploadForm">
                            @csrf
                            <div class="mb-4">
                                <label for="title"
                                    style="display: block; font-size: 12px; font-weight: 600; color: var(--N200); text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 4px;">
                                    Judul Analisa <span style="color: var(--R300);">*</span>
                                </label>
                                <input type="text" class="form-control" id="title" name="title"
                                    placeholder="Contoh: Analisa Penjualan Januari 2026" required
                                    style="border: 2px solid var(--N40); border-radius: 3px; padding: 8px 10px; font-size: 14px; transition: border-color 0.1s;"
                                    onfocus="this.style.borderColor='var(--B100)'"
                                    onblur="this.style.borderColor='var(--N40)'">
                            </div>

                            <div class="mb-4">
                                <label
                                    style="display: block; font-size: 12px; font-weight: 600; color: var(--N200); text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 4px;">
                                    File Data <span style="color: var(--R300);">*</span>
                                </label>
                                <div class="upload-area" id="uploadArea">
                                    <input type="file" class="d-none" id="file" name="file" accept=".csv,.xls,.xlsx"
                                        required>
                                    <div class="text-center" id="uploadPlaceholder" style="padding: 32px 16px;">
                                        <i class="bi bi-file-earmark-arrow-up"
                                            style="font-size: 32px; color: var(--N50);"></i>
                                        <p
                                            style="margin: 8px 0 4px; font-weight: 500; color: var(--N500); font-size: 14px;">
                                            Klik untuk memilih file atau drag & drop</p>
                                        <small style="color: var(--N200);">format .xlsx, .xls, atau .csv — Maks.
                                            10MB</small>
                                    </div>
                                    <div class="d-none" id="fileInfo"
                                        style="padding: 16px; display: flex; align-items: center; gap: 12px;">
                                        <div
                                            style="width: 40px; height: 40px; background: var(--G50); border-radius: 3px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-file-earmark-check-fill"
                                                style="color: var(--G400); font-size: 18px;"></i>
                                        </div>
                                        <div style="flex:1;">
                                            <div id="fileName"
                                                style="font-weight: 500; font-size: 14px; color: var(--N800);"></div>
                                            <div id="fileSize" style="font-size: 12px; color: var(--N200);"></div>
                                        </div>
                                        <button type="button" class="btn-atl-subtle" onclick="clearFile()">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('dashboard') }}" class="btn-atl-default">Batal</a>
                                <button type="submit" class="btn-atl-primary" id="submitBtn" style="padding: 8px 16px;">
                                    <i class="bi bi-play-fill"></i> Mulai Analisa
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Progress Section -->
                <div class="atl-card d-none" id="progressSection">
                    <div class="card-header">
                        <span><i class="bi bi-arrow-repeat me-2"></i>Proses Analisa</span>
                        <span class="lozenge lozenge-info" id="progressLozenge">Memproses</span>
                    </div>
                    <div class="card-body" style="padding: 24px;">
                        <!-- Step Progress -->
                        <div class="progress-steps">
                            <div class="step-row" data-step="read">
                                <div class="step-indicator">
                                    <div class="step-dot"></div>
                                </div>
                                <div class="step-info">
                                    <div class="step-name">Membaca File</div>
                                    <div class="step-desc">Mengekstrak data dari file yang diupload</div>
                                </div>
                                <div class="step-badge"></div>
                            </div>
                            <div class="step-row" data-step="normalize">
                                <div class="step-indicator">
                                    <div class="step-dot"></div>
                                </div>
                                <div class="step-info">
                                    <div class="step-name">Normalisasi Format</div>
                                    <div class="step-desc">AI menyesuaikan struktur data</div>
                                </div>
                                <div class="step-badge"></div>
                            </div>
                            <div class="step-row" data-step="clean">
                                <div class="step-indicator">
                                    <div class="step-dot"></div>
                                </div>
                                <div class="step-info">
                                    <div class="step-name">Pembersihan Data</div>
                                    <div class="step-desc">Menghapus data tidak valid</div>
                                </div>
                                <div class="step-badge"></div>
                            </div>
                            <div class="step-row" data-step="apriori">
                                <div class="step-indicator">
                                    <div class="step-dot"></div>
                                </div>
                                <div class="step-info">
                                    <div class="step-name">Analisa Apriori</div>
                                    <div class="step-desc">Menghitung support, confidence, lift</div>
                                </div>
                                <div class="step-badge"></div>
                            </div>
                            <div class="step-row" data-step="report">
                                <div class="step-indicator">
                                    <div class="step-dot"></div>
                                </div>
                                <div class="step-info">
                                    <div class="step-name">Generate Laporan</div>
                                    <div class="step-desc">AI membuat insight & rekomendasi</div>
                                </div>
                                <div class="step-badge"></div>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--N30);">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                                <span style="font-size: 12px; color: var(--N200); font-weight: 500;"
                                    id="progressStatusText">Memulai...</span>
                                <span style="font-size: 12px; color: var(--N200); font-weight: 600;"
                                    id="progressPercent">0%</span>
                            </div>
                            <div style="height: 6px; background: var(--N30); border-radius: 3px; overflow: hidden;">
                                <div id="progressBar"
                                    style="height: 100%; width: 0%; background: var(--B400); transition: width 0.5s ease; border-radius: 3px;">
                                </div>
                            </div>
                        </div>

                        <!-- Completed Actions -->
                        <div class="d-none" id="completedActions"
                            style="margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--N30); display: flex; gap: 8px; justify-content: flex-end;">
                            <a href="{{ route('analisa.create') }}" class="btn-atl-default"><i class="bi bi-plus"></i>
                                Analisa Lagi</a>
                            <a href="#" class="btn-atl-primary" id="viewResultBtn"><i class="bi bi-eye"></i> Lihat Hasil</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .upload-area {
                border: 2px dashed var(--N40);
                border-radius: 3px;
                cursor: pointer;
                transition: border-color 0.15s, background 0.15s;
                background: var(--N10);
            }

            .upload-area:hover,
            .upload-area.dragover {
                border-color: var(--B100);
                background: var(--B50);
            }

            .progress-steps {
                display: flex;
                flex-direction: column;
            }

            .step-row {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 10px 0;
                border-bottom: 1px solid var(--N20);
            }

            .step-row:last-child {
                border-bottom: none;
            }

            .step-indicator {
                width: 24px;
                height: 24px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }

            .step-dot {
                width: 10px;
                height: 10px;
                border-radius: 50%;
                background: var(--N40);
                transition: all 0.2s;
            }

            .step-row.active .step-dot {
                width: 12px;
                height: 12px;
                background: var(--B400);
                box-shadow: 0 0 0 3px var(--B50);
            }

            .step-row.done .step-dot {
                width: 20px;
                height: 20px;
                background: var(--G400);
                border-radius: 50%;
                position: relative;
            }

            .step-row.done .step-dot::after {
                content: '✓';
                position: absolute;
                color: white;
                font-size: 11px;
                font-weight: 700;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
            }

            .step-info {
                flex: 1;
            }

            .step-name {
                font-size: 14px;
                font-weight: 500;
                color: var(--N400);
            }

            .step-row.active .step-name,
            .step-row.done .step-name {
                color: var(--N800);
            }

            .step-desc {
                font-size: 12px;
                color: var(--N200);
            }

            .step-badge .spinner-border {
                width: 16px;
                height: 16px;
                border-width: 2px;
                color: var(--B400);
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            const uploadArea = document.getElementById('uploadArea');
            const fileInput = document.getElementById('file');
            const uploadForm = document.getElementById('uploadForm');
            const uploadSection = document.getElementById('uploadSection');
            const progressSection = document.getElementById('progressSection');

            let currentActivityId = null;
            let pollingInterval = null;

            uploadArea.addEventListener('click', () => fileInput.click());
            uploadArea.addEventListener('dragover', (e) => { e.preventDefault(); uploadArea.classList.add('dragover'); });
            uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('dragover'));
            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                if (e.dataTransfer.files.length > 0) { fileInput.files = e.dataTransfer.files; showFileInfo(e.dataTransfer.files[0]); }
            });

            fileInput.addEventListener('change', function () { if (this.files.length > 0) showFileInfo(this.files[0]); });

            function showFileInfo(file) {
                document.getElementById('uploadPlaceholder').classList.add('d-none');
                document.getElementById('fileInfo').classList.remove('d-none');
                document.getElementById('fileInfo').style.display = 'flex';
                document.getElementById('fileName').textContent = file.name;
                document.getElementById('fileSize').textContent = (file.size / 1024).toFixed(1) + ' KB';
            }

            function clearFile() {
                fileInput.value = '';
                document.getElementById('uploadPlaceholder').classList.remove('d-none');
                document.getElementById('fileInfo').classList.add('d-none');
            }

            uploadForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                const title = document.getElementById('title').value.trim();
                const file = fileInput.files[0];
                if (!title || !file) { showError('Data Tidak Lengkap', 'Masukkan judul dan pilih file.'); return; }

                const formData = new FormData();
                formData.append('file', file);
                formData.append('title', title);
                formData.append('_token', csrfToken);

                try {
                    uploadSection.classList.add('d-none');
                    progressSection.classList.remove('d-none');

                    const response = await fetch('{{ route("analisa.store") }}', {
                        method: 'POST', body: formData,
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    });
                    const data = await response.json();

                    if (data.success) { currentActivityId = data.activity_id; startPolling(); }
                    else { handleError(data.message || 'Terjadi kesalahan'); }
                } catch (error) { handleError('Gagal mengirim file. Pastikan server berjalan.'); }
            });

            function startPolling() {
                pollingInterval = setInterval(async () => {
                    try {
                        const response = await fetch(`/api/activity/${currentActivityId}/status`);
                        const data = await response.json();
                        updateProgress(data);
                        if (data.status === 'completed' || data.status === 'failed') clearInterval(pollingInterval);
                    } catch (e) { console.error('Polling error:', e); }
                }, 2000);
            }

            const stepMapping = {
                'Membaca file': 'read', 'Menyesuaikan format': 'normalize',
                'Membersihkan data': 'clean', 'Menjalankan analisa': 'apriori', 'Membuat laporan': 'report',
            };
            const stepOrder = ['read', 'normalize', 'clean', 'apriori', 'report'];
            const stepPercent = { read: 20, normalize: 40, clean: 60, apriori: 80, report: 95 };

            function updateProgress(data) {
                const currentStep = data.current_step || '';
                let activeStep = null;
                for (const [kw, step] of Object.entries(stepMapping)) {
                    if (currentStep.includes(kw)) { activeStep = step; break; }
                }

                if (activeStep) {
                    const idx = stepOrder.indexOf(activeStep);
                    stepOrder.forEach((step, i) => {
                        const el = document.querySelector(`.step-row[data-step="${step}"]`);
                        const badge = el.querySelector('.step-badge');
                        el.classList.remove('active', 'done');
                        if (i < idx) { el.classList.add('done'); badge.innerHTML = ''; }
                        else if (i === idx) { el.classList.add('active'); badge.innerHTML = '<div class="spinner-border spinner-border-sm" role="status"></div>'; }
                        else { badge.innerHTML = ''; }
                    });
                    document.getElementById('progressBar').style.width = stepPercent[activeStep] + '%';
                    document.getElementById('progressPercent').textContent = stepPercent[activeStep] + '%';
                    document.getElementById('progressStatusText').textContent = currentStep;
                }

                if (data.status === 'completed') {
                    stepOrder.forEach(step => {
                        const el = document.querySelector(`.step-row[data-step="${step}"]`);
                        el.classList.remove('active'); el.classList.add('done');
                        el.querySelector('.step-badge').innerHTML = '';
                    });
                    document.getElementById('progressBar').style.width = '100%';
                    document.getElementById('progressBar').style.background = 'var(--G400)';
                    document.getElementById('progressPercent').textContent = '100%';
                    document.getElementById('progressStatusText').textContent = 'Analisa selesai';
                    document.getElementById('progressLozenge').className = 'lozenge lozenge-success';
                    document.getElementById('progressLozenge').textContent = 'Selesai';
                    document.getElementById('completedActions').classList.remove('d-none');
                    document.getElementById('completedActions').style.display = 'flex';
                    document.getElementById('viewResultBtn').href = `/activity/${currentActivityId}`;
                    showSuccess('Analisa Selesai!', `Ditemukan ${data.total_rules} rules dari ${data.total_transactions} transaksi`);
                }

                if (data.status === 'failed') {
                    document.getElementById('progressBar').style.background = 'var(--R300)';
                    document.getElementById('progressLozenge').className = 'lozenge lozenge-danger';
                    document.getElementById('progressLozenge').textContent = 'Gagal';
                    document.getElementById('progressStatusText').textContent = data.error_message || 'Gagal';
                    showError('Analisa Gagal', data.error_message || 'Terjadi kesalahan.');
                }
            }

            function handleError(msg) {
                progressSection.classList.add('d-none');
                uploadSection.classList.remove('d-none');
                showError('Gagal', msg);
            }
        </script>
    @endpush
@endsection