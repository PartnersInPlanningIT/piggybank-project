<article class="certificate-sheet" aria-labelledby="certificate-title">
    <p class="certificate-brand" data-certificate-field="brand"><?= h($template['brand']) ?></p>
    <span class="achievement-seal" aria-hidden="true">✓</span>
    <p class="achievement-eyebrow" data-certificate-field="eyebrow"><?= h($template['eyebrow']) ?></p>
    <h1 id="certificate-title" data-certificate-field="title"><?= h($template['title']) ?></h1>
    <p data-certificate-field="award_text"><?= h($template['award_text']) ?></p>
    <h2 class="certificate-name"><?= h($learnerName) ?></h2>
    <p data-certificate-field="completion_text"><?= h($template['completion_text']) ?></p>
    <h3 class="certificate-course"><?= h($courseTitle) ?></h3>
    <div class="certificate-details">
        <div>
            <span data-certificate-field="date_label"><?= h($template['date_label']) ?></span>
            <strong><time datetime="<?= h($completedAt->format('Y-m-d')) ?>">
                <?= h($completedAt->format('j F Y')) ?>
            </time></strong>
        </div>
        <div>
            <span data-certificate-field="code_label"><?= h($template['code_label']) ?></span>
            <strong class="certificate-code"><?= h($certificateCode) ?></strong>
        </div>
    </div>
    <p class="certificate-footer" data-certificate-field="footer"><?= h($template['footer']) ?></p>
</article>
