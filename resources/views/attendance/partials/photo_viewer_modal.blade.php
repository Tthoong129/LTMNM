<!-- ============================================================== -->
<!-- MODAL XEM CHI TIẾT ẢNH CHẤM CÔNG (Photo Detail Viewer)         -->
<!-- ============================================================== -->

<div class="modal fade" id="attendancePhotoViewModal" tabindex="-1" aria-labelledby="photoViewModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 overflow-hidden">
            <div class="modal-header bg-dark text-white py-2 border-0">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-bounding-box text-primary fs-5"></i>
                    <h6 class="modal-title fw-bold mb-0" id="photoViewModalTitle">Chi tiết ảnh điểm danh</h6>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-black position-relative">
                <div style="min-height: 280px; max-height: 420px;" class="d-flex align-items-center justify-content-center bg-black">
                    <img id="photoViewModalImg" src="" alt="Ảnh điểm danh" class="img-fluid" style="max-height: 400px; object-fit: contain;">
                </div>
                <div class="position-absolute bottom-0 start-0 w-100 p-2 text-start text-white" style="background: linear-gradient(transparent, rgba(0,0,0,0.85));">
                    <div class="d-flex justify-content-between align-items-end">
                        <div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 mb-1" id="photoViewModalBadge">
                                <i class="bi bi-shield-check me-1"></i>Xác thực khuôn mặt
                            </span>
                            <div class="fw-semibold text-white small" id="photoViewModalEmpName">--</div>
                        </div>
                        <div class="text-end small text-white-50" style="font-size: 0.75rem;">
                            <div id="photoViewModalTime">--:--:--</div>
                            <div id="photoViewModalDate">--/--/----</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0 py-2">
                <div class="w-100 small text-muted">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="bi bi-geo-alt me-1 text-danger"></i>Vị trí:</span>
                        <span class="fw-semibold text-dark" id="photoViewModalLocation">--</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="bi bi-laptop me-1 text-primary"></i>Thiết bị:</span>
                        <span class="text-truncate text-dark" style="max-width: 250px;" id="photoViewModalDevice">--</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span><i class="bi bi-broadcast me-1 text-secondary"></i>IP Address:</span>
                        <span class="text-dark font-monospace" id="photoViewModalIp">--</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Hàm mở Modal xem ảnh chi tiết
function viewAttendancePhoto(imgSrc, empName, timeStr, dateStr, locationStr, deviceStr, ipStr, statusBadgeHtml) {
    document.getElementById('photoViewModalImg').src = imgSrc;
    document.getElementById('photoViewModalEmpName').textContent = empName;
    document.getElementById('photoViewModalTime').textContent = timeStr;
    document.getElementById('photoViewModalDate').textContent = dateStr;
    document.getElementById('photoViewModalLocation').textContent = locationStr || 'Trụ sở chính (140 Lê Trọng Tấn, Tân Phú, TP.HCM)';
    document.getElementById('photoViewModalDevice').textContent = deviceStr || 'Web Camera Browser';
    document.getElementById('photoViewModalIp').textContent = ipStr || '127.0.0.1';

    const bsModal = new bootstrap.Modal(document.getElementById('attendancePhotoViewModal'));
    bsModal.show();
}
</script>
