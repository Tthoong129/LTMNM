<?php

namespace App\Support;

use App\Models\Employee;
use Carbon\Carbon;

class HrmValidation
{
    public const PERSON_NAME_REGEX = '/^[\p{L}\s]+$/u';
    public const EMPLOYEE_CODE_REGEX = '/^EMP-[0-9]{3,5}$/';
    public const CODE_REGEX = '/^[A-Z0-9_-]{2,30}$/';
    public const CONTRACT_NO_REGEX = '/^[A-ZÀ-Ỹ0-9\/_-]{4,50}$/u';
    public const VN_PHONE_REGEX = '/^(0|\+84)[0-9]{8,10}$/';
    public const ID_CARD_REGEX = '/^([0-9]{9}|[0-9]{12})$/';
    public const TAX_CODE_REGEX = '/^([0-9]{10}|[0-9]{10}-[0-9]{3})$/';
    public const BANK_ACCOUNT_REGEX = '/^[0-9]{6,20}$/';

    public static function normalizeSpaces(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $trimmed = trim(preg_replace('/\s+/u', ' ', $value));
        return $trimmed === '' ? null : $trimmed;
    }

    public static function normalizeUpperCode(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $clean = mb_strtoupper(preg_replace('/\s+/u', '', trim($value)), 'UTF-8');
        return $clean === '' ? null : $clean;
    }

    public static function normalizeDigits(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $clean = preg_replace('/\s+/', '', trim($value));
        return $clean === '' ? null : $clean;
    }

    public static function normalizeCurrency(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $clean = preg_replace('/[^\d]/', '', trim($value));
        return $clean === '' ? null : $clean;
    }

    public static function vietnamProvinces(): array
    {
        return [
            'TP. Hồ Chí Minh', 'Hà Nội', 'Đà Nẵng', 'Hải Phòng', 'Cần Thơ',
            'An Giang', 'Bà Rịa - Vũng Tàu', 'Bắc Giang', 'Bắc Kạn', 'Bạc Liêu',
            'Bắc Ninh', 'Bến Tre', 'Bình Định', 'Bình Dương', 'Bình Phước',
            'Bình Thuận', 'Cà Mau', 'Cao Bằng', 'Đắk Lắk', 'Đắk Nông',
            'Điện Biên', 'Đồng Nai', 'Đồng Tháp', 'Gia Lai', 'Hà Giang',
            'Hà Nam', 'Hà Tĩnh', 'Hải Dương', 'Hậu Giang', 'Hòa Bình',
            'Hưng Yên', 'Khánh Hòa', 'Kiên Giang', 'Kon Tum', 'Lai Châu',
            'Lâm Đồng', 'Lạng Sơn', 'Lào Cai', 'Long An', 'Nam Định',
            'Nghệ An', 'Ninh Bình', 'Ninh Thuận', 'Phú Thọ', 'Phú Yên',
            'Quảng Bình', 'Quảng Nam', 'Quảng Ngãi', 'Quảng Ninh', 'Quảng Trị',
            'Sóc Trăng', 'Sơn La', 'Tây Ninh', 'Thái Bình', 'Thái Nguyên',
            'Thanh Hóa', 'Thừa Thiên Huế', 'Tiền Giang', 'Trà Vinh', 'Tuyên Quang',
            'Vĩnh Long', 'Vĩnh Phúc', 'Yên Bái',
        ];
    }

    public static function birthDateRules(): array
    {
        $minDob = Carbon::today()->subYears(70)->toDateString();
        $maxDob = Carbon::today()->subYears(18)->toDateString();

        return [
            'nullable',
            'date',
            "after_or_equal:{$minDob}",
            "before_or_equal:{$maxDob}",
        ];
    }

    public static function joinDateRules(?string $birthDate): array
    {
        $maxJoin = Carbon::today()->addYear()->toDateString();
        $rules = [
            'required',
            'date',
            'after_or_equal:1990-01-01',
            "before_or_equal:{$maxJoin}",
        ];

        if ($birthDate && strtotime($birthDate) !== false) {
            $rules[] = 'after:birth_date';
        }

        return $rules;
    }

    public static function employeeRules(?Employee $employee = null, ?string $birthDate = null): array
    {
        $empId = $employee?->id;
        $userId = $employee?->user_id;

        $codeUnique = $empId
            ? "unique:employees,employee_code,{$empId}"
            : 'unique:employees,employee_code';

        $emailEmpUnique = $empId
            ? "unique:employees,email,{$empId}"
            : 'unique:employees,email';

        $emailUserUnique = $userId
            ? "unique:users,email,{$userId}"
            : 'unique:users,email';

        $idCardUnique = $empId
            ? "unique:employees,id_card,{$empId}"
            : 'unique:employees,id_card';

        $managerRules = ['nullable', 'exists:employees,id'];
        if ($empId) {
            $managerRules[] = "not_in:{$empId}";
        }

        $rules = [
            'employee_code' => ['required', 'string', 'min:7', 'max:30', 'regex:' . self::EMPLOYEE_CODE_REGEX, $codeUnique],
            'first_name' => ['required', 'string', 'min:1', 'max:50', 'regex:' . self::PERSON_NAME_REGEX],
            'last_name' => ['required', 'string', 'min:1', 'max:50', 'regex:' . self::PERSON_NAME_REGEX],
            'email' => ['required', 'email:rfc', 'max:100', $emailEmpUnique, $emailUserUnique],
            'phone' => ['nullable', 'string', 'max:30', 'regex:' . self::VN_PHONE_REGEX],
            'gender' => 'required|in:Nam,Nữ,Khác',
            'birth_date' => self::birthDateRules(),
            'id_card' => ['nullable', 'string', 'max:30', 'regex:' . self::ID_CARD_REGEX, $idCardUnique],
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'manager_id' => $managerRules,
            'join_date' => self::joinDateRules($birthDate),
            'contract_type' => 'required|string|max:100',
            'salary' => 'required|numeric|min:1000000|max:500000000',
            'status' => 'required|in:active,probation,on_leave,resigned',
            'is_attendance_exempt' => 'nullable|boolean',
            'address' => 'nullable|string|max:255',
            'hometown' => 'nullable|string|max:150',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => ['nullable', 'string', 'max:50', 'regex:' . self::BANK_ACCOUNT_REGEX],
            'tax_code' => ['nullable', 'string', 'max:50', 'regex:' . self::TAX_CODE_REGEX],
            'dependents_count' => 'nullable|integer|min:0|max:20',
            'emergency_contact_name' => ['nullable', 'string', 'min:2', 'max:100', 'regex:' . self::PERSON_NAME_REGEX],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30', 'regex:' . self::VN_PHONE_REGEX],
            'emergency_contact_relation' => 'nullable|string|max:50',
            'education' => 'nullable|string|max:150',
            'avatar' => 'nullable|string|max:500',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];

        if (!$employee) {
            $rules['create_user_account'] = 'nullable|boolean';
            $rules['user_role'] = 'nullable|in:hr,employee';
        } else {
            $rules['notes'] = 'nullable|string|max:1000';
        }

        return $rules;
    }

    public static function employeeMessages(): array
    {
        return [
            'employee_code.required' => 'Vui lòng nhập mã nhân viên.',
            'employee_code.min' => 'Mã nhân viên phải đúng định dạng EMP-XXX (ví dụ: EMP-025).',
            'employee_code.max' => 'Mã nhân viên tối đa 30 ký tự.',
            'employee_code.regex' => 'Mã nhân viên phải theo đúng chuẩn công ty dạng EMP-XXX (ví dụ: EMP-001, EMP-025).',
            'employee_code.unique' => 'Mã nhân viên này đã tồn tại trong hệ thống.',

            'first_name.required' => 'Vui lòng nhập tên nhân viên.',
            'first_name.regex' => 'Tên nhân viên chỉ được chứa chữ cái và khoảng trắng, không chứa số hoặc ký tự đặc biệt.',
            'last_name.required' => 'Vui lòng nhập họ và tên đệm.',
            'last_name.regex' => 'Họ và tên đệm chỉ được chứa chữ cái và khoảng trắng, không chứa số hoặc ký tự đặc biệt.',

            'email.required' => 'Vui lòng nhập địa chỉ email công vụ.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
            'email.unique' => 'Địa chỉ email này đã được sử dụng trong hệ thống.',

            'phone.regex' => 'Số điện thoại phải là số Việt Nam hợp lệ (10–11 số, bắt đầu bằng 0 hoặc +84).',
            'emergency_contact_name.regex' => 'Tên người liên hệ khẩn cấp chỉ được chứa chữ cái và khoảng trắng.',
            'emergency_contact_phone.regex' => 'SĐT liên hệ khẩn cấp phải là số Việt Nam hợp lệ (bắt đầu bằng 0 hoặc +84).',

            'birth_date.date' => 'Ngày sinh không hợp lệ.',
            'birth_date.before_or_equal' => 'Nhân viên phải đủ 18 tuổi trở lên theo quy định lao động.',
            'birth_date.after_or_equal' => 'Ngày sinh không hợp lệ (độ tuổi tối đa 70 tuổi).',

            'id_card.regex' => 'Số CMND/CCCD phải gồm đúng 9 hoặc 12 chữ số.',
            'id_card.unique' => 'Số CMND/CCCD này đã tồn tại trên hồ sơ nhân viên khác.',

            'manager_id.not_in' => 'Nhân viên không thể tự chọn chính mình làm quản lý trực tiếp.',

            'join_date.required' => 'Vui lòng chọn ngày vào làm.',
            'join_date.after' => 'Ngày vào làm phải sau ngày sinh.',
            'join_date.after_or_equal' => 'Ngày vào làm không hợp lệ (từ năm 1990 trở đi).',
            'join_date.before_or_equal' => 'Ngày vào làm không được vượt quá 1 năm kể từ hiện tại.',

            'salary.required' => 'Vui lòng nhập mức lương cơ bản.',
            'salary.numeric' => 'Mức lương cơ bản phải là chữ số.',
            'salary.min' => 'Mức lương cơ bản tối thiểu phải từ 1.000.000 VNĐ.',
            'salary.max' => 'Mức lương cơ bản không được vượt quá 500.000.000 VNĐ.',

            'bank_account_number.regex' => 'Số tài khoản ngân hàng chỉ gồm 6–20 chữ số.',
            'tax_code.regex' => 'Mã số thuế TNCN phải gồm 10 chữ số (hoặc dạng 10 số-3 số).',
            'dependents_count.integer' => 'Số người phụ thuộc phải là số nguyên.',
            'dependents_count.min' => 'Số người phụ thuộc không được âm.',
            'dependents_count.max' => 'Số người phụ thuộc tối đa 20 người.',

            'avatar_file.image' => 'File tải lên phải là định dạng hình ảnh.',
            'avatar_file.max' => 'Dung lượng ảnh đại diện không được vượt quá 2MB.',
        ];
    }
}
