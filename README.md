# kadai06-survey
さばめし専門店 リョウテにサバのホームページに、「お知らせ」の投稿と表示を追加した学習課題です。

- index.php: お店のページ(お知らせの新着3件を表示)
- post.php: お店の人がお知らせを入力するページ
- write.php: 合言葉と入力を確認して data/news.csv に保存・削除
- read.php: お知らせの一覧
- photo.php: お知らせの写真を表示
- functions.php: 共通の処理

## 使い方
1. config.sample.php を config.php にコピーする
   - 公開サーバーでは、公開フォルダ(public_html)の外に kadai06-secret フォルダを作って置く
2. XAMPPの htdocs に置き、http://localhost/kadai06-survey/make-password.php で合言葉を作り、表示された1行を config.php に貼る
3. http://localhost/kadai06-survey/post.php からお知らせを投稿する

## 安全対策
- 合言葉はそのまま保存せず、ハッシュ化して保存
- ハッシュを入れた config.php は、公開サーバーではURLで開けない場所(公開フォルダの外)に置く
- 5回間違えると、同じ接続元は15分ロック
- 投稿ページへのリンクはお店のページに載せない
- 写真は5MB・3000万画素まで。送る前にブラウザで、保存前にサーバーで長い辺1200pxに縮小
- 写真は中身を確かめてJPEGに作り直し、撮影場所などの情報を消して保存
- config.php と投稿データ(写真を含む)はGitHubに載せない
