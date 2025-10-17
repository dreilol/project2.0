<?php
session_start();

if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit;
}

include 'includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Redirect to homepage if 'id' is missing or invalid
    header("Location: indexlogged.php");
    exit();
}

$movieId = intval($_GET['id']); // Convert to integer for safety

// Fetch movie details from the database
$query = "SELECT * FROM movies WHERE id = :id";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':id', $movieId, PDO::PARAM_INT);
$stmt->execute();
$movie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$movie) {
    // Redirect to homepage if movie is not found
    header("Location: indexlogged.php");
    exit();
}
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    // Prepare the SQL statement to fetch the username
    $stmt2 = $pdo->prepare("SELECT username FROM users WHERE id = :id");
    $stmt2->execute(['id' => $userId]);

    // Fetch the username
    $user = $stmt2->fetch();

    if ($user) {
        $username = $user['username'];
       
    } else {
        echo "User not found.";
    }
} else {
    echo "User is not logged in.";
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $movie['title'];
    $description = $_POST['description'];
  $user_name = $username;
    $genre = $movie['genre'];
   $rating = $_POST['rating'];
    $poster_url = $movie['poster_url'];
$review_title=$_POST['review_title'];
    $stmt1 = $pdo->prepare("INSERT INTO reviews (movie_name, user_name, genre, review_text, poster_url, rating, review_title) VALUES (?, ?, ?, ?, ?, ?,?)");
    $stmt1->execute([$title, $user_name, $genre, $description, $poster_url, $rating,  $review_title]);

    header('Location: indexlogged.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Movie</title>
    <link rel="stylesheet" href="css/addreco.css">
</head>
<body>
    <div class="parent">
        <div class="div1">
    <h1>Add a recommendation</h1>
    </div>
   
    <div class="div3">
    <img src="<?= $movie['poster_url'] ?>" alt="">
    </div>
    <br>
    <form method="POST" action="">
        <div class="div4">
    <input type="text" id="title" name="review_title" placeholder="Title of your recommendation" required></div>
    <div class="div5">    <textarea id="description" name="description" placeholder="description" required></textarea></div>
   
        
        
       <div class="div6">
       <div class="star-rating">
                <input type="radio" id="star5" name="rating" value="5" required>
                <label for="star5" title="5 stars">&#9733;</label>
                <input type="radio" id="star4" name="rating" value="4">
                <label for="star4" title="4 stars">&#9733;</label>
                <input type="radio" id="star3" name="rating" value="3">
                <label for="star3" title="3 stars">&#9733;</label>
                <input type="radio" id="star2" name="rating" value="2">
                <label for="star2" title="2 stars">&#9733;</label>
                <input type="radio" id="star1" name="rating" value="1">
                <label for="star1" title="1 star">&#9733;</label>
            </div>
        <button type="submit">Add recommendation</button>
        </div>
    </form>
    </div>
</body>
</html>