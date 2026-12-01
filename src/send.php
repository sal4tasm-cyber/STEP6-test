<?php
    if($_SERVER["REQUEST_METHOD"] !== "POST"){
        header("Location: contact.php");
        exit();
    }
    
    $name = $_POST['name']??'';
    $companyName = $_POST['companyName']??'';
    $email = $_POST['email']??'';
    $age = $_POST['age']??'';
    $message = $_POST['message']??'';

    $to = "test@gmail.com";
    $subject = "お問い合わせがありました";
    $body = "お名前: {$name}\n会社名: {$companyName}\nメール: {$email}\n年齢: {$age}\nお問い合わせ内容:\n{$message}";
    $headers = "From: {$email}";

    $isSent = mail($to, $subject, $body, $headers);
    ?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム - 送信完了画面</title>
</head>
<body>

<header>
    <h1>お問い合わせフォーム - 送信完了画面</h1>
</header>

<p>
    <?php
    if($isSent){
       echo 'お問い合わせフォームが送信されました。ありがとうございます！';
    }else{
        echo 'メールの送信に失敗しました。時間をおいて再度お試しください。';
    }
    ?>
</p>

<nav>
    <ul>
        <li><a href="contact.php">お問い合わせフォームに戻る</a></li>
    </ul>
</nav>
</html>
</body>

