<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Blog - Edebiyat ve Kitaplar üzerine</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📌</text></svg>">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f5f8fa; margin: 0; }
        .container { max-width: 600px; margin: 30px auto; padding: 0 15px; }
        .post { background: #fff; padding: 20px; border-radius: 12px; margin-bottom: 20px; border: 1px solid #eff3f4; }
        h2 { margin-top: 0; color: #0f1419; }
        .date { color: #536471; font-size: 0.8rem; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Blog</h1>
        
        <article class="post">
            <span class="date">21 Ocak 2026</span>
            <h2>Okumanın İnsan Ruhu Üzerindeki Etkileri</h2>
            <p>Kitaplar sadece bilgi kaynağı değil, aynı zamanda ruhun dinlenme alanlarıdır...</p>
        </article>

        <article class="post">
            <span class="date">15 Ocak 2026</span>
            <h2>Klasik Eserler Neden Hala Güncel?</h2>
            <p>Dostoyevski veya Tolstoy okurken neden hala kendimizden bir şeyler buluyoruz?</p>
        </article>

        <a href="/" style="color: #1da1f2; text-decoration: none;">← Anasayfa</a>
    </div>
</body>
</html>