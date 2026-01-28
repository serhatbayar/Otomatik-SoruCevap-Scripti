<?php
require_once 'config.php';

// Fonksiyonun varlığından emin olalım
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

header("Content-Type: application/xml; charset=utf-8");
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>https://SİTEADRESİN.com/</loc>
        <changefreq>always</changefreq>
        <priority>1.0</priority>
    </url>

    <url><loc>https://SİTEADRESİN.com/hakkinda.html</loc><priority>0.5</priority></url>
    <url><loc>https://SİTEADRESİN.com/iletisim.html</loc><priority>0.5</priority></url>
    <url><loc>https://SİTEADRESİN.com/blog.html</loc><priority>0.7</priority></url>

    <?php
    // 1. Kategorileri Sitemap'e Ekle
    $cat_stmt = $pdo->query("SELECT name FROM categories");
    while($cat = $cat_stmt->fetch()) {
        $cat_link = "https://SİTEADRESİN.com/kategori/" . seo_link($cat['name']) . ".html";
        echo "<url>
                <loc>{$cat_link}</loc>
                <changefreq>weekly</changefreq>
                <priority>0.9</priority>
              </url>";
    }

    // 2. Tüm Sözleri (Son 5000 adet) Sitemap'e Ekle
    // Yeni tablo yapısına göre: category name üzerinden link oluşturuyoruz
    $stmt = $pdo->query("
        SELECT q.id, q.created_at, c.name as cat_name 
        FROM quotes q 
        LEFT JOIN categories c ON q.category_id = c.id 
        ORDER BY q.id DESC 
        LIMIT 5000
    ");

    while($q = $stmt->fetch()) {
        // Link yapısı: kategori-adi ve ID
        $slug = seo_link($q['cat_name'] ?? 'soz');
        $link = "https://SİTEADRESİN.com/soz/" . $q['id'] . "-" . $slug . ".html";
        $date = date('Y-m-d', strtotime($q['created_at']));
    ?>
    <url>
        <loc><?= $link ?></loc>
        <lastmod><?= $date ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <?php } ?>
</urlset>