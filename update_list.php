<?php
session_start();

// Redirect to login page if the user is not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'You must be logged in to update your list.']);
    exit();
}

include 'includes/db.php';

$userId = $_SESSION['user_id'];
$movieId = $_POST['movie_id'];
$action = $_POST['action']; // 'add' or 'remove'

if ($action === 'add') {
    // Add movie to user's list
    $query = "INSERT INTO user_movies (user_id, movie_id) VALUES (:user_id, :movie_id)";
    $message = 'Movie added to your list.';
} elseif ($action === 'remove') {
    // Remove movie from user's list
    $query = "DELETE FROM user_movies WHERE user_id = :user_id AND movie_id = :movie_id";
    $message = 'Movie removed from your list.';
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
    exit();
}

$stmt = $pdo->prepare($query);
$stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
$stmt->bindParam(':movie_id', $movieId, PDO::PARAM_INT);
$stmt->execute();


echo json_encode(['status' => 'success', 'message' => $message]);
?>
<script>
    document.querySelectorAll('.add-to-list').forEach(button => {
    button.addEventListener('click', function () {
        const movieId = this.getAttribute('data-movie-id');
        const action = this.textContent.includes('Add') ? 'add' : 'remove';

        fetch('update_list.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ movie_id: movieId, action: action })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Update button text
                this.textContent = action === 'add' ? 'Remove from My List' : 'Add to My List';
                alert(data.message);
            } else {
                alert(data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>