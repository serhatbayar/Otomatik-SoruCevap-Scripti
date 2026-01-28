<?php
require_once 'config.php';

// Modern tarayıcılar ve RSS okuyucular için UTF-8 standarttır
header("Content-Type: application/rss+xml; charset=UTF-8");

// SEO Link fonksiyonunun varlığından emin olalım
if (!function_exists('seo_link')) {
    function seo_link($str){
        if(!$str) return "soz";
        $str = mb_strtolower($str, 'UTF-8');
        $str = str_replace(['ı','ğ','ü','ş','ö','ç','İ','Ğ','Ü','Ş','Ö','Ç'], ['i','g','u','s','o','c','i','g','u','s','o','c'], $str);
        $str = preg_replace('/[^a-z0-9]/', '-', $str);
        $str = preg_replace('/-+/', '-', $str);
        return trim($str, '-');
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
<channel>
    <title>Alıntılar - En Güzel Sözler ve Mesajlar</title>
    <link>https://SİTEADRESİN.com</link>
    <description>Güncel aşk sözleri, dini mesajlar ve etkileyici alıntılar.</description>
    <language>tr</language>
    <atom:link href="https://SİTEADRESİN.com/rss.xml" rel="self" type="application/rss+xml" />

    <?php
    // Yeni tablo yapısına göre: q.author_name ve categories tablosu ile JOIN
    $stmt = $pdo->query("
        SELECT q.id, q.quote_text, q.created_at, c.name as cat_name 
        FROM quotes q 
        LEFT JOIN categories c ON q.category_id = c.id 
        ORDER BY q.id DESC 
        LIMIT 50
    ");

    while($row = $stmt->fetch()) {
        // Kategori adından slug oluşturarak link yapısını index.php ile uyumlu hale getiriyoruz
        $slug = seo_link($row['cat_name'] ?? 'soz');
        $link = "https://SİTEADRESİN.com/soz/" . $row['id'] . "-" . $slug . ".html";
        
        // Başlık olarak sözün ilk 50 karakterini veya kategori adını kullanabiliriz
        $title = ($row['cat_name'] ? $row['cat_name'] . ": " : "") . mb_substr($row['quote_text'], 0, 50) . "...";
    ?>
    <item>
        <title><![CDATA[<?= $title ?>]]></title>
        <link><?= $link ?></link>
        <description><![CDATA[<?= $row['quote_text'] ?>]]></description>
        <pubDate><?= date(DATE_RSS, strtotime($row['created_at'])) ?></pubDate>
        <guid isPermaLink="true"><?= $link ?></guid>
    </item>
    <?php } ?>
</channel>
</rss>