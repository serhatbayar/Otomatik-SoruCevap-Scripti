<?php
require_once 'config.php';

// Link fonksiyonunu buraya da alıyoruz (Eğer config.php içinde varsa silinebilir)
if (!function_exists('seo_link')) {
    function seo_link($str){
        $str = mb_strtolower($str, 'UTF-8');
        $str = str_replace(['ı','ğ','ü','ş','ö','ç','İ','Ğ','Ü','Ş','Ö','Ç'], ['i','g','u','s','o','c','i','g','u','s','o','c'], $str);
        $str = preg_replace('/[^a-z0-9]/', '-', $str);
        $str = preg_replace('/-+/', '-', $str);
        return trim($str, '-');
    }
}

// Kaçıncı veriden başlayacağız? (Javascript'ten gelir)
$offset = isset($_POST['offset']) ? (int)$_POST['offset'] : 0;
$limit = 10; // Her kaydırmada 10 tane çek

$stmt = $pdo->prepare("
    SELECT q.*, b.title as book_title, b.author 
    FROM quotes q 
    JOIN books b ON q.book_id = b.id 
    ORDER BY q.created_at DESC 
    LIMIT :limit OFFSET :offset
");

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$quotes = $stmt->fetchAll();

// HTML Çıktısı (index.php ile birebir aynı tasarım)
foreach($quotes as $q): ?>
    <article class="quote-card fade-in">
        <div class="quote-text">
            "<?= htmlspecialchars($q['quote_text']) ?>"
        </div>
        <div class="book-info">
            <span>
                <span class="book-title"><?= htmlspecialchars($q['book_title']) ?></span> • <?= htmlspecialchars($q['author']) ?>
            </span>
        </div>
        <div class="actions">
            <button class="action-btn" onclick="openShareModal(
                '<?= addslashes(htmlspecialchars($q['quote_text'])) ?>', 
                '<?= addslashes(htmlspecialchars($q['book_title'])) ?>', 
                '<?= addslashes(htmlspecialchars($q['author'])) ?>'
            )">
                <i class="fas fa-share-alt"></i> Paylaş / İndir
            </button>
            <a href="/soz/<?= $q['id'] ?>-<?= seo_link($q['book_title']) ?>.html" 
               style="color:#aaa; text-decoration:none; font-size:0.9rem; margin-left: auto;"
               title="Bu sözün kalıcı bağlantısı">
               <i class="fas fa-link"></i>
            </a>
        </div>
    </article>
<?php endforeach; ?>