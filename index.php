<?php
require __DIR__ . "/functions.php";
$news = load_news();

// [写真の番号, 名前, 値段, ひとこと]
$menuList = [
    ["01", "さばめし", "980", ""], ["02", "タレ", "980", ""], ["11", "海苔", "1,050", ""], ["03", "温玉タレ", "1,100", ""],
    ["07", "納豆", "1,100", ""], ["06", "キムチ", "1,130", ""], ["08", "マヨ玉", "1,130", ""], ["09", "ネギ", "1,130", ""],
    ["10", "バター", "1,130", ""], ["05", "炙りチーズ", "1,180", ""], ["13", "紀州南高梅", "1,180", ""], ["14", "自家製旨辛ソース", "1,180", ""],
    ["04", "温玉鶏むね", "1,370", ""],
];
$nav = ["news" => "お知らせ", "concept" => "こだわり", "making" => "調理風景", "menu" => "お品書き", "how" => "食べ方", "shop" => "店舗情報"];
$insta = "https://www.instagram.com/ryoutenisaba";
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>さばめし専門店 リョウテにサバ | 荻窪</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Zen+Old+Mincho:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . "/style.css") ?>">
    <script>document.documentElement.classList.add('js');</script>
</head>

<body id="top">

    <!-- 最初に開いたときの画面 -->
    <div class="splash" aria-hidden="true">
        <div class="splash-main">
            <img class="splash-logo" src="images/badge-large.webp" alt="">
        </div>
    </div>

    <header class="topbar" id="topbar">
        <nav>
            <?php $i = 0; foreach ($nav as $id => $label): ?>
                <?php if ($i++ === 3): ?><a class="topbar-logo" href="#top"><img src="images/badge.png" alt="トップへ"></a><?php endif; ?>
                <a href="#<?= $id ?>"><?= $label ?></a>
            <?php endforeach; ?>
        </nav>
    </header>

    <div class="hero">
        <div class="slides">
            <div class="slide s1"><img src="images/p-bowl.jpg" alt="こんがり焼いたさばをのせた、さばめし"></div>
            <div class="slide s2"><img src="images/shop-grill.jpg" alt="網の上で焼いているさば"></div>
            <div class="slide s3"><img src="images/p-plate.jpg" alt="焼き上がったさば"></div>
            <div class="slide s4"><img src="images/p-spread.jpg" alt="さばめしと定食が並んだ食卓"></div>
        </div>
        <div class="smoke" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
        <div class="embers" aria-hidden="true"><?php for ($i = 0; $i < 14; $i++): ?><i></i><?php endfor; ?></div>

        <div class="hero-side">
            <h1><img src="images/badge.png" alt="さばめし専門店 リョウテにサバ"></h1>
            <p>荻窪駅南口 徒歩1分</p>
            <nav>
                <?php foreach ($nav as $id => $label): ?><a href="#<?= $id ?>"><?= $label ?></a><?php endforeach; ?>
            </nav>
        </div>
        <p class="hero-copy"><span>香ばしさまで、</span><span>ごちそう。</span></p>
        <a class="scroll" href="#news">下へ</a>
    </div>

    <main>
        <section class="news" id="news">
            <h2>お知らせ</h2>
            <ul>
                <?php if (!$news): ?>
                    <li><a href="#shop"><time>定休日</time><span>毎週金曜日はお休みをいただきます。</span></a></li>
                    <li><a href="#shop"><time>場所</time><span>荻窪駅南口から徒歩1分です。</span></a></li>
                <?php else: ?>
                    <?php foreach (array_slice($news, 0, 3) as $i => $n): ?>
                        <li><a href="read.php#n<?= count($news) - $i ?>"><time><?= h(date("Y.n.j", strtotime($n["date"]))) ?></time><span><em class="tag"><?= h($n["category"]) ?></em><?= h($n["title"]) ?><?php if (is_photo_name($n["photo"])): ?><img class="news-thumb" src="photo.php?f=<?= h($n["photo"]) ?>" alt=""><?php endif; ?></span></a></li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
            <?php if (count($news) > 3): ?><a class="news-all" href="read.php">一覧を見る</a><?php endif; ?>
        </section>

        <section class="story" id="concept">
            <div class="story-in reveal">
                <h2 class="vert">こだわり</h2>
                <div>
                    <p class="lead">骨は一本ずつ、全て抜いています。<br>だから、気にせずかき込める。</p>
                    <p>ノルウェー産の肉厚なさばを秘伝のタレに漬け込み、<br>焼き上げて、仕上げにバーナーで炙ります。<br>栄養が偏りがちな今だからこそ、<br>たんぱく質をしっかり摂れるさばを、ごはんと一緒に。</p>
                    <a class="more" href="#making">調理風景を見る</a>
                </div>
                <span class="mark" aria-hidden="true">鯖</span>
            </div>
            <figure class="wide right reveal photo"><img src="images/shop-saba-rack.jpg" alt="焼き上がって網に並んださば" loading="lazy"></figure>
        </section>

        <section class="story" id="making">
            <div class="story-in reveal">
                <h2 class="vert">調理風景</h2>
                <div>
                    <p class="lead">漬けて、焼いて、炙る。<br>一杯ずつ、仕上げます。</p>
                    <dl>
                        <dt>お米</dt><dd>当日精米した新潟県産「粒張米コシヒカリ」を、ガスで炊いています。</dd>
                        <dt>特製醤油だれ</dt><dd>醤油と野菜の旨みを活かしたたれ。普通と辛口の2種類。</dd>
                        <dt>栄養</dt><dd>さばは、たんぱく質、DHA、EPA、ビタミンB12、ビタミンDを含む魚です。</dd>
                    </dl>
                </div>
                <span class="mark" aria-hidden="true">手仕事</span>
            </div>
            <ol class="steps reveal stagger">
                <li><div class="photo"><img src="images/shop-raw.jpg" alt="網に並べた焼く前のさば" loading="lazy"></div><h3><b>一</b>並べる</h3><p>タレに漬け込んだ身を、網に並べます。</p></li>
                <li><div class="photo"><img src="images/shop-grill.jpg" alt="網で焼いているさば" loading="lazy"></div><h3><b>二</b>焼く</h3><p>余分な脂を落としながら焼き上げます。</p></li>
                <li><div class="photo"><img src="images/shop-saba-rack.jpg" alt="焼き上がったさば" loading="lazy"></div><h3><b>三</b>焼き上がり</h3><p>皮はパリッと、身はふっくら。</p></li>
                <li><div class="photo"><img src="images/saba-cooking.jpg" alt="丼に盛り付けているところ" loading="lazy"></div><h3><b>四</b>盛り付け</h3><p>炊きたてのごはんに、のせて完成。</p></li>
            </ol>
        </section>

        <section class="story" id="menu">
            <div class="story-in reveal">
                <h2 class="vert">お品書き</h2>
                <div>
                    <p class="lead">今日は、どの一杯にしますか。</p>
                    <p>そのままでも、のせて混ぜても。<br>ご飯は大・中・小からお選びいただけます。</p>
                </div>
                <span class="mark" aria-hidden="true">献立</span>
            </div>
            <figure class="wide left reveal photo"><img src="images/p-spread.jpg" alt="さばめしと定食が並んだ食卓" loading="lazy"></figure>

            <ul class="menu-grid">
                <?php foreach ($menuList as [$no, $name, $price, $word]): ?>
                    <li class="reveal">
                        <div class="dish"><img src="images/cut-<?= $no ?>.webp" alt="<?= h($name) ?>のさばめし" width="760" height="540" loading="lazy"></div>
                        <?php if ($word): ?><small><?= h($word) ?></small><?php endif; ?>
                        <h3><?= h($name) ?></h3>
                        <p><?= $price ?><span>円</span></p>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="note">このほか、温玉さばめし 1,100円 / 特盛(320g)は+120円<br>価格は全て税込です。</p>

            <div class="set reveal">
                <div class="photo"><img src="images/p-teishoku.jpg" alt="焼きさばとごはんと汁物の定食" loading="lazy"></div>
                <div>
                    <h3>さば定食</h3>
                    <p class="price">980<span>円から</span></p>
                    <p>焼きさばをそのまま味わいたい日に。<br>塩とタレからお選びいただけます。</p>
                </div>
            </div>
            <p class="drinks reveal">お飲みもの<br><span>缶ビール(サッポロ黒ラベル) 350円</span><span>角ハイボール 350円</span><span>レモンサワー 300円</span><span>お茶割り 300円</span></p>
        </section>

        <section class="story" id="how">
            <div class="story-in reveal">
                <h2 class="vert">食べ方</h2>
                <div>
                    <p class="lead">混ぜるほど、おいしくなる。</p>
                    <ol class="how">
                        <li><h3>まず混ぜる</h3><p>さばを切るようにほぐして、全体をしっかり混ぜます。</p></li>
                        <li><h3>特製醤油だれ</h3><p>卓上のたれを少しずつ加えて好みの味に。かけすぎにはご注意を。</p></li>
                        <li><h3>トッピング</h3><p>半分ほど食べたら、トッピングを混ぜて。自分だけの組み合わせを探してください。</p></li>
                    </ol>
                </div>
                <span class="mark" aria-hidden="true">作法</span>
            </div>
            <figure class="wide right reveal photo"><img src="images/p-bowl.jpg" alt="ごまをふった焼きさばのさばめし" loading="lazy"></figure>
        </section>

        <section class="story" id="shop">
            <div class="story-in reveal">
                <h2 class="vert">店舗情報</h2>
                <div>
                    <p class="lead">さばめし専門店 リョウテにサバ</p>
                    <p>〒167-0051 東京都杉並区荻窪5-23-12 オキビル 1F<br>JR・丸ノ内線 荻窪駅 南口 徒歩1分</p>
                    <p>月〜木: 11:30〜15:00(L.O. 14:30) / 17:30〜22:00(L.O. 21:30)<br>土日祝: 11:30〜19:30(L.O. 19:00)<br>定休日: 毎週金曜日</p>
                    <p class="rating">Googleマップの評価 <strong>4.4</strong> (181件・2026年11月26日時点)</p>
                    <a class="more" href="tel:0345000540">電話する 03-4500-0540</a>
                    <a class="more" href="<?= $insta ?>" target="_blank" rel="noopener">Instagramを見る</a>
                </div>
                <span class="mark" aria-hidden="true">荻窪</span>
            </div>
            <div class="shop-photos reveal stagger">
                <div class="photo"><img src="images/shop-exterior.jpg" alt="店舗の外観" loading="lazy"></div>
                <div class="photo"><img src="images/shop-interior.jpg" alt="店内の様子" loading="lazy"></div>
                <div class="photo"><img src="images/manager.jpg" alt="カウンターで笑顔の店長" loading="lazy"></div>
            </div>
            <iframe title="リョウテにサバの地図" src="https://www.google.com/maps?q=東京都杉並区荻窪5-23-12&output=embed" loading="lazy"></iframe>
        </section>
    </main>

    <footer>
        <img src="images/badge.png" alt="">
        <p><?php foreach ($nav as $id => $label): ?><a href="#<?= $id ?>"><?= $label ?></a><?php endforeach; ?></p>
        <p>© さばめし専門店 リョウテにサバ  </p>
    </footer>

    <a class="page-top" href="#top" aria-label="上へ戻る"></a>
    <div class="bottom-bar"><a href="#news">お知らせ</a><a href="#menu">お品書き</a><a href="tel:0345000540">電話する</a></div>

    <script>
        (function () {
            var root = document.documentElement;
            // スクロール位置でヘッダーと「上へ戻る」を出し入れする
            function toggle() {
                root.classList.toggle('scrolled', window.scrollY > window.innerHeight * 0.75);
            }
            window.addEventListener('scroll', toggle, { passive: true });
            toggle();

            // 画面に入ったら、ふわっと表示する
            var targets = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window)) { root.classList.remove('js'); return; }
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
                });
            }, { rootMargin: '0px 0px -12% 0px' });
            targets.forEach(function (t) { io.observe(t); });
        })();
    </script>
</body>

</html>
