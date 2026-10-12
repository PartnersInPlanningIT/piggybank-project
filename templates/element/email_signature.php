<?php
/**
 * Administrator-managed signature shared by HTML email templates.
 *
 * @var string|null $signatureHtml
 */

$signatureHtml = trim((string)($signatureHtml ?? ''));
?>
<?php if ($signatureHtml !== '') : ?>
    <div class="email-signature" style="margin-top:24px;max-width:100%;overflow-wrap:anywhere;">
        <?= $signatureHtml ?>
    </div>
<?php endif; ?>
