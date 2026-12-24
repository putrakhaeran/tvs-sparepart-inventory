@extends('layouts.app')

@section('title', 'Upload Faktur OCR - TVS Sparepart System')
@section('page-title', 'Upload Faktur OCR')

@push('styles')
<style>
    .ocr-stack {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .page-heading {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .page-subheading {
        font-size: 0.82rem;
        color: var(--text-secondary);
        margin-top: 0.2rem;
    }

    .surface-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 12px;
        padding: 1.2rem 1.25rem;
    }

    .ocr-form {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .action-row {
        display: flex;
        gap: 0.65rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .btn-ui {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.58rem 1rem;
        border-radius: 8px;
        border: 1px solid var(--border-subtle);
        font-size: 0.83rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-ui:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    .btn-primary {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }

    .btn-primary:hover:not(:disabled) {
        background: #b91c1c;
    }

    .btn-secondary {
        background: var(--bg-surface);
        color: var(--text-primary);
    }

    .media-panel {
        padding: 0.95rem;
        border: 1px solid var(--border-subtle);
        border-radius: 10px;
        background: var(--bg-surface);
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
    }

    .camera-video {
        width: 100%;
        max-width: 520px;
        border-radius: 10px;
        background: #090d16;
    }

    .preview-image {
        max-width: 100%;
        max-height: 400px;
        border-radius: 10px;
        object-fit: contain;
        background: #090d16;
    }

    .panel-title {
        margin: 0;
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .helper-text {
        margin: 0;
        font-size: 0.8rem;
        color: var(--text-secondary);
    }

    .error-text {
        margin: 0;
        font-size: 0.82rem;
        color: #fca5a5;
    }
</style>
@endpush

@section('content')
    <div class="ocr-stack">
        <div>
            <h1 class="page-heading">Upload Faktur OCR</h1>
            <p class="page-subheading">
                Ambil foto atau unggah gambar faktur untuk
                membaca dan mencocokkan data sparepart.
            </p>
        </div>

        <section class="surface-card">
            <form id="ocrForm"
                  action="{{ route('incoming.ocr.extract') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="ocr-form">
                @csrf

                <div class="action-row">
                    <button type="button" id="openCamera" class="btn-ui btn-secondary">
                        Ambil Foto
                    </button>

                    <button type="button" id="selectGallery" class="btn-ui btn-secondary">
                        Pilih dari Galeri
                    </button>
                </div>

                {{-- Input utama untuk dikirim ke OCR --}}
                <input type="file"
                       id="file"
                       name="file"
                       accept="image/jpeg,image/png,image/webp"
                       required
                       hidden>

                {{-- Kamera perangkat mobile --}}
                <input type="file"
                       id="cameraInput"
                       accept="image/*"
                       capture="environment"
                       hidden>

                {{-- Kamera browser --}}
                <div id="cameraContainer" class="media-panel" style="display: none;">
                    <video id="cameraVideo"
                           autoplay
                           playsinline
                           class="camera-video">
                    </video>

                    <div class="action-row">
                        <button type="button" id="capturePhoto" class="btn-ui btn-primary">
                            Ambil Gambar
                        </button>

                        <button type="button" id="closeCamera" class="btn-ui btn-secondary">
                            Tutup Kamera
                        </button>
                    </div>
                </div>

                <canvas id="cameraCanvas" hidden></canvas>

                {{-- Preview foto --}}
                <div id="previewContainer" class="media-panel" style="display: none;">
                    <h3 class="panel-title">Preview Faktur</h3>

                    <img id="imagePreview"
                         alt="Preview foto faktur"
                         class="preview-image">

                    <p id="fileName" class="helper-text"></p>

                    <div class="action-row">
                        <button type="button" id="removePhoto" class="btn-ui btn-secondary">
                            Hapus Foto
                        </button>
                    </div>
                </div>

                <p id="fileError" class="error-text"></p>

                @error('file')
                    <p class="error-text">{{ $message }}</p>
                @enderror

                <p class="helper-text">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.
                </p>

                <div class="action-row">
                    <button type="submit" id="processOcr" class="btn-ui btn-primary" disabled>
                        Proses OCR
                    </button>

                    <a href="{{ route('incoming.index') }}" class="btn-ui btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('file');
            const cameraInput = document.getElementById('cameraInput');
            const cameraContainer = document.getElementById('cameraContainer');
            const video = document.getElementById('cameraVideo');
            const canvas = document.getElementById('cameraCanvas');

            const previewContainer = document.getElementById('previewContainer');
            const imagePreview = document.getElementById('imagePreview');
            const fileName = document.getElementById('fileName');
            const fileError = document.getElementById('fileError');
            const processButton = document.getElementById('processOcr');

            let cameraStream = null;
            let previewUrl = null;

            function stopCamera() {
                if (cameraStream) {
                    cameraStream.getTracks().forEach(track => track.stop());
                    cameraStream = null;
                }

                video.srcObject = null;
                cameraContainer.style.display = 'none';
            }

            function showPreview(file) {
                fileError.textContent = '';

                if (!file) return;

                if (file.size > 10 * 1024 * 1024) {
                    fileInput.value = '';
                    previewContainer.style.display = 'none';
                    processButton.disabled = true;
                    fileError.textContent = 'Ukuran gambar maksimal 10 MB.';
                    return;
                }

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                }

                previewUrl = URL.createObjectURL(file);
                imagePreview.src = previewUrl;
                fileName.textContent = file.name;

                previewContainer.style.display = 'flex';
                processButton.disabled = false;
            }

            function setCameraFile(file) {
                const transfer = new DataTransfer();
                transfer.items.add(file);
                fileInput.files = transfer.files;

                showPreview(file);
            }

            document.getElementById('selectGallery')
                .addEventListener('click', function () {
                    stopCamera();
                    fileInput.click();
                });

            fileInput.addEventListener('change', function () {
                showPreview(this.files[0]);
            });

            document.getElementById('openCamera')
                .addEventListener('click', async function () {
                    fileError.textContent = '';

                    const mobile = /Android|iPhone|iPad/i.test(
                        navigator.userAgent
                    );

                    if (mobile) {
                        cameraInput.value = '';
                        cameraInput.click();
                        return;
                    }

                    if (!navigator.mediaDevices?.getUserMedia) {
                        fileError.textContent =
                            'Kamera browser memerlukan HTTPS atau localhost.';
                        return;
                    }

                    try {
                        stopCamera();

                        cameraStream = await navigator.mediaDevices.getUserMedia({
                            video: { facingMode: 'environment' },
                            audio: false
                        });

                        video.srcObject = cameraStream;
                        cameraContainer.style.display = 'flex';
                    } catch (error) {
                        fileError.textContent =
                            'Kamera tidak dapat diakses. Periksa izin kamera browser.';
                    }
                });

            cameraInput.addEventListener('change', function () {
                if (this.files[0]) {
                    setCameraFile(this.files[0]);
                }
            });

            document.getElementById('capturePhoto')
                .addEventListener('click', function () {
                    if (!video.videoWidth || !video.videoHeight) return;

                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;

                    canvas.getContext('2d').drawImage(video, 0, 0);

                    canvas.toBlob(function (blob) {
                        if (!blob) return;

                        const file = new File(
                            [blob],
                            'faktur-kamera.jpg',
                            { type: 'image/jpeg' }
                        );

                        setCameraFile(file);
                        stopCamera();
                    }, 'image/jpeg', 0.9);
                });

            document.getElementById('closeCamera')
                .addEventListener('click', stopCamera);

            document.getElementById('removePhoto')
                .addEventListener('click', function () {
                    fileInput.value = '';
                    cameraInput.value = '';

                    if (previewUrl) {
                        URL.revokeObjectURL(previewUrl);
                        previewUrl = null;
                    }

                    imagePreview.removeAttribute('src');
                    previewContainer.style.display = 'none';
                    processButton.disabled = true;
                    fileError.textContent = '';
                });

            document.getElementById('ocrForm')
                .addEventListener('submit', function () {
                    stopCamera();
                    processButton.disabled = true;
                    processButton.textContent = 'Memproses OCR...';
                });

            window.addEventListener('pagehide', stopCamera);
        });
    </script>
@endsection