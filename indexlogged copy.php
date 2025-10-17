
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

  include 'includes/db.php';


$stmt = $pdo->prepare('SELECT username FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$username = $stmt->fetch();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=search" />
    <link rel="stylesheet" href="css/home2.css">
    <title>Document</title>
</head>
<body>
<header class="header">
        <div class="logo"><img src="css/img/1.png" alt=""></div>
        <nav class="nav">
            <a href="/" class="active">Home</a>
            <div class="dropdown">
            <button class="dropbtn">Genres

                <i class="fa fa-caret-down"></i>
            </button>
            <div class="dropdown-content">
                <a href="#Horror">Horror</a>
                <a href="#Comedy">Comedy</a>
                <a href="#Action">Action </a>
                <a href="#Sci-Fi">Sci-Fi</a>
                <a href="#Romance">Romance</a>
                <a href="#Adventure">Adventure</a>
                <a href="#Drama">Drama</a>
                <a href="#History">History</a>
                <a href="#Fantasy">Fantasy</a>
            </div>
        </div>
            <a href="#">My list</a>
            <a href="#">Forum</a>
            
        </nav>
        <div class="right-nav">
           <a href="search.php"> <div class="search-icon"><span class="material-symbols-outlined">search</span></div></a>
           <a href="logout.php">Logout</a>
            <div class="profile-menu">
                <div class="profile-pic"></div>
            </div>
        </div>
    </header>
    
    <div class="hero-section">
    <div class="hero-content">
      <h1 id="hero-title">Movie Title</h1>
      <p id="hero-description">Movie description goes here.</p>
     
    </div>
  </div>
    <!-- horror -->
    <section class="row" id="Horror">
        <h2 class="row-title">Horror</h2>
        <div class="movie-row">
    <div class="movie-card">
      <img src="css/img/horror1.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/horror2.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/horror3.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/horror4.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/horror5.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/horror6.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/horror7.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/horror8.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/horror9.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/horror10.png" alt="Movie 1">
    </div>
  </div>
    </section>
    <!-- comedy -->
    <section class="row" id="Comedy">
        <h2 class="row-title">Comedy</h2>
        <div class="movie-row">
    <div class="movie-card">
      <img src="css/img/comedy1.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/comedy2.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/comedy3.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/comedy4.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/comedy5.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/comedy6.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/comedy7.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/comedy8.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/comedy9.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/comedy10.png" alt="Movie 1">
    </div>
  </div>
    </section>
    <!-- Action -->
    <section class="row" id="Action">
        <h2 class="row-title">Action</h2>
        <div class="movie-row">
    <div class="movie-card">
      <img src="css/img/action1.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/action2.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/action3.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/action4.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/action5.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/action6.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/action7.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/action8.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/action9.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/action10.png" alt="Movie 1">
    </div>
  </div>
    </section>
<!-- Scifi -->
<section class="row" id="Sci-Fi">
        <h2 class="row-title">SCi-Fi</h2>
        <div class="movie-row">
    <div class="movie-card">
      <img src="css/img/scifi1.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/scifi2.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/scifi3.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/scifi4.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/scifi5.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/scifi6.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/scifi7.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/scifi8.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/scifi9.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/scifi10.png" alt="Movie 1">
    </div>
  </div>
    </section>
<!-- romance -->
<section class="row" id="Romance">
        <h2 class="row-title">Romance</h2>
        <div class="movie-row">
    <div class="movie-card">
      <img src="css/img/rom1.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/rom2.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/rom3.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/rom4.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/rom5.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/rom6.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/rom7.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/rom8.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/rom9.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/rom10.png" alt="Movie 1">
    </div>
  </div>
    </section>
<!-- adventure -->
<section class="row" id="Adventure">
        <h2 class="row-title">Adventure</h2>
        <div class="movie-row">
    <div class="movie-card">
      <img src="css/img/ad1.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/ad2.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/ad3.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/ad4.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/ad5.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/ad6.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/ad7.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/ad8.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/ad9.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/ad10.png" alt="Movie 1">
    </div>
  </div>
    </section>
<!-- drama -->
<section class="row" id="Drama">
        <h2 class="row-title">Drama</h2>
        <div class="movie-row">
    <div class="movie-card">
      <img src="css/img/drama1.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/drama2.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/drama3.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/drama4.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/drama5.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/drama6.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/drama7.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/drama8.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/drama9.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/drama10.png" alt="Movie 1">
    </div>
  </div>
    </section>
<!-- history -->
<section class="row" id="History">
        <h2 class="row-title">History</h2>
        <div class="movie-row">
    <div class="movie-card">
      <img src="css/img/his1.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/his2.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/his3.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/his4.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/his5.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/his6.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/his7.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/his8.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/his9.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/his10.png" alt="Movie 1">
    </div>
  </div>
    </section>
<!-- fantasy -->
<section class="row" id="Fantasy">
        <h2 class="row-title">Fantasy</h2>
        <div class="movie-row">
    <div class="movie-card">
      <img src="css/img/fan1.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/fan2.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/fan3.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/fan4.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/fan5.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/fan6.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/fan7.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/fan8.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/fan9.png" alt="Movie 1">
    </div>
    <div class="movie-card">
      <img src="css/img/fan10.png" alt="Movie 1">
    </div>
  </div>
    </section>
    
    <script>
        // Make header background solid when scrolling
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                document.querySelector('.header').classList.add('scrolled');
            } else {
                document.querySelector('.header').classList.remove('scrolled');
            }
        });
    </script>
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    e.preventDefault();
    
    const targetId = this.getAttribute('href');
    const targetElement = document.querySelector(targetId);
    
    if (targetElement) {
      // Calculate position, accounting for the 20px offset
      const offset = targetElement.getBoundingClientRect().top + window.pageYOffset - 70;
      
      window.scrollTo({
        top: offset,
        behavior: 'smooth'
      });
    }
  });
});
    </script>

    <!-- arrows for movie rows -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
  const rows = document.querySelectorAll('.movie-row');
  
  rows.forEach(row => {
    // Create arrow elements
    const leftArrow = document.createElement('button');
    leftArrow.className = 'scroll-arrow left-arrow';
    leftArrow.innerHTML = '&lt;';
    
    const rightArrow = document.createElement('button');
    rightArrow.className = 'scroll-arrow right-arrow';
    rightArrow.innerHTML = '&gt;';
    
    // Add arrows to the row's parent
    row.parentElement.appendChild(leftArrow);
    row.parentElement.appendChild(rightArrow);
    
    // Scroll functionality
    const scrollAmount = 600;
    
    leftArrow.addEventListener('click', () => {
      row.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
    });
    
    rightArrow.addEventListener('click', () => {
      row.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    });
  });
});
    </script>
    <!-- random movie script -->
     <script>
// script.js
const movies = [
  {
    title: "Avengers: Endgame",
    description: "After the devastating events of Avengers: Infinity War (2018), the universe is in ruins. With the help of remaining allies, the Avengers assemble once more in order to reverse Thanos' actions and restore balance to the universe.",
    background: "url('css/img/av2.png')",
  },
  {
    title: "Scream",
    description: "25 years after a streak of brutal murders shocked the quiet town of Woodsboro, Calif., a new killer dons the Ghostface mask and begins targeting a group of teenagers to resurrect secrets from the town's deadly past.",
    background: "url('css/img/screa.png')",
  },
  {
    title: "District 9",
    description: "In a future Earth in which aliens are isolated in a remote ghetto, a government agent finds himself banished there.",
    background: "url('css/img/zill.png')",
  },
  {
    title: "Wednesday",
    description: "Follows Wednesday Addams' years as a student, when she attempts to master her emerging psychic ability, thwart a killing spree, and solve the mystery that embroiled her parents.",
    background: "url('css/img/jb.png')",
  },
  {
    title: "Home Alone",
    description: "  An eight-year-old troublemaker, mistakenly left home alone, must defend his home against a pair of burglars on Christmas Eve.",
    background: "url('css/img/hol.png')",
  },
  {
    title: "The Notebook",
    description: "An elderly man reads to a woman with dementia the story of two young lovers whose romance is threatened by the difference in their respective social classes.",
    background: "url('css/img/not.png')",
  },
  {
    title: "Money Heist",
    description: "An unusual group of robbers attempt to carry out the most perfect robbery in Spanish history - stealing 2.4 billion euros from the Royal Mint of Spain.",
    background: "url('css/img/ama.png')",
  },
  {
    title: "Nightbooks",
    description: "Alex, a boy obsessed with scary stories, is imprisoned by an evil young witch in her contemporary New York City apartment.",
    background: "url('css/img/ada.png')",
  },
];

const heroSection = document.querySelector(".hero-section");
const heroTitle = document.getElementById("hero-title");
const heroDescription = document.getElementById("hero-description");
const heroContent = document.querySelector(".hero-content");

let currentIndex = 0; 
function getNextMovie() {
  // Get the current movie
  const movie = movies[currentIndex];

  // Increment the index for the next movie
  currentIndex = (currentIndex + 1) % movies.length; // Loop back to 0 after the last movie

  return movie;
}


function updateHeroSection() {
  const  movie = getNextMovie();

  // Fade out the content
  heroContent.style.animation = "none"; // Reset animation
  void heroContent.offsetWidth; // Trigger reflow to restart animation
  heroContent.style.animation = "fadeOut 1s ease-in-out forwards";

  // After fade-out, update the content and fade in
  setTimeout(() => {
    
      heroSection.style.backgroundImage = movie.background;
    heroTitle.textContent = movie.title;
    heroDescription.textContent = movie.description;

    // Fade in the new content
    heroContent.style.animation = "none"; // Reset animation
    void heroContent.offsetWidth; // Trigger reflow to restart animation
    heroContent.style.animation = "fadeIn 1s ease-in-out forwards";
  }, 1000); // Wait for fade-out to complete
}


// Update the hero section every 5 seconds
setInterval(updateHeroSection, 5000);

// Initialize with a random movie on page load
updateHeroSection();
     </script>
</body>
</html>