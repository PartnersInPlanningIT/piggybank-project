<?php if ($this->Paginator->total() > 1) : ?>
    <nav aria-label="Notification pages"><ul class="pagination">
        <?= $this->Paginator->prev('Previous') ?>
        <?= $this->Paginator->numbers() ?>
        <?= $this->Paginator->next('Next') ?>
    </ul></nav>
<?php endif; ?>
