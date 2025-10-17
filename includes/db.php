<?php
$host = 'db.fr-pari1.bengt.wasmernet.com';
$dbname = 'dbEraVb7DgTyqNrL7JQMrmFh';
$user = '1e638469710e80009b6a0a30d03b';
$password = '068f1e63-8469-723e-8000-c4e4455daf40';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>