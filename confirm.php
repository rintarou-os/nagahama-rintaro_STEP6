<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('location: contact.php');
    exit;
} 

$name = htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8');
$companyName = htmlspecialchars($_POST['companyName'] ?? '', ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8');
$age = htmlspecialchars($_POST['age'] ?? '', ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8');

$errors = [];

if ($name === '') {
    $errors[] = 'お名前が入力されていません。';
}

if ($companyName === '') {
    $errors[] = '会社名が入力されていません。';
}

if ($email === '') {
    $errors[] = 'メールアドレスが入力されていません。';
}

if ($age === '') {
    $errors[] = '年齢が入力されていません。';
}

if ($message === '') {
    $errors[] = 'お問い合わせ内容が入力されていません。';
}
?>


<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム-確認画面</title>
    <link rel="stylesheet" href="confirm.css?v=1">
</head>
<body>

    <header>
        <h2>お問い合わせフォーム - 確認画面</h2>
    </header>

    <div class="container">

    <aside>
        <ul>
            <li><a href="#">トップページ</a></li>
            <li><a href="#">人気投稿</a></li>
            <li><a href="#">エンジニアおすすめ商品</a></li>
            <li><a href="#">エンジニアおすすめ記事</a></li>
            <li><a href="#">投稿ページ</a></li>
        </ul>
    </aside>


    <?php if (!empty($errors)): ?>

<ul>
    <?php foreach ($errors as $error): ?>
        <li><?php echo $error; ?></li>
    <?php endforeach; ?>
</ul>

<?php else: ?>

<main>
    <form action="send.php" method="post">
        <table>
            <tr>
                <th>お名前</th>
                <td><?php echo htmlspecialchars($_POST['name'] , ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <th>会社名</th>
                <td><?php echo htmlspecialchars($_POST['companyName'] , ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <th>メールアドレス</th>
                <td><?php echo htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <th>年齢</th>
                <td><?php echo htmlspecialchars($_POST['age'] , ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <th>お問い合わせ内容</th>
                <td><?php echo nl2br(htmlspecialchars($_POST['message'] , ENT_QUOTES, 'UTF-8')); ?></td>
            </tr>
        </table>

        <input type="hidden" name="name" value="<?php echo htmlspecialchars($_POST['name'] , ENT_QUOTES); ?>">
        <input type="hidden" name="companyName" value="<?php echo htmlspecialchars($_POST['companyName'] ?? '', ENT_QUOTES); ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($_POST['email'] , ENT_QUOTES); ?>">
        <input type="hidden" name="age" value="<?php echo htmlspecialchars($_POST['age'] , ENT_QUOTES); ?>">
        <input type="hidden" name="message" value="<?php echo htmlspecialchars($_POST['message'] , ENT_QUOTES); ?>">
        
        <div class="button-box">
             <button type="button" onclick="history.back()">戻る</button>
             <input type="submit" value="送信">
            </div>

            </form>
    </main>
</div>

<?php endif; ?>

<footer></footer>

</body>
</html>