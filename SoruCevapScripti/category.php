<?php
require_once 'config.php';

// Hata ayıklama modunu açalım (Hata çözülünce bu 2 satırı silebilirsiniz)
ini_set('display_errors', 1);
error_reporting(E_ALL);

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

try {
    // 1. Kategoriyi bul
    $cat_stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ? LIMIT 1");
    $cat_stmt->execute([$slug]);
    $category = $cat_stmt->fetch();

    if (!$category) {
        header("Location: /index.html");
        exit;
    }

    // 2. Sayfalama ayarları
    $items_per_page = 25;
    $page = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $items_per_page;

    // 3. Toplam kayıt sayısını al
    $total_stmt = $pdo->prepare("SELECT COUNT(*) FROM quotes WHERE category_id = ?");
    $total_stmt->execute([$category['id']]);
    $total_rows = $total_stmt->fetchColumn();
    $total_pages = ceil($total_rows / $items_per_page);

    // 4. Sözleri çek
    $stmt = $pdo->prepare("
        SELECT q.*, c.name as cat_name 
        FROM quotes q 
        JOIN categories c ON q.category_id = c.id 
        WHERE q.category_id = :catid 
        ORDER BY q.created_at DESC 
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':catid', $category['id'], PDO::PARAM_INT);
    $stmt->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $quotes = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Veritabanı Hatası: " . $e->getMessage());
}

if (!function_exists('seo_link')) {
    function seo_link($str){
        if(!$str) return "genel";
        $str = mb_strtolower($str, 'UTF-8');
        $str = str_replace(['ı','ğ','ü','ş','ö','ç','İ','Ğ','Ü','Ş','Ö','Ç'], ['i','g','u','s','o','c','i','g','u','s','o','c'], $str);
        $str = preg_replace('/[^a-z0-9]/', '-', $str);
        $str = preg_replace('/-+/', '-', $str);
        return trim($str, '-');
    }
}

// Yan tarafta listelenecek kategoriler dizisi (Admin ve index ile birebir aynı)
$sidebar_categories = [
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
    "Derin Sözler", "Kaliteli Sözler", "Babalar Günü Sözleri", "Sevgililer Günü Sözleri", "Huzur Sözleri", 
    "Kadir Gecesi Sözleri", "Ramazan Bayramı Mesajları", "Anneler Günü Sözleri", "29 Ekim Cumhuriyet Bayramı Sözleri", "Öğretmenler Günü Sözleri", "Vefa Sözleri"
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <title><?= htmlspecialchars($category['name']) ?> - Sayfa <?= $page ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,300;0,700;1,400&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📌</text></svg>">
    <style>
        :root { --primary: #1da1f2; --bg: #f5f8fa; --card-bg: #ffffff; --text: #0f1419; --secondary-text: #536471; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; color: var(--text); -webkit-font-smoothing: antialiased; }
        .main-wrapper { display: flex; max-width: 1000px; margin: 0 auto; padding: 0 15px; gap: 30px; }
        .content-area { flex: 1; max-width: 600px; }
        .sidebar-area { width: 340px; margin-top: 10px; position: sticky; top: 80px; height: fit-content; }
        header { background: #fff; position: sticky; top: 0; z-index: 100; border-bottom: 1px solid #eff3f4; padding: 15px 0; margin-bottom: 20px; }
        .header-container { max-width: 1000px; margin: 0 auto; padding: 0 15px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.4rem; font-weight: 800; text-decoration: none; color: inherit; display: flex; align-items: center; gap: 8px; }
        .quote-card { background: var(--card-bg); border: 1px solid #eff3f4; padding: 20px; margin-bottom: 15px; border-radius: 12px; }
        .quote-text { font-family: 'Merriweather', serif; font-size: 1.1rem; line-height: 1.5; margin-bottom: 15px; }
        .btn-share { background: var(--primary); color: white; border: none; padding: 8px 18px; border-radius: 25px; cursor: pointer; font-size: 0.85rem; font-weight: 600; margin-top: 10px; }
        .pagination { display: flex; justify-content: center; gap: 8px; margin: 30px 0; flex-wrap: wrap; }
        .pagination a { padding: 8px 16px; background: #fff; border: 1px solid #eff3f4; border-radius: 8px; text-decoration: none; color: var(--text); font-weight: 600; }
        .pagination a.active { background: var(--primary); color: #fff; border-color: var(--primary); }
        .sidebar-box { background: #fff; border: 1px solid #eff3f4; border-radius: 12px; padding: 20px; }
        .sidebar-title { font-size: 1.1rem; font-weight: 800; margin-bottom: 15px; border-bottom: 2px solid var(--primary); display: inline-block; }
        .category-list { display: flex; flex-wrap: wrap; gap: 8px; list-style: none; padding: 0; margin: 0; }
        .category-list li a { display: inline-block; background: #f0f3f5; padding: 6px 12px; border-radius: 20px; text-decoration: none; color: var(--text); font-size: 0.85rem; font-weight: 600; transition: 0.2s; }
        .category-list li a:hover { background: var(--primary); color: #fff; }
        #shareModal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 9999; align-items: center; justify-content: center; }
        .share-content { background: #fff; width: 92%; max-width: 400px; padding: 20px; border-radius: 15px; text-align: center; position: relative; }
        .close-modal { position: absolute; top: -50px; right: 0; color: #fff; font-size: 32px; cursor: pointer; background: none; border: none; }
        #shareCanvasPreview { width: 100%; max-width: 320px; height: 480px; margin: 0 auto 15px auto; border-radius: 8px; position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 30px; box-sizing: border-box; }
        .canvas-quote { font-family: 'Merriweather', serif; font-size: 1.3rem; color: #222; line-height: 1.6; margin-bottom: 20px; font-weight: 500; font-style: italic; }
        .canvas-footer { position: absolute; bottom: 20px; font-size: 0.75rem; color: #777; font-weight: 700; border-top: 1px solid rgba(0,0,0,0.1); padding-top: 10px; width: 60%; }
        @media(max-width: 950px) { .main-wrapper { flex-direction: column; } .sidebar-area { width: 100%; position: static; } }
    </style>
</head>
<body>
<header>
    <div class="header-container">
        <a href="/" class="logo">📌 SİTEADRESİN</a>
        <span style="font-weight:700; color:var(--primary);"><?= htmlspecialchars($category['name']) ?></span>
    </div>
</header>
<div class="main-wrapper">
    <div class="content-area">
        <div class="feed">
            <?php foreach($quotes as $q): ?>
            <article class="quote-card">
                <div class="quote-text">"<?= htmlspecialchars($q['quote_text']) ?>"</div>
                <button class="btn-share" onclick="openShareModal('<?= addslashes(htmlspecialchars($q['quote_text'])) ?>')">
                    <i class="fas fa-share-alt"></i> Paylaş / İndir
                </button>
            </article>
            <?php endforeach; ?>
        </div>
        <div class="pagination">
            <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?p=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    </div>
    <aside class="sidebar-area">
        <div class="sidebar-box">
            <h3 class="sidebar-title">Kategoriler</h3>
            <ul class="category-list">
                <?php foreach($sidebar_categories as $s_cat): ?>
                    <li><a href="/kategori/<?= seo_link($s_cat) ?>.html"><?= $s_cat ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </aside>
</div>
<div id="shareModal">
    <div class="share-content">
        <button class="close-modal" onclick="closeShareModal()"><i class="fas fa-times-circle"></i></button>
        <h3 style="margin-top:0; margin-bottom:15px; font-size:1.1rem;">Görsel Önizleme</h3>
        <div id="captureArea">
            <div id="shareCanvasPreview">
                <div class="canvas-quote" id="modalQuote">...</div>
                <div class="canvas-footer">alintilar.com</div>
            </div>
        </div>
        <button class="btn-share" style="width:100%; padding:15px; font-size: 1rem;" onclick="downloadSample()">Görseli İndir</button>
    </div>
</div>
<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
<script>
    function openShareModal(quote) {
        document.getElementById('modalQuote').innerText = '"' + quote + '"';
        const gradients = [
            'linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%)',
            'linear-gradient(120deg, #f6d365 0%, #fda085 100%)',
            'linear-gradient(to top, #accbee 0%, #e7f0fd 100%)',
            'linear-gradient(to top, #d299c2 0%, #fef9d7 100%)',
            'linear-gradient(120deg, #84fab0 0%, #8fd3f4 100%)'
        ];
        document.getElementById('shareCanvasPreview').style.background = gradients[Math.floor(Math.random() * gradients.length)];
        document.getElementById('shareModal').style.display = 'flex';
        history.pushState({modalOpen: true}, '');
    }
    function closeShareModal() { 
        document.getElementById('shareModal').style.display = 'none'; 
        if(history.state && history.state.modalOpen) history.back();
    }
    window.addEventListener('popstate', () => { if (document.getElementById('shareModal').style.display === 'flex') document.getElementById('shareModal').style.display = 'none'; });
    function downloadSample() {
        const btn = document.querySelector('.share-content .btn-share');
        btn.innerText = "Hazırlanıyor...";
        html2canvas(document.getElementById('shareCanvasPreview'), { scale: 3, useCORS: true, backgroundColor: null }).then(canvas => {
            const link = document.createElement('a');
            link.download = 'alintilar-' + Date.now() + '.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
            btn.innerText = "Görseli İndir";
        });
    }
    window.onclick = function(event) { if (event.target == document.getElementById('shareModal')) closeShareModal(); }
</script>
</body>
</html>