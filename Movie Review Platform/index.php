
<?php
/**
 * Movie Review Platform - Main Page with Database
 */

$db_host = 'localhost';
$db_name = 'movie_review_db';
$db_user = 'root';
$db_pass = '';

$movies = [];
$reviews = [];
$featuredMovie = null;
$dbConnected = false;

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $dbConnected = true;
    
    // Get featured movie
    $stmt = $pdo->query("SELECT * FROM movies WHERE featured = TRUE LIMIT 1");
    $featuredMovie = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // If no featured movie, get the first one
    if (!$featuredMovie) {
        $stmt = $pdo->query("SELECT * FROM movies LIMIT 1");
        $featuredMovie = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get all movies
    $stmt = $pdo->query("SELECT * FROM movies ORDER BY rating DESC");
    $movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get recent reviews
    $stmt = $pdo->query("SELECT r.*, m.title as movie_title, m.image_url as movie_image FROM reviews r LEFT JOIN movies m ON r.movie_id = m.id ORDER BY r.created_at DESC LIMIT 6");
    $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $dbConnected = false;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Review Platform - Ratings, Reviews & Recommendations</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <i class="fas fa-film"></i>
                <span>CineScore</span>
            </div>
            <ul class="nav-links">
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#movies">Movies</a></li>
                <li><a href="#reviews">Reviews</a></li>
                <li><a href="#recommendations">Recommendations</a></li>
            </ul>
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search movies...">
                <button><i class="fas fa-search"></i></button>
            </div>
            <div class="menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <span class="hero-badge">Featured</span>
            <h1 class="hero-title"><?php echo $dbConnected && $featuredMovie ? htmlspecialchars($featuredMovie['title']) : 'Dune: Part Two'; ?></h1>
            <div class="hero-meta">
                <span class="genre"><?php echo $dbConnected && $featuredMovie ? htmlspecialchars($featuredMovie['genre']) : 'Sci-Fi, Adventure'; ?></span>
                <span class="year"><?php echo $dbConnected && $featuredMovie ? htmlspecialchars($featuredMovie['year']) : '2024'; ?></span>
                <span class="duration"><?php echo $dbConnected && $featuredMovie ? htmlspecialchars($featuredMovie['duration']) : '2h 46m'; ?></span>
            </div>
            <div class="hero-rating">
                <div class="stars">
                    <?php 
                    $rating = $dbConnected && $featuredMovie ? floatval($featuredMovie['rating']) : 8.8;
                    $fullStars = floor($rating);
                    $hasHalfStar = ($rating - $fullStars) >= 0.5;
                    for ($i = 0; $i < 5; $i++) {
                        if ($i < $fullStars) {
                            echo '<i class="fas fa-star"></i>';
                        } elseif ($i == $fullStars && $hasHalfStar) {
                            echo '<i class="fas fa-star-half-alt"></i>';
                        } else {
                            echo '<i class="far fa-star"></i>';
                        }
                    }
                    ?>
                </div>
                <span class="rating-number"><?php echo $rating; ?>/10</span>
                <span class="review-count">(<?php echo $dbConnected && $featuredMovie ? number_format($featuredMovie['reviews_count']) : '125,420'; ?> reviews)</span>
            </div>
            <p class="hero-description">
                <?php echo $dbConnected && $featuredMovie ? htmlspecialchars($featuredMovie['description']) : 'Paul Atreides unites with Chani and the Fremen while on a warpath of revenge against the conspirators who destroyed his family.'; ?>
            </p>
            <div class="hero-buttons">
                <button class="btn-primary"><i class="fas fa-play"></i> Watch Trailer</button>
                <button class="btn-secondary"><i class="fas fa-plus"></i> Add to Watchlist</button>
            </div>
        </div>
        <div class="hero-image">
            <img src="<?php echo $dbConnected && $featuredMovie ? htmlspecialchars($featuredMovie['image_url']) : 'https://image.tmdb.org/t/p/original/8b8R8l88Qje9dn9OE8PY05Nxl1X.jpg'; ?>" alt="<?php echo $dbConnected && $featuredMovie ? htmlspecialchars($featuredMovie['title']) : 'Dune Part Two'; ?>">
        </div>
    </section>

    <!-- Movies Section -->
    <section id="movies" class="movies-section">
        <div class="section-header">
            <h2>Popular Movies</h2>
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="action">Action</button>
                <button class="filter-btn" data-filter="drama">Drama</button>
                <button class="filter-btn" data-filter="sci-fi">Sci-Fi</button>
                <button class="filter-btn" data-filter="comedy">Comedy</button>
            </div>
        </div>
        <div class="movies-grid" id="moviesGrid">
            <?php if ($dbConnected): ?>
                <?php foreach ($movies as $movie): ?>
                    <div class="movie-card" data-category="<?php echo htmlspecialchars($movie['category']); ?>">
                        <div class="movie-poster">
                            <img src="<?php echo htmlspecialchars($movie['image_url']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" loading="lazy">
                            <div class="movie-rating-badge">
                                <i class="fas fa-star"></i>
                                <span><?php echo htmlspecialchars($movie['rating']); ?></span>
                            </div>
                        </div>
                        <div class="movie-info">
                            <h3><?php echo htmlspecialchars($movie['title']); ?></h3>
                            <div class="movie-meta">
                                <span class="movie-genre"><?php echo html['genre'];specialchars($movie ?></span>
                                <span><?php echo htmlspecialchars($movie['year']); ?></span>
                            </div>
                            <div class="movie-reviews-count">
                                <i class="fas fa-comment"></i>
                                <span><?php echo number_format($movie['reviews_count']); ?> reviews</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Reviews Section -->
    <section id="reviews" class="reviews-section">
        <div class="section-header">
            <h2>Latest Reviews</h2>
            <a href="#" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="reviews-grid" id="reviewsGrid">
            <?php if ($dbConnected && count($reviews) > 0): ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer-avatar"><?php echo strtoupper(substr($review['reviewer_name'], 0, 1)); ?></div>
                            <div class="reviewer-info">
                                <h4><?php echo htmlspecialchars($review['reviewer_name']); ?></h4>
                                <span><?php echo date('M d, Y', strtotime($review['created_at'])); ?></span>
                            </div>
                            <div class="review-rating">
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                    <i class="fas fa-star <?php echo $i < $review['rating'] ? 'active' : ''; ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="review-movie">
                            <img src="<?php echo htmlspecialchars($review['movie_image']); ?>" alt="<?php echo htmlspecialchars($review['movie_title']); ?>">
                            <h5><?php echo htmlspecialchars($review['movie_title']); ?></h5>
                        </div>
                        <p class="review-text"><?php echo htmlspecialchars($review['review_text']); ?></p>
                        <div class="review-footer">
                            <div class="review-likes">
                                <button><i class="fas fa-thumbs-up"></i> <span>124</span></button>
                                <button><i class="fas fa-thumbs-down"></i> <span>8</span></button>
                            </div>
                            <button><i class="fas fa-reply"></i> Reply</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Write Review Section -->
    <section class="write-review-section">
        <div class="write-review-container">
            <h2>Share Your Review</h2>
            <p>Have you watched a movie recently? Share your thoughts with our community!</p>
            <form id="reviewForm" class="review-form" method="POST" action="submit_review.php">
                <div class="form-group">
                    <select id="movieTitle" name="movie_id" required>
                        <option value="">Select Movie</option>
                        <?php if ($dbConnected): ?>
                            <?php foreach ($movies as $movie): ?>
                                <option value="<?php echo $movie['id']; ?>"><?php echo htmlspecialchars($movie['title']); ?></option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="9">Dune: Part Two</option>
                            <option value="1">Oppenheimer</option>
                            <option value="2">Barbie</option>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <input type="text" id="reviewerName" name="reviewer_name" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <div class="rating-input">
                        <span>Your Rating:</span>
                        <div class="star-rating" id="starRating">
                            <i class="far fa-star" data-rating="1"></i>
                            <i class="far fa-star" data-rating="2"></i>
                            <i class="far fa-star" data-rating="3"></i>
                            <i class="far fa-star" data-rating="4"></i>
                            <i class="far fa-star" data-rating="5"></i>
                        </div>
                        <input type="hidden" id="ratingValue" name="rating" value="0">
                    </div>
                </div>
                <div class="form-group">
                    <textarea id="reviewText" name="review_text" placeholder="Write your review..." rows="5" required></textarea>
                </div>
                <button type="submit" class="btn-primary">Submit Review</button>
            </form>
        </div>
    </section>

    <!-- Recommendations Section -->
    <section id="recommendations" class="recommendations-section">
        <div class="section-header">
            <h2>Recommended For You</h2>
            <p class="section-subtitle">Based on your viewing history and preferences</p>
        </div>
        <div class="recommendations-grid" id="recommendationsGrid">
            <?php if ($dbConnected): ?>
                <?php 
                $recommendations = array_slice($movies, 0, 4);
                $matches = [95, 92, 88, 85];
                $i = 0;
                foreach ($recommendations as $rec): 
                ?>
                    <div class="recommendation-card">
                        <span class="recommendation-badge">Recommended</span>
                        <div class="recommendation-poster">
                            <img src="<?php echo htmlspecialchars($rec['image_url']); ?>" alt="<?php echo htmlspecialchars($rec['title']); ?>" loading="lazy">
                            <div class="recommendation-overlay">
                                <div class="recommendation-rating">
                                    <i class="fas fa-star"></i>
                                    <span><?php echo htmlspecialchars($rec['rating']); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="recommendation-info">
                            <h3><?php echo htmlspecialchars($rec['title']); ?></h3>
                            <div class="recommendation-meta">
                                <span><?php echo htmlspecialchars($rec['year']); ?></span>
                                <span><?php echo htmlspecialchars($rec['genre']); ?></span>
                            </div>
                            <span class="recommendation-match"><?php echo $matches[$i]; ?>% Match</span>
                        </div>
                    </div>
                <?php $i++; endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="newsletter-container">
            <h2>Stay Updated</h2>
            <p>Get the latest movie news, reviews, and recommendations delivered to your inbox.</p>
            <form class="newsletter-form" method="POST" action="subscribe.php">
                <input type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" class="btn-primary">Subscribe</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <div class="logo">
                    <i class="fas fa-film"></i>
                    <span>CineScore</span>
                </div>
                <p>Your trusted source for movie ratings, reviews, and personalized recommendations.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#movies">Movies</a></li>
                    <li><a href="#reviews">Reviews</a></li>
                    <li><a href="#recommendations">Recommendations</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Categories</h3>
                <ul>
                    <li><a href="#">Action</a></li>
                    <li><a href="#">Drama</a></li>
                    <li><a href="#">Sci-Fi</a></li>
                    <li><a href="#">Comedy</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <ul>
                    <li><i class="fas fa-envelope"></i> info@cinescore.com</li>
                    <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                    <li><i class="fas fa-map-marker-alt"></i> Los Angeles, CA</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 CineScore. All rights reserved.</p>
        </div>
    </footer>

    <?php if (!$dbConnected): ?>
        <div style="position: fixed; bottom: 10px; right: 10px; background: #ef4444; color: white; padding: 10px 20px; border-radius: 5px; z-index: 1000;">
            <a href="setup.php" style="color: white; text-decoration: underline;">Database not connected - Click to Setup</a>
        </div>
    <?php endif; ?>

    <script src="script.js"></script>
</body>

</html>

