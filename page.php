<?php
session_start();

// Redirect to login page if the user is not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

include 'includes/db.php';

$userId = $_SESSION['user_id'];

// Pagination settings
$moviesPerPage = 10; // Number of movies per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Current page
$offset = ($page - 1) * $moviesPerPage; // Calculate offset

// Fetch total number of movies in the user's list
$totalQuery = "SELECT COUNT(*) as total FROM user_movies WHERE user_id = :user_id";
$totalStmt = $pdo->prepare($totalQuery);
$totalStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
$totalStmt->execute();
$totalMovies = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];

// Calculate total number of pages
$totalPages = ceil($totalMovies / $moviesPerPage);

// Fetch movies for the current page
$query = "SELECT movies.* FROM movies 
          JOIN user_movies ON movies.id = user_movies.movie_id 
          WHERE user_movies.user_id = :user_id 
          LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
$stmt->bindParam(':limit', $moviesPerPage, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$userMovies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
    <div class="container">
        <h1 class="text-center my-4">My List</h1>
        <div class="row">
            <?php foreach ($userMovies as $movie): ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <img src="<?php echo $movie['poster_url']; ?>" 
                         alt="<?php echo $movie['title']; ?>" 
                         class="img-fluid rounded shadow">
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                    </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo ($i === $page) ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</body>
</html>