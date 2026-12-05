<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Báo Cáo Chấm Công - Tháng {{ $selectedMonth }}/{{ $selectedYear }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body {
            font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #1e293b;
            background-color: #f1f5f9;
            font-size: 12.5px;
            line-height: 1.45;
            padding: 24px 16px;
        }
        .print-container {
            max-width: 1080px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            padding: 30px 34px;
            box-shadow: 0 20px 45px -15px rgba(15, 23, 42, 0.12);
        }
        .doc-accent {
            height: 5px;
            background: linear-gradient(90deg, #4f46e5, #0ea5e9);
            border-radius: 999px;
            margin-bottom: 20px;
        }
        .table-print {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
        }
        .table-print th, .table-print td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            vertical-align: middle;
        }
        .table-print thead th {
            background-color: #4f46e5 !important;
            color: #ffffff !important;
            font-weight: 600;
            font-size: 11.5px;
            text-align: center;
        }
        .table-print tbody tr:nth-child(even) td {
            background-color: #f8fafc !important;
        }
        .table-print tfoot td {
            background-color: #eef2ff !important;
            color: #1e1b4b;
            font-weight: 700;
            border-top: 2px solid #4f46e5;
        }
        @media print {
            body { background: #ffffff; padding: 0; }
            .no-print { display: none !important; }
            .print-container { max-width: 100%; padding: 0; box-shadow: none; border-radius: 0; }
            @page { size: A4 landscape; margin: 1.2cm; }
        }
    </style>
</head>
<body>
    <div class="no-print mb-3 text-center d-flex justify-content-center gap-2">
        <button onclick="window.print()" class="btn btn-primary px-4 fw-semibold rounded-pill">
            In Báo Cáo / Lưu PDF (Ctrl + P)
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary bg-white px-3 rounded-pill">
            Đóng Cửa Sổ
        </button>
    </div>

    <div class="print-container">
        <div class="doc-accent"></div>

        <div class="row mb-3">
            <div class="col-6">
                <div class="text-uppercase fw-bold text-primary" style="font-size: 13.5px;">CÔNG TY CỔ PHẦN CÔNG NGHỆ HRPRO</div>
                <div class="fw-semibold text-dark small">KHỐI QUẢN TRỊ NGUỒN NHÂN LỰC</div>
                <div class="small text-muted">Số: {{ sprintf('%03d', $selectedMonth) }}/BC-HRM/{{ $selectedYear }}</div>
            </div>
            <div class="col-6 text-end">
                <div class="fw-bold text-uppercase" style="font-size: 13px;">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
                <div class="fw-semibold">Độc lập - Tự do - Hạnh phúc</div>
                <div class="small fst-italic text-muted mt-1">TP.HCM, ngày {{ date('d') }} tháng {{ date('m') }} năm {{ date('Y') }}</div>
            </div>
        </div>

        <div class="text-center my-4">
            <h4 class="fw-bold text-uppercase mb-1" style="color: #0f172a;">BẢNG TỔNG HỢP CÔNG &amp; TỶ LỆ CHUYÊN CẦN THÁNG {{ $selectedMonth }}/{{ $selectedYear }}</h4>
            <div class="text-muted">Bộ phận: <strong class="text-dark">{{ $deptName }}</strong> • Số ngày công chuẩn: <strong class="text-primary">{{ $standardWorkDays }} ngày</strong></div>
        </div>

        <table class="table-print">
            <thead>
                <tr>
                    <th style="width: 36px;">STT</th>
                    <th style="width: 82px;">Mã NV</th>
                    <th>Họ và Tên Nhân Viên</th>
                    <th>Phòng Ban</th>
                    <th>Chức Vụ</th>
                    <th style="width: 68px;">Công Chuẩn</th>
                    <th style="width: 68px;">Công Thực</th>
                    <th style="width: 62px;">Đi Muộn</th>
                    <th style="width: 62px;">Phút Trễ</th>
                    <th style="width: 62px;">Về Sớm</th>
                    <th style="width: 62px;">Nghỉ Phép</th>
                    <th style="width: 62px;">Giờ OT</th>
                    <th style="width: 78px;">Chuyên Cần</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $idx => $r)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center fw-bold text-primary">{{ $r['employee']->employee_code }}</td>
                        <td class="fw-semibold">{{ $r['employee']->full_name }}</td>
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
                <tr>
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

        <div class="row mt-5 pt-2 text-center">
            <div class="col-4">
                <div class="fw-bold text-uppercase small">Người lập biểu</div>
                <div class="fst-italic small text-muted">(Ký và ghi rõ họ tên)</div>
                <div style="height: 68px;"></div>
                <div class="fw-bold">Ngô Thị Kim Ngân</div>
                <div class="small text-muted">Chuyên viên C&amp;B</div>
            </div>
            <div class="col-4">
                <div class="fw-bold text-uppercase small">Trưởng phòng Nhân sự</div>
                <div class="fst-italic small text-muted">(Ký và ghi rõ họ tên)</div>
                <div style="height: 68px;"></div>
                <div class="fw-bold">Trần Thị Mai Phương</div>
                <div class="small text-muted">Trưởng phòng Quản trị Nhân sự</div>
            </div>
            <div class="col-4">
                <div class="fw-bold text-uppercase small">Tổng Giám đốc duyệt</div>
                <div class="fst-italic small text-muted">(Ký tên và đóng dấu)</div>
                <div style="height: 68px;"></div>
                <div class="fw-bold">Nguyễn Hoàng Nam</div>
                <div class="small text-muted">Tổng Giám Đốc Điều Hành</div>
            </div>
        </div>
    </div>
</body>
</html>
