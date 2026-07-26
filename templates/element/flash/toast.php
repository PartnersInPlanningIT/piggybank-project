<?php
/**
 * @var \App\View\AppView $this
 * @var array $params
 * @var string $message
 * @var string $type
 */
$type = $type ?? 'info';
$type = in_array($type, ['success', 'error', 'warning', 'info'], true) ? $type : 'info';

if (!isset($params['escape']) || $params['escape'] !== false) {
    $message = h($message);
}

$role = $type === 'error' ? 'alert' : 'status';
$ariaLive = $type === 'error' ? 'assertive' : 'polite';
$delay = max(1000, (int)($params['delay'] ?? 6000));
$autohideValue = $params['autohide'] ?? true;
$autohide = $autohideValue ? 'true' : 'false';
$class = 'toast flash-toast flash-toast-' . $type;

if (!empty($params['class'])) {
    $class .= ' ' . trim((string)$params['class']);
}
?>
<div class="<?= h($class) ?>"
    role="<?= h($role) ?>"
    aria-live="<?= h($ariaLive) ?>"
    aria-atomic="true"
    data-delay="<?= h((string)$delay) ?>"
    data-autohide="<?= h($autohide) ?>">
    <div class="toast-body flash-toast-body">
        <span class="flash-toast-icon" aria-hidden="true"></span>
        <span class="flash-toast-message"><?= $message ?></span>
        <button type="button" class="flash-toast-close" data-dismiss="toast" data-toast-close aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
</div>
