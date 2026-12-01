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

        $errors = [];

        //バリテーション
        if(empty($name)){
            $errors[] = "お名前を入力してください。";
        }if(empty($companyName)){
            $errors[] = "会社名を入力してください。";
        }if(empty($email)){
            $errors[] = "メールアドレスを入力してください。";
        }if(empty($age)){
            $errors[] = "年齢を入力してください。";
        }if(empty($message)) {
            $errors[] = "お問い合せ内容を入力してください。";
        }

 ?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム - 確認画面</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h2>お問い合わせフォーム - 確認画面</h2>
</header>

<div class="container">
<div id="sidebar">
    <ul>
        <li><a href="#section1">トップページ</a></li>
        <li><a href="#section2">人気投稿</a></li>
        <li><a href="#section3">エンジニアおすすめ商品</a></li>
        <li><a href="#section4">エンジニアおすすめ記事</a></li>
        <li><a href="#section4">投稿ページ</a></li>

    </ul>
    </div>

    <div class="main-content">

    <?php if (!empty($errors)): ?>
        <!-- エラーがある場合　-->
         <?php foreach ($errors as $error): ?>
            <p style="color: red;"><?php echo $error; ?></p>
         <?php endforeach; ?>
         <p><button type="button" onclick="history.back()">戻る</button></p>

    <?php else: ?>
    
        <!-- エラーがない場合　（正常な確認画面）　-->

        <table border="3">
            <tr>
               <th>お名前</th>
               <td><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>

               <tr>
               <th>会社名</th>
               <td><?php echo htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>

            <tr>
               <th>メールアドレス</th>
               <td><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>

            <tr>
               <th>年齢</th>
               <td><?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>

            <tr>
               <th>お問い合わせ内容</th>
               <td><?php echo nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')); ?></td>
            </tr>
        </table>
    
<form action="send.php" method="post">
     <input type="hidden" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
     <input type="hidden" name="companyName" value="<?php echo htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8'); ?>">
     <input type="hidden" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
     <input type="hidden" name="age" value="<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>">
     <input type="hidden" name="message" value="<?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>">
     
   <p style="margin-bottom:3px;"> <input type = "submit" value = "送信"></p>
   <p style="margin-top:0;"><button type="button" onclick="history.back()">戻る</button></p>
</form>
<?php endif; ?>
    </div>
    </div>

<footer>
   <p style="display: none;">横のボタンを押すとfooderの背景色が変わります。</p> 
</footer>

</body>
</html>