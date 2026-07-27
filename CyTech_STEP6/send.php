<?php
// 直接アクセスされたら　contact.php　に戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>お問い合わせフォーム - 送信完了画面</title>
</head>
<body>
    <h1>お問い合わせフォーム - 送信完了画面</h1>

    <?php
    //送信されたか確認して受け取る
    $name = $_POST['name'] ?? ''; 
    $companyName = $_POST['companyName'] ?? ''; 
    $email = $_POST['email'] ?? ''; 
    $age = $_POST['age'] ?? ''; 
    $message = $_POST['message'] ?? ''; 

    // メール送信の設定と実行
    $to = "admin@example.com"; //　管理者アドレス
    $subject = "お問い合わせがありました";
    $body = "お名前: " . $name . "\n" . 
            "会社名: " . $companyName . "\n" . 
            "メールアドレス: " . $email . "\n" . 
            "年齢: " . $age . "\n" . 
            "お問い合わせ内容: " . $message . "\n" . 
    $headers = "From: " . $email;
    // メール送信して、成功したか（true/false）を変数に入れる
    $is_sent = mb_send_mail($to, $subject, $body, $headers);
    // 送信の成否によってメッセージを切り替えて表示
    if ($is_sent) {
        echo '<p>お問い合わせが送信されました。ありがとうございます！</p>';
    } else {
        echo '<p>メールの送信に失敗しました。</p>';
    }
    ?>
    
    <p><a href="contact.php">お問い合わせフォームに戻る</a></p>

    <script src="style.js"></script>
</body>
</html>
    