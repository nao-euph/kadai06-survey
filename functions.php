<?php
date_default_timezone_set("Asia/Tokyo");

// お知らせの種類(増やしたいときはここに足す)
$categories = ["お知らせ", "臨時休業", "期間限定"];

// 保存先
$file = __DIR__ . "/data/news.csv";

// 画面に出す前に、HTMLの記号を無害な文字に変える
function h($s)
{
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}

// CSVを読んで、新しい順の配列にする
function load_news()
{
    global $file;
    $news = [];
    if (!is_file($file)) return $news;
    $fp = fopen($file, "r");
    flock($fp, LOCK_SH);
    while (($row = fgetcsv($fp, null, ",", '"', "")) !== false) {
        if (count($row) !== 4) continue;
        $news[] = array_combine(["date", "category", "title", "body"], $row);
    }
    flock($fp, LOCK_UN);
    fclose($fp);
    return array_reverse($news);
}

// 合言葉は「暗号化した文字(ハッシュ)」を config.php に入れておく
function password_saved()
{
    $path = __DIR__ . "/config.php";
    $hash = is_file($path) ? (string)(require $path) : "";
    // 暗号化されていない文字が入っている場合は、未設定として扱う
    return password_get_info($hash)["algo"] ? $hash : "";
}

// 合言葉を確認する。結果は "ok" / "pass"(違う) / "locked"(ロック中)
function check_password($input)
{
    $max = 5;            // 何回まで間違えられるか
    $wait = 15 * 60;     // ロックする時間(秒)

    $hash = password_saved();
    if ($hash === "") return "pass";

    // 失敗した時刻を、接続元ごとに記録する
    $fp = fopen(__DIR__ . "/data/login.json", "c+");
    if (!$fp) return "locked"; // 記録できないときは、安全のため受け付けない
    flock($fp, LOCK_EX);       // 同時に何件来ても、1件ずつ確認する
    $log = json_decode(stream_get_contents($fp), true) ?: [];

    $now = time();
    foreach ($log as $k => $times) {
        $log[$k] = array_values(array_filter($times, fn($t) => $t > $now - $wait));
        if (!$log[$k]) unset($log[$k]);
    }

    $who = hash("sha256", $_SERVER["REMOTE_ADDR"] ?? "");
    if (count($log[$who] ?? []) >= $max) {
        $result = "locked";
    } elseif (password_verify($input, $hash)) {
        unset($log[$who]);
        $result = "ok";
    } else {
        $log[$who][] = $now;
        $result = count($log[$who]) >= $max ? "locked" : "pass";
    }

    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($log));
    flock($fp, LOCK_UN);
    fclose($fp);
    return $result;
}
