<?php
// エラーを画面に表示させる設定（デバッグ用）
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 送信されたデータの確認
$name         = $_POST['name'] ?? '未入力';
$companyName  = $_POST['companyName'] ?? '未入力';
$email        = $_POST['email'] ?? '未入力';
$age          = $_POST['age'] ?? '未入力';
$message      = $_POST['message'] ?? '未入力';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム-確認画面</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>お問い合わせフォーム - 確認画面</h2>
    </header>

    <aside>
        <ul>
            <li><a href="#">トップページ</a></li>
            <li><a href="#">人気投稿</a></li>
            <li><a href="#">エンジニアおすすめ商品</a></li>
            <li><a href="#">エンジニアおすすめ記事</a></li>
            <li><a href="#">投稿ページ</a></li>
        </ul>
    </aside>

    <form action="send.php" method="post">
        <table>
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

        <input type="hidden" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES); ?>">
        <input type="hidden" name="companyName" value="<?php echo htmlspecialchars($companyName, ENT_QUOTES); ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES); ?>">
        <input type="hidden" name="age" value="<?php echo htmlspecialchars($age, ENT_QUOTES); ?>">
        <input type="hidden" name="message" value="<?php echo htmlspecialchars($message, ENT_QUOTES); ?>">

        <div class="submit-box">
            <input type="submit" value="送信">
        </div>
    </form>

    <button type="button" onclick="history.back()">戻る</button>
</body>
</html>