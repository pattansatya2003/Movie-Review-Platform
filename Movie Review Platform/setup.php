
<?php
/**
 * Database Setup Script for Movie Review Platform
 * Run this file once to create and populate the database
 */

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';

try {
    // Connect without database first to create it
    $pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS movie_review_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✓ Database created successfully!<br>";
    
    // Select database
    $pdo->exec("USE movie_review_db");
    
    // Create movies table
    $pdo->exec("CREATE TABLE IF NOT EXISTS movies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        year INT,
        genre VARCHAR(100),
        duration VARCHAR(20),
        rating DECIMAL(3,1) DEFAULT 0,
        reviews_count INT DEFAULT 0,
        description TEXT,
        image_url VARCHAR(500),
        featured BOOLEAN DEFAULT FALSE,
        category VARCHAR(50) DEFAULT 'other',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create reviews table
    $pdo->exec("CREATE TABLE IF NOT EXISTS reviews (
        id INT AUTO_INCREMENT PRIMARY KEY,
        movie_id INT NOT NULL,
        reviewer_name VARCHAR(100) NOT NULL,
        rating INT NOT NULL,
        review_text TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
    )");
    
    // Create subscribers table
    $pdo->exec("CREATE TABLE IF NOT EXISTS subscribers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) UNIQUE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create watchlist table
    $pdo->exec("CREATE TABLE IF NOT EXISTS watchlist (
        id INT AUTO_INCREMENT PRIMARY KEY,
        movie_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
    )");
    
    echo "✓ Tables created successfully!<br>";
    
    // Insert sample movies
    $stmt = $pdo->prepare("INSERT IGNORE INTO movies (id, title, year, genre, duration, rating, reviews_count, description, image_url, featured, category) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $movies = [
        [1, 'Oppenheimer', 2023, 'Drama, Biography', '3h 00m', 8.9, 89234, 'The story of American scientist J. Robert Oppenheimer and his role in the development of the atomic bomb.', 'https://image.tmdb.org/t/p/original/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg', false, 'drama'],
        [2, 'Barbie', 2023, 'Comedy, Adventure', '1h 54m', 7.8, 112345, 'Barbie and Ken are having the time of their lives in the colorful and seemingly perfect world of Barbie Land.', 'https://image.tmdb.org/t/p/original/iuFNMS8U5cb6xfzi51Dbkovj7vM.jpg', false, 'comedy'],
        [3, 'The Batman', 2022, 'Action, Crime', '2h 56m', 8.2, 78234, 'When a sadistic serial killer begins murdering key political figures in Gotham, Batman is forced to investigate.', 'https://image.tmdb.org/t/p/original/74xTEgt7R36Fvber9r3jtvyqZaC.jpg', false, 'action'],
        [4, 'Interstellar', 2014, 'Sci-Fi, Adventure', '2h 49m', 8.7, 234567, 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity survival.', 'https://image.tmdb.org/t/p/original/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg', false, 'sci-fi'],
        [5, 'Inception', 2010, 'Sci-Fi, Action', '2h 28m', 8.8, 312456, 'A thief who steals corporate secrets through the use of dream-sharing technology.', 'https://image.tmdb.org/t/p/original/oYuLEt3zVCKq57qu2F8dT7NIa6f.jpg', false, 'sci-fi'],
        [6, 'The Dark Knight', 2008, 'Action, Crime', '2h 32m, 9.0, 456789, 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham.', 'https://image.tmdb.org/t/p/original/qJ2tW6WMUDux911r6m7haRef0WH.jpg', false, 'action'],
        [7, 'Parasite', 2019, 'Drama, Thriller', '2h 12m', 8.5, 167890, 'Greed and class discrimination threaten the newly formed symbiotic relationship.', 'https://image.tmdb.org/t/p/original/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg', false, 'drama'],
        [8, 'Everything Everywhere All at Once', 2022, 'Action, Sci-Fi', '2h 11m', 8.9, 145678, 'An aging Chinese immigrant is swept up in an insane adventure.', 'https://image.tmdb.org/t/p/original/w3LxiVYdWWRvEVdn5RYq6jIqkb1.jpg', false, 'action'],
        [9, 'Dune: Part Two', 2024, 'Sci-Fi, Adventure', '2h 46m', 8.8, 125420, 'Paul Atreides unites with Chani and the Fremen while on a warpath of revenge.', 'https://image.tmdb.org/t/p/original/8b8R8l88Qje9dn9OE8PY05Nxl1X.jpg', true, 'sci-fi'],
        [10, 'Blade Runner 2049', 2017, 'Sci-Fi, Drama', '2h 44m', 8.0, 156789, 'Young Blade Runner K discovery of a long-buried secret leads him to track down Deckard.', 'https://image.tmdb.org/t/p/original/gajva2L0rPYkEWjzgFlBXCAVBE5.jpg', false, 'sci-fi'],
        [11, 'Mad Max: Fury Road', 2015, 'Action, Adventure', '2h 00m', 8.1, 198765, 'In a post-apocalyptic wasteland, a woman rebels against a tyrannical ruler.', 'https://image.tmdb.org/t/p/original/8tZYtuWezp8JbcsvHYO0O46tFbo.jpg', false, 'action'],
        [12, 'The Shawshank Redemption', 1994, 'Drama', '2h 22m', 9.3, 567890, 'Two imprisoned men bond over a number of years, finding solace and redemption.', 'https://image.tmdb.org/t/p/original/q6y0Go1tsGEsmtFryDOJo3dEmqu.jpg', false, 'drama']
    ];
    
    foreach ($movies as $movie) {
        $stmt->execute($movie);
    }
    echo "✓ Sample movies inserted!<br>";
    
    // Insert sample reviews
    $stmt = $pdo->prepare("INSERT IGNORE INTO reviews (id, movie_id, reviewer_name, rating, review_text) VALUES (?, ?, ?, ?, ?)");
    
    $reviews = [
        [1, 1, 'Sarah Mitchell', 5, 'A masterpiece of cinema! Cillian Murphy transformation into Oppenheimer is extraordinary.'],
        [2, 2, 'James Chen', 4, 'Surprisingly deep and thoughtful. Gerwig balances humor with genuine social commentary.'],
        [3, 3, 'Emily Rodriguez', 5, 'The most atmospheric Batman film ever made. Pattinson brings a brooding intensity.'],
        [4, 5, 'Michael Park', 5, 'A mind-bending masterpiece that rewards multiple viewings.'],
        [5, 6, 'Jessica Lee', 5, 'Heath Ledger Joker is legendary. This is the definitive superhero film.'],
        [6, 9, 'David Wilson', 5, 'Dune Part Two is a monumental achievement in filmmaking.'],
        [7, 7, 'Anna Kim', 4, 'A brilliant social commentary wrapped in a thriller.'],
        [8, 8, 'Robert Taylor', 5, 'This movie is insane in the best way possible!']
    ];
    
    foreach ($reviews as $review) {
        $stmt->execute($review);
    }
    echo "✓ Sample reviews inserted!<br>";
    
    echo "<h2 style='color: #10b981;'>Database setup completed successfully!</h2>";
    echo "<p>Now you can use the Movie Review Platform with database!</p>";
    echo "<p><a href='index.php' style='color: #4f46e5; font-size: 18px;'>Go to Homepage</a></p>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Setup - CineScore</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 800px; 
            margin: 50px auto; 
            padding: 20px; 
            background: linear-gradient(135deg, #141414, #0a0a0a);
            color: white;
        }
        h2 { color: #10b981; }
        a { color: #e50914; }
    </style>
</head>
<body>
</body>
</html>

