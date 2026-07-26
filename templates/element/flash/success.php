<?php
/**
 * @var \App\View\AppView $this
 * @var array $params
 * @var string $message
 */
$type = 'success';
echo $this->element('flash/toast', compact('message', 'params', 'type'));
