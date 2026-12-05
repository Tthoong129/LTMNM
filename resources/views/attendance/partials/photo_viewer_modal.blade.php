<div class="modal fade" id="attendancePhotoViewModal" tabindex="-1" aria-labelledby="photoViewModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 overflow-hidden">
            <div class="modal-header bg-white py-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-image text-primary"></i>
                    <h6 class="modal-title fw-bold text-dark mb-0" id="photoViewModalTitle">Ảnh chấm công</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0 text-center bg-dark">
                <div style="min-height: 260px; max-height: 440px;" class="d-flex align-items-center justify-content-center bg-dark">
                    <img id="photoViewModalImg" src="" alt="Ảnh chấm công" class="img-fluid" style="max-height: 440px; object-fit: contain;">
                </div>
            </div>

            <div class="modal-footer bg-white border-top py-2 px-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2 small text-muted">
                    <i class="bi bi-clock text-primary"></i>
                    <span>Thời gian:</span>
                    <strong class="text-dark font-monospace" id="photoViewModalTime">--:--</strong>
                    <span class="text-muted">&bull;</span>
                    <strong class="text-dark" id="photoViewModalDate">--/--/----</strong>
                </div>
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>

function viewAttendancePhoto(imgSrc, empName, timeStr, dateStr) {
    document.getElementById('photoViewModalImg').src = imgSrc || '';
    document.getElementById('photoViewModalTime').textContent = timeStr || '--:--';
    document.getElementById('photoViewModalDate').textContent = dateStr || '--/--/----';

    const bsModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('attendancePhotoViewModal'));
    bsModal.show();
}
</script>
