<?php

// Veritabanı Ayarları
$host = 'localhost';
$db   = 'DB BİLGİLERİN';
$user = 'DB BİLGİLERİN';
$pass = 'DB ŞİFREN.!'; 
$charset = 'utf8mb4';


$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// ---------------------------------------------------------
// API ANAHTARI AYARI
// Paylaştığın anahtarı aşağıdaki tırnakların içine yapıştır:
// ---------------------------------------------------------

define('OPENAI_API_KEY', 'BURAYA OPEN Aİ KEY ADRESİNİ GİR'); 


// config.php dosyasının en altına ekle:

function seo_link($str){
    $str = mb_strtolower($str, 'UTF-8');
    $str = str_replace(
        ['ı', 'ğ', 'ü', 'ş', 'ö', 'ç', 'İ', 'Ğ', 'Ü', 'Ş', 'Ö', 'Ç'],
        ['i', 'g', 'u', 's', 'o', 'c', 'i', 'g', 'u', 's', 'o', 'c'],
        $str
    );
    $str = preg_replace('/[^a-z0-9]/', '-', $str);
    $str = preg_replace('/-+/', '-', $str);
    return trim($str, '-');
}
?>