<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>In Báo Cáo Chấm Công - Tháng {{ $selectedMonth }}/{{ $selectedYear }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000000;
            background-color: #ffffff;
            font-size: 13px;
            line-height: 1.4;
        }

        .print-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }

        .table-print {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .table-print th, .table-print td {
            border: 1px solid #000000;
            padding: 6px 8px;
            vertical-align: middle;
        }

        .table-print th {
            background-color: #f2f2f2 !important;
            font-weight: bold;
            text-align: center;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            .print-container {
                max-width: 100%;
                padding: 0;
            }
            @page {
                size: A4 landscape;
                margin: 1.5cm;
            }
        }
    </style>
</head>
<body>

    <!-- Print Action Bar -->
    <div class="no-print bg-light border-bottom p-3 mb-4 text-center">
        <div class="d-inline-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary px-4 fw-semibold">
                <i class="bi bi-printer me-1"></i> In Báo Cáo / Lưu PDF (Ctrl + P)
            </button>
            <button onclick="window.close()" class="btn btn-outline-secondary px-3">
                Đóng Cửa Sổ
            </button>
        </div>
    </div>

    <div class="print-container">
        <!-- Official Administrative Header -->
        <div class="row mb-4">
            <div class="col-6">
                <div class="text-uppercase fw-bold">TẬP ĐOÀN CÔNG NGHỆ HRPRO VIỆT NAM</div>
                <div class="fw-semibold">KHỐI QUẢN TRỊ NGUỒN NHÂN LỰC</div>
                <div class="small">Số: 108/BC-HRM/2026</div>
            </div>
            <div class="col-6 text-end">
                <div class="fw-bold text-uppercase">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
                <div class="fw-bold">Độc lập - Tự do - Hạnh phúc</div>
                <div class="small fst-italic mt-1">Hà Nội, ngày 30 tháng 10 năm 2026</div>
            </div>
        </div>

        <!-- Document Title -->
        <div class="text-center my-4">
            <h4 class="fw-bold text-uppercase mb-1">BẢNG TỔNG HỢP CÔNG & TỶ LỆ CHUYÊN CẦN THÁNG {{ $selectedMonth }} NĂM {{ $selectedYear }}</h4>
            <div class="fst-italic">Bộ phận: <strong>{{ $deptName }}</strong> • Số ngày công tiêu chuẩn: <strong>{{ $standardWorkDays }} ngày</strong></div>
        </div>

        <!-- Attendance Table -->
        <table class="table-print">
            <thead>
                <tr>
                    <th style="width: 35px;">STT</th>
                    <th style="width: 80px;">Mã NV</th>
                    <th>Họ và Tên Nhân Viên</th>
                    <th>Phòng Ban</th>
                    <th>Chức Vụ</th>
                    <th style="width: 70px;">Công Chuẩn</th>
                    <th style="width: 70px;">Công Thực</th>
                    <th style="width: 65px;">Đi Muộn</th>
                    <th style="width: 65px;">Phút Trễ</th>
                    <th style="width: 65px;">Về Sớm</th>
                    <th style="width: 65px;">Nghỉ Phép</th>
                    <th style="width: 65px;">Giờ OT</th>
                    <th style="width: 75px;">Chuyên Cần</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $idx => $r)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center fw-bold">{{ $r['employee']->employee_code }}</td>
                        <td>{{ $r['employee']->full_name }}</td>
                        <td>{{ $r['employee']->department->name ?? '' }}</td>
                        <td>{{ $r['employee']->position->title ?? '' }}</td>
                        <td class="text-center">{{ $r['standard_days'] }}</td>
                        <td class="text-center fw-bold">{{ $r['present_days'] }}</td>
                        <td class="text-center">{{ $r['late_count'] }}</td>
                        <td class="text-center">{{ $r['late_minutes'] }}</td>
                        <td class="text-center">{{ $r['early_count'] }}</td>
                        <td class="text-center">{{ $r['leave_days'] }}</td>
                        <td class="text-center">{{ $r['overtime_hours'] }}h</td>
                        <td class="text-center fw-bold">{{ $r['attendance_rate'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background-color: #f9f9f9; font-weight: bold;">
                    <td colspan="5" class="text-center text-uppercase">TỔNG CỘNG TOÀN ĐƠN VỊ ({{ count($rows) }} NHÂN SỰ)</td>
                    <td class="text-center">{{ $standardWorkDays }}</td>
                    <td class="text-center">{{ $totalCompanyPresent }}</td>
                    <td class="text-center">{{ $totalCompanyLate }}</td>
                    <td class="text-center">-</td>
                    <td class="text-center">-</td>
                    <td class="text-center">-</td>
                    <td class="text-center">{{ $totalCompanyOvertime }}h</td>
                    <td class="text-center">-</td>
                </tr>
            </tfoot>
        </table>

        <!-- Signatures Section -->
        <div class="row mt-5 pt-3 text-center">
            <div class="col-4">
                <div class="fw-bold text-uppercase">NGƯỜI LẬP BIỂU</div>
                <div class="fst-italic small">(Ký và ghi rõ họ tên)</div>
                <div style="height: 75px;"></div>
                <div class="fw-bold">Ngô Thị Kim Ngân</div>
                <div class="small text-muted">Chuyên viên C&B</div>
            </div>
            <div class="col-4">
                <div class="fw-bold text-uppercase">TRƯỞNG PHÒNG NHÂN SỰ</div>
                <div class="fst-italic small">(Ký và ghi rõ họ tên)</div>
                <div style="height: 75px;"></div>
                <div class="fw-bold">Trần Thị Mai Phương</div>
                <div class="small text-muted">Trưởng phòng Quản trị Nhân sự</div>
            </div>
            <div class="col-4">
                <div class="fw-bold text-uppercase">TỔNG GIÁM ĐỐC DUYỆT</div>
                <div class="fst-italic small">(Ký tên và đóng dấu)</div>
                <div style="height: 75px;"></div>
                <div class="fw-bold">Nguyễn Hoàng Nam</div>
                <div class="small text-muted">Tổng Giám Đốc Điều Hành</div>
            </div>
        </div>
    </div>

</body>
</html>

