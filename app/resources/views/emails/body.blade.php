<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <style>
        p {
            font-size: 14px;
        }

        .signature {
            font-style: italic;
        }
    </style>
</head>
<body style="margin:0;padding:0;background:#f6f6f6;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background:#f6f6f6;">
        <tr>
            <td align="center">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:480px;background:#fff;margin:40px auto;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                    <tr>
                        <td style="padding:32px 24px;text-align:center;">
                            @yield('content')
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>