<?php
$host = 'db.fr-pari1.bengt.wasmernet.com
';
$dbname = 'dbdh343NHC2VcVUwus2eCarE';
$user = '1e129b0870828000e506d7075c42
';
$password = '068f1e12-9b08-7ad6-8000-17eeb0cacb85
';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>