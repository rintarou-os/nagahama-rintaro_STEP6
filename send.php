<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

$name = htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8');

$companyName = htmlspecialchars($_POST['companyName'] ?? '', ENT_QUOTES, 'UTF-8');

$email = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8');

$age = htmlspecialchars($_POST['age'] ?? '', ENT_QUOTES, 'UTF-8');

$message = htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8');

$to = '自分のメールアドレス';

$subject = 'お問い合わせ';

$body =
"お名前: {$name}\n" .
"会社名: {$companyName}\n" .
"メールアドレス: {$email}\n" .
"年齢: {$age}\n" .
"お問い合わせ内容:\n{$message}";

$headers = "From: {$email}";

$result = mail($to, $body,);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>お問い合わせフォーム-送信完了画面</title>
</head>

<body>


<h1>お問い合わせフォーム - 送信完了画面</h1>

<?php if ($result): ?>
    <p>お問い合わせが送信されました。ありがとうございます！</p>
<?php else: ?>
    <p>メール送信に失敗しました。</p>
<?php endif; ?>

<br>

<a href="contact.php">お問い合わせフォームに戻る</a>

</body>
</html>