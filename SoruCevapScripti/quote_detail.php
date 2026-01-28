<?php
require_once 'config.php';

// ID kontrolü
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: /");
    exit;
}

$id = (int)$_GET['id'];

// SÖZÜ KATEGORİSİYLE BİRLİKTE ÇEK (Yeni sistem uyumlu)
$stmt = $pdo->prepare("
    SELECT q.*, c.name as cat_name 
    FROM quotes q 
    LEFT JOIN categories c ON q.category_id = c.id 
    WHERE q.id = ?
");
$stmt->execute([$id]);
$quote = $stmt->fetch();

if (!$quote) {
    header("Location: /"); // Söz yoksa anasayfaya at
    exit;
}

// SEO ve Başlık Ayarları
$pageTitle = mb_substr($quote['quote_text'], 0, 50) . "... - " . ($quote['cat_name'] ?? 'Alıntılar');
$metaDesc = mb_substr($quote['quote_text'], 0, 150) . "...";

// SEO Link Fonksiyonu (Yönlendirmeler için)
if (!function_exists('seo_link')) {
    function seo_link($str){
        $str = mb_strtolower($str, 'UTF-8');
        $str = str_replace(['ı','ğ','ü','ş','ö','ç','İ','Ğ','Ü','Ş','Ö','Ç'], ['i','g','u','s','o','c','i','g','u','s','o','c'], $str);
        $str = preg_replace('/[^a-z0-9]/', '-', $str);
        $str = preg_replace('/-+/', '-', $str);
        return trim($str, '-');
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>">
    
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($quote['quote_text']) ?>">
    <meta property="og:type" content="article">
    
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📌</text></svg>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,300;0,700;1,400&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root { --primary: #1da1f2; --bg: #f5f8fa; --card-bg: #ffffff; --text: #0f1419; --secondary-text: #536471; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); margin: 0; color: var(--text); -webkit-font-smoothing: antialiased; }
        .container { max-width: 600px; margin: 0 auto; padding: 0 15px; }
        header { background: #fff; position: sticky; top: 0; z-index: 100; border-bottom: 1px solid #eff3f4; padding: 15px 0; margin-bottom: 20px; }
        .logo { font-size: 1.4rem; font-weight: 800; text-decoration: none; color: inherit; display: flex; align-items: center; gap: 8px; }
        
        .quote-card { background: var(--card-bg); border: 1px solid #eff3f4; padding: 30px; border-radius: 15px; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
        .cat-tag { font-size: 0.8rem; font-weight: 700; color: var(--primary); text-transform: uppercase; margin-bottom: 15px; display: block; letter-spacing: 0.5px; }
        .quote-text { font-family: 'Merriweather', serif; font-size: 1.4rem; line-height: 1.6; margin-bottom: 25px; color: #1a1a1a; }
        
        .actions { border-top: 1px solid #eff3f4; padding-top: 20px; display: flex; justify-content: space-between; align-items: center; }
        .btn-share { background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 25px; cursor: pointer; font-size: 0.9rem; font-weight: 600; display: flex; align-items: center; gap: 8px; }
        .btn-home { text-decoration: none; color: var(--secondary-text); font-weight: 600; font-size: 0.9rem; }

        /* MODAL TASARIMI */
        #shareModal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 9999; align-items: center; justify-content: center; }
        .share-content { background: #fff; width: 92%; max-width: 380px; padding: 25px; border-radius: 20px; text-align: center; position: relative; }
        .close-modal { position: absolute; top: -50px; right: 0; color: #fff; font-size: 32px; cursor: pointer; background: none; border: none; }
        #shareCanvasPreview { width: 100%; max-width: 300px; height: 450px; margin: 0 auto 20px auto; border-radius: 12px; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 40px; box-sizing: border-box; text-align: center; position: relative; overflow: hidden; }
        .canvas-quote-mark { font-family: 'Merriweather', serif; font-size: 4rem; opacity: 0.2; position: absolute; top: 20px; }
        #modalQuote { font-family: 'Merriweather', serif; font-size: 1.4rem; line-height: 1.6; font-style: italic; color: #1a1a1a; z-index: 1; word-wrap: break-word; }
        .canvas-url { position: absolute; bottom: 25px; font-size: 0.75rem; font-weight: 800; color: rgba(0,0,0,0.5); letter-spacing: 2px; text-transform: lowercase; border-top: 1.5px solid rgba(0,0,0,0.1); padding-top: 10px; width: 60%; }
    </style>
</head>
<body>

<header>
    <div class="container">
        <a href="/" class="logo">📌 Alıntılar</a>
    </div>
</header>

<div class="container">
    <article class="quote-card">
        <?php if($quote['cat_name']): ?>
            <a href="/kategori/<?= seo_link($quote['cat_name']) ?>.html" style="text-decoration:none;">
                <span class="cat-tag"><?= htmlspecialchars($quote['cat_name']) ?></span>
            </a>
        <?php endif; ?>
        
        <div class="quote-text">
            "<?= htmlspecialchars($quote['quote_text']) ?>"
        </div>

        <div class="actions">
            <button class="btn-share" onclick="openShareModal('<?= addslashes(htmlspecialchars($quote['quote_text'])) ?>')">
                <i class="fas fa-share-alt"></i> Paylaş / İndir
            </button>
            <a href="/" class="btn-home">← Geri Dön</a>
        </div>
    </article>
</div>

<div id="shareModal">
    <div class="share-content">
        <button class="close-modal" onclick="closeShareModal()"><i class="fas fa-times-circle"></i></button>
        <div id="shareCanvasPreview">
            <div class="canvas-quote-mark">“</div>
            <div id="modalQuote"></div>
            <div class="canvas-url">SİTEADRESİN.com</div>
        </div>
        <button class="btn-share" style="width:100%; padding:15px; font-size: 1rem; justify-content:center;" onclick="downloadSample()">
            <i class="fas fa-download"></i> Görseli İndir
        </button>
    </div>
</div>

<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
<script>
    function openShareModal(quote) {
        document.getElementById('modalQuote').innerText = quote;
        const gradients = [
            'linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%)',
            'linear-gradient(120deg, #f6d365 0%, #fda085 100%)',
            'linear-gradient(to top, #accbee 0%, #e7f0fd 100%)',
            'linear-gradient(to top, #d299c2 0%, #fef9d7 100%)',
            'linear-gradient(120deg, #84fab0 0%, #8fd3f4 100%)'
        ];
        const randomGradient = gradients[Math.floor(Math.random() * gradients.length)];
        document.getElementById('shareCanvasPreview').style.background = randomGradient;
        document.getElementById('shareModal').style.display = 'flex';
    }

    function closeShareModal() { 
        document.getElementById('shareModal').style.display = 'none'; 
    }

    function downloadSample() {
        const btn = document.querySelector('.share-content .btn-share');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Hazırlanıyor...';
        
        html2canvas(document.getElementById('shareCanvasPreview'), { 
            scale: 3,
            useCORS: true,
            backgroundColor: null
        }).then(canvas => {
            const link = document.createElement('a');
            link.download = 'alintilar-<?= $id ?>.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
            btn.innerHTML = originalText;
        });
    }

    window.onclick = function(event) {
        if (event.target == document.getElementById('shareModal')) closeShareModal();
    }
</script>
</body>
</html>