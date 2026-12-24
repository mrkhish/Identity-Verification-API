<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تست سرویس استعلام3</title>
    <style>
        body { font-family: Tahoma, sans-serif; max-width: 640px; margin: 40px auto; padding: 0 16px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 20px; padding: 10px 24px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .result { margin-top: 24px; padding: 16px; border-radius: 6px; }
        .result.success { background: #ecfdf5; border: 1px solid #10b981; }
        .result.error { background: #fef2f2; border: 1px solid #ef4444; }
        .result.warning { background: #fffbeb; border: 1px solid #f59e0b; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        td { padding: 6px 8px; border-bottom: 1px solid #e5e7eb; }
        td:first-child { font-weight: bold; width: 160px; color: #374151; }
        .badge { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 13px; }
        .badge.alive { background: #d1fae5; color: #065f46; }
        .badge.dead { background: #fee2e2; color: #991b1b; }
        .exceptions { margin-top: 12px; }
        .exceptions li { margin-bottom: 4px; }
    </style>
</head>
<body>
    <h2>تست سرویس استعلام3</h2>

    <form method="POST" action="{{ route('sabteahval.estelam-test.submit') }}">
        @csrf

        <label for="nin">کد ملی (nin)</label>
        <input type="text" name="nin" id="nin" value="{{ old('nin', $oldInput['nin'] ?? '') }}">

        <label for="birthDate">تاریخ تولد (مثال: 13660710)</label>
        <input type="text" name="birthDate" id="birthDate" value="{{ old('birthDate', $oldInput['birthDate'] ?? '') }}">

        <label for="name">نام</label>
        <input type="text" name="name" id="name" value="{{ old('name', $oldInput['name'] ?? '') }}">

        <label for="family">نام خانوادگی</label>
        <input type="text" name="family" id="family" value="{{ old('family', $oldInput['family'] ?? '') }}">

        <label for="fatherName">نام پدر</label>
        <input type="text" name="fatherName" id="fatherName" value="{{ old('fatherName', $oldInput['fatherName'] ?? '') }}">

        <label for="gender">جنسیت</label>
        <input type="text" name="gender" id="gender" value="{{ old('gender', $oldInput['gender'] ?? '') }}">

        <button type="submit">استعلام</button>
    </form>

    @isset($result)
        <div class="result success">
            <strong>موفق ✅</strong>

            <table>
                <tr>
                    <td>نام</td>
                    <td>{{ $result->nameDecoded() }}</td>
                </tr>
                <tr>
                    <td>نام خانوادگی</td>
                    <td>{{ $result->familyDecoded() }}</td>
                </tr>
                <tr>
                    <td>نام پدر</td>
                    <td>{{ $result->fatherNameDecoded() }}</td>
                </tr>
                <tr>
                    <td>کد ملی</td>
                    <td>{{ $result->nin }}</td>
                </tr>
                <tr>
                    <td>تاریخ تولد</td>
                    <td>{{ $result->birthDate }}</td>
                </tr>
                <tr>
                    <td>جنسیت</td>
                    <td>{{ $result->gender }}</td>
                </tr>
                <tr>
                    <td>وضعیت حیات</td>
                    <td>
                        @if($result->isDeceased())
                            <span class="badge dead">فوت شده{{ $result->deathDate ? ' - ' . $result->deathDate : '' }}</span>
                        @else
                            <span class="badge alive">زنده</span>
                        @endif
                        <span style="color:#6b7280; font-size:13px;">(مقدار خام deathStatus: {{ $result->deathStatus ?? 'ندارد' }})</span>
                    </td>
                </tr>
                <tr>
                    <td>شماره شناسنامه</td>
                    <td>{{ $result->shenasnameNo() ?? '-' }}</td>
                </tr>
                <tr>
                    <td>سریال شناسنامه</td>
                    <td>{{ $result->shenasnameSerial() ?? '-' }}</td>
                </tr>
                <tr>
                    <td>نام اداره</td>
                    <td>{{ $result->officeNameDecoded() ?? '-' }}</td>
                </tr>
                <tr>
                    <td>کد اداره</td>
                    <td>{{ $result->officeCode() ?? '-' }}</td>
                </tr>
                @if($result->message)
                    <tr>
                        <td>پیام سرویس</td>
                        <td>{{ $result->message }}</td>
                    </tr>
                @endif
            </table>

            @if($result->hasExceptions())
                <div class="exceptions">
                    <strong>⚠️ استثنائات این فرد:</strong>
                    <ul>
                        @foreach($result->exceptions() as $exceptionGroup)
                            @foreach($exceptionGroup as $type => $detail)
                                <li>
                                    <strong>{{ $type }}</strong>:
                                    {{ $detail['message'] ?? '' }}
                                    @if(!empty($detail['code']))
                                        (کد {{ $detail['code'] }})
                                    @endif
                                </li>
                            @endforeach
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <details style="margin-top: 20px;">
            <summary style="cursor: pointer; color: #6b7280;">نمایش کامل پاسخ خام سرویس (برای دیباگ)</summary>
            <pre style="background:#f3f4f6; padding:12px; border-radius:6px; overflow:auto; direction:ltr; text-align:left; font-size:12px;">{{ json_encode($result->raw, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </details>
    @endisset

    @isset($error)
        <div class="result error">
            <strong>خطا ❌</strong>
            <p>کد وضعیت: {{ $statusCode ?? 'نامشخص' }}</p>
            <p>پیام: {{ $error }}</p>
        </div>
    @endisset
</body>
</html>
