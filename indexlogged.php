
<?php 
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
  header("Location: login.php");
  exit();
}


if (!isset($_SESSION['user_id'])) {
  die("User ID not found in session. Please log in again.");
}

include 'includes/db.php'; 
$userId = $_SESSION['user_id'];
$query = "SELECT * FROM movies ORDER BY genre, title";
$stmt = $pdo->prepare($query);
$stmt->execute();
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Organize movies by genre
$moviesByGenre = [];
foreach ($movies as $movie) {
    $genre = $movie['genre'];
    if (!isset($moviesByGenre[$genre])) {
        $moviesByGenre[$genre] = [];
    }
    $moviesByGenre[$genre][] = $movie;}
// diff
    if (isset($_SESSION['user_id'])) {
      $userId = $_SESSION['user_id'];
  
      // Prepare the SQL statement to fetch the username
      $stmt = $pdo->prepare("SELECT username FROM users WHERE id = :id");
      $stmt->execute(['id' => $userId]);
  
      // Fetch the username
      $user = $stmt->fetch();
  
      if ($user) {
          $username = $user['username'];
         
      } else {
          echo "User not found.";
      }
  } else {
      echo "User is not logged in.";
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=search" />
    <link rel="stylesheet" href="css/home2.css">
  
    <title>Homepage</title>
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
            <?php foreach ($moviesByGenre as $genre => $movies): ?>
            <a href="#<?php echo strtolower(str_replace(' ', '-', $genre)); ?>"><?php echo htmlspecialchars($genre); ?></a></li>
        <?php endforeach; ?>
            </div>
        </div>
            
            <a href="forum.php">Forum</a>
            
        </nav>
        <div class="right-nav">
           
           <a href="logout.php">Logout</a>
          
            <h3><?php echo $username?></h3>
        </div>

    </header>
    
    <div class="hero-section">
    <div class="hero-content">
      <h1 id="hero-title">Movie Title</h1>
      <p id="hero-description">Movie description goes here.</p>
     
    </div>
  </div>
  <?php foreach ($moviesByGenre as $genre => $movies): ?>

    <div class="genre-row" id="<?php echo strtolower(str_replace(' ', '-', $genre)); ?>">
    
   
          <section class="#<?php echo htmlspecialchars($genre); ?>">
            <div class="genre-title"><?php echo htmlspecialchars($genre); ?></div>
                <!-- Scroll Left Button -->
                <button class="scroll-button scroll-left" onclick="scrollHorizontally('<?php echo strtolower(str_replace(' ', '-', $genre)); ?>', -1)">&#10094;</button>
            <div class="movie-row" id="movie-row-<?php echo strtolower(str_replace(' ', '-', $genre)); ?>">

                <?php foreach ($movies as $movie): ?>
                  
                  <a href="movielogged.php?id=<?php echo $movie['id']; ?>" >
                  <img src="<?php echo $movie['poster_url']; ?>" 
                 alt="<?php echo $movie['title']; ?>" 
                 class="movie-poster">
          
                    </a>              
                   
                <?php endforeach; ?>
            
            </div>
            <!-- Scroll Right Button -->
            <button class="scroll-button scroll-right" onclick="scrollHorizontally('<?php echo strtolower(str_replace(' ', '-', $genre)); ?>', 1)">&#10095;</button>
        </div>
        
    <?php endforeach; ?>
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

<script>
function scrollHorizontally(genreId, direction) {
    const movieRow = document.getElementById(`movie-row-${genreId}`);
    const scrollAmount = 400; // Adjust this value to control how much to scroll

    if (direction === 1) {
        // Scroll right
        movieRow.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    } else {
        // Scroll left
        movieRow.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
    }
}
</script>
</body>
</html>