<?php // 投稿1件分の表示($v を受け取る) ?>
<article class="voice-card">
    <span class="voice-tag"><?= h($v["point"]) ?></span>
    <span class="voice-stars" aria-label="星<?= (int)$v["star"] ?>"><?= str_repeat("★", (int)$v["star"]) . str_repeat("☆", 5 - (int)$v["star"]) ?></span>
    <h3><?= h($v["menu"]) ?></h3>
    <?php if ($v["comment"] !== ""): ?>
        <p><?= h($v["comment"]) ?></p>
    <?php endif; ?>
    <small class="voice-meta"><?= h(date("Y年n月j日", strtotime($v["date"]))) ?></small>
</article>
