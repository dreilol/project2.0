<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search</title>
    <style>
        :root {
            --netflix-red: #e50914;
            --netflix-black:rgb(0, 0, 0);
            --netflix-dark-gray: #181818;
            --netflix-light-gray: #808080;
            --netflix-white: #ffffff;
        }
        
        body {
            margin: 0;
            padding: 0;
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--netflix-black);
            color: var(--netflix-white);
        }
        
        .navbar {
            display: flex;
            align-items: center;
            padding: 0 4%;
            height: 68px;
            background-color: var(--netflix-black);
            position: fixed;
            top: 0;
            width: 92%;
            z-index: 1000;
            transition: background-color 0.3s;
        }
        
        .navbar.scrolled {
            background-color: rgba(0, 0, 0, 0.9);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.25);
        }
        
        .logo img {
  width: 75px;
}
        .header{
            display: flex;
            gap: 500px;
        }
        .nav-links {
            display: flex;
            align-items: center;
            flex-grow: 1;
        }
        
        .nav-links a {
            color: var(--netflix-light-gray);
            text-decoration: none;
            margin-right: 20px;
            font-size: 14px;
            font-weight: 400;
            transition: color 0.3s;
        }
        
        .nav-links a:hover, .nav-links a.active {
            color: var(--netflix-white);
        }
        
        .nav-right {
            display: flex;
            align-items: center;1
        }
        
        .search-container {
            position: relative;
            margin-right: 20px;
        }
        
        .search-icon {
            cursor: pointer;
            padding: 8px;
            color: var(--netflix-white);
        }
        
        .search-input {
            position: absolute;
            right: 0;
            top: 0;
            background-color: var(--netflix-black);
            border: 1px solid var(--netflix-white);
            border-radius: 0;
            color: var(--netflix-white);
            padding: 7px 40px 7px 10px;
            width: 0;
            opacity: 0;
            transition: width 0.3s, opacity 0.3s;
            outline: none;
        }
        
        .search-input.active {
            width: 250px;
            opacity: 1;
        }
        
        .search-clear {
            position: absolute;
            right: 10px;
            top: 9px;
            cursor: pointer;
            color: var(--netflix-white);
            display: none;
        }
        
        .search-results {
            position: absolute;
            top: 40px;
            right: 0;
            width: 250px;
            background-color: var(--netflix-dark-gray);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.5);
            max-height: 400px;
            overflow-y: auto;
            z-index: 1001;
            display: none;
        }
        
        .result-item {
            padding: 10px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .result-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .result-title {
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .result-type {
            font-size: 12px;
            color: var(--netflix-light-gray);
        }
        
        .content {
            padding: 100px 4% 20px;
            min-height: 100vh;
        }
        
        .profile-icon {
            height: 32px;
            width: 32px;
            border-radius: 4px;
            background-color: #666;
            cursor: pointer;
        }
    </style>
</head>
<body>
<header class="header">
        <div class="logo"><img src="css/img/1.png" alt=""></div>
        <nav class="nav-links">
            <a href="/" class="active">Home</a>
            <a href="#">My list</a>
            <a href="#">Forum</a>
        </div>
        <div class="nav-right">
            <div class="search-container">
                <div class="search-icon" onclick="toggleSearch()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
                <input type="text" class="search-input" id="searchInput" placeholder="Titles, people, genres">
                <div class="search-clear" id="searchClear" onclick="clearSearch()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </div>
                <div class="search-results" id="searchResults"></div>
            </div>
            <div class="profile-icon"></div>
        </div>
    </header>

    <main class="content">
        <h1>Netflix Search Demo</h1>
        <p>Click on the search icon in the navbar to begin searching.</p>
    </main>

    <script>
        // Toggle search input visibility
        function toggleSearch() {
            const searchInput = document.getElementById('searchInput');
            searchInput.classList.toggle('active');
            
            if (searchInput.classList.contains('active')) {
                searchInput.focus();
            } else {
                clearSearch();
            }
        }
        
        // Clear search input and results
        function clearSearch() {
            const searchInput = document.getElementById('searchInput');
            const searchResults = document.getElementById('searchResults');
            const searchClear = document.getElementById('searchClear');
            
            searchInput.value = '';
            searchResults.style.display = 'none';
            searchClear.style.display = 'none';
        }
        
        // Handle search input changes
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const query = e.target.value.trim();
            const searchClear = document.getElementById('searchClear');
            const searchResults = document.getElementById('searchResults');
            
            if (query.length > 0) {
                searchClear.style.display = 'block';
                // Make AJAX request to PHP backend
                fetchSearchResults(query);
            } else {
                searchClear.style.display = 'none';
                searchResults.style.display = 'none';
            }
        });
        
        // Fetch search results from PHP backend
        function fetchSearchResults(query) {
            // Using fetch API to make AJAX request
            fetch('search.php?query=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    displaySearchResults(data);
                })
                .catch(error => {
                    console.error('Error fetching search results:', error);
                    // For demo purposes, show mock results if PHP endpoint not available
                    const mockResults = [
                        { id: 1, title: 'Stranger Things', type: 'TV Series' },
                        { id: 2, title: 'The Queen\'s Gambit', type: 'Limited Series' },
                        { id: 3, title: 'Extraction', type: 'Movie' },
                        { id: 4, title: 'Wednesday', type: 'TV Series' },
                        { id: 5, title: 'Squid Game', type: 'TV Series' }
                    ];
                    
                    const filteredResults = mockResults.filter(item => 
                        item.title.toLowerCase().includes(query.toLowerCase())
                    );
                    
                    displaySearchResults(filteredResults);
                });
        }
        
        // Display search results in the dropdown
        function displaySearchResults(results) {
            const searchResults = document.getElementById('searchResults');
            
            if (results.length === 0) {
                searchResults.innerHTML = '<div class="result-item">No results found</div>';
            } else {
                searchResults.innerHTML = '';
                results.forEach(result => {
                    const resultItem = document.createElement('div');
                    resultItem.className = 'result-item';
                    resultItem.innerHTML = `
                        <div class="result-title">${result.title}</div>
                        <div class="result-type">${result.type}</div>
                    `;
                    resultItem.addEventListener('click', () => {
                        // Handle click on result (e.g., navigate to content page)
                        alert(`You selected: ${result.title}`);
                    });
                    searchResults.appendChild(resultItem);
                });
            }
            
            searchResults.style.display = 'block';
        }
        
        // Handle click outside search area to close it
        document.addEventListener('click', function(event) {
            const searchContainer = document.querySelector('.search-container');
            const searchInput = document.getElementById('searchInput');
            
            if (!searchContainer.contains(event.target) && searchInput.classList.contains('active')) {
                searchInput.classList.remove('active');
                clearSearch();
            }
        });
        
        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 10) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>