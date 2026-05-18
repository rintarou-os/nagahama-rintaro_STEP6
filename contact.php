<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>

<body>

    <header>
        <h2>お問い合わせフォーム</h2>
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
    
<main>
    <form id="contactform" action="confirm.php" method="post" >
        <table>
            <tr>
                <th>お名前</th>
                <td><input type="text"  id="name" name="name" size="40" ></td>
            </tr>
            <tr>
                <th>会社名</th>
                <td><input type="text" id="companyName" name="companyName" size="40"></td>
            </tr>
            <tr>
                <th>メールアドレス</th>
                <td><input type="email" id="email" name="email" size="40" ></td>
            </tr>
            <tr>
                <th>年齢</th>
                <td><input type="number" id="age" name="age" size="40"></td>
            </tr>
            <tr>
                <th>お問い合わせ内容</th>
                <td>
                    <textarea id="message" name="message"></textarea>
                </td>
            </tr>
        </table>

        

        <div class="submit-box">
            <input type="submit" value="送信">
        </div>

    </form>
</main>

    <footer>
        <p>横のボタンを押すとfooterの背景色が変わります。</p>
        <button type="button" onclick="changeFooterColor()">押してみてね！</button>
    </footer>

    <script>
        
        const button = document.querySelector("button");
        const footer = document.querySelector("footer");

        const colors = ["blue", "red", "yellow", "gray"];

        let index = 0;

        button.addEventListener("click", function() {

            footer.style.backgroundColor = colors[index];

            index++;

            if (index >= colors.length) {
                index = 0;
    }

});


    </script>
<script src="style.js"></script>
</body>
</html>