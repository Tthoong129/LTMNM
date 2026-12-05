<div class="modal fade" id="cameraAttendanceModal" tabindex="-1" aria-labelledby="cameraAttendanceModalLabel"
    aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 560px;">
        <div class="modal-content shadow-lg border-0 overflow-hidden" style="border-radius: 18px;">

            <div class="modal-header bg-white py-3 px-4 border-bottom">
                <div>
                    <h5 class="modal-title fw-bold text-dark mb-0" id="cameraAttendanceModalLabel">Xác Nhận Điểm Danh
                        Vào Ca</h5>
                    <small class="text-secondary" id="cameraModalSubtitle" style="font-size: 0.8rem;">Ghi nhận thời gian
                        và minh chứng ca làm việc</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    id="btnCloseCameraModal"></button>
            </div>

            <div class="bg-light bg-opacity-50 px-4 pt-2 border-bottom">
                <ul class="nav nav-tabs border-bottom-0 gap-2" id="attendanceMethodTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button
                            class="nav-link active fw-semibold py-2 px-3 small border-0 bg-transparent text-secondary"
                            id="tab-webcam-btn" data-bs-toggle="tab" data-bs-target="#tab-webcam-pane" type="button"
                            role="tab" onclick="switchAttendanceTab('webcam')">
                            Camera
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold py-2 px-3 small border-0 bg-transparent text-secondary"
                            id="tab-upload-btn" data-bs-toggle="tab" data-bs-target="#tab-upload-pane" type="button"
                            role="tab" onclick="switchAttendanceTab('upload')">
                            Tải ảnh
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold py-2 px-3 small border-0 bg-transparent text-secondary"
                            id="tab-quick-btn" data-bs-toggle="tab" data-bs-target="#tab-quick-pane" type="button"
                            role="tab" onclick="switchAttendanceTab('quick')">
                            Điểm danh nhanh
                        </button>
                    </li>
                </ul>
            </div>

            <div class="modal-body p-4 bg-white">
                <div class="tab-content" id="attendanceMethodContent">

                    <div class="tab-pane fade show active" id="tab-webcam-pane" role="tabpanel">
                        <div class="position-relative rounded-3 overflow-hidden border mx-auto"
                            style="width: 100%; height: 320px; background-color: #0f172a;">
                            <video id="cameraVideo" autoplay playsinline muted class="w-100 h-100"
                                style="object-fit: cover; transform: scaleX(-1);"></video>
                            <canvas id="cameraCanvas" class="d-none"></canvas>
                            <img id="cameraSnapshotPreview" class="w-100 h-100 position-absolute top-0 start-0 d-none"
                                style="object-fit: cover;" alt="Ảnh xem trước">

                            <div id="cameraFlashOverlay"
                                class="position-absolute top-0 start-0 w-100 h-100 bg-white opacity-0"
                                style="pointer-events: none; transition: opacity 0.15s ease-out; z-index: 20;"></div>

                            <div class="position-absolute top-0 start-0 p-3 text-white pointer-events-none"
                                style="z-index: 10;">
                                <span class="badge bg-dark bg-opacity-60 font-monospace px-2 py-1" id="cameraClockHud"
                                    style="font-size: 0.75rem;">--:--:--</span>
                            </div>

                            <div id="cameraErrorBox"
                                class="position-absolute top-0 start-0 w-100 h-100 d-none flex-column align-items-center justify-content-center p-4 bg-light text-center"
                                style="z-index: 15;">
                                <div class="bg-warning bg-opacity-10 text-warning-emphasis p-3 rounded-circle mb-3">
                                    <i class="bi bi-camera-video-off fs-3"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Không thể mở camera thiết bị</h6>
                                <p class="text-secondary small mb-3" style="max-width: 340px;">
                                    Thiết bị chưa cấp quyền hoặc không có webcam. Bạn có thể tải ảnh hoặc chọn điểm danh
                                    nhanh.
                                </p>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-primary btn-sm px-3"
                                        onclick="switchToUploadTab()">
                                        <i class="bi bi-upload me-1"></i>Tải ảnh lên
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm px-3"
                                        onclick="submitAttendanceActionDirectly(null)">
                                        <i class="bi bi-check2 me-1"></i>Điểm danh nhanh
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-center gap-2 mt-3"
                            id="cameraActionButtonsBar">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" id="btnSwitchCamera"
                                onclick="switchCameraFacing()" title="Đổi camera">
                                <i class="bi bi-arrow-repeat me-1"></i>Đổi Camera
                            </button>

                            <button type="button" class="btn btn-primary px-4 fw-semibold shadow-sm"
                                id="btnCapturePhoto" onclick="captureSnapshot()">
                                <i class="bi bi-camera me-2"></i>Chụp ảnh
                            </button>

                            <button type="button" class="btn btn-outline-secondary px-3 fw-medium d-none"
                                id="btnRetakePhoto" onclick="retakePhoto()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Chụp lại
                            </button>

                            <button type="button" class="btn btn-success px-4 fw-semibold shadow-sm d-none"
                                id="btnConfirmCapturedPhoto" onclick="submitCapturedAttendance()">
                                <span class="spinner-border spinner-border-sm me-2 d-none" id="submitLoadingSpinner"
                                    role="status"></span>
                                <i class="bi bi-check2 me-1" id="submitIcon"></i>Xác nhận Điểm danh
                            </button>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-upload-pane" role="tabpanel">
                        <div class="p-4 rounded-3 border border-2 border-dashed text-center mx-auto"
                            style="background-color: #f8fafc;" id="uploadDropzone">
                            <div id="uploadPlaceholder">
                                <div
                                    class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle d-inline-flex mb-3">
                                    <i class="bi bi-cloud-arrow-up fs-2"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Chọn ảnh minh chứng</h6>
                                <p class="text-secondary small mb-3">Định dạng JPG, PNG (tối đa 5MB)</p>
                                <label for="attendanceFileUploadInput"
                                    class="btn btn-primary btn-sm px-4 fw-medium shadow-sm mb-0"
                                    style="cursor: pointer;">
                                    <i class="bi bi-folder2-open me-2"></i>Chọn ảnh từ máy
                                </label>
                                <input type="file" id="attendanceFileUploadInput" accept="image/*" class="d-none"
                                    onchange="handleFileSelected(this)">
                            </div>

                            <div id="uploadPreviewBox" class="d-none text-center">
                                <img id="uploadedImagePreview" src="" alt="Ảnh minh chứng"
                                    class="rounded-3 border shadow-sm mb-3"
                                    style="max-height: 220px; max-width: 100%; object-fit: contain;">
                                <div class="d-flex justify-content-center gap-2">
                                    <label for="attendanceFileUploadInput"
                                        class="btn btn-outline-secondary btn-sm px-3 mb-0" style="cursor: pointer;">
                                        <i class="bi bi-arrow-repeat me-1"></i>Chọn ảnh khác
                                    </label>
                                    <button type="button" class="btn btn-success btn-sm px-4 fw-semibold shadow-sm"
                                        id="btnSubmitUploadedPhoto" onclick="submitUploadedAttendance()">
                                        <span class="spinner-border spinner-border-sm me-2 d-none"
                                            id="uploadLoadingSpinner" role="status"></span>
                                        <i class="bi bi-check2 me-1"></i>Xác nhận Điểm danh
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-quick-pane" role="tabpanel">
                        <div class="p-4 rounded-3 border text-center mx-auto" style="background-color: #f8fafc;">
                            <div
                                class="bg-warning bg-opacity-10 text-warning-emphasis p-3 rounded-circle d-inline-flex mb-3">
                                <i class="bi bi-lightning-charge-fill fs-2"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Điểm danh nhanh 1 chạm</h6>
                            <p class="text-secondary small mb-3">
                                Hệ thống tự động ghi nhận thời gian thực và vị trí văn phòng.
                            </p>
                            <button type="button" class="btn btn-warning px-4 py-2 fw-semibold text-dark shadow-sm"
                                id="btnSubmitQuickTab" onclick="submitAttendanceActionDirectly(null)">
                                <i class="bi bi-check2-circle me-2"></i>
                                <span>Xác nhận Điểm danh ngay</span>
                            </button>
                        </div>
                    </div>

                </div>

                <input type="hidden" id="attendanceActionMode" value="checkin">
                <input type="hidden" id="capturedBase64Photo" value="">
            </div>

            <div class="modal-footer bg-light py-2 px-4 justify-content-between border-top">
                <div class="small text-muted d-flex align-items-center gap-2" style="font-size: 0.75rem;">
                    <i class="bi bi-geo-alt text-danger"></i>
                    <span>Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM</span>
                </div>
                <div class="small text-secondary" style="font-size: 0.75rem;">
                    Ca làm việc: <strong class="text-dark">{{ $shiftConfig['start'] ?? '08:00' }} -
                        {{ $shiftConfig['end'] ?? '17:30' }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    #attendanceMethodTabs .nav-link.active {
        color: #2563eb !important;
        background-color: #ffffff !important;
        border-radius: 8px 8px 0 0 !important;
        box-shadow: 0 -2px 6px rgba(0, 0, 0, 0.03);
    }
</style>

<script>
    let cameraMediaStream = null;
    let currentFacingMode = 'user';
    let activeAttendanceMode = 'checkin';
    let cameraClockInterval = null;
    let uploadedFileBase64 = null;

    function openAttendanceModal(mode = 'checkin') {
        activeAttendanceMode = mode;
        const modeEl = document.getElementById('attendanceActionMode');
        if (modeEl) modeEl.value = mode;

        const modalTitle = document.getElementById('cameraAttendanceModalLabel');
        const modalSub = document.getElementById('cameraModalSubtitle');
        const confirmBtn = document.getElementById('btnConfirmCapturedPhoto');
        const quickBtn = document.getElementById('btnSubmitQuickTab');

        if (mode === 'checkout') {
            if (modalTitle) modalTitle.textContent = 'Xác Nhận Tan Ca';
            if (modalSub) modalSub.textContent = 'Ghi nhận thời gian kết thúc ngày làm việc';
            if (confirmBtn) {
                confirmBtn.className = 'btn btn-warning px-4 fw-semibold text-dark shadow-sm d-none';
                confirmBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2 d-none" id="submitLoadingSpinner" role="status"></span><i class="bi bi-box-arrow-right me-1"></i>Xác nhận Tan ca';
            }
            if (quickBtn) {
                quickBtn.innerHTML = '<i class="bi bi-box-arrow-right me-2"></i><span>Xác nhận Tan ca ngay</span>';
            }
        } else {
            if (modalTitle) modalTitle.textContent = 'Xác Nhận Vào Ca';
            if (modalSub) modalSub.textContent = 'Ghi nhận thời gian bắt đầu ngày làm việc';
            if (confirmBtn) {
                confirmBtn.className = 'btn btn-success px-4 fw-semibold shadow-sm d-none';
                confirmBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2 d-none" id="submitLoadingSpinner" role="status"></span><i class="bi bi-check2 me-1"></i>Xác nhận Vào ca';
            }
            if (quickBtn) {
                quickBtn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i><span>Xác nhận Vào ca ngay</span>';
            }
        }

        retakePhoto();

        const modalEl = document.getElementById('cameraAttendanceModal');
        if (modalEl && typeof bootstrap !== 'undefined') {
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        }
    }

    function openCameraAttendanceModal(mode = 'checkin') {
        openAttendanceModal(mode);
    }

    function switchAttendanceTab(tab) {
        if (tab === 'webcam') {
            startCameraStream();
        } else {
            stopCameraStream();
        }
    }

    function switchToUploadTab() {
        const uploadBtn = document.getElementById('tab-upload-btn');
        if (uploadBtn) {
            const tab = new bootstrap.Tab(uploadBtn);
            tab.show();
            switchAttendanceTab('upload');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('cameraAttendanceModal');
        if (modalEl) {
            modalEl.addEventListener('shown.bs.modal', function () {
                startCameraStream();
                startModalClock();
            });

            modalEl.addEventListener('hidden.bs.modal', function () {
                stopCameraStream();
                stopModalClock();
                retakePhoto();
            });
        }
    });

    async function startCameraStream() {
        const video = document.getElementById('cameraVideo');
        const errorBox = document.getElementById('cameraErrorBox');
        if (!video || !errorBox) return;

        errorBox.classList.add('d-none');
        errorBox.classList.remove('d-flex');

        if (cameraMediaStream) {
            stopCameraStream();
        }

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            errorBox.classList.remove('d-none');
            errorBox.classList.add('d-flex');
            return;
        }

        const constraints = {
            video: {
                facingMode: currentFacingMode,
                width: { ideal: 1280 },
                height: { ideal: 720 }
            },
            audio: false
        };

        try {
            cameraMediaStream = await navigator.mediaDevices.getUserMedia(constraints);
            video.srcObject = cameraMediaStream;
            await video.play();
        } catch (err) {
            errorBox.classList.remove('d-none');
            errorBox.classList.add('d-flex');
        }
    }

    function stopCameraStream() {
        if (cameraMediaStream) {
            cameraMediaStream.getTracks().forEach(track => track.stop());
            cameraMediaStream = null;
        }
    }

    function switchCameraFacing() {
        currentFacingMode = (currentFacingMode === 'user') ? 'environment' : 'user';
        const video = document.getElementById('cameraVideo');
        if (video) {
            video.style.transform = (currentFacingMode === 'user') ? 'scaleX(-1)' : 'none';
        }
        startCameraStream();
    }

    function captureSnapshot() {
        const video = document.getElementById('cameraVideo');
        const canvas = document.getElementById('cameraCanvas');
        const preview = document.getElementById('cameraSnapshotPreview');
        const flash = document.getElementById('cameraFlashOverlay');
        const btnCapture = document.getElementById('btnCapturePhoto');
        const btnRetake = document.getElementById('btnRetakePhoto');
        const btnConfirm = document.getElementById('btnConfirmCapturedPhoto');
        const btnSwitch = document.getElementById('btnSwitchCamera');

        if (flash) {
            flash.style.opacity = '0.6';
            setTimeout(() => { flash.style.opacity = '0'; }, 100);
        }

        let w = video.videoWidth || 640;
        let h = video.videoHeight || 480;
        canvas.width = w;
        canvas.height = h;

        const ctx = canvas.getContext('2d');
        if (currentFacingMode === 'user') {
            ctx.translate(w, 0);
            ctx.scale(-1, 1);
        }
        ctx.drawImage(video, 0, 0, w, h);

        const base64Data = canvas.toDataURL('image/jpeg', 0.88);
        document.getElementById('capturedBase64Photo').value = base64Data;

        preview.src = base64Data;
        preview.classList.remove('d-none');
        video.classList.add('d-none');

        btnCapture.classList.add('d-none');
        btnSwitch.classList.add('d-none');
        btnRetake.classList.remove('d-none');
        btnConfirm.classList.remove('d-none');

        stopCameraStream();
    }

    function retakePhoto() {
        const video = document.getElementById('cameraVideo');
        const preview = document.getElementById('cameraSnapshotPreview');
        const btnCapture = document.getElementById('btnCapturePhoto');
        const btnRetake = document.getElementById('btnRetakePhoto');
        const btnConfirm = document.getElementById('btnConfirmCapturedPhoto');
        const btnSwitch = document.getElementById('btnSwitchCamera');

        if (preview) preview.classList.add('d-none');
        if (video) video.classList.remove('d-none');

        if (btnCapture) btnCapture.classList.remove('d-none');
        if (btnSwitch) btnSwitch.classList.remove('d-none');
        if (btnRetake) btnRetake.classList.add('d-none');
        if (btnConfirm) btnConfirm.classList.add('d-none');

        const capEl = document.getElementById('capturedBase64Photo');
        if (capEl) capEl.value = '';
        startCameraStream();
    }

    function handleFileSelected(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        const reader = new FileReader();

        reader.onload = function (e) {
            uploadedFileBase64 = e.target.result;
            document.getElementById('uploadedImagePreview').src = uploadedFileBase64;
            document.getElementById('uploadPlaceholder').classList.add('d-none');
            document.getElementById('uploadPreviewBox').classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }

    function submitCapturedAttendance() {
        const photo = document.getElementById('capturedBase64Photo').value;
        submitAttendanceActionDirectly(photo, 'btnConfirmCapturedPhoto');
    }

    function submitUploadedAttendance() {
        submitAttendanceActionDirectly(uploadedFileBase64, 'btnSubmitUploadedPhoto');
    }

    async function submitAttendanceActionDirectly(photoData = null, btnId = null) {
        const mode = activeAttendanceMode;
        const btn = btnId ? document.getElementById(btnId) : null;
        const originalText = btn ? btn.innerHTML : '';

        if (btn) {
            btn.disabled = true;
            const spinner = btn.querySelector('.spinner-border');
            if (spinner) spinner.classList.remove('d-none');
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const endpoint = (mode === 'checkout')
            ? "{{ route('attendance.checkout') }}"
            : "{{ route('attendance.checkin') }}";

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    photo: photoData,
                    location: 'Trụ sở chính: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM',
                    device: navigator.userAgent.includes('Mobile') ? 'Mobile Browser' : 'Máy tính văn phòng'
                })
            });

            const result = await response.json();

            if (response.ok && result.success) {
                const modalEl = document.getElementById('cameraAttendanceModal');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: mode === 'checkout' ? 'Check-out Thành Công!' : 'Check-in Thành Công!',
                        text: result.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => window.location.reload());
                } else {
                    alert(result.message);
                    window.location.reload();
                }
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Thông báo',
                        text: result.message || 'Có lỗi xảy ra trong quá trình điểm danh.'
                    });
                } else {
                    alert(result.message || 'Có lỗi xảy ra.');
                }
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            }
        } catch (err) {
            console.error("Lỗi gửi điểm danh:", err);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi kết nối',
                    text: 'Không thể kết nối đến máy chủ. Vui lòng thử lại.'
                });
            } else {
                alert('Lỗi kết nối máy chủ.');
            }
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }
    }

    function startModalClock() {
        function tick() {
            const el = document.getElementById('cameraClockHud');
            if (!el) return;
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            el.textContent = `${h}:${m}:${s}`;
        }
        cameraClockInterval = setInterval(tick, 1000);
        tick();
    }

    function stopModalClock() {
        if (cameraClockInterval) {
            clearInterval(cameraClockInterval);
            cameraClockInterval = null;
        }
    }
</script>
