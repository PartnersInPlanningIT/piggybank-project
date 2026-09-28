<?php
/** Approved plain text wording and verified learner achievement fields. */
$pdfScale = $pdfScale ?? 1.0;
$nameSize = mb_strlen($learnerName) > 60 ? 23 : 30;
$courseSize = mb_strlen($courseTitle) > 90 ? 17 : 22;
$compact = mb_strlen($learnerName) > 60 || mb_strlen($courseTitle) > 90
    || array_sum(array_map('mb_strlen', $template)) > 300;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= h($template['title']) ?></title>
    <style>
        @page { margin: <?= 24 * $pdfScale ?>pt; }
        body { font-family: 'DejaVu Sans', sans-serif; color: #193044; margin: 0; font-size: <?= 11 * $pdfScale ?>pt; }
        .sheet { border: <?= 1 * $pdfScale ?>pt solid #cddfde;
            border-top: <?= 5 * $pdfScale ?>pt solid #087f80;
            padding: <?= 26 * $pdfScale ?>pt <?= 30 * $pdfScale ?>pt;
            text-align: center; }
        .brand { overflow-wrap: break-word;
            font-size: <?= 13 * $pdfScale ?>pt;
            font-weight: bold;
            margin: 0 0 <?= 16 * $pdfScale ?>pt; }
        .seal { color: #087f80;
            font-size: <?= 27 * $pdfScale ?>pt;
            line-height: 1;
            margin-bottom: <?= 12 * $pdfScale ?>pt; }
        .eyebrow { color: #087f80;
            font-size: <?= 8 * $pdfScale ?>pt;
            letter-spacing: <?= 1.5 * $pdfScale ?>pt;
            margin: 0 0 <?= 12 * $pdfScale ?>pt; }
        h1 { overflow-wrap: break-word; font-size: <?= 27 * $pdfScale ?>pt; margin: 0 0 <?= 18 * $pdfScale ?>pt; }
        .muted { overflow-wrap: break-word; color: #596d7d; margin: 0 0 <?= 12 * $pdfScale ?>pt; }
        .name { font-family: 'DejaVu Serif', serif; color: #087f80; font-size: <?= $nameSize * $pdfScale ?>pt;
            margin: 0 0 <?= 20 * $pdfScale ?>pt; overflow-wrap: break-word; }
        .course { font-size: <?= $courseSize * $pdfScale ?>pt;
            margin: 0 0 <?= 22 * $pdfScale ?>pt;
            overflow-wrap: break-word; }
        table { width: 100%; border-top: <?= 1 * $pdfScale ?>pt solid #dce6e7; padding-top: <?= 16 * $pdfScale ?>pt; }
        td { width: 50%; text-align: center; vertical-align: top; }
        .label { color: #596d7d; font-size: <?= 9 * $pdfScale ?>pt; margin-bottom: <?= 6 * $pdfScale ?>pt; }
        .value { font-size: <?= 10 * $pdfScale ?>pt; font-weight: bold; }
        .code { font-size: <?= 8 * $pdfScale ?>pt; }
        .footer { overflow-wrap: break-word;
            color: #596d7d;
            font-size: <?= 9 * $pdfScale ?>pt;
            margin: <?= 20 * $pdfScale ?>pt 0 0; }
        <?php if ($compact) : ?>
        .sheet { padding: <?= 20 * $pdfScale ?>pt <?= 30 * $pdfScale ?>pt; }
        .brand { margin-bottom: <?= 10 * $pdfScale ?>pt; }
        .seal { font-size: <?= 23 * $pdfScale ?>pt; margin-bottom: <?= 8 * $pdfScale ?>pt; }
        .eyebrow { margin-bottom: <?= 8 * $pdfScale ?>pt; }
        h1 { font-size: <?= 25 * $pdfScale ?>pt; margin-bottom: <?= 12 * $pdfScale ?>pt; }
        .muted { margin-bottom: <?= 8 * $pdfScale ?>pt; }
        .name { font-size: <?= 20 * $pdfScale ?>pt; margin-bottom: <?= 14 * $pdfScale ?>pt; }
        .course { font-size: <?= 16 * $pdfScale ?>pt; margin-bottom: <?= 14 * $pdfScale ?>pt; }
        .footer { margin-top: <?= 12 * $pdfScale ?>pt; }
        <?php endif; ?>
    </style>
</head>
<body>
    <div class="sheet">
        <p class="brand"><?= h($template['brand']) ?></p>
        <div class="seal">✓</div>
        <p class="eyebrow"><?= h($template['eyebrow']) ?></p>
        <h1><?= h($template['title']) ?></h1>
        <p class="muted"><?= h($template['award_text']) ?></p>
        <div class="name"><?= h($learnerName) ?></div>
        <p class="muted"><?= h($template['completion_text']) ?></p>
        <div class="course"><?= h($courseTitle) ?></div>
        <table><tr>
            <td><div class="label"><?= h($template['date_label']) ?></div>
                <div class="value"><?= h($completedAt->format('j F Y')) ?></div></td>
            <td><div class="label"><?= h($template['code_label']) ?></div>
                <div class="value code"><?= h($certificateCode) ?></div></td>
        </tr></table>
        <p class="footer"><?= h($template['footer']) ?></p>
    </div>
</body>
</html>
