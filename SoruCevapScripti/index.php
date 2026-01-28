<?php
require_once 'config.php';

// --- SAYFALAMA AYARLARI ---
$items_per_page = 25; 
$page = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $items_per_page;

$total_stmt = $pdo->query("SELECT COUNT(*) FROM quotes");
$total_rows = $total_stmt->fetchColumn();
$total_pages = ceil($total_rows / $items_per_page);

$stmt = $pdo->prepare("
    SELECT q.*, c.name as cat_name
    FROM quotes q 
    LEFT JOIN categories c ON q.category_id = c.id 
    ORDER BY q.created_at DESC 
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $items_per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$quotes = $stmt->fetchAll();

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

// Sidebar Kategorileri - Admin ile Birebir Aynı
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
    "Kadir Gecesi Sözleri", "Anneler Günü Sözleri", "29 Ekim Cumhuriyet Bayramı Sözleri", "Öğretmenler Günü Sözleri", 
    "1 Mayıs Sözleri", "Ramazan Bayramı Mesajları", "Bayramınız Kutlu Olsun Mesajları", "Vefa Sözleri"
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta name="google-site-verification" content="73eO4FhmTT7lF_3RakrY-allrGJCRDPiouI_CURBSJI" />
    <title>Alıntılar - Sayfa <?= $page ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,300;0,700;1,400&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📌</text></svg>">
    <style>
        :root { --primary: #1da1f2; --bg: #f5f8fa; --card-bg: #ffffff; --text: #0f1419; --secondary-text: #536471; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; color: var(--text); -webkit-font-smoothing: antialiased; }
        .main-wrapper { display: flex; max-width: 1000px; margin: 0 auto; padding: 0 15px; gap: 30px; }
        .content-area { flex: 1; max-width: 600px; }
        .sidebar-area { width: 340px; margin-top: 10px; position: sticky; top: 80px; height: fit-content; }
        header { background: #fff; position: sticky; top: 0; z-index: 100; border-bottom: 1px solid #eff3f4; padding: 15px 0; margin-bottom: 20px; }
        .header-container { max-width: 1000px; margin: 0 auto; padding: 0 15px; display: flex; justify-content: space-between; align-items: center; }
        h1.logo { font-size: 1.4rem; font-weight: 800; margin: 0; }
        h1.logo a { text-decoration: none; color: inherit; display: flex; align-items: center; gap: 8px; }
        .nav-menu { display: flex; gap: 20px; }
        .nav-menu a { text-decoration: none; color: var(--text); font-size: 0.95rem; font-weight: 600; }
        .quote-card { background: var(--card-bg); border: 1px solid #eff3f4; padding: 20px; margin-bottom: 15px; border-radius: 12px; }
        .cat-tag { font-size: 0.75rem; font-weight: 700; color: var(--primary); text-transform: uppercase; margin-bottom: 10px; display: block; }
        .quote-text { font-family: 'Merriweather', serif; font-size: 1.1rem; line-height: 1.5; margin-bottom: 15px; }
        .actions { margin-top: 15px; border-top: 1px solid #eff3f4; padding-top: 10px; display: flex; gap: 20px; align-items: center; }
        .action-btn { background: none; border: none; cursor: pointer; color: var(--secondary-text); font-size: 0.9rem; display: flex; align-items: center; gap: 5px; }
        .pagination { display: flex; justify-content: center; flex-wrap: wrap; gap: 10px; margin: 30px 0; }
        .pagination a, .pagination span { padding: 10px 15px; background: #fff; border: 1px solid #eff3f4; border-radius: 8px; text-decoration: none; color: var(--text); font-weight: 600; }
        .pagination a.active { background: var(--primary); color: #fff; border-color: var(--primary); }
        .sidebar-box { background: #fff; border: 1px solid #eff3f4; border-radius: 12px; padding: 20px; }
        .sidebar-title { font-size: 1.1rem; font-weight: 800; margin-bottom: 15px; border-bottom: 2px solid var(--primary); display: inline-block; }
        .category-list { display: flex; flex-wrap: wrap; gap: 8px; list-style: none; padding: 0; margin: 0; }
        .category-list li a { display: inline-block; background: #f0f3f5; padding: 6px 12px; border-radius: 20px; text-decoration: none; color: var(--text); font-size: 0.85rem; font-weight: 600; }

        /* MODAL */
        #shareModal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 9999; align-items: center; justify-content: center; }
        .share-content { background: #fff; width: 92%; max-width: 400px; padding: 20px; border-radius: 15px; text-align: center; position: relative; }
        .close-modal { position: absolute; top: -50px; right: 0; color: #fff; font-size: 32px; cursor: pointer; padding: 15px; border:none; background:none; }
        #shareCanvasPreview { width: 100%; max-width: 320px; height: 480px; margin: 0 auto 15px auto; border-radius: 8px; position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 30px; box-sizing: border-box; }
        .canvas-quote { font-family: 'Merriweather', serif; font-size: 1.3rem; color: #222; line-height: 1.6; margin-bottom: 20px; font-weight: 500; font-style: italic; }
        .canvas-footer { position: absolute; bottom: 20px; font-size: 0.75rem; color: #777; font-weight: 700; border-top: 1px solid rgba(0,0,0,0.1); padding-top: 10px; width: 60%; }
        .btn-primary { background: var(--primary); color: white; border: none; padding: 14px 25px; border-radius: 25px; font-weight: bold; cursor: pointer; width: 100%; font-size: 1rem; }

        @media(max-width: 950px) { .main-wrapper { flex-direction: column; } .sidebar-area { width: 100%; } }
        @media(max-width: 500px) { .nav-menu { display: none; } }
    </style>
</head>
<body>

<header>
    <div class="header-container">
        <h1 class="logo"><a href="/">📌 Alıntılar</a></h1>
        <nav class="nav-menu">
            <a href="blog.html">Blog</a>
            <a href="hakkinda.html">Hakkımızda</a>
            <a href="iletisim.html">İletişim</a>
        </nav>
    </div>
</header>

<div class="main-wrapper">
    <div class="content-area">
        <div class="feed">
            <?php foreach($quotes as $q): ?>
            <article class="quote-card">
                <span class="cat-tag"><?= htmlspecialchars($q['cat_name'] ?? 'Genel') ?></span>
                <div class="quote-text">"<?= htmlspecialchars($q['quote_text']) ?>"</div>
                <div class="actions">
                    <button class="action-btn" onclick="openShareModal('<?= addslashes(htmlspecialchars($q['quote_text'])) ?>')">
                        <i class="fas fa-share-alt"></i> Paylaş / İndir
                    </button>
                    <a href="/soz/<?= $q['id'] ?>-<?= seo_link($q['cat_name']) ?>.html" style="color:#aaa; text-decoration:none; font-size:0.9rem; margin-left: auto;">
                       <i class="fas fa-link"></i>
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="pagination">
            <?php if($page > 1): ?><a href="?p=<?= $page-1 ?>">Geri</a><?php endif; ?>
            <?php for($i = max(1, $page-2); $i <= min($total_pages, $page+2); $i++): ?>
                <a href="?p=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <?php if($page < $total_pages): ?><a href="?p=<?= $page+1 ?>">İleri</a><?php endif; ?>
        </div>
    </div>

    <aside class="sidebar-area">
        <div class="sidebar-box">
            <h3 class="sidebar-title">Kategoriler</h3>
            <ul class="category-list">
                <?php foreach($sidebar_categories as $cat): ?>
                    <li><a href="/kategori/<?= seo_link($cat) ?>.html"><?= $cat ?></a></li>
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
                <div class="canvas-footer">SİTEADRESİN.com</div>
            </div>
        </div>
        <button class="btn btn-primary" onclick="downloadSample()">Görseli İndir</button>
    </div>
</div>

<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
<script>
    const modal = document.getElementById('shareModal');
    const modalQuote = document.getElementById('modalQuote');
    const canvasPreview = document.getElementById('shareCanvasPreview');

    function openShareModal(quote) {
        modalQuote.innerText = '"' + quote + '"';
        const gradients = [
            'linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%)',
            'linear-gradient(to top, #accbee 0%, #e7f0fd 100%)',
            'linear-gradient(to top, #d299c2 0%, #fef9d7 100%)',
            'linear-gradient(120deg, #84fab0 0%, #8fd3f4 100%)',
            'linear-gradient(120deg, #fccb90 0%, #d57eeb 100%)'
        ];
        canvasPreview.style.background = gradients[Math.floor(Math.random() * gradients.length)];
        modal.style.display = 'flex';
        history.pushState({modalOpen: true}, '');
    }

    function closeShareModal() { 
        modal.style.display = 'none'; 
        if(history.state && history.state.modalOpen) history.back(); 
    }

    window.addEventListener('popstate', () => { 
        if (modal.style.display === 'flex') modal.style.display = 'none'; 
    });

    function downloadSample() {
        const btn = document.querySelector('#shareModal .btn-primary');
        btn.innerText = "Hazırlanıyor...";
        html2canvas(canvasPreview, { scale: 3, useCORS: true, logging: false }).then(canvas => {
            const link = document.createElement('a');
            link.download = 'alintilar-' + Date.now() + '.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
            btn.innerText = "Görseli İndir";
        }).catch(err => {
            btn.innerText = "Hata oluştu!";
        });
    }
</script>
</body>
</html>