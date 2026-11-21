<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>In Phiếu Lương - {{ $payroll->employee->full_name }} (Tháng {{ $payroll->month }}/{{ $payroll->year }})</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', 'Times New Roman', serif;
            color: #000;
            background: #fff;
            padding: 20px;
            font-size: 13px;
        }

        .payslip-container {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #000;
            padding: 30px;
        }

        .table-custom th, .table-custom td {
            border: 1px solid #000 !important;
            padding: 6px 10px;
        }

        @media print {
            body { padding: 0; }
            .payslip-container { border: 1px solid #000; padding: 20px; width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="no-print text-center mb-3">
        <button class="btn btn-primary px-4 fw-bold" onclick="window.print()">
            🖨️ In Phiếu Lương Ngay
        </button>
        <button class="btn btn-secondary px-3 ms-2" onclick="window.close()">
            Đóng
        </button>
    </div>

    <div class="payslip-container">
        <!-- Header -->
        <div class="row align-items-center mb-3">
            <div class="col-8">
                <h5 class="fw-bold mb-0 text-uppercase">CÔNG TY CỔ PHẦN CÔNG NGHỆ HRPRO</h5>
                <div>Địa chỉ: 140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM</div>
                <div>Điện thoại: (028) 3816 1673 • Mã số thuế: 0312987654</div>
            </div>
            <div class="col-4 text-end">
                <div class="fw-bold fs-6">MẪU SỐ: 02-LĐTL</div>
                <div class="small">(Ban hành theo TT 200/2014/TT-BTC)</div>
                <div class="small mt-1">Số: <strong>PAY-{{ sprintf('%04d', $payroll->id) }}</strong></div>
            </div>
        </div>

        <div class="text-center my-4">
            <h4 class="fw-bold text-uppercase mb-1">PHIẾU THANH TOÁN TIỀN LƯƠNG</h4>
            <div class="fst-italic">Kỳ tính lương: Tháng {{ $payroll->month }} năm {{ $payroll->year }}</div>
        </div>

        <!-- Thông tin nhân sự -->
        <table class="table table-borderless table-sm mb-3">
            <tbody>
                <tr>
                    <td style="width: 20%;">Họ và tên:</td>
                    <td style="width: 35%;" class="fw-bold">{{ $payroll->employee->full_name }}</td>
                    <td style="width: 20%;">Mã nhân viên:</td>
                    <td style="width: 25%;" class="fw-bold">{{ $payroll->employee->employee_code }}</td>
                </tr>
                <tr>
                    <td>Phòng ban:</td>
                    <td class="fw-bold">{{ $payroll->employee->department->name ?? 'N/A' }}</td>
                    <td>Chức danh:</td>
                    <td class="fw-bold">{{ $payroll->employee->position->title ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td>Tài khoản ngân hàng:</td>
                    <td colspan="3">{{ $payroll->employee->bank_account_number ?? '---' }} tại <strong>{{ $payroll->employee->bank_name ?? 'Ngân hàng' }}</strong></td>
                </tr>
            </tbody>
        </table>

        <!-- Bảng kê chi tiết thu nhập & khấu trừ -->
        <table class="table table-custom mb-3">
            <thead>
                <tr class="text-center bg-light">
                    <th style="width: 50%;">KHOẢN MỤC THU NHẬP</th>
                    <th style="width: 50%;">CÁC KHOẢN KHẤU TRỪ THEO QUY ĐỊNH</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="align-top">
                        <div class="d-flex justify-content-between mb-1">
                            <span>1. Lương cơ bản theo HĐ:</span>
                            <strong>{{ $payroll->formatted_base_salary }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>2. Ngày công chuẩn:</span>
                            <span>{{ $payroll->standard_days }} ngày</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>3. Ngày công thực tế đi làm:</span>
                            <strong>{{ $payroll->actual_days }} ngày</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>4. Phụ cấp công việc (Ăn trưa, xăng xe):</span>
                            <strong>+{{ $payroll->formatted_allowance }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>5. Làm thêm ngoài giờ OT ({{ $payroll->overtime_hours }}h x 150%):</span>
                            <strong>+{{ $payroll->formatted_overtime_pay }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>6. Khen thưởng / Thưởng dự án:</span>
                            <strong>{{ $payroll->bonus > 0 ? '+' . $payroll->formatted_bonus : '0 ₫' }}</strong>
                        </div>
                    </td>
                    <td class="align-top">
                        <div class="d-flex justify-content-between mb-1">
                            <span>1. Bảo hiểm Xã hội (8%):</span>
                            <span>-{{ number_format($payroll->base_salary * 0.08, 0, ',', '.') }} ₫</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>2. Bảo hiểm Y tế (1.5%):</span>
                            <span>-{{ number_format($payroll->base_salary * 0.015, 0, ',', '.') }} ₫</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>3. Bảo hiểm Thất nghiệp (1%):</span>
                            <span>-{{ number_format($payroll->base_salary * 0.01, 0, ',', '.') }} ₫</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>4. Khấu trừ đi muộn:</span>
                            <span class="text-danger">{{ $payroll->late_penalty > 0 ? '-' . $payroll->formatted_late_penalty : '0 ₫' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>5. Thuế thu nhập cá nhân (TNCN):</span>
                            <span>{{ $payroll->tax > 0 ? '-' . $payroll->formatted_tax : '0 ₫' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>6. Khấu trừ vi phạm / Trừ khác:</span>
                            <span class="text-danger">{{ $payroll->deduction > 0 ? '-' . $payroll->formatted_deduction : '0 ₫' }}</span>
                        </div>
                    </td>
                </tr>
                <tr class="fw-bold bg-light">
                    @php
                        $actualBase = ($payroll->base_salary / max(1, $payroll->standard_days)) * $payroll->actual_days;
                        $totalEarn = $actualBase + $payroll->allowance + $payroll->overtime_pay + ($payroll->bonus ?? 0);
                        $totalDed = $payroll->insurance + $payroll->tax + $payroll->late_penalty + ($payroll->deduction ?? 0);
                    @endphp
                    <td>
                        <div class="d-flex justify-content-between">
                            <span>TỔNG THU NHẬP:</span>
                            <span>{{ number_format($totalEarn, 0, ',', '.') }} ₫</span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex justify-content-between">
                            <span>TỔNG KHẤU TRỪ:</span>
                            <span>{{ number_format($totalDed, 0, ',', '.') }} ₫</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Thực lĩnh -->
        <div class="p-3 border border-dark rounded mb-4 text-center">
            <div class="fs-5 fw-bold text-uppercase">SỐ TIỀN THỰC LĨNH CHUYỂN KHOẢN (NET):</div>
            <div class="fs-3 fw-bold mt-1">{{ $payroll->formatted_net_salary }}</div>
        </div>

        <!-- Chữ ký -->
        <div class="row text-center mt-4">
            <div class="col-4">
                <div class="fw-bold">NGƯỜI LẬP PHIẾU</div>
                <div class="small fst-italic">(Ký, họ tên)</div>
                <div style="height: 70px;"></div>
                <div class="fw-bold">Ban Kế Toán</div>
            </div>
            <div class="col-4">
                <div class="fw-bold">KẾ TOÁN TRƯỞNG</div>
                <div class="small fst-italic">(Ký, họ tên)</div>
                <div style="height: 70px;"></div>
                <div class="fw-bold">Lê Thị Mai</div>
            </div>
            <div class="col-4">
                <div class="fw-bold">NGƯỜI NHẬN TIỀN</div>
                <div class="small fst-italic">(Ký, họ tên)</div>
                <div style="height: 70px;"></div>
                <div class="fw-bold">{{ $payroll->employee->full_name }}</div>
            </div>
        </div>

        <div class="text-center text-muted small mt-4 pt-2 border-top">
            Mọi thắc mắc về phiếu lương vui lòng phản hồi phòng Nhân sự trong vòng 03 ngày làm việc kể từ ngày nhận phiếu.
        </div>
    </div>

</body>
</html>
