<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === "POST"){
$username=$_POST['user'];
$pwd=$_POST['pwd'];

$hashedPassword = password_hash($pwd, PASSWORD_DEFAULT);
try {
    require_once 'db.php';

    $query = "INSERT INTO users (username, password) VALUES (?, ?);";

    $stmt = $pdo-> prepare($query);

    $stmt->execute([$username, $hashedPassword]);

  

   

    header('Location: ../index.php');
die ();

} catch (PDOException $e) {
    die('Query Failed: '. $e->getMessage());
}
}else{
    header('Location: ../index.php');
} 