<?php
// 合言葉を暗号化するページ。自分のパソコン(localhost)からだけ開ける。
if (!in_array($_SERVER["REMOTE_ADDR"] ?? "", ["127.0.0.1", "::1"], true)) {
    http_response_code(404);
    exit;
}
require __DIR__ . "/functions.php";

$line = "";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $a = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $b = is_string($_POST["again"] ?? null) ? $_POST["again"] : "";
    if (mb_strlen($a) < 10) $error = "10文字以上にしてください。";
    elseif ($a !== $b) $error = "2回の入力が一致しません。";
    else $line = "return '" . password_hash($a, PASSWORD_DEFAULT) . "';";
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>合言葉を作る | リョウテにサバ</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="sub-page">
    <main class="sub-main">
        <h1>合言葉を作る</h1>
        <p class="sub-lead">10文字以上。ほかのサービスで使っているパスワードは使わないでください。</p>
        <?php if ($error): ?><p class="flash"><?= h($error) ?></p><?php endif; ?>
        <?php if ($line): ?>
            <p class="flash">下の1行をコピーして、config.php(公開サーバーでは、公開フォルダの外の kadai06-secret フォルダ)の <code>return '';</code> の行と置き換えて保存してください。</p>
            <textarea rows="3" readonly onclick="this.select()"><?= h($line) ?></textarea>
        <?php else: ?>
            <form class="post-form" method="post">
                <label>合言葉<input type="password" name="password" minlength="10" required></label>
                <label>もう一度<input type="password" name="again" minlength="10" required></label>
                <button type="submit">暗号化する</button>
            </form>
        <?php endif; ?>
    </main>
</body>

</html>
