<?php
require __DIR__ . "/functions.php";

// フォーム以外から開かれたらトップに戻す
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// 受け取り
$menu    = $_POST["menu"] ?? "";
$star    = $_POST["star"] ?? "";
$point   = $_POST["point"] ?? "";
$comment = $_POST["comment"] ?? "";

// 選択肢にない値は保存しない
if (!in_array($menu, $menus, true) || !in_array($star, ["1", "2", "3", "4", "5"], true)
    || !in_array($point, $points, true) || !is_string($comment)) {
    header("Location: index.php#post");
    exit;
}

// 改行をまとめて、100文字まで
$comment = mb_substr(trim(preg_replace('/\s+/u', " ", $comment) ?? ""), 0, 100);

// CSVの末尾に1行追加
$fp = fopen($file, "a");
if (!$fp) {
    exit("保存できません。data フォルダの書き込み権限を確認してください。");
}
flock($fp, LOCK_EX);
fputcsv($fp, [date("c"), $menu, $star, $point, $comment], ",", '"', "");
flock($fp, LOCK_UN);
fclose($fp);

header("Location: index.php?thanks=1#voices");
exit;
