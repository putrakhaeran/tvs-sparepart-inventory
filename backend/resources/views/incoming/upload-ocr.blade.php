@extends('layouts.app')

@section('title', 'Upload Faktur OCR — TVS Sparepart System')
@section('page-title', 'Upload Faktur OCR')

@push('styles')
<style>
    .ocr-stack {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .ocr-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .page-heading {
        font-size: 1.45rem;
        font-weight: 700;
        color: var(--text-primary);
        letter-spacing: -0.02em;
    }

    .page-subheading {
        font-size: 0.83rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
    }

    .ocr-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
        gap: 1.25rem;
        align-items: stretch;
    }

    .step-strip {
        display: flex;
        align-items: center;
        gap: 0;
    }

    .step-item {
        flex: 1 1 0;
        display: flex;
        align-items: center;
        gap: 0.65rem;
        background: var(--bg-card);
        border: 1.5px solid var(--border-subtle);
        border-radius: 10px;
        padding: 0.72rem 0.95rem;
        font-size: 0.79rem;
        color: var(--text-secondary);
        transition: border-color 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
    }

    .step-item.is-active {
        border-color: var(--accent-red);
        color: #ffffff;
        box-shadow: 0 0 0 1px rgba(239, 68, 68, 0.25);
    }

    .step-item.is-done {
        border-color: rgba(16, 185, 129, 0.55);
        color: #cbd5e1;
    }

    .step-connector {
        width: 32px;
        height: 2px;
        background: var(--border-subtle);
        flex-shrink: 0;
        transition: background-color 0.25s ease;
    }

    .step-connector.is-active {
        background: var(--accent-red);
    }

    .step-connector.is-done {
        background: #10b981;
    }

    .step-num {
        width: 24px;
        height: 24px;
        border-radius: 999px;
        background: var(--bg-surface);
        border: 1.5px solid var(--border-subtle);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 700;
        flex-shrink: 0;
        transition: background-color 0.25s ease, border-color 0.25s ease, color 0.25s ease;
    }

    .step-item.is-active .step-num {
        background: rgba(239, 68, 68, 0.16);
        border-color: var(--accent-red);
        color: #f87171;
    }

    .step-item.is-done .step-num {
        background: rgba(16, 185, 129, 0.16);
        border-color: #10b981;
        color: #34d399;
    }

    .surface-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.35rem;
        display: flex;
        flex-direction: column;
    }

    .card-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 0.85rem;
    }

    .upload-dropzone {
        border: 1.5px dashed rgba(148, 163, 184, 0.32);
        background: var(--bg-surface);
        border-radius: 10px;
        padding: 2rem 1.25rem;
        text-align: center;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .upload-dropzone.is-dragover {
        border-color: var(--accent-red);
        background: rgba(239, 68, 68, 0.08);
    }

    .dropzone-icon {
        width: 44px;
        height: 44px;
        margin: 0 auto 0.85rem;
        border-radius: 10px;
        background: rgba(239, 68, 68, 0.14);
        color: #ef4444;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dropzone-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #ffffff;
        margin-bottom: 0.3rem;
    }

    .upload-hint {
        font-size: 0.77rem;
        color: var(--text-muted);
        margin-top: 0.85rem;
        line-height: 1.45;
    }

    .btn-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        flex-wrap: wrap;
        margin-top: 1rem;
    }

    .btn-ui {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0.58rem 1.05rem;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease, opacity 0.15s ease;
    }

    .btn-ui:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .btn-ui-primary {
        background-color: var(--accent-red);
        border-color: var(--accent-red);
        color: #ffffff;
    }

    .btn-ui-primary:hover:not(:disabled) {
        background-color: var(--accent-red-hover);
        border-color: var(--accent-red-hover);
    }

    .btn-ui-blue {
        background-color: rgba(59, 130, 246, 0.18);
        border-color: rgba(59, 130, 246, 0.45);
        color: #93c5fd;
    }

    .btn-ui-blue:hover {
        background-color: #3b82f6;
        border-color: #3b82f6;
        color: #ffffff;
    }

    .btn-ui-ghost {
        background-color: var(--bg-surface);
        color: var(--text-primary);
    }

    .btn-ui-ghost:hover {
        background-color: rgba(255, 255, 255, 0.06);
    }

    .btn-ui-danger {
        background-color: rgba(239, 68, 68, 0.14);
        border-color: rgba(239, 68, 68, 0.4);
        color: #fca5a5;
    }

    .btn-ui-danger:hover {
        background-color: var(--accent-red);
        color: #ffffff;
    }

    .alert-error {
        margin-top: 0.9rem;
        padding: 0.7rem 0.9rem;
        border-radius: 8px;
        background: rgba(239, 68, 68, 0.14);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #fca5a5;
        font-size: 0.8rem;
    }

    .form-actions {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin-top: 1.15rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border-subtle);
        flex-wrap: wrap;
    }

    /* Right Panel: Preview & Scanner */
    .preview-empty {
        flex: 1;
        min-height: 290px;
        border: 1px dashed var(--border-subtle);
        border-radius: 10px;
        background: var(--bg-surface);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 1.5rem;
        text-align: center;
        color: var(--text-muted);
        font-size: 0.82rem;
    }

    .preview-stage {
        position: relative;
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
        background: var(--bg-surface);
        border: 1px solid var(--border-subtle);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.75rem;
    }

    .preview-img {
        display: block;
        max-width: 100%;
        max-height: 420px;
        object-fit: contain;
    }

    .scan-overlay {
        display: none;
        position: absolute;
        inset: 0;
        background: rgba(9, 14, 26, 0.45);
        z-index: 5;
        pointer-events: none;
    }

    .preview-stage.is-scanning .scan-overlay {
        display: block;
    }

    .scan-laser {
        position: absolute;
        left: 0;
        right: 0;
        height: 3px;
        background: #ef4444;
        box-shadow: 0 0 14px 4px rgba(239, 68, 68, 0.75), 0 0 28px 8px rgba(239, 68, 68, 0.35);
        animation: ocrScanSweep 1.8s ease-in-out infinite;
    }

    .scan-laser::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        top: -34px;
        height: 34px;
        background: linear-gradient(180deg, rgba(239, 68, 68, 0) 0%, rgba(239, 68, 68, 0.25) 100%);
    }

    .scan-badge {
        position: absolute;
        left: 50%;
        bottom: 14px;
        transform: translateX(-50%);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.45rem 0.9rem;
        border-radius: 999px;
        background: rgba(12, 19, 34, 0.92);
        border: 1px solid rgba(239, 68, 68, 0.55);
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 600;
        white-space: nowrap;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.45);
    }

    .scan-dot {
        width: 8px;
        height: 8px;
        border-radius: 999px;
        background: #ef4444;
        flex-shrink: 0;
        animation: ocrPulse 1s ease-in-out infinite;
    }

    .preview-meta-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .file-name {
        font-size: 0.78rem;
        color: var(--text-secondary);
        word-break: break-all;
    }

    .scan-status-bar {
        display: none;
        margin-top: 0.9rem;
        padding: 0.75rem 0.95rem;
        border-radius: 8px;
        background: rgba(239, 68, 68, 0.12);
        border: 1px solid rgba(239, 68, 68, 0.35);
        color: #fecaca;
        font-size: 0.8rem;
        align-items: center;
        gap: 0.6rem;
    }

    .scan-status-bar.is-visible {
        display: flex;
    }

    @keyframes ocrScanSweep {
        0% { top: 4%; }
        50% { top: 94%; }
        100% { top: 4%; }
    }

    @keyframes ocrPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.35; transform: scale(0.75); }
    }

    @media (max-width: 960px) {
        .ocr-grid {
            grid-template-columns: 1fr;
        }

        .step-strip {
            flex-direction: column;
            align-items: stretch;
        }

        .step-connector {
            width: 2px;
            height: 16px;
            margin: 0 auto;
        }
    }
</style>
@endpush

@section('content')
    <div class="ocr-stack">
        <div class="ocr-header">
            <div>
                <h1 class="page-heading">Upload Faktur OCR</h1>
                <p class="page-subheading">
                    Ambil foto atau unggah gambar faktur untuk membaca dan mencocokkan data sparepart otomatis.
                </p>
            </div>

            <a href="{{ route('incoming.index') }}" class="btn-ui btn-ui-ghost">Kembali ke Daftar</a>
        </div>

        <div class="step-strip" aria-label="Alur Upload OCR">
            <div id="stepUpload" class="step-item is-active">
                <span class="step-num">1</span>
                <span>Pilih / Foto Faktur</span>
            </div>
            <div id="stepConnector1" class="step-connector" aria-hidden="true"></div>
            <div id="stepScan" class="step-item">
                <span class="step-num">2</span>
                <span>Pemindaian AI OCR</span>
            </div>
            <div id="stepConnector2" class="step-connector" aria-hidden="true"></div>
            <div id="stepReview" class="step-item">
                <span class="step-num">3</span>
                <span>Review &amp; Konfirmasi</span>
            </div>
        </div>

        <form
            id="ocrForm"
            action="{{ route('incoming.ocr.extract') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="ocr-grid">
                {{-- Kolom Kiri: Pilih / Ambil Foto & Submit --}}
                <section class="surface-card">
                    <h2 class="card-title">1. Pilih Gambar Faktur</h2>

                    <div id="dropzone" class="upload-dropzone">
                        <div class="dropzone-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="17 8 12 3 7 8" />
                                <line x1="12" y1="3" x2="12" y2="15" />
                            </svg>
                        </div>
                        <div class="dropzone-title">Tarik file faktur ke sini atau pilih sumber</div>

                        <div class="btn-group">
                            <button type="button" id="openCamera" class="btn-ui btn-ui-blue">
                                Ambil Foto Kamera
                            </button>
                            <button type="button" id="selectGallery" class="btn-ui btn-ui-ghost">
                                Pilih dari Galeri
                            </button>
                        </div>

                        <p class="upload-hint">
                            Format JPG, JPEG, PNG, atau WEBP &middot; Gambar besar otomatis dioptimalkan sebelum dikirim.
                        </p>
                    </div>

                    {{-- Input utama untuk dikirim ke OCR --}}
                    <input
                        type="file"
                        id="file"
                        name="file"
                        accept="image/jpeg,image/png,image/webp"
                        required
                        hidden
                    >

                    {{-- Kamera perangkat mobile --}}
                    <input
                        type="file"
                        id="cameraInput"
                        accept="image/*"
                        capture="environment"
                        hidden
                    >

                    {{-- Kamera browser --}}
                    <div id="cameraContainer" style="display: none; margin-top: 1rem;">
                        <video
                            id="cameraVideo"
                            autoplay
                            playsinline
                            style="width: 100%; border-radius: 8px; display: block; margin-bottom: 0.75rem; border: 1px solid var(--border-subtle);"
                        ></video>

                        <div class="btn-group" style="justify-content: flex-start; margin-top: 0;">
                            <button type="button" id="capturePhoto" class="btn-ui btn-ui-primary">
                                Ambil Gambar
                            </button>
                            <button type="button" id="closeCamera" class="btn-ui btn-ui-ghost">
                                Tutup Kamera
                            </button>
                        </div>
                    </div>

                    <canvas id="cameraCanvas" hidden></canvas>

                    <div id="fileError" class="alert-error" style="display: none;"></div>

                    @error('file')
                        <div class="alert-error">{{ $message }}</div>
                    @enderror

                    <div id="scanStatusBar" class="scan-status-bar" role="status" aria-live="polite">
                        <span class="scan-dot"></span>
                        <span>AI OCR sedang membaca teks faktur, nominal, dan mencocokkan sparepart... Mohon tunggu sebentar.</span>
                    </div>

                    <div class="form-actions">
                        <button type="submit" id="processOcr" class="btn-ui btn-ui-primary" disabled>
                            Proses OCR
                        </button>
                        <a href="{{ route('incoming.index') }}" class="btn-ui btn-ui-ghost">
                            Batal
                        </a>
                    </div>
                </section>

                {{-- Kolom Kanan: Preview & Efek Scanning --}}
                <section class="surface-card">
                    <h2 class="card-title">2. Preview &amp; Pemindaian</h2>

                    <div id="previewEmpty" class="preview-empty">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                            <circle cx="8.5" cy="8.5" r="1.5" />
                            <polyline points="21 15 16 10 5 21" />
                        </svg>
                        <div>Belum ada gambar faktur dipilih.</div>
                        <div style="font-size: 0.74rem;">Preview faktur dan animasi scanning OCR akan tampil di sini.</div>
                    </div>

                    <div id="previewContainer" style="display: none;">
                        <div id="previewStage" class="preview-stage">
                            <img id="imagePreview" alt="Preview foto faktur" class="preview-img">
                            <div class="scan-overlay" aria-hidden="true">
                                <div class="scan-laser"></div>
                                <div class="scan-badge">
                                    <span class="scan-dot"></span>
                                    <span>Memindai Faktur OCR...</span>
                                </div>
                            </div>
                        </div>

                        <div class="preview-meta-row">
                            <span id="fileName" class="file-name"></span>
                            <button type="button" id="removePhoto" class="btn-ui btn-ui-danger">
                                Hapus Foto
                            </button>
                        </div>
                    </div>
                </section>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('file');
            const cameraInput = document.getElementById('cameraInput');
            const dropzone = document.getElementById('dropzone');
            const cameraContainer = document.getElementById('cameraContainer');
            const video = document.getElementById('cameraVideo');
            const canvas = document.getElementById('cameraCanvas');

            const previewEmpty = document.getElementById('previewEmpty');
            const previewContainer = document.getElementById('previewContainer');
            const previewStage = document.getElementById('previewStage');
            const scanStatusBar = document.getElementById('scanStatusBar');
            const imagePreview = document.getElementById('imagePreview');
            const fileName = document.getElementById('fileName');
            const fileError = document.getElementById('fileError');
            const processButton = document.getElementById('processOcr');
            const removeButton = document.getElementById('removePhoto');
            const stepUpload = document.getElementById('stepUpload');
            const stepConnector1 = document.getElementById('stepConnector1');
            const stepScan = document.getElementById('stepScan');

            const MAX_UPLOAD_BYTES = 1.5 * 1024 * 1024;
            let cameraStream = null;
            let previewUrl = null;

            function setError(message) {
                if (message) {
                    fileError.textContent = message;
                    fileError.style.display = 'block';
                } else {
                    fileError.textContent = '';
                    fileError.style.display = 'none';
                }
            }

            function stopCamera() {
                if (cameraStream) {
                    cameraStream.getTracks().forEach(track => track.stop());
                    cameraStream = null;
                }
                video.srcObject = null;
                cameraContainer.style.display = 'none';
            }

            function compressImageIfNeeded(file) {
                return new Promise(function (resolve) {
                    if (!file || file.size <= MAX_UPLOAD_BYTES) {
                        resolve(file);
                        return;
                    }

                    const img = new Image();
                    const tempUrl = URL.createObjectURL(file);

                    img.onload = function () {
                        URL.revokeObjectURL(tempUrl);
                        const maxDimension = 1800;
                        let width = img.naturalWidth;
                        let height = img.naturalHeight;

                        if (width > maxDimension || height > maxDimension) {
                            const ratio = Math.min(maxDimension / width, maxDimension / height);
                            width = Math.round(width * ratio);
                            height = Math.round(height * ratio);
                        }

                        canvas.width = width;
                        canvas.height = height;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, width, height);

                        canvas.toBlob(function (blob) {
                            if (!blob) {
                                resolve(file);
                                return;
                            }
                            const baseName = file.name.replace(/\.[^.]+$/, '');
                            const optimizedFile = new File([blob], baseName + '.jpg', { type: 'image/jpeg' });
                            resolve(optimizedFile);
                        }, 'image/jpeg', 0.85);
                    };

                    img.onerror = function () {
                        URL.revokeObjectURL(tempUrl);
                        resolve(file);
                    };

                    img.src = tempUrl;
                });
            }

            async function assignAndPreviewFile(rawFile) {
                setError('');

                if (!rawFile) return;

                if (rawFile.size > 10 * 1024 * 1024) {
                    fileInput.value = '';
                    previewContainer.style.display = 'none';
                    previewEmpty.style.display = 'flex';
                    processButton.disabled = true;
                    setError('Ukuran gambar maksimal 10 MB.');
                    return;
                }

                const finalFile = await compressImageIfNeeded(rawFile);

                const transfer = new DataTransfer();
                transfer.items.add(finalFile);
                fileInput.files = transfer.files;

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                }

                previewUrl = URL.createObjectURL(finalFile);
                imagePreview.src = previewUrl;
                const sizeKb = Math.max(1, Math.round(finalFile.size / 1024));
                fileName.textContent = finalFile.name + ' (' + sizeKb + ' KB)';

                // Simpan preview ringan ke sessionStorage agar tetap tampil di halaman Review
                const reader = new FileReader();
                reader.onload = function () {
                    try {
                        sessionStorage.setItem('incoming_ocr_preview', String(reader.result || ''));
                    } catch (e) {
                        sessionStorage.removeItem('incoming_ocr_preview');
                    }
                };
                reader.readAsDataURL(finalFile);

                previewEmpty.style.display = 'none';
                previewContainer.style.display = 'block';
                processButton.disabled = false;
            }

            document.getElementById('selectGallery').addEventListener('click', function () {
                stopCamera();
                fileInput.click();
            });

            fileInput.addEventListener('change', function () {
                if (this.files[0]) {
                    assignAndPreviewFile(this.files[0]);
                }
            });

            ['dragenter', 'dragover'].forEach(evt => {
                dropzone?.addEventListener(evt, function (e) {
                    e.preventDefault();
                    dropzone.classList.add('is-dragover');
                });
            });

            ['dragleave', 'drop'].forEach(evt => {
                dropzone?.addEventListener(evt, function (e) {
                    e.preventDefault();
                    dropzone.classList.remove('is-dragover');
                });
            });

            dropzone?.addEventListener('drop', function (e) {
                const droppedFile = e.dataTransfer?.files?.[0];
                if (droppedFile) {
                    stopCamera();
                    assignAndPreviewFile(droppedFile);
                }
            });

            document.getElementById('openCamera').addEventListener('click', async function () {
                setError('');

                const mobile = /Android|iPhone|iPad/i.test(navigator.userAgent);
                if (mobile) {
                    cameraInput.value = '';
                    cameraInput.click();
                    return;
                }

                if (!navigator.mediaDevices?.getUserMedia) {
                    setError('Kamera browser memerlukan HTTPS atau localhost.');
                    return;
                }

                try {
                    stopCamera();
                    cameraStream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: 'environment' },
                        audio: false,
                    });
                    video.srcObject = cameraStream;
                    cameraContainer.style.display = 'block';
                } catch (error) {
                    setError('Kamera tidak dapat diakses. Periksa izin kamera browser.');
                }
            });

            cameraInput.addEventListener('change', function () {
                if (this.files[0]) {
                    assignAndPreviewFile(this.files[0]);
                }
            });

            document.getElementById('capturePhoto').addEventListener('click', function () {
                if (!video.videoWidth || !video.videoHeight) return;

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                canvas.getContext('2d').drawImage(video, 0, 0);

                canvas.toBlob(function (blob) {
                    if (!blob) return;
                    const file = new File([blob], 'faktur-kamera.jpg', { type: 'image/jpeg' });
                    assignAndPreviewFile(file);
                    stopCamera();
                }, 'image/jpeg', 0.88);
            });

            document.getElementById('closeCamera').addEventListener('click', stopCamera);

            removeButton.addEventListener('click', function () {
                fileInput.value = '';
                cameraInput.value = '';
                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }
                imagePreview.removeAttribute('src');
                previewContainer.style.display = 'none';
                previewEmpty.style.display = 'flex';
                processButton.disabled = true;
                setError('');
            });

            document.getElementById('ocrForm').addEventListener('submit', function () {
                stopCamera();
                previewStage?.classList.add('is-scanning');
                scanStatusBar?.classList.add('is-visible');
                stepUpload?.classList.remove('is-active');
                stepUpload?.classList.add('is-done');
                stepConnector1?.classList.add('is-active');
                stepScan?.classList.add('is-active');
                if (removeButton) removeButton.disabled = true;
                processButton.disabled = true;
                processButton.textContent = 'Memindai OCR...';
            });

            window.addEventListener('pageshow', function () {
                previewStage?.classList.remove('is-scanning');
                scanStatusBar?.classList.remove('is-visible');
                stepUpload?.classList.remove('is-done');
                stepUpload?.classList.add('is-active');
                stepConnector1?.classList.remove('is-active');
                stepScan?.classList.remove('is-active');
                if (removeButton) removeButton.disabled = false;
                if (fileInput.files.length > 0) {
                    processButton.disabled = false;
                }
                processButton.textContent = 'Proses OCR';
            });

            window.addEventListener('pagehide', stopCamera);
        });
    </script>
@endsection
