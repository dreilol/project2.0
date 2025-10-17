<?php
$host = 'sql311.infinityfree.com';
$dbname = 'if0_40189418_XXX';
$user = 'if0_40189418';
$password = 'idkIDKIk09';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>