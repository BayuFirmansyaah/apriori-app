@extends('layouts.app')

@section('title', 'Analisa Baru')
@section('page-title', 'Analisa Baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Upload Form -->
            <div class="stat-card" id="uploadSection">
                <div class="text-center mb-4">
                    <i class="bi bi-cloud-arrow-up-fill text-primary" style="font-size: 3rem;"></i>
                    <h4 class="mt-2">Upload File Data Penjualan</h4>
                    <p class="text-muted">Upload file Excel (.xlsx, .xls) atau CSV untuk dianalisa</p>
                </div>

                <form id="uploadForm">
                    @csrf
                    <div class="mb-4">
                        <label for="title" class="form-label fw-medium">Judul Analisa</label>
                        <input type="text" class="form-control form-control-lg" id="title" name="title"
                            placeholder="Contoh: Analisa Penjualan Januari 2026" required>
                    </div>

                    <div class="mb-4">
                        <label for="file" class="form-label fw-medium">File Data</label>
                        <div class="upload-area" id="uploadArea">
                            <input type="file" class="form-control d-none" id="file" name="file" accept=".csv,.xls,.xlsx"
                                required>
                            <div class="text-center py-5" id="uploadPlaceholder">
                                <i class="bi bi-file-earmark-spreadsheet text-primary" style="font-size: 3rem;"></i>
                                <p class="mt-2 mb-1 fw-medium">Klik atau drag file ke sini</p>
                                <small class="text-muted">Format: .xlsx, .xls, .csv (Maks. 10MB)</small>
                            </div>
                            <div class="text-center py-4 d-none" id="fileInfo">
                                <i class="bi bi-file-earmark-check-fill text-success" style="font-size: 2.5rem;"></i>
                                <p class="mt-2 mb-0 fw-medium" id="fileName"></p>
                                <small class="text-muted" id="fileSize"></small>
                                <br>
                                <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="clearFile()">
                                    <i class="bi bi-x-circle"></i> Hapus File
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100" id="submitBtn">
                        <i class="bi bi-send-fill me-2"></i>Proses Analisa
                    </button>
                </form>
            </div>

            <!-- Progress Section (Hidden by default) -->
            <div class="stat-card d-none" id="progressSection">
                <div class="text-center mb-4">
                    <div class="spinner-border text-primary mb-3" role="status" id="progressSpinner">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="d-none" id="progressDone">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                    </div>
                    <div class="d-none" id="progressFailed">
                        <i class="bi bi-x-circle-fill text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="mt-2" id="progressTitle">Sedang Memproses...</h4>
                    <p class="text-muted" id="progressSubtitle">Mohon tunggu, analisa sedang berjalan</p>
                </div>

                <!-- Step Progress -->
                <div class="progress-steps">
                    <div class="step-item" data-step="read">
                        <div class="step-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <div class="step-content">
                            <div class="step-title">Membaca File</div>
                            <div class="step-desc">Mengekstrak data dari file</div>
                        </div>
                        <div class="step-status">
                            <div class="spinner-border spinner-border-sm d-none" role="status"></div>
                            <i class="bi bi-check-circle-fill text-success d-none"></i>
                        </div>
                    </div>

                    <div class="step-item" data-step="normalize">
                        <div class="step-icon">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                        <div class="step-content">
                            <div class="step-title">Menyesuaikan Format</div>
                            <div class="step-desc">AI mengkonversi struktur data</div>
                        </div>
                        <div class="step-status">
                            <div class="spinner-border spinner-border-sm d-none" role="status"></div>
                            <i class="bi bi-check-circle-fill text-success d-none"></i>
                        </div>
                    </div>

                    <div class="step-item" data-step="clean">
                        <div class="step-icon">
                            <i class="bi bi-funnel"></i>
                        </div>
                        <div class="step-content">
                            <div class="step-title">Membersihkan Data</div>
                            <div class="step-desc">Menghapus data bermasalah</div>
                        </div>
                        <div class="step-status">
                            <div class="spinner-border spinner-border-sm d-none" role="status"></div>
                            <i class="bi bi-check-circle-fill text-success d-none"></i>
                        </div>
                    </div>

                    <div class="step-item" data-step="apriori">
                        <div class="step-icon">
                            <i class="bi bi-diagram-3"></i>
                        </div>
                        <div class="step-content">
                            <div class="step-title">Analisa Apriori</div>
                            <div class="step-desc">Menghitung support, confidence, lift</div>
                        </div>
                        <div class="step-status">
                            <div class="spinner-border spinner-border-sm d-none" role="status"></div>
                            <i class="bi bi-check-circle-fill text-success d-none"></i>
                        </div>
                    </div>

                    <div class="step-item" data-step="report">
                        <div class="step-icon">
                            <i class="bi bi-file-text"></i>
                        </div>
                        <div class="step-content">
                            <div class="step-title">Membuat Laporan</div>
                            <div class="step-desc">AI membuat insight & rekomendasi</div>
                        </div>
                        <div class="step-status">
                            <div class="spinner-border spinner-border-sm d-none" role="status"></div>
                            <i class="bi bi-check-circle-fill text-success d-none"></i>
                        </div>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="mt-4">
                    <div class="progress" style="height: 8px; border-radius: 4px;">
                        <div class="progress-bar bg-primary" role="progressbar"
                            style="width: 0%; transition: width 0.5s ease;" id="progressBar" aria-valuenow="0"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="text-center mt-2">
                        <small class="text-muted" id="progressStatus">Memulai...</small>
                    </div>
                </div>

                <!-- Action buttons (hidden until complete) -->
                <div class="text-center mt-4 d-none" id="completedActions">
                    <a href="#" class="btn btn-primary btn-lg me-2" id="viewResultBtn">
                        <i class="bi bi-eye me-2"></i>Lihat Hasil
                    </a>
                    <a href="{{ route('analisa.create') }}" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-plus-circle me-2"></i>Analisa Lagi
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .upload-area {
                border: 2px dashed #d1d5db;
                border-radius: 12px;
                cursor: pointer;
                transition: all 0.3s ease;
                background: #fafbfc;
            }

            .upload-area:hover,
            .upload-area.dragover {
                border-color: var(--primary);
                background: rgba(67, 97, 238, 0.03);
            }

            .progress-steps {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
            }

            .step-item {
                display: flex;
                align-items: center;
                gap: 1rem;
                padding: 0.75rem 1rem;
                border-radius: 8px;
                background: #f8f9fa;
                opacity: 0.5;
                transition: all 0.3s ease;
            }

            .step-item.active {
                opacity: 1;
                background: rgba(67, 97, 238, 0.05);
                border-left: 3px solid var(--primary);
            }

            .step-item.done {
                opacity: 1;
                background: rgba(6, 214, 160, 0.05);
                border-left: 3px solid var(--success);
            }

            .step-icon {
                width: 36px;
                height: 36px;
                border-radius: 8px;
                background: white;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1rem;
                color: var(--primary);
                flex-shrink: 0;
            }

            .step-content {
                flex: 1;
            }

            .step-title {
                font-weight: 600;
                font-size: 0.9rem;
            }

            .step-desc {
                font-size: 0.75rem;
                color: #6b7280;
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

            // Click to upload
            uploadArea.addEventListener('click', () => fileInput.click());

            // Drag & drop
            uploadArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadArea.classList.add('dragover');
            });

            uploadArea.addEventListener('dragleave', () => {
                uploadArea.classList.remove('dragover');
            });

            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    showFileInfo(files[0]);
                }
            });

            // File input change
            fileInput.addEventListener('change', function () {
                if (this.files.length > 0) {
                    showFileInfo(this.files[0]);
                }
            });

            function showFileInfo(file) {
                document.getElementById('uploadPlaceholder').classList.add('d-none');
                document.getElementById('fileInfo').classList.remove('d-none');
                document.getElementById('fileName').textContent = file.name;
                document.getElementById('fileSize').textContent = formatFileSize(file.size);
            }

            function clearFile() {
                fileInput.value = '';
                document.getElementById('uploadPlaceholder').classList.remove('d-none');
                document.getElementById('fileInfo').classList.add('d-none');
            }

            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            // Form submit
            uploadForm.addEventListener('submit', async function (e) {
                e.preventDefault();

                const title = document.getElementById('title').value.trim();
                const file = fileInput.files[0];

                if (!title || !file) {
                    showError('Data Tidak Lengkap', 'Masukkan judul analisa dan pilih file.');
                    return;
                }

                // Prepare form data
                const formData = new FormData();
                formData.append('file', file);
                formData.append('title', title);
                formData.append('_token', csrfToken);

                try {
                    // Show progress section
                    uploadSection.classList.add('d-none');
                    progressSection.classList.remove('d-none');

                    // Submit
                    const response = await fetch('{{ route("analisa.store") }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                    });

                    const data = await response.json();

                    if (data.success) {
                        currentActivityId = data.activity_id;
                        startPolling();
                    } else {
                        handleError(data.message || 'Terjadi kesalahan');
                    }
                } catch (error) {
                    handleError('Gagal mengirim file. Pastikan server berjalan.');
                }
            });

            function startPolling() {
                pollingInterval = setInterval(async () => {
                    try {
                        const response = await fetch(`/api/activity/${currentActivityId}/status`);
                        const data = await response.json();

                        updateProgress(data);

                        if (data.status === 'completed' || data.status === 'failed') {
                            clearInterval(pollingInterval);
                        }
                    } catch (error) {
                        console.error('Polling error:', error);
                    }
                }, 2000); // Poll every 2 seconds
            }

            // Map current_step to step names
            const stepMapping = {
                'Membaca file...': 'read',
                'Menyesuaikan format data...': 'normalize',
                'Membersihkan data...': 'clean',
                'Menjalankan analisa Apriori...': 'apriori',
                'Membuat laporan analisa...': 'report',
            };

            const stepOrder = ['read', 'normalize', 'clean', 'apriori', 'report'];
            const stepPercent = { 'read': 20, 'normalize': 40, 'clean': 60, 'apriori': 80, 'report': 95 };

            function updateProgress(data) {
                const currentStep = data.current_step || '';
                const status = data.status;

                // Find matching step
                let activeStep = null;
                for (const [keyword, step] of Object.entries(stepMapping)) {
                    if (currentStep.includes(keyword.replace('...', ''))) {
                        activeStep = step;
                        break;
                    }
                }

                // Update step UI
                if (activeStep) {
                    const activeIndex = stepOrder.indexOf(activeStep);

                    stepOrder.forEach((step, index) => {
                        const el = document.querySelector(`.step-item[data-step="${step}"]`);
                        const spinner = el.querySelector('.spinner-border');
                        const check = el.querySelector('.bi-check-circle-fill');

                        if (index < activeIndex) {
                            el.classList.remove('active');
                            el.classList.add('done');
                            spinner.classList.add('d-none');
                            check.classList.remove('d-none');
                        } else if (index === activeIndex) {
                            el.classList.add('active');
                            el.classList.remove('done');
                            spinner.classList.remove('d-none');
                            check.classList.add('d-none');
                        } else {
                            el.classList.remove('active', 'done');
                            spinner.classList.add('d-none');
                            check.classList.add('d-none');
                        }
                    });

                    document.getElementById('progressBar').style.width = stepPercent[activeStep] + '%';
                    document.getElementById('progressStatus').textContent = currentStep;
                }

                if (status === 'completed') {
                    // All done
                    stepOrder.forEach(step => {
                        const el = document.querySelector(`.step-item[data-step="${step}"]`);
                        el.classList.remove('active');
                        el.classList.add('done');
                        el.querySelector('.spinner-border').classList.add('d-none');
                        el.querySelector('.bi-check-circle-fill').classList.remove('d-none');
                    });

                    document.getElementById('progressBar').style.width = '100%';
                    document.getElementById('progressBar').classList.remove('bg-primary');
                    document.getElementById('progressBar').classList.add('bg-success');
                    document.getElementById('progressStatus').textContent = 'Analisa selesai!';
                    document.getElementById('progressSpinner').classList.add('d-none');
                    document.getElementById('progressDone').classList.remove('d-none');
                    document.getElementById('progressTitle').textContent = 'Analisa Selesai! 🎉';
                    document.getElementById('progressSubtitle').textContent = `Ditemukan ${data.total_rules} association rules dari ${data.total_transactions} transaksi`;
                    document.getElementById('completedActions').classList.remove('d-none');
                    document.getElementById('viewResultBtn').href = `/activity/${currentActivityId}`;

                    showSuccess('Analisa Selesai!', 'Hasil analisa sudah siap dilihat.');
                }

                if (status === 'failed') {
                    document.getElementById('progressBar').classList.remove('bg-primary');
                    document.getElementById('progressBar').classList.add('bg-danger');
                    document.getElementById('progressSpinner').classList.add('d-none');
                    document.getElementById('progressFailed').classList.remove('d-none');
                    document.getElementById('progressTitle').textContent = 'Analisa Gagal';
                    document.getElementById('progressSubtitle').textContent = data.error_message || 'Terjadi kesalahan';
                    document.getElementById('progressStatus').textContent = 'Gagal';

                    showError('Analisa Gagal', data.error_message || 'Terjadi kesalahan saat memproses data.');
                }
            }

            function handleError(message) {
                progressSection.classList.add('d-none');
                uploadSection.classList.remove('d-none');
                showError('Gagal', message);
            }
        </script>
    @endpush
@endsection