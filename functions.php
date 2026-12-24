<?php
date_default_timezone_set("Asia/Tokyo");

// 選択肢(メニューが変わったらここを直す)
$menus = ["さばめし", "タレ", "海苔", "温玉タレ", "納豆", "キムチ", "マヨ玉", "ネギ", "バター", "炙りチーズ", "紀州南高梅", "温玉鶏むね"];
$points = ["味", "ヘルシーさ", "ボリューム", "価格", "提供の早さ"];

// 保存先
$file = __DIR__ . "/data/survey.csv";

// 画面に出す前に、HTMLの記号を無害な文字に変える
function h($s)
{
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}

// CSVを読んで、新しい順の配列にする
function load_voices()
{
    global $file;
    $voices = [];
    if (!is_file($file)) return $voices;
    $fp = fopen($file, "r");
    while (($row = fgetcsv($fp, null, ",", '"', "")) !== false) {
        if (count($row) !== 5) continue;
        $voices[] = array_combine(["date", "menu", "star", "point", "comment"], $row);
    }
    fclose($fp);
    return array_reverse($voices);
}
