<?php
require __DIR__ . "/functions.php";
$voices = load_voices();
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
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@500;700;900&family=Zen+Maru+Gothic:wght@500;700;900&family=Poppins:wght@500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- 1. ヒーロー -->
    <header class="hero">
        <a class="hero-insta" href="https://www.instagram.com/ryoutenisaba" target="_blank" rel="noopener"><svg
                viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <rect x="3" y="3" width="18" height="18" rx="5" />
                <circle cx="12" cy="12" r="4" />
                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
            </svg>Instagram</a>
        <div class="hero-inner">
            <img class="hero-logo" src="images/logo-white.png" alt="さばめし専門店 リョウテにサバ 荻窪本店">
            <p class="catch">気軽に美味しく体に良いものを</p>
            <h1>「さばめし」を<br>これからの新常識に。</h1>
            <p class="lead">荻窪駅南口 徒歩1分 ／ 980円(税込)から</p>
            <div class="btns">
                <a class="btn" href="#menu">メニューを見る</a>
                <a class="btn btn-sub" href="tel:0345000540">電話する</a>
                <a class="btn btn-sub" href="#post">声を投稿する</a>
            </div>
        </div>
    </header>

    <!-- 2. コンセプト -->
    <section class="concept">
        <div class="concept-hero">
            <img src="https://images.pexels.com/photos/1414651/pexels-photo-1414651.jpeg?auto=compress&cs=tinysrgb&w=1600"
                alt="新鮮な野菜に囲まれた木のテーブル">
            <div class="concept-card">
                <p class="eyebrow">CONCEPT</p>
                <h2>からだを<br>気軽に整える。</h2>
                <p><span class="nb">栄養が偏りがちな現代だからこそ、</span><span class="nb">たんぱく質をしっかり摂れるさばを</span><span
                        class="nb">骨を気にせず、</span><span class="nb">ごはんと一緒にさっと食べられる</span><span class="nb">一杯にしました。</span>
                </p>
            </div>
        </div>
    </section>

    <!-- 2.5 SCENE(写真で雰囲気を伝える) -->

    <!-- 3. 選ばれる理由 -->
    <section class="points">
        <p class="eyebrow">POINT</p>
        <ol>
            <li>
                <span class="num">01</span>
                <div>
                    <h3>骨は一本ずつ全て抜いています</h3>
                    <p>食べやすいので、さっと食事を済ませたい日にも向いています。</p>
                </div>
                <img class="point-icon" src="images/deco-fish3.png" alt="">
            </li>
            <li>
                <span class="num">02</span>
                <div>
                    <h3>さばの栄養</h3>
                    <p>たんぱく質、DHA、EPA、ビタミンB12、ビタミンDを含む魚です。</p>
                </div>
                <img class="point-icon" src="images/deco-card.png" alt="">
            </li>
            <li>
                <span class="num">03</span>
                <div>
                    <h3>筋トレとの相性も抜群</h3>
                    <p>鶏むね肉や温玉を組み合わせることで、さらに高いたんぱく質が摂れます。</p>
                </div>
                <img class="point-icon" src="images/deco-muscle.png" alt="">
            </li>
            <li>
                <span class="num">04</span>
                <div>
                    <h3>ご飯は大・中・小から選べます</h3>
                    <p>その日の食欲やトレーニングの量に合わせて調整できます。</p>
                </div>
                <img class="point-icon" src="images/deco-bowl.svg" alt="">
            </li>
        </ol>
    </section>

    <!-- 5. メニュー(写真の壁) -->
    <section class="menu" id="menu">
        <p class="eyebrow">MENU</p>
        <h2 class="section-title">メニュー</h2>
        <div class="menu-stage">
            <div class="menu-marquee">
                <ul class="menu-row">
                    <li>
                        <img src="images/saba-01.jpg" alt="さばめし">
                        <div class="menu-info">
                            <h3>さばめし</h3>
                            <p>980円</p>
                        </div>
                    </li>
                    <li>
                        <img src="images/saba-02.jpg" alt="タレのさばめし">
                        <div class="menu-info">
                            <h3>タレ</h3>
                            <p>980円</p>
                        </div>
                    </li>
                    <li>
                        <img src="images/saba-11.jpg" alt="海苔のさばめし">
                        <div class="menu-info">
                            <h3>海苔</h3>
                            <p>1,050円</p>
                        </div>
                    </li>
                    <li>
                        <img src="images/saba-03.jpg" alt="温玉タレのさばめし">
                        <div class="menu-info">
                            <h3>温玉タレ</h3>
                            <p>1,100円</p>
                        </div>
                    </li>
                    <li>
                        <img src="images/saba-07.jpg" alt="納豆のさばめし">
                        <div class="menu-info">
                            <h3>納豆</h3>
                            <p>1,100円</p>
                        </div>
                    </li>
                    <li>
                        <img src="images/saba-06.jpg" alt="自家製キムチのさばめし">
                        <div class="menu-info">
                            <h3>キムチ</h3>
                            <p>1,130円</p>
                        </div>
                    </li>
                </ul>
                <ul class="menu-row menu-row-rev">
                    <li>
                        <img src="images/saba-08.jpg" alt="マヨ玉のさばめし">
                        <div class="menu-info">
                            <h3>マヨ玉</h3>
                            <p>1,130円</p>
                        </div>
                    </li>
                    <li>
                        <img src="images/saba-09.jpg" alt="ネギのさばめし">
                        <div class="menu-info">
                            <h3>ネギ</h3>
                            <p>1,130円</p>
                        </div>
                    </li>
                    <li>
                        <img src="images/saba-10.jpg" alt="バターのさばめし">
                        <div class="menu-info">
                            <h3>バター</h3>
                            <p>1,130円</p>
                        </div>
                    </li>
                    <li>
                        <img src="images/saba-05.jpg" alt="炙りチーズのさばめし">
                        <div class="menu-info">
                            <h3>炙りチーズ</h3>
                            <p>1,180円</p>
                        </div>
                    </li>
                    <li>
                        <img src="images/saba-13.jpg" alt="紀州南高梅のさばめし">
                        <div class="menu-info">
                            <h3>紀州南高梅</h3>
                            <p>1,180円</p>
                        </div>
                    </li>
                    <li>
                        <img src="images/saba-04.jpg" alt="温玉鶏むねのさばめし">
                        <div class="menu-info">
                            <h3>温玉鶏むね</h3>
                            <p>1,370円</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <div class="menu-notes">
            <p class="note">価格は全て税込です。ご飯は大・中・小から選べます。</p>
            <p class="note">ドリンク: 缶ビール(サッポロ黒ラベル)350円 / 角ハイボール350円 / レモンサワー300円 / お茶割り300円</p>
        </div>
    </section>

    <!-- 6. 食べ方 -->
    <section class="how">
        <div class="how-visual">
            <img class="how-flower hf-a" src="images/flower-orange.svg" alt="" aria-hidden="true">
            <img class="how-flower hf-b" src="images/flower-salmon.svg" alt="" aria-hidden="true">
            <img class="how-bowl" src="images/saba-watercolor.webp" alt="さばめしのイラスト">
        </div>
        <div class="how-body">
            <p class="eyebrow">HOW TO EAT</p>
            <h2 class="section-title">さばめしの食べ方</h2>
            <ol>
                <li>
                    <span class="big">1</span>
                    <div>
                        <h3>まず混ぜる</h3>
                        <p>鯖を切るようにほぐして、全体をしっかり混ぜます。混ぜるほど美味しくなります。</p>
                    </div>
                </li>
                <li>
                    <span class="big">2</span>
                    <div>
                        <h3>特製醤油だれ</h3>
                        <p>卓上の特製醤油だれを、少しずつ加えて好みの味に。かけすぎには注意です。</p>
                    </div>
                </li>
                <li>
                    <span class="big">3</span>
                    <div>
                        <h3>トッピング</h3>
                        <p>半分ほど食べたら、トッピングを混ぜます。自分だけの組み合わせを探してみてください。</p>
                    </div>
                </li>
            </ol>
        </div>
    </section>

    <!-- 7. 素材のこだわり -->
    <section class="material">
        <div class="material-photo"><img src="images/shop-salt.jpg" alt="さばの下ごしらえをしている手元"></div>
        <div class="material-text">
            <p class="eyebrow">MATERIAL</p>
            <h2 class="section-title">素材のこだわり</h2>
            <dl>
                <dt>お米</dt>
                <dd>当日精米した新潟県産「粒張米コシヒカリ」を、ガスで炊いています。独特の甘みとモチモチ感が、さばとよく合います。</dd>
                <dt>さば</dt>
                <dd>肉厚で脂の乗った、ノルウェー産のさばを使っています。秘伝のタレに漬け込み、余分な脂を落として焼き上げ、仕上げにガスバーナーで炙ります。皮はパリッと、身はふっくらです。</dd>
                <dt>特製醤油だれ</dt>
                <dd>醤油と野菜の旨みを活かした醤油だれです。普通と辛口の2種類を用意しています。</dd>
            </dl>
        </div>
    </section>

    <!-- 素材のふるさと -->
    <!-- 8. お客様の声 -->
    <section class="voices" id="voices">
        <p class="eyebrow">VOICE</p>
        <h2 class="section-title">お客様の声</h2>
        <div class="voice-rating">
            <span class="vr-label">Googleマップの評価</span>
            <strong>4.4</strong>
            <span class="vr-stars" aria-hidden="true">★★★★☆</span>
            <span class="vr-count">(181件)</span>
        </div>
        <?php if (isset($_GET["thanks"])): ?>
            <p class="thanks">投稿ありがとうございました!</p>
        <?php endif; ?>

        <?php if (!$voices): ?>
            <p class="voice-empty">サイトに届いた声は、まだありません。最初の1件をお待ちしています。</p>
        <?php else: ?>
            <p class="voice-count">このサイトに届いた声 <?= count($voices) ?>件(新しい順に4件まで表示)</p>
            <div class="voice-grid">
                <?php foreach (array_slice($voices, 0, 4) as $v): ?>
                    <?php include __DIR__ . "/voice-card.php"; ?>
                <?php endforeach; ?>
            </div>
            <a class="voice-link" href="read.php">すべての声を見る →</a>
        <?php endif; ?>

        <form class="voice-form" id="post" action="write.php" method="post">
            <h3>あなたの声を聞かせてください</h3>
            <label class="field">食べたメニュー
                <select name="menu" required>
                    <option value="">選んでください</option>
                    <?php foreach ($menus as $m): ?>
                        <option value="<?= h($m) ?>"><?= h($m) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <fieldset>
                <legend>満足度</legend>
                <div class="stars">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" name="star" id="star<?= $i ?>" value="<?= $i ?>" required>
                        <label for="star<?= $i ?>" title="星<?= $i ?>">★</label>
                    <?php endfor; ?>
                </div>
            </fieldset>
            <fieldset>
                <legend>よかったところ</legend>
                <div class="chips">
                    <?php foreach ($points as $p): ?>
                        <label><input type="radio" name="point" value="<?= h($p) ?>" required><span><?= h($p) ?></span></label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
            <label class="field">ひとこと(任意・100文字まで)
                <textarea name="comment" rows="3" maxlength="100" placeholder="お名前や連絡先は書かないでください"></textarea>
            </label>
            <button class="btn" type="submit">投稿する</button>
        </form>

        <a class="voice-link" href="https://www.google.com/maps/search/リョウテにサバ+荻窪" target="_blank"
            rel="noopener">Googleマップで口コミを見る →</a>
        <p class="note">※評価4.4はGoogleマップ(2026年11月26日時点)。このページは学習課題として作成しています。</p>
    </section>

    <!-- 9. Instagram -->
    <section class="insta">
        <img class="deco w-a" src="images/deco-fish2.png" alt="">
        <img class="deco w-b" src="images/deco-fish4.png" alt="">
        <span class="spark w-s1">✦</span><span class="spark w-s2">✦</span>
        <h2>日々のさばめしを、<br>Instagramで。</h2>
        <p>新メニューや日々のさばめしを、投稿しています。</p>
        <a class="btn btn-dark" href="https://www.instagram.com/ryoutenisaba" target="_blank"
            rel="noopener">@ryoutenisaba を見る</a>
    </section>

    <!-- 10. 店舗情報 -->
    <section class="shop" id="shop">
        <p class="eyebrow">SHOP</p>
        <h2 class="section-title">店舗情報</h2>
        <div class="shop-grid">
            <div class="shop-photos"><img class="shop-photo" src="images/shop-exterior.jpg" alt="店舗の外観"><img
                    class="shop-photo" src="images/shop-interior.jpg" alt="店内の様子"></div>
            <dl>
                <dt>店名</dt>
                <dd>さばめし専門店 リョウテにサバ</dd>
                <dt>住所</dt>
                <dd>〒167-0051 東京都杉並区荻窪5-23-12 オキビル 1F</dd>
                <dt>アクセス</dt>
                <dd>JR・丸ノ内線 荻窪駅 南口 徒歩1分</dd>
                <dt>営業時間</dt>
                <dd>
                    月〜木: 11:30〜15:00(L.O. 14:30) / 17:30〜22:00(L.O. 21:30)<br>
                    土日祝: 11:30〜19:30(L.O. 19:00)
                </dd>
                <dt>定休日</dt>
                <dd>毎週金曜日</dd>
                <dt>電話</dt>
                <dd><a href="tel:0345000540">03-4500-0540</a></dd>
            </dl>
        </div>
        <iframe title="リョウテにサバの地図" src="https://www.google.com/maps?q=東京都杉並区荻窪5-23-12&output=embed"
            loading="lazy"></iframe>
    </section>

    <footer>
        <img class="badge" src="images/badge.png" alt="リョウテにサバ さばめし専門店">
        <p>© さばめし専門店 リョウテにサバ</p>
    </footer>

    <!-- スマホ用の固定ボタン -->

    <div class="bottom-bar">
        <a class="to-menu" href="#menu">メニュー</a>
        <a class="tel" href="tel:0345000540">電話する</a>
    </div>

    <script>
        (function () {
            if (!('IntersectionObserver' in window)) return;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            var targets = document.querySelectorAll(
                '.eyebrow, .section-title, .concept-text, .points li, .how li, .material-photo, .material-text, .voices li, .insta h2, .shop-grid, .scene-grid figure, .origin-grid figure'
            );
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
                });
            }, { threshold: 0.12 });
            targets.forEach(function (el, n) {
                el.classList.add('reveal');
                io.observe(el);
            });
        })();
    </script>
    <script>
        (function () {
            var m = document.querySelector('.menu-marquee');
            if (!m || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            m.querySelectorAll('.menu-row').forEach(function (row) {
                Array.prototype.slice.call(row.children).forEach(function (li) {
                    var c = li.cloneNode(true);
                    c.setAttribute('aria-hidden', 'true');
                    row.appendChild(c);
                });
            });
            m.classList.add('is-marquee');
        })();
    </script>
</body>

</html>