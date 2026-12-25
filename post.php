<?php
require __DIR__ . "/functions.php";
$news = load_news();
$ready = password_saved() !== "";
$messages = [
    "saved"   => "お知らせを公開しました。",
    "deleted" => "お知らせを削除しました。",
    "pass"    => "合言葉が違います。",
    "locked"  => "5回間違えたため、ロックしました。15分ほど待ってからお試しください。",
    "input"   => "タイトルと種類を入力してください。",
    "size"    => "写真が大きすぎます。" . PHOTO_MAX_MB . "MBまでの写真を選んでください。",
    "image"   => "写真を読み込めませんでした。JPEGかPNGの写真を選んでください。",
];
$msg = $messages[$_GET["msg"] ?? ""] ?? "";
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>お知らせの投稿(お店の人用) | リョウテにサバ</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Zen+Old+Mincho:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . "/style.css") ?>">
</head>

<body class="sub-page">
    <header class="sub-head"><a href="index.php"><img src="images/badge.png" alt="リョウテにサバ トップへ"></a></header>
    <main class="sub-main">
        <h1>お知らせの投稿</h1>
        <p class="sub-lead">お店の人用のページです。投稿すると、トップページの「お知らせ」にすぐ載ります。</p>

        <?php if ($msg): ?><p class="flash"><?= h($msg) ?></p><?php endif; ?>

        <?php if (!$ready): ?>
            <p class="flash">まだ合言葉が設定されていません。お店のパソコンで <a href="make-password.php">合言葉を作るページ</a> を開いてください。</p>
        <?php endif; ?>

        <?php if (!is_writable(is_file($file) ? $file : dirname($file))): ?>
            <p class="flash">保存先の data フォルダに書き込めません。フォルダの権限を確認してください。</p>
        <?php endif; ?>

        <form class="post-form" action="write.php" method="post" enctype="multipart/form-data">
            <label>種類
                <select name="category" required>
                    <?php foreach ($categories as $c): ?><option><?= h($c) ?></option><?php endforeach; ?>
                </select>
            </label>
            <label>タイトル(40文字まで)
                <input type="text" name="title" maxlength="40" required placeholder="例: 年末年始の営業について">
            </label>
            <label>本文(任意・200文字まで)
                <textarea name="body" rows="4" maxlength="200"></textarea>
            </label>
            <label>写真(任意・1枚)
                <input type="file" name="photo" accept="image/jpeg,image/png" data-max-mb="<?= PHOTO_MAX_MB ?>" data-max-side="<?= PHOTO_MAX_SIDE ?>">
                <small class="photo-note" aria-live="polite">JPEGかPNG、<?= PHOTO_MAX_MB ?>MBまで。大きい写真は長い辺<?= PHOTO_MAX_SIDE ?>pxに縮小して送ります。</small>
            </label>
            <label>合言葉
                <input type="password" name="password" required>
            </label>
            <button type="submit" name="action" value="add">公開する</button>
        </form>

        <?php if ($news): ?>
            <h2>公開中のお知らせ</h2>
            <?php foreach ($news as $n): ?>
                <form class="del-row" action="write.php" method="post" onsubmit="return confirm('このお知らせを削除しますか?');">
                    <p><small><?= h(date("Y.n.j", strtotime($n["date"]))) ?> / <?= h($n["category"]) ?></small><br><?= h($n["title"]) ?></p>
                    <input type="hidden" name="date" value="<?= h($n["date"]) ?>">
                    <input type="password" name="password" required placeholder="合言葉" aria-label="合言葉">
                    <button type="submit" name="action" value="delete">削除</button>
                </form>
            <?php endforeach; ?>
        <?php endif; ?>

        <a class="more" href="index.php#news">トップに戻る</a>
    </main>
    <script>
        // 選んだ写真を、送る前にブラウザで縮小する(サーバー側でも確認と縮小をする)
        const input = document.querySelector('input[name="photo"]');
        const note = document.querySelector('.photo-note');
        const button = document.querySelector('.post-form button[type="submit"]');

        input.addEventListener('change', async () => {
            const file = input.files[0];
            if (!file) return;
            const maxSide = Number(input.dataset.maxSide);
            const maxBytes = Number(input.dataset.maxMb) * 1024 * 1024;
            const size = (b) => b < 1024 * 1024 ? Math.ceil(b / 1024) + 'KB' : (b / 1024 / 1024).toFixed(1) + 'MB';

            if (!['image/jpeg', 'image/png'].includes(file.type)) {
                input.value = '';
                note.textContent = 'JPEGかPNGの写真を選んでください。';
                return;
            }

            button.disabled = true; // 縮小が終わるまで送れないようにする
            note.textContent = '写真を縮小しています…';
            let result = file;
            try {
                const img = await createImageBitmap(file, { imageOrientation: 'from-image' });
                const scale = Math.min(1, maxSide / Math.max(img.width, img.height));
                const canvas = document.createElement('canvas');
                canvas.width = Math.max(1, Math.round(img.width * scale));
                canvas.height = Math.max(1, Math.round(img.height * scale));
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#fff'; // 透明な部分は白にする
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                const blob = await new Promise((ok) => canvas.toBlob(ok, 'image/jpeg', 0.9));
                const data = new DataTransfer();
                data.items.add(new File([blob], 'photo.jpg', { type: 'image/jpeg' }));
                input.files = data.files;
                result = input.files[0];
                note.textContent = `${canvas.width}×${canvas.height}px・${size(result.size)} にして送ります(元は ${size(file.size)})。`;
            } catch (e) {
                note.textContent = `写真のサイズは ${size(file.size)} です。`;
            }
            if (result.size > maxBytes) {
                input.value = '';
                note.textContent = `写真が大きすぎます。${input.dataset.maxMb}MBまでの写真を選んでください。`;
            }
            button.disabled = false;
        });
    </script>
</body>

</html>
