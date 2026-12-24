<?php

namespace App\Services\Sabteahval;

/**
 * خروجی سرویس getEstelam3 (بخش 5-2 مستند).
 * فیلد raw حاوی کل گره‌ی "return" خام است تا هر فیلدی که اینجا صراحتاً
 * مدل نشده هم در دسترس بماند.
 */
class EstelamResult
{
    public function __construct(
        public readonly bool $result,
        public readonly string $message,
        public readonly ?string $exceptionMessageRaw,
        public readonly ?int $nin,
        public readonly ?string $name,
        public readonly ?string $family,
        public readonly ?string $fatherName,
        public readonly ?string $birthDate,
        public readonly ?int $gender,
        public readonly ?int $deathStatus,
        public readonly ?string $deathDate,
        public readonly ?string $conversationId,
        public readonly array $raw,
    ) {
    }

    public static function fromReturnNode(array $return): self
    {
        return new self(
            result: filter_var($return['Result'] ?? $return['result'] ?? false, FILTER_VALIDATE_BOOLEAN),
            message: $return['Message'] ?? $return['message'] ?? '',
            exceptionMessageRaw: $return['exceptionMessage'] ?? null,
            nin: isset($return['nin']) ? (int) $return['nin'] : null,
            name: $return['name'] ?? null,
            family: $return['family'] ?? null,
            fatherName: $return['fatherName'] ?? null,
            birthDate: isset($return['birthDate']) ? (string) $return['birthDate'] : null,
            gender: isset($return['gender']) ? (int) $return['gender'] : null,
            deathStatus: isset($return['deathStatus']) ? (int) $return['deathStatus'] : null,
            deathDate: $return['deathDate'] ?? null,
            conversationId: $return['conversationId'] ?? null,
            raw: $return,
        );
    }

    /**
     * آیا فرد فوت شده است؟ (طبق مستند: 0 = زنده، 1 = فوت شده)
     */
    public function isDeceased(): bool
    {
        return $this->deathStatus === 1;
    }

    /**
     * دیکود لیست JSON پیام‌های استثنائات (بخش 6-1 مستند: شهید/راکد/ابطال و...).
     * هر آیتم یک آرایه associative است، مثلاً ['martyr' => ['code' => '32', 'message' => '...']]
     *
     * @return array<int, array<string, mixed>>
     */
    public function exceptions(): array
    {
        if (empty($this->exceptionMessageRaw)) {
            return [];
        }

        $decoded = json_decode($this->exceptionMessageRaw, true);

        return is_array($decoded) ? $decoded : [];
    }

    public function hasExceptions(): bool
    {
        return $this->exceptions() !== [];
    }

    /**
     * فیلدهای name/family/fatherName/officeName طبق مستند به‌صورت
     * "آرایه‌ای از Byte با یونیکد UTF8" برمی‌گردند که در JSON به شکل
     * base64 نمایش داده می‌شوند. این متدها نسخه‌ی خوانا (فارسی) را برمی‌گردانند.
     */
    public function nameDecoded(): ?string
    {
        return $this->decodeBase64Utf8($this->name);
    }

    public function familyDecoded(): ?string
    {
        return $this->decodeBase64Utf8($this->family);
    }

    public function fatherNameDecoded(): ?string
    {
        return $this->decodeBase64Utf8($this->fatherName);
    }

    public function officeNameDecoded(): ?string
    {
        return $this->decodeBase64Utf8($this->raw['officeName'] ?? null);
    }

    /**
     * فیلدهای اضافی که در سازنده مدل نشده‌اند اما در پاسخ خام (raw) موجودند
     * (بخش 5-2 مستند: shenasnameNo, ShenasnameSerial, officeCode, bookNo, bookRow).
     */
    public function shenasnameNo(): ?string
    {
        return isset($this->raw['shenasnameNo']) ? (string) $this->raw['shenasnameNo'] : null;
    }

    public function shenasnameSerial(): ?string
    {
        // مستند هم "shenasnameSerial" و هم "ShenasnameSerial" (حرف اول بزرگ) را
        // در بخش‌های مختلف به کار برده؛ هر دو را پوشش می‌دهیم.
        $value = $this->raw['shenasnameSerial'] ?? $this->raw['ShenasnameSerial'] ?? null;

        return $value !== null ? (string) $value : null;
    }

    public function officeCode(): ?string
    {
        return isset($this->raw['officeCode']) ? (string) $this->raw['officeCode'] : null;
    }

    public function bookNo(): ?string
    {
        return isset($this->raw['bookNo']) ? (string) $this->raw['bookNo'] : null;
    }

    public function bookRow(): ?string
    {
        return isset($this->raw['bookRow']) ? (string) $this->raw['bookRow'] : null;
    }

    protected function decodeBase64Utf8(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        $decoded = base64_decode($value, true);

        // اگر رشته base64 معتبر نبود (مثلاً از قبل متن ساده بود)، همان مقدار اصلی را برگردان
        return $decoded === false ? $value : $decoded;
    }
}
