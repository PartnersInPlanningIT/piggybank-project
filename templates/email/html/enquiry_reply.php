<?php
/**
 * @var string $fullName
 * @var string $replyMessage
 * @var string $originalSubject
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Response to your enquiry</title>
</head>
<body style="margin:0;padding:24px;background:#f5f7f8;color:#1c1c2e;font-family:Arial,sans-serif;">
    <table role="presentation" style="width:100%;max-width:640px;margin:0 auto;background:#fff;border-radius:12px;">
        <tr>
            <td style="padding:32px;line-height:1.6;">
                <p>Hi <?= h($fullName) ?>,</p>
                <div><?= nl2br(h($replyMessage)) ?></div>
                <hr style="margin:28px 0;border:0;border-top:1px solid #e5e7eb;">
                <p style="font-size:13px;color:#6b7280;">
                    This reply relates to your enquiry: <strong><?= h($originalSubject) ?></strong>
                </p>
                <p>Kind regards,<br>Piggy Bank Project Support</p>
            </td>
        </tr>
    </table>
</body>
</html>
