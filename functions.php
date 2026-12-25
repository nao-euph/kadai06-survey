<?php
date_default_timezone_set("Asia/Tokyo");

// お知らせの種類(増やしたいときはここに足す)
$categories = ["お知らせ", "臨時休業", "期間限定"];

// 写真の制限(変えたいときはここを直す)
const PHOTO_MAX_MB = 5;          // 受け付ける容量の上限
const PHOTO_MAX_SIDE = 1200;     // 保存するときの長い辺(px)
const PHOTO_MAX_PIXELS = 30000000; // 受け付ける画素数の上限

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
        // 写真がないお知らせは4列、あるお知らせは5列
        if (count($row) !== 4 && count($row) !== 5) continue;
        $news[] = array_combine(["date", "category", "title", "body", "photo"], array_pad($row, 5, ""));
    }
    flock($fp, LOCK_UN);
    fclose($fp);
    return array_reverse($news);
}

// 合言葉は「暗号化した文字(ハッシュ)」を config.php に入れておく
// config.php は公開フォルダの外(kadai06-secret)に置く。ないときだけ同じフォルダを見る(自分のパソコン用)
function config_path()
{
    $outside = dirname(__DIR__, 2) . "/kadai06-secret/config.php";
    return is_file($outside) ? $outside : __DIR__ . "/config.php";
}

function password_saved()
{
    $path = config_path();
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

// 保存した写真の名前かどうかを確かめる(それ以外のファイルは扱わない)
function is_photo_name($name)
{
    return preg_match('/\Aphoto-[0-9a-f]{16}\.jpg\z/', $name) === 1;
}

// 送られた写真を確かめて、作り直してから data フォルダに保存する
// 結果は [状態, ファイル名]。状態は "ok" / "size"(大きすぎる) / "image"(画像ではない)
function save_photo($upload)
{
    if (!$upload || is_array($upload["error"])) return ["ok", ""];
    if ($upload["error"] === UPLOAD_ERR_NO_FILE) return ["ok", ""]; // 写真なし
    if ($upload["error"] === UPLOAD_ERR_INI_SIZE || $upload["error"] === UPLOAD_ERR_FORM_SIZE) return ["size", ""];
    if ($upload["error"] !== UPLOAD_ERR_OK || !is_uploaded_file($upload["tmp_name"])) return ["image", ""];
    if ($upload["size"] > PHOTO_MAX_MB * 1024 * 1024) return ["size", ""];

    // ファイル名ではなく中身を見て、JPEGかPNGかを確かめる
    $info = @getimagesize($upload["tmp_name"]);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) return ["image", ""];
    if ($info[0] * $info[1] > PHOTO_MAX_PIXELS) return ["size", ""];

    ini_set("memory_limit", "384M");
    $src = $info[2] === IMAGETYPE_PNG ? @imagecreatefrompng($upload["tmp_name"]) : @imagecreatefromjpeg($upload["tmp_name"]);
    if (!$src) return ["image", ""];

    // 長い辺を PHOTO_MAX_SIDE までに縮めて、新しい画像に描き直す(撮影場所などの情報は残らない)
    $scale = min(1, PHOTO_MAX_SIDE / max($info[0], $info[1]));
    $w = max(1, (int)round($info[0] * $scale));
    $h = max(1, (int)round($info[1] * $scale));
    $img = imagecreatetruecolor($w, $h);
    imagefill($img, 0, 0, imagecolorallocate($img, 255, 255, 255)); // 透明な部分は白にする
    imagecopyresampled($img, $src, 0, 0, 0, 0, $w, $h, $info[0], $info[1]);

    // スマホの縦向き写真が横倒しにならないように直す
    if ($info[2] === IMAGETYPE_JPEG && function_exists("exif_read_data")) {
        $exif = @exif_read_data($upload["tmp_name"]);
        $angle = [3 => 180, 6 => -90, 8 => 90][$exif["Orientation"] ?? 0] ?? 0;
        if ($angle) $img = imagerotate($img, $angle, 0);
    }

    $name = "photo-" . bin2hex(random_bytes(8)) . ".jpg"; // 名前はサーバーが付け直す
    if (!imagejpeg($img, __DIR__ . "/data/" . $name, 85)) return ["image", ""];
    return ["ok", $name];
}
