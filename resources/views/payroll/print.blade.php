<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phiếu Lương - {{ $payroll->employee->full_name }} ({{ $payroll->month }}/{{ $payroll->year }})</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        body {
            font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #1e293b;
            background: #f1f5f9;
            padding: 28px 16px;
            font-size: 13px;
            line-height: 1.5;
        }
        .payslip-sheet {
            max-width: 820px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 45px -15px rgba(15, 23, 42, 0.14);
            overflow: hidden;
        }
        .payslip-topbar {
            background: linear-gradient(135deg, #4f46e5 0%, #5c5de8 100%);
            color: #ffffff;
            padding: 22px 32px;
        }
        .payslip-body {
            padding: 28px 32px 32px;
        }
        .info-grid {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
        }
        .table-payslip {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            overflow: hidden;
        }
        .table-payslip th {
            background: #eef2ff;
            color: #312e81;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 10px 14px;
            border-bottom: 1px solid #cbd5e1;
        }
        .table-payslip th:first-child,
        .table-payslip td:first-child {
            border-right: 1px solid #cbd5e1;
        }
        .table-payslip td {
            padding: 14px 16px;
            vertical-align: top;
        }
        .line-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 4px 0;
            border-bottom: 1px dashed #e2e8f0;
        }
        .line-row:last-child { border-bottom: none; }
        .summary-row td {
            background: #f8fafc;
            border-top: 1px solid #cbd5e1;
            padding: 10px 16px;
            font-weight: 700;
        }
        .net-box {
            background: linear-gradient(135deg, #eef2ff 0%, #f5f3ff 100%);
            border: 1.5px solid #c7d2fe;
            border-radius: 14px;
            padding: 18px 24px;
        }
        @media print {
            body { background: #ffffff; padding: 0; }
            .payslip-sheet { box-shadow: none; border-radius: 0; max-width: 100%; }
            .no-print { display: none !important; }
            @page { size: A4 portrait; margin: 1.2cm; }
        }
    </style>
</head>
<body>
    <div class="no-print text-center mb-3 d-flex justify-content-center gap-2">
        <button class="btn btn-primary px-4 fw-semibold rounded-pill" onclick="window.print()">
            In / Lưu PDF Phiếu Lương
        </button>
        <button class="btn btn-outline-secondary bg-white px-3 rounded-pill" onclick="window.close()">
            Đóng
        </button>
    </div>

    <div class="payslip-sheet">
        <div class="payslip-topbar d-flex justify-content-between align-items-start gap-3">
            <div>
                <div class="fw-bold text-uppercase" style="font-size: 15px; letter-spacing: 0.03em;">CÔNG TY CỔ PHẦN CÔNG NGHỆ HRPRO</div>
                <div style="font-size: 11.5px; opacity: 0.9;">140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM</div>
                <div style="font-size: 11.5px; opacity: 0.9;">ĐT: (028) 3816 1673 • MST: 0312987654</div>
            </div>
            <div class="text-end">
                <span class="badge bg-white text-primary fw-bold px-2 py-1" style="font-size: 11px;">MẪU SỐ 02-LĐTL</span>
                <div class="mt-1" style="font-size: 11px; opacity: 0.9;">(Theo TT 200/2014/TT-BTC)</div>
                <div class="fw-bold mt-1" style="font-size: 12.5px;">Mã phiếu: PAY-{{ sprintf('%04d', $payroll->id) }}</div>
            </div>
        </div>

        <div class="payslip-body">
            <div class="text-center mb-4">
                <h4 class="fw-bold text-uppercase mb-1" style="color: #0f172a; letter-spacing: 0.02em;">PHIẾU THANH TOÁN TIỀN LƯƠNG</h4>
                <div class="text-muted">Kỳ tính lương: <strong class="text-dark">Tháng {{ $payroll->month }} năm {{ $payroll->year }}</strong></div>
            </div>

            <div class="info-grid mb-4">
                <div class="row g-2">
                    <div class="col-6">
                        <span class="text-muted">Họ và tên:</span>
                        <strong class="ms-1 text-dark">{{ $payroll->employee->full_name }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted">Mã nhân viên:</span>
                        <strong class="ms-1 text-primary">{{ $payroll->employee->employee_code }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted">Phòng ban:</span>
                        <strong class="ms-1">{{ $payroll->employee->department->name ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted">Chức danh:</span>
                        <strong class="ms-1">{{ $payroll->employee->position->title ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-12">
                        <span class="text-muted">Tài khoản nhận lương:</span>
                        <strong class="ms-1">{{ $payroll->employee->bank_account_number ?? '---' }}</strong>
                        <span class="text-muted">tại</span>
                        <strong>{{ $payroll->employee->bank_name ?? 'Ngân hàng' }}</strong>
                    </div>
                </div>
            </div>

            @php
                $ins = $payroll->insurance_breakdown;
                $actualBase = ($payroll->base_salary / max(1, $payroll->standard_days)) * $payroll->actual_days;
                $totalEarn = $actualBase + $payroll->allowance + $payroll->overtime_pay + ($payroll->bonus ?? 0);
                $totalDed = $payroll->insurance + $payroll->tax + $payroll->late_penalty + ($payroll->deduction ?? 0);
            @endphp

            <table class="table-payslip mb-4">
                <thead>
                    <tr>
                        <th style="width: 50%;" class="text-center">KHOẢN MỤC THU NHẬP</th>
                        <th style="width: 50%;" class="text-center">CÁC KHOẢN KHẤU TRỪ</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="line-row"><span>1. Lương cơ bản theo HĐ</span><strong>{{ $payroll->formatted_base_salary }}</strong></div>
                            <div class="line-row"><span>2. Ngày công chuẩn</span><span>{{ $payroll->standard_days }} ngày</span></div>
                            <div class="line-row"><span>3. Công hưởng lương</span><strong>{{ $payroll->actual_days }} ngày</strong></div>
                            <div class="line-row"><span>4. Lương theo công thực tế</span><strong>{{ $payroll->formatted_actual_base_salary }}</strong></div>
                            <div class="line-row"><span>5. Phụ cấp (ăn trưa, xăng xe)</span><strong class="text-success">+{{ $payroll->formatted_allowance }}</strong></div>
                            <div class="line-row"><span>6. Tăng ca OT ({{ $payroll->overtime_hours }}h)</span><strong class="text-success">+{{ $payroll->formatted_overtime_pay }}</strong></div>
                            <div class="line-row"><span>7. Khen thưởng / Thưởng</span><strong class="text-success">{{ $payroll->bonus > 0 ? '+' . $payroll->formatted_bonus : '0 ₫' }}</strong></div>
                        </td>
                        <td>
                            <div class="line-row"><span>1. Bảo hiểm Xã hội (8%)</span><span>{{ $ins['bhxh'] > 0 ? '-' . number_format($ins['bhxh'], 0, ',', '.') . ' ₫' : '0 ₫' }}</span></div>
                            <div class="line-row"><span>2. Bảo hiểm Y tế (1.5%)</span><span>{{ $ins['bhyt'] > 0 ? '-' . number_format($ins['bhyt'], 0, ',', '.') . ' ₫' : '0 ₫' }}</span></div>
                            <div class="line-row"><span>3. Bảo hiểm Thất nghiệp (1%)</span><span>{{ $ins['bhtn'] > 0 ? '-' . number_format($ins['bhtn'], 0, ',', '.') . ' ₫' : '0 ₫' }}</span></div>
                            <div class="line-row"><span>4. Khấu trừ đi muộn</span><span class="text-danger">{{ $payroll->late_penalty > 0 ? '-' . $payroll->formatted_late_penalty : '0 ₫' }}</span></div>
                            <div class="line-row"><span>5. Thuế TNCN</span><span>{{ $payroll->tax > 0 ? '-' . $payroll->formatted_tax : '0 ₫' }}</span></div>
                            <div class="line-row"><span>6. Khấu trừ khác</span><span class="text-danger">{{ $payroll->deduction > 0 ? '-' . $payroll->formatted_deduction : '0 ₫' }}</span></div>
                        </td>
                    </tr>
                    <tr class="summary-row">
                        <td>
                            <div class="d-flex justify-content-between">
                                <span>TỔNG THU NHẬP</span>
                                <span class="text-primary">{{ number_format($totalEarn, 0, ',', '.') }} ₫</span>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex justify-content-between">
                                <span>TỔNG KHẤU TRỪ</span>
                                <span class="text-danger">{{ number_format($totalDed, 0, ',', '.') }} ₫</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="net-box d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <div class="text-uppercase fw-bold text-primary" style="font-size: 11.5px; letter-spacing: 0.05em;">Số tiền thực lĩnh chuyển khoản</div>
                    <div class="small text-muted">Đã đối soát công &amp; nghĩa vụ trích nộp theo quy định</div>
                </div>
                <div class="fw-bold" style="font-size: 24px; color: #312e81;">{{ $payroll->formatted_net_salary }}</div>
            </div>

            <div class="row text-center mt-4 pt-2">
                <div class="col-4">
                    <div class="fw-bold small text-uppercase">Trưởng phòng Nhân sự</div>
                    <div class="small text-muted fst-italic">(Ký, họ tên)</div>
                    <div style="height: 64px;"></div>
                    <div class="fw-bold">{{ $signers['hr_lead'] ?? 'Phòng Nhân sự' }}</div>
                </div>
                <div class="col-4">
                    <div class="fw-bold small text-uppercase">Kế toán trưởng</div>
                    <div class="small text-muted fst-italic">(Ký, họ tên)</div>
                    <div style="height: 64px;"></div>
                    <div class="fw-bold">{{ $signers['chief_accountant'] ?? 'Phòng Kế toán' }}</div>
                </div>
                <div class="col-4">
                    <div class="fw-bold small text-uppercase">Người nhận tiền</div>
                    <div class="small text-muted fst-italic">(Ký, họ tên)</div>
                    <div style="height: 64px;"></div>
                    <div class="fw-bold">{{ $payroll->employee->full_name }}</div>
                </div>
            </div>

            <div class="text-center text-muted small mt-4 pt-3 border-top">
                Mọi thắc mắc về phiếu lương vui lòng phản hồi Phòng Nhân sự trong vòng 03 ngày làm việc kể từ ngày nhận phiếu.
            </div>
        </div>
    </div>
</body>
</html>
