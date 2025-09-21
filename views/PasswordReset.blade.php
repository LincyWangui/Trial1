<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 0;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center" style="background-color: #f7f7f7; padding: 20px;">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0">
                    <tr>
                        <td style="background-color: #007bff; color: #fff; padding: 20px; text-align: center;">
                            <h1>Password Reset</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 20px;">
                            <p>Hello {{ $username }},</p>
                            <p>We have received a request to reset your password. To complete this action, please use the following link</p>
                            <p><a href="{{ $url }}">{{ $url }}</a></p>
                            <p>You can also click the button below to reset your password:</p>
                            <div style="text-align: center;">
                                <a href="{{ $url}}" style="background-color: #007bff; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Reset Your Password</a>
                            </div>
                            <p>If you didn't request a password reset, you can safely ignore this email.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
