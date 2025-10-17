<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

include 'includes/db.php';

if (!isset($_GET['id'])) {
    header('Location: admin_dashboard.php');
    exit;
}

$id = $_GET['id'];

// Fetch the movie data
$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->execute([$id]);
$movie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$movie) {
    header('Location: admin_dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $release_year = $_POST['release_year'];
    $genre = $_POST['genre'];
    $director = $_POST['director'];
    $poster_url = $_POST['poster_url'];

    $stmt = $pdo->prepare("UPDATE movies SET title = ?, description = ?, release_year = ?, genre = ?, director = ?, poster_url = ? WHERE id = ?");
    $stmt->execute([$title, $description, $release_year, $genre, $director, $poster_url, $id]);

    header('Location: admin_dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Movie</title>
    <link rel="stylesheet" href="css/addmovie.css">
</head>
<body>
    <div class="container">
    <h1>Edit Movie</h1>
    <form method="POST" action="">
        
        <input type="text" id="title" name="title" value="<?php echo $movie['title']; ?>"  required><br><br>
        
        <textarea id="description" name="description"  required><?php echo $movie['description']; ?></textarea><br><br>
       
        <input type="number" id="release_year" name="release_year" value="<?php echo $movie['release_year']; ?>"  required><br><br>
        
        <input type="text" id="genre" name="genre" value="<?php echo $movie['genre']; ?>"  required><br><br>
        
        <input type="text" id="director" name="director" value="<?php echo $movie['director']; ?>"  required><br><br>
   
        <input type="text" id="poster_url" name="poster_url" value="<?php echo $movie['poster_url']; ?>"  required><br><br>
        <button type="submit">Update Movie</button>
    </form>
    </div>

</body>
</html>