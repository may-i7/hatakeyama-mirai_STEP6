<?php
// === ここからバックエンドの処理（1行目から書く） ===>
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

// a) POST メソッドで送信されたデータを受け取る
$name = $_POST['name'] ?? '';
$companyName = $_POST['companyName'] ?? '';
$email = $_POST['email'] ?? '';
$age = $_POST['age'] ?? '';
$message = $_POST['message'] ?? '';

// b) 入力されていない項目があればエラーを表示するための簡易チェック
if ($name === '' || $companyName === '' || $email === '' || $age === '' || $message === '') {
    echo 'エラー:すべての項目に入力してください。<br>';
    echo '<a href="contact.php">戻る</a>';
    exit;
}
// === ここまでがバックエンドの処理 ===
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>お問い合わせフォーム - 確認画面</title>
    <style>
        /* テーブルの枠線を３PXの黒い実践にする　*/
        table.contact-table {
            border-collapse: separate; /* 線の重なりを分離して二重線にする */
            border-spacing: 1; /* 隙間をなくす */
            border: 3px inset #ccc; /* または標準の枠線スタイル */
        }
        table.contact-table th,
        table.contact-table td {
            border: 1px solid black;
            padding: 3px;
        }
    </style>
</head>
<body>
    <!-- ヘッダー（お問い合わせフォームの見出し） -->
     <header>
        <h2>お問い合わせフォーム - 確認画面</h2>
     </header>

     <div class="container">
        <!-- サイドバー（リンクリスト） -->
        <aside class="sidebar">
            <ul>
                <li><a href="#">トップページ</a></li>
                <li><a href="#">人気投票</a></li>
                <li><a href="#">エンジニアおすすめ商品</a></li>
                <li><a href="#">エンジニアおすすめ記事</a></li>
                <li><a href="#">投稿ページ</a></li>
            </ul>
        </aside>

        <!-- メインコンテンツ（確認画面） -->
        <main>
            <!-- f) データをsend.phpに渡すためにaction="send.php"に設定 -->
            <form action="send.php" method="POST">
                <!-- d) 受けっと多データをテーブル形式で表示する -->
                <table class="contact-table">
                    <tr>
                        <th>お名前</th>
                        <td>
                            <!-- e)HTMLの特殊文字をエスケープする処理 -->
                            <?php echo htmlspecialchars($_POST['name'],ENT_QUOTES, 'UTF-8'); ?>
                            <!-- 送信ボタン押したときにデータを次のsend.phpへ引き渡すための隠しデータ　-->
                            <input type="hidden" name="name" value="<?php echo htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8'); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th>会社名</th>
                        <td>
                            <?php echo htmlspecialchars($_POST['companyName'],ENT_QUOTES, 'UTF-8'); ?>
                            <input type="hidden" name="companyName" value="<?php echo htmlspecialchars($_POST['companyName'], ENT_QUOTES, 'UTF-8'); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th>メールアドレス</th>
                        <td>
                            <?php echo htmlspecialchars($_POST['email'],ENT_QUOTES, 'UTF-8'); ?>
                            <input type="hidden" name="email" value="<?php echo htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8'); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th>年齢</th>
                        <td>
                            <?php echo htmlspecialchars($_POST['age'],ENT_QUOTES, 'UTF-8'); ?>
                            <input type="hidden" name="age" value="<?php echo htmlspecialchars($_POST['age'], ENT_QUOTES, 'UTF-8'); ?>">
                        </td>
                    </tr>
                    <tr>
                        <th>お問い合わせ内容</th>
                        <td>
                             <!-- 改行を反映させるために　nl2br　を使用しています -->
                              <?php echo nl2br(htmlspecialchars($_POST['message'], ENT_QUOTES, 'UTF-8')); ?>
                              <input type="hidden" name="message" value="<?php echo htmlspecialchars($_POST['message'], ENT_QUOTES, 'UTF-8'); ?>">
                        </td>
                    </tr>
                </table>
                <div class="submit-btn" style="margin-top: 10px;">
                    <!-- 送信ボタン -->
                    <input type="submit" value="送信">
                    <!-- 戻るボタン -->
                    <input type="button" value="戻る" onclick="history.back();">
                </div>
            </form>
       </main>
     </div>
     
     <!-- フッター（背景色が変わるボタン）　-->
    
     <!-- JavaScriptの読み込み　-->
     <script src="style.js"></script>
</body>
</html> 
    