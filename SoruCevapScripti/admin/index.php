<?php
session_start();
// Hata ayıklama aktif
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../config.php';

// Basit Oturum Kontrolü
if (!isset($_SESSION['admin_logged_in'])) {
    if (isset($_POST['username']) && $_POST['username'] == 'admin' && $_POST['password'] == 'admin123') {
        $_SESSION['admin_logged_in'] = true;
    } else {
        echo '<form method="POST" style="margin:50px auto; width:300px; font-family:sans-serif; text-align:center; padding:20px; border:1px solid #ccc; border-radius:10px;">
                <h2>Admin Panel Giriş</h2>
                <input type="text" name="username" placeholder="Kullanıcı Adı" style="width:100%; padding:10px; margin-bottom:10px;" required><br>
                <input type="password" name="password" placeholder="Şifre" style="width:100%; padding:10px; margin-bottom:10px;" required><br>
                <button type="submit" style="width:100%; padding:10px; background:#1da1f2; color:white; border:none; cursor:pointer;">Giriş Yap</button>
              </form>';
        exit;
    }
}

// Tüm Kategorilerin Listesi
$categories = [
    "Güzel Sözler", "Aşk Sözleri", "Popüler Sözler", "Duygusal Sözler", "Ünlü Sözler", "Özel Gün Sözleri", 
    "İslami Sözler", "Mutluluk Sözleri", "Günaydın Sözleri", "Damar Sözler", "Etkileyici Sözler", "Yalnızlık Sözleri", 
    "Özlü Sözler", "Günaydın Mesajları", "Asker Sözleri", "Sevda Sözleri", "Cuma Sözleri", "Ayrılık Sözleri", 
    "Aşk Mesajları", "Dertli Sözler", "En iyi Sözler", "Doğum Günü Sözleri", "Kadın Sözleri", "Twitter Sözleri", 
    "1000Kitap Sözleri", "Duvar Yazıları", "Facebook Sözleri", "Gece Sözleri", "Ağır Sözler", "Arkadaşlık Mesajları", 
    "Kurban Bayramı Mesajları", "Romantik Sözler", "En Güzel Sözler", "Müptezel Sözler", "Mevlana Sözleri", 
    "Kısa Sözler", "Muhteşem Sözler", "Efsane Sözler", "Kırgınlık Sözleri", "Bayram Mesajları", "Beşiktaş Sözleri", 
    "WhatSapp Mesajları", "Kamyoncu Sözleri", "Kamyon Arkası Sözleri", "Cuma Mesajları", "14 Şubat Sevgililer Günü Mesajları", 
    "Ölüm Sözleri", "Taziye Mesajları", "Manidar Sözler", "Sitemli Sözler", "Kısa Aşk Sözleri", "Doğru Sözler", 
    "Sevgiliye Sözler", "Delikanlı Sözler", "Sabır Sözleri", "Atarlı sözler", "Evliya Sözleri", "Komik Sözler", 
    "Afilli Sözler", "Harbi Sözler", "isyankar Sözler", "Kapak Sözler", "Dini Sözler", "Güzel Mesajlar", 
    "Doğum Günü Mesajları", "Bilimsel Sözler", "Giderli Sözler", "Akıllı Sözler", "Laf Sokucu Sözler", 
    "Cuma Günü Mesajları", "Mantıklı Sözler", "Acı Sözler", "Özür Mesajları", "Anne Sözleri", "Serseri Sözler", 
    "Dostluk Sözleri", "Efkarlı Sözler", "Arkadaşlık Sözleri", "Espirili Sözler", "Sevgi Sözleri", "Evlilik Mesajları", 
    "Derin Sözler", "Kaliteli Sözler", "Babalar Günü Sözleri", "Sevgililer Günü Sözleri", "Teşekkür Mesajları", 
    "23 Nisan Sözleri", "19 Mayıs Sözleri", "Huzur Sözleri", "Kadir Gecesi Sözleri", "Anneler Günü Sözleri", 
    "29 Ekim Cumhuriyet Bayramı Sözleri", "Öğretmenler Günü Sözleri", "1 Mayıs Sözleri", "Ramazan Bayramı Mesajları", 
    "Bayramınız Kutlu Olsun Mesajları", "Vefa Sözleri"
];

function generateCategoryContent($categoryName, $count = 10) {
    $apiKey = OPENAI_API_KEY;
    $prompt = "Bana '$categoryName' kategorisinde, birbirinden farklı, etkileyici ve özgün $count adet söz veya mesaj ver. Format Sadece JSON: [{\"quote\": \"...\", \"author\": \"...\"}]";

    $data = [
        "model" => "gpt-4o-mini",
        "messages" => [
            ["role" => "system", "content" => "Saf JSON döndüren bir içerik editörüsün. Asla metin ekleme, sadece JSON verisi döndür."],
            ["role" => "user", "content" => $prompt]
        ],
        "response_format" => ["type" => "json_object"]
    ];

    $ch = curl_init("https://api.openai.com/v1/chat/completions");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json", "Authorization: Bearer $apiKey"]);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $result = json_decode($response, true);
    $content = $result['choices'][0]['message']['content'] ?? '{}';
    $decoded = json_decode($content, true);
    
    // AI farklı anahtarlar döndürebilir, standartlaştıralım
    return $decoded['quotes'] ?? $decoded['data'] ?? array_values($decoded)[0] ?? [];
}

$successCount = 0;
$duplicateCount = 0;

if (isset($_POST['fetch_content'])) {
    $selectedCategory = $_POST['category_name'];
    
    // Kategori kontrol/ekleme
    $stmtCat = $pdo->prepare("SELECT id FROM categories WHERE name = ? LIMIT 1");
    $stmtCat->execute([$selectedCategory]);
    $cat = $stmtCat->fetch();

    if ($cat) {
        $categoryId = $cat['id'];
    } else {
        $insCat = $pdo->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
        $insCat->execute([$selectedCategory, seo_link($selectedCategory)]);
        $categoryId = $pdo->lastInsertId();
    }

    // 10'arlı 10 döngü = 100 içerik
    for ($i = 0; $i < 10; $i++) {
        $quotesData = generateCategoryContent($selectedCategory, 10);
        if ($quotesData && is_array($quotesData)) {
            foreach ($quotesData as $q) {
                if(empty($q['quote'])) continue;
                try {
                    $stmtQuote = $pdo->prepare("INSERT INTO quotes (category_id, quote_text, author_name) VALUES (?, ?, ?)");
                    $stmtQuote->execute([$categoryId, $q['quote'], $q['author'] ?? 'Anonim']);
                    $successCount++;
                } catch (Exception $e) { 
                    $duplicateCount++; 
                }
            }
        }
        usleep(300000); // Sunucuyu yormamak için kısa bekleme
    }
    $message = "İşlem Tamamlandı! <br><b>Yeni Eklenen:</b> $successCount <br><b>Atlanan (Mükerrer):</b> $duplicateCount";
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Söz Botu v2 - Kategori Bazlı</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .stats-box { background: #e7f3ff; border-radius: 10px; padding: 15px; margin-bottom: 20px; border-left: 5px solid #0d6efd; }
    </style>
</head>
<body class="bg-light p-4">
    <div class="container" style="max-width: 700px;">
        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white p-3">
                <h3 class="m-0">🚀 SİTEADRESİN.com Mega Bot (100 İçerik)</h3>
            </div>
            <div class="card-body p-4">
                <?php if($successCount > 0 || $duplicateCount > 0): ?>
                    <div class='stats-box'>
                        <?= $message ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" onsubmit="return confirm('Bu kategori için 100 içerik üretilecek. Onaylıyor musunuz?');">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Kategori Seçin</label>
                        <select name="category_name" class="form-select form-select-lg">
                            <?php foreach($categories as $c): ?>
                                <option value="<?= $c ?>"><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text mt-2">Seçtiğiniz kategoriye uygun 100 farklı söz/mesaj üretilecektir.</div>
                    </div>
                    <button type="submit" name="fetch_content" class="btn btn-primary btn-lg w-100">
                        Botu Çalıştır (100 İçerik)
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>