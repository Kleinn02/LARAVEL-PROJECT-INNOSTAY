<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Rooms</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2e7d32;
            --primary-light: #60ad5e;
            --primary-dark: #005005;
            --accent-color: #ffab00;
            --light-color: #f8f9fa;
            --dark-color: #263238;
            --text-light: #eceff1;
            --text-dark: #37474f;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: var(--text-dark);
            padding: 20px;
            background-image: linear-gradient(to bottom, rgba(245, 245, 245, 0.9), rgba(245, 245, 245, 0.9)), 
                              url('https://images.unsplash.com/photo-1513694203232-719a280e022f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-attachment: fixed;
        }
        
        /* Header Styles */
        header {
            width: 100%;
            max-width: 100%;
            padding-left: 100px;
            height: 50px;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1000;
            background-color: var(--dark-color);
        }
        
        header nav a {
            color: #fff;
            margin-right: 5px;
            padding: 5px 10px;
            font-size: 16px;
            transition: 0.2s;
            text-decoration: none;
        }
        
        header nav a.active {
            background: #14ff72cb;
            border-radius: 2px;
        }
        
        header nav a:hover {
            background: #14ff72cb;
            border-radius: 2px;
        }
        
        /* Main Content */
        .header-content {
            text-align: center;
            margin-bottom: 40px;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: 20px auto 40px;
        }
        
        .page-title {
            font-size: 2.5rem;
            color: var(--primary-dark);
            margin-bottom: 10px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        
        .page-subtitle {
            color: var(--text-dark);
            font-size: 1.1rem;
            font-weight: 400;
        }
        
        /* Search and Filter Section */
        .search-filter {
            max-width: 1300px;
            margin: 0 auto 30px;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .search-container {
            display: flex;
            margin-bottom: 20px;
        }
        
        #search-input {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px 0 0 8px;
            font-size: 1rem;
            outline: none;
        }
        
        #search-btn {
            padding: 0 20px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 0 8px 8px 0;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        #search-btn:hover {
            background-color: var(--primary-dark);
        }
        
        .category-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .category-btn {
            padding: 8px 15px;
            background-color: #f1f8e9;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        
        .category-btn:hover, .category-btn.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        /* Rooms Grid */
        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1300px;
            margin: 0 auto;
        }
        
        .room-card {
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }
        
        .room-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }
        
        .room-image {
            height: 220px;
            background-color: #eee;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .room-image::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50%;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
        }
        
        .room-type {
            position: absolute;
            bottom: 20px;
            left: 20px;
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
            z-index: 2;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            max-width: 70%;
        }
        
        .room-price {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background-color: var(--accent-color);
            color: var(--dark-color);
            font-weight: 700;
            font-size: 1.1rem;
            padding: 5px 15px;
            border-radius: 20px;
            z-index: 2;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .room-details {
            padding: 25px;
        }
        
        .room-features {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
            color: var(--text-dark);
            font-size: 0.95rem;
        }
        
        .room-feature {
            display: flex;
            align-items: center;
            background-color: #f1f8e9;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        
        .room-feature i {
            margin-right: 5px;
            color: var(--primary-color);
        }
        
        .room-description {
            color: #555;
            margin-bottom: 25px;
            line-height: 1.6;
            font-size: 0.95rem;
        }
        
        .book-btn {
            width: 100%;
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .book-btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.4);
        }
        
        .book-btn i {
            margin-left: 8px;
        }
        
        .badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: var(--accent-color);
            color: var(--dark-color);
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 0.8rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            header {
                padding-left: 20px;
            }
            
            .rooms-grid {
                grid-template-columns: 1fr;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .header-content {
                padding: 20px;
            }
            
            .search-container {
                flex-direction: column;
            }
            
            #search-input {
                border-radius: 8px;
                margin-bottom: 10px;
            }
            
            #search-btn {
                border-radius: 8px;
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="" class="active">Home</a>
            <a href="">About</a>
            <a href="">Offers</a>
            <a href="">Rooms</a>
            <a href="">Contact</a>
            <a href="">LogIn</a>
        </nav>
    </header>
    
    <div class="header-content">
        <h1 class="page-title">InnoStay</h1>
        <p class="page-subtitle">Experience eco-friendly comfort in our sustainable rooms</p>
    </div>
    
    <!-- Search and Filter Section -->
    <div class="search-filter">
        <div class="search-container">
            <input type="text" id="search-input" placeholder="Search rooms by name, features...">
            <button id="search-btn"><i class="fas fa-search"></i></button>
        </div>
        <div class="category-filters">
            <button class="category-btn active" data-category="all">All Rooms</button>
            <button class="category-btn" data-category="eco">Single Rooms</button>
            <button class="category-btn" data-category="family">Family Rooms</button>
            <button class="category-btn" data-category="suite">VIP Rooms</button>
        </div>
    </div>
    
    <!-- Rooms Grid (Empty - will be populated from database) -->
    <div class="rooms-grid" id="rooms-container">
        <!-- Rooms will be loaded dynamically from the database -->
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search-input');
            const searchBtn = document.getElementById('search-btn');
            const categoryBtns = document.querySelectorAll('.category-btn');
            const roomsContainer = document.getElementById('rooms-container');
            
            // Search functionality
            function searchRooms() {
                const searchTerm = searchInput.value.toLowerCase();
                const activeCategory = document.querySelector('.category-btn.active').getAttribute('data-category');
                const roomCards = document.querySelectorAll('.room-card');
                
                roomCards.forEach(card => {
                    const searchData = card.getAttribute('data-search').toLowerCase();
                    const cardCategories = card.getAttribute('data-category').split(' ');
                    
                    const searchMatch = searchData.includes(searchTerm);
                    const categoryMatch = activeCategory === 'all' || cardCategories.includes(activeCategory);
                    
                    card.style.display = (searchMatch && categoryMatch) ? 'block' : 'none';
                });
                
                checkNoResults();
            }
            
            // Category filter functionality
            categoryBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Update active button
                    categoryBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Trigger search to update results
                    searchRooms();
                });
            });
            
            // Check if no results are shown
            function checkNoResults() {
                const visibleCards = document.querySelectorAll('.room-card[style="display: block;"], .room-card:not([style])');
                
                if (visibleCards.length === 0) {
                    if (!document.querySelector('.no-results')) {
                        const noResults = document.createElement('div');
                        noResults.className = 'no-results';
                        noResults.innerHTML = '<h3>No rooms found</h3><p>Try adjusting your search or filter criteria</p>';
                        roomsContainer.appendChild(noResults);
                    }
                } else {
                    const noResults = document.querySelector('.no-results');
                    if (noResults) {
                        noResults.remove();
                    }
                }
            }
            
            // Event listeners
            searchBtn.addEventListener('click', searchRooms);
            searchInput.addEventListener('keyup', function(e) {
                if (e.key === 'Enter') {
                    searchRooms();
                }
            });
            
            // In a real application, you would fetch rooms from your database here
            // For example:
            // fetch('/api/rooms')
            //   .then(response => response.json())
            //   .then(rooms => renderRooms(rooms));
            
            // Initial check for empty state
            checkNoResults();
        });
    </script>
</body>
</html>