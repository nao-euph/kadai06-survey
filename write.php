<?php
require __DIR__ . "/functions.php";

function back($msg)
{
    header("Location: post.php?msg=" . $msg);
    exit;
}

// フォーム以外から開かれたら投稿ページに戻す
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: post.php");
    exit;
}

// 文字列以外が送られてきたら空として扱う
function input($key)
{
    $v = $_POST[$key] ?? "";
    return is_string($v) ? $v : "";
}

// 写真が大きすぎると、入力内容がまるごと届かない
if (!$_POST && ($_SERVER["CONTENT_LENGTH"] ?? 0) > 0) {
    back("size");
}

// 合言葉を確認する
$check = check_password(input("password"));
if ($check !== "ok") {
    back($check);
}

// ファイルを開いて、書き終わるまで他の人は待ってもらう
$fp = fopen($file, "c+");
if (!$fp) {
    exit("保存できません。data フォルダの書き込み権限を確認してください。");
}
flock($fp, LOCK_EX);

if (input("action") === "delete") {
    // 消す行以外を読み込んで、書き直す
    $keep = [];
    while (($row = fgetcsv($fp, null, ",", '"', "")) !== false) {
        if (count($row) !== 4 && count($row) !== 5) continue;
        if ($row[0] !== input("date")) {
            $keep[] = $row;
        } elseif (is_photo_name($row[4] ?? "")) {
            @unlink(__DIR__ . "/data/" . $row[4]); // 写真も一緒に消す
        }
    }
    ftruncate($fp, 0);
    rewind($fp);
    foreach ($keep as $row) fputcsv($fp, $row, ",", '"', "");
    $result = "deleted";
} else {
    // 改行や余分な空白をまとめて、文字数をそろえる
    $category = input("category");
    $title = mb_substr(trim(preg_replace('/\s+/u', " ", input("title")) ?? ""), 0, 40);
    $body = mb_substr(trim(preg_replace('/\s+/u', " ", input("body")) ?? ""), 0, 200);

    if ($title === "" || !in_array($category, $categories, true)) {
        fclose($fp);
        back("input");
    }

    // 写真があれば確かめて保存する
    [$status, $photo] = save_photo($_FILES["photo"] ?? null);
    if ($status !== "ok") {
        fclose($fp);
        back($status);
    }

    // CSVの末尾に1行追加
    fseek($fp, 0, SEEK_END);
    fputcsv($fp, [date("c"), $category, $title, $body, $photo], ",", '"', "");
    $result = "saved";
}

flock($fp, LOCK_UN);
fclose($fp);
back($result);
