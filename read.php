<?php
require __DIR__ . "/functions.php";
$voices = load_voices();
$count = count($voices);
$average = $count ? array_sum(array_column($voices, "star")) / $count : 0;
$tally = array_fill_keys($points, 0);
foreach ($voices as $v) {
    if (isset($tally[$v["point"]])) $tally[$v["point"]]++;
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>お客様の声 一覧 | リョウテにサバ</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="list-page">
    <section class="voices">
        <p class="eyebrow">VOICE</p>
        <h1 class="section-title">お客様の声 一覧</h1>

        <?php if (!$count): ?>
            <p class="voice-empty">まだ声がありません。</p>
        <?php else: ?>
            <div class="summary">
                <p>平均 <strong><?= number_format($average, 1) ?></strong> / 5 (<?= $count ?>件)</p>
                <?php foreach ($tally as $name => $n): ?>
                    <div class="bar-row">
                        <span><?= h($name) ?></span>
                        <span class="bar"><i style="width: <?= round($n / $count * 100) ?>%"></i></span>
                        <span><?= $n ?>件</span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="voice-grid">
                <?php foreach ($voices as $v): ?>
                    <?php include __DIR__ . "/voice-card.php"; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <a class="voice-link" href="index.php#voices">トップに戻る</a>
    </section>
</body>

</html>
