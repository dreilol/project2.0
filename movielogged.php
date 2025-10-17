<?php
session_start();

// Redirect to logged-in homepage if the user is logged in
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    $backUrl = "indexlogged.php"; // Redirect to logged-in homepage
} else {
    header("Location: index.php
    ");
    exit();
}

// Include the database connection script
include 'includes/db.php';

// Check if the 'id' parameter exists and is a valid number
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Redirect to homepage if 'id' is missing or invalid
    header("Location: $backUrl");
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
    header("Location: $backUrl");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $movie['title']; ?> - Movie Details</title>
    <style>
          @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap');
        body {
            font-family: Arial, sans-serif;
           background-image: url(css/img/1.1.png);
           background-size: cover;
            color: #fff;
            padding: 20px;
            
        }
        body::-webkit-scrollbar{
  display: none;
}
        .movie-details {
            max-width: 2000px;
            margin: 0 auto;
            
            height: fit-content;
            display: grid;
    grid-template-columns: repeat(5, 1fr);
    grid-template-rows: repeat(6, 1fr);
    gap:40px;
        }
        .movie-poster {
            width: 100%;
         position: absolute;
         margin-left: 100px;
            margin-top: 100px;
            max-width: 350px;
            
            grid-column: span 2 / span 2;
            border-radius: 14px;
background: #300303;
box-shadow:  8px 8px 23px #2a0303,
             -8px -8px 23px #360303;
    grid-row: span 6 / span 6;
    grid-column-start: 1;
    grid-row-start: 2;
        }
      .title{
        width: 700px;
        height: fit-content;
       font-size: 1.5vw;
       color:rgb(255, 255, 255);
        margin-left: -10px;
        font-family: "Bebas Neue", sans-serif;
     margin-top: -50px;
     text-shadow: -3px 1px 6px rgba(0,0,0,1);
        grid-column: span 2 / span 2;
    grid-column-start: 3;
    grid-row-start: 2;
      }
      .year{
        width: fit-content;
        height:fit-content;
        padding: 0px 6px;
        color:rgb(255, 255, 255);
        font-size: 23px;
       margin-left: -10px;
        margin-top: -70px;
        text-shadow: -3px 1px 6px rgba(0,0,0,1);
        font-family: "Bebas Neue", sans-serif;
        background-color: rgba(52, 1, 1, 0.61);
    line-height: 1px;
    backdrop-filter: blur(3px);
    padding: 0px 10px;
        border-radius: 10px;
        grid-column-start: 3;
        grid-row-start: 3;
       
      }
      .genre{
        width: fit-content;
        height: fit-content;
        font-family: "Bebas Neue", sans-serif;
        text-shadow: -3px 1px 6px rgba(0,0,0,1);
        background-color: rgba(52, 1, 1, 0.61);
    line-height: 2px;
    backdrop-filter: blur(3px);
    padding: 0px 10px;
        border-radius: 10px;
        font-size: 23px;
       margin-left: -190px;
        margin-top: -70px;
       
        grid-column-start: 4;
    grid-row-start: 3;
      }
      .des{
        max-width: 800px;
      height: fit-content;
      width: fit-content;
        padding: 6px;
        border-radius: 10px;
        font-size: 20px;
        margin-top: -120px;
        margin-left: -10px;

        background-color:rgb(42, 42, 43);
        grid-column: span 2 / span 2;
    grid-row: span 2 / span 2;
    grid-column-start: 3;
    grid-row-start: 4;
      }
      .dire{
       width: 250px;
   margin-top: -100px;
        padding: 10px;
        font-size: 20px;
        color:rgb(255, 255, 255);
        text-shadow: -3px 1px 6px rgba(0,0,0,1);
       
        grid-column-start: 3;
        grid-row-start: 6;
      }
      .dire strong{
        color: white;
      }
      .ey{
        grid-column-start: 1;
    grid-row-start: 1;
      }
   .mke{
    grid-column-start: 3;
    grid-row-start: 7;
    margin-top:-150px;
    margin-left: -10px;
   }
        .back-button {
            display: inline-block;
            
            padding: 10px 20px;
            background-color: #e50914;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-button:hover {
            background-color: #f40612;
        }
        
    </style>
</head>
<body>
    
    <div class="movie-details">
        <img src="<?php echo $movie['poster_url']; ?>" alt="<?php echo $movie['title']; ?>" class="movie-poster">
     
            <div class="title">
            <h1><?php echo $movie['title']; ?></h1>
            </div>
            <div class="year"><p> <?php echo $movie['release_year']; ?></p></div>
            <div class="genre"><p> <?php echo $movie['genre']; ?></p></div>
           <div class="des"> <p> <?php echo $movie['description']; ?></p></div>
           <div class="dire"> <p><strong>Director</strong> <?php echo $movie['director']; ?></p></div>

            
<div class="ey"> <a href="<?php echo $backUrl; ?>" class="back-button">Back to Home</a></div>
       <div class="mke"><a href="reco.php?id=<?php echo $movie['id']; ?>" class="back-button">Make a recommendation</a></div>
        
    </div>
 
</body>
</html>