<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>お問い合わせフォーム</title>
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
        <h2>お問い合わせフォーム</h2>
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

        <!-- メインコンテンツ（入力フォーム） -->
        <main>
            <form action="confirm.php" method="POST">
            <table class="contact-table" border="1">
                    <tr>
                        <th>お名前</th>
                        <td><input type="text" name="name" id="name" size="40"></td>
                    </tr>
                    <tr>
                        <th>会社名</th>
                        <td><input type="text" name="companyName" id="companyName" size="40"></td>
                    </tr>
                    <tr>
                        <th>メールアドレス</th>
                        <td><input type="text" name="email" id="email" size="40"></td>
                    </tr>
                    <tr>
                        <th>年齢</th>
                        <td><input type="text" name="age" id="age" size="40"></td>
                    </tr>
                    <tr>
                        <th>お問い合わせ内容</th>
                        <td><textarea name="message" id="message" row="20" cols="50"></textarea></td>
                    </tr>
            </table>    
                <div class="submit-btn">
                    <input type="submit" value="送信">
                </div>
            </form>
       </main>
     </div>
     
     <!-- フッター（背景色が変わるボタン）　-->
     <footer>
        <button id="colorChangeBtn">押してみてね！</button>
     </footer>

     <!-- JavaScriptの読み込み　-->
     <script src="style.js"></script>
</body>
</html> 
    