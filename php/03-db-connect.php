<?php
// 03-db-connect.php

// ព័ត៌មានសម្រាប់ការតភ្ជាប់
$host = 'localhost';
$dbname = 'daily_exercises';
$username = 'root';
$password = ''; // នៅក្នុង Laragon ធម្មតាគ្មាន Password ទេ

try {
    // បង្កើតការតភ្ជាប់ដោយប្រើ PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // កំណត់ឱ្យវាបង្ហាញ Error បើមានបញ្ហា
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "ភ្ជាប់ទៅ Database បានជោគជ័យ! 🎉<br>";
    
} catch (PDOException $e) {
    // បើការតភ្ជាប់មានបញ្ហា វានឹងបង្ហាញ Error នេះ
    echo "ការតភ្ជាប់បរាជ័យ: " . $e->getMessage();
}
?>
