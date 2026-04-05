<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f8;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" border="0">
<tr>
<td align="center">

<!-- Main card with full background -->
<table width="600" cellpadding="0" cellspacing="0" border="0" style="border-radius:12px; overflow:hidden;">

<tr>
<td>

    <!-- Wrapper table for background image -->
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#2563eb;">
        <tr>
        <td style="background-image:url('{{ $message->embed($headerPath) }}'); background-size:cover; background-position:center; text-align:center; padding:40px 20px;">

            <!-- Logo -->
            <img src="{{ $message->embed($logoPath) }}" alt="Logo" width="90" style="display:block;margin:0 auto 15px;">

            <!-- Title -->
            <h2 style="color:#014a8a;margin:0 0 20px;font-size:24px;">{{ $title }}</h2>

            <!-- Message -->
            <p style="color:#000000;font-size:15px;line-height:1.7;margin-bottom:30px;">
                {{ $messageText }}
            </p>

            <!-- Button -->
            <a href="{{ $actionUrl }}" style="background:#014a8a;color:#ffffff;padding:14px 34px;border-radius:8px;text-decoration:none;font-weight:bold;display:inline-block;">
                {{ $buttonText }}
            </a>

        </td>
        </tr>
    </table>

</td>
</tr>

<!-- Footer -->
<tr>
<td align="center" style="padding:20px;font-size:12px;color:#9ca3af;background:#ffffff;">
    © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
</td>
</tr>

</table>
<!-- End Main card -->

</td>
</tr>
</table>

</body>
</html>
