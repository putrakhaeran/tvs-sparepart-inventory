@extends('layouts.app')

@section('title', 'Upload Faktur OCR - TVS Sparepart System')
@section('page-title', 'Upload Faktur OCR')

@section('content')
    <div style="display: flex; flex-direction: column; gap: 1rem;">
        <div>
            <h1>Upload Faktur OCR</h1>
            <p>
                Ambil foto atau unggah gambar faktur untuk
                membaca dan mencocokkan data sparepart.
            </p>
        </div>

        <section style="padding: 1.25rem; border: 1px solid var(--border-subtle); border-radius: 12px; background: var(--bg-card);">

            <form id="ocrForm"
                  action="{{ route('incoming.ocr.extract') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <button type="button" id="openCamera">
                        Ambil Foto
                    </button>

                    <button type="button" id="selectGallery">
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
                <div id="cameraContainer"
                     style="display: none; margin-top: 1rem;">

                    <video id="cameraVideo"
                           autoplay
                           playsinline
                           style="width: 100%; max-width: 500px; border-radius: 10px;">
                    </video>

                    <div style="display: flex; gap: 10px; margin-top: 10px;">
                        <button type="button" id="capturePhoto">
                            Ambil Gambar
                        </button>

                        <button type="button" id="closeCamera">
                            Tutup Kamera
                        </button>
                    </div>
                </div>

                <canvas id="cameraCanvas" hidden></canvas>

                {{-- Preview foto --}}
                <div id="previewContainer"
                     style="display: none; margin-top: 1rem;">

                    <h3>Preview Faktur</h3>

                    <img id="imagePreview"
                         alt="Preview foto faktur"
                         style="max-width: 100%; max-height: 400px; border-radius: 10px;">

                    <p id="fileName"></p>

                    <button type="button" id="removePhoto">
                        Hapus Foto
                    </button>
                </div>

                <p id="fileError" style="color: #ef4444;"></p>

                @error('file')
                    <p style="color: #ef4444;">{{ $message }}</p>
                @enderror

                <p>
                    Format JPG, JPEG, PNG, atau WEBP.
                    Maksimal 10 MB.
                </p>

                <div style="display: flex; gap: 10px; margin-top: 1rem;">
                    <button type="submit" id="processOcr" disabled>
                        Proses OCR
                    </button>

                    <a href="{{ route('incoming.index') }}">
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

                previewContainer.style.display = 'block';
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
                        cameraContainer.style.display = 'block';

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