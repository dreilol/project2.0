<?php
session_start();
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    $backUrl = "indexlogged.php"; // Redirect to logged-in homepage
} else {
   $backUrl = "index.php";
    
}
// Database connection
$servername = "localhost";
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "movie_review"; // Replace with your database name

try {
    // Create a PDO instance
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    
    // Set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Fetch reviews from the database
    $sql = "SELECT * FROM reviews ORDER BY review_date DESC";
    $stmt = $conn->query($sql);
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
   
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
$conn = null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
      
        @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap');
        body{
            background-color: rgb(0, 0, 0);
         
        }
        .container{
        
  margin-left: 180px;
    backdrop-filter: blur(3px);
            display: flex;
            gap: 8px;
            width: fit-content;
            height: fit-content;
            padding: 20px 40px;
            
        }
        img{
            width: 100%;
    
        border-radius: 20px;
           
            max-width: 350px;
        }
        .ey{
            display: flex;
            gap: 51px;
           
            width: fit-content;
           padding: 0px 20px;
            line-height: 1px;
            
        }
        .user{
            font-family: "Bebas Neue", sans-serif;
            font-size: 15px;
            color: red;
        }
        .genre{
            font-family: "Bebas Neue", sans-serif;
            font-size: 15px;
            color: red;
        }
        .date{
            font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            font-size: 15px;
            color: white;
        }
        .description{
            width: 500px;
        }
        .g2{
     
      width: fit-content;
      height: fit-content;
      padding: 0px 20px  10px 20px;
        }
        .rate{
        color: yellow;
            font-size: 30px;
            width: fit-content;
            height: fit-content;
        }
        .title{
            font-family: "Bebas Neue", sans-serif;
            font-size: 3vw;
            color: white;
            width: fit-content;
            height: fit-content;
           margin-top: -50px;
            padding: 0px;
            text-shadow: -3px 1px 6px rgba(0,0,0,1);

        }
        .revti{
            font-size: 30px;
            line-height: 1px;
            font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif ;
            color: white;
        }
        .description{
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            font-size: 20px;
            color: white;
        }
        .g3{
            margin-top: -50px;
            height: fit-content;
            width:  fit-content;
            background-color:rgb(46, 48, 57);
            padding: 0px 20px 5px 20px;
            border-radius: 20px;
        }
        .header {

display: flex;


width: 100%;
height: 60px;
}

.header.scrolled {
background-color: #000000c9;
}
.logo img {
  width: 150px;
  margin-top: -55px;
}

.nav {
    padding: 5px;
    border-radius: 5px;
    background-color: red;
    width: fit-content;
    height: fit-content;
    margin-top: 20px;
}

.nav a {
    color: #e5e5e5;
    text-decoration: none;
    font-size: 14px;
    transition: color 0.3s;
font-size: 15px;
font-family: "Bebas Neue", sans-serif;
}
     

 </style>
</head>
<body>
<header class="header">
        <div class="logo"><img src="css/img/1.png" alt=""></div>
        <div class="nav">
            <a href="<?= $backUrl?>" >Back to home</a>
            
         
            
        </div>
     

    </header>
   
    <?php foreach ($reviews as $review): ?>
        <div class="container">
        <div class="g1">
        <img src="<?php echo $review['poster_url']; ?>" class="movie-poster">
        <div class="ey">
     <div class="user"><p><?php echo $review['user_name']; ?></p></div>
     <div class="genre"><p><?php echo $review['genre']; ?></p></div>
     <div class="date"><p><?php echo $review['review_date']; ?></p></div>
     </div>
     </div>
    
     <div class="g2">
     <div class="title"><p><?php echo $review['movie_name']; ?></p></div>
     <div class="g3">
     <div class="rate"><p><?php     for ($i = 1; $i <= 5; $i++) {
                if ($i <= $review['rating']) {
                    echo "&#9733;"; // Filled star
                } else {
                    echo "&#9734;"; // Empty star
                }
            } ?></p></div>
     <div class="revti"><p><?php echo $review['review_title']; ?></p></div>
   
     <div class="description"><p><?php echo $review['review_text']; ?></p></div>
     </div>
     </div>
     </div>
        <?php endforeach; ?>
  
</body>
</html>
