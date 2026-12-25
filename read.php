<?php
require __DIR__ . "/functions.php";
$news = load_news();
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>お知らせ一覧 | リョウテにサバ</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Zen+Old+Mincho:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . "/style.css") ?>">
</head>

<body class="sub-page">
    <header class="sub-head"><a href="index.php"><img src="images/badge.png" alt="リョウテにサバ トップへ"></a></header>
    <main class="sub-main">
        <h1>お知らせ</h1>
        <?php if (!$news): ?>
            <p class="sub-lead">お知らせはまだありません。</p>
        <?php else: ?>
            <p class="sub-lead">全<?= count($news) ?>件</p>
            <?php foreach ($news as $i => $n): ?>
                <article class="article" id="n<?= count($news) - $i ?>">
                    <p><time><?= h(date("Y.n.j", strtotime($n["date"]))) ?></time><span class="tag"><?= h($n["category"]) ?></span></p>
                    <h2><?= h($n["title"]) ?></h2>
                    <?php if (is_photo_name($n["photo"])): ?><img class="article-photo" src="photo.php?f=<?= h($n["photo"]) ?>" alt="<?= h($n["title"]) ?>"><?php endif; ?>
                    <?php if ($n["body"] !== ""): ?><p><?= h($n["body"]) ?></p><?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
        <a class="more" href="index.php#news">トップに戻る</a>
    </main>
</body>

</html>
