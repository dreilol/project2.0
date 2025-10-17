<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $release_year = $_POST['release_year'];
    $genre = $_POST['genre'];
    $director = $_POST['director'];
    $poster_url = $_POST['poster_url'];

    $stmt = $pdo->prepare("INSERT INTO movies (title, description, release_year, genre, director, poster_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $description, $release_year, $genre, $director, $poster_url]);

    header('Location: admin_dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Movie</title>
    <link rel="stylesheet" href="css/addmovie.css">
</head>
<body>
    <div class="container">
    <h1>Add New Movie</h1>
    <form method="POST" action="">
        <input type="text" id="title" name="title" placeholder="Title" required><br><br>
        <textarea id="description" name="description" placeholder="description" required></textarea><br><br>
        <input type="number" id="release_year" name="release_year" placeholder="Release Year" required><br><br>
        <input type="text" id="genre" name="genre" placeholder="genre" required><br><br>
        <input type="text" id="director" name="director" placeholder="Director" required><br><br>
        <input type="text" id="poster_url" name="poster_url" placeholder="Poster URL" required><br><br>
        <button type="submit">Add Movie</button>
        
    </form>
    </div>
</body>
</html>