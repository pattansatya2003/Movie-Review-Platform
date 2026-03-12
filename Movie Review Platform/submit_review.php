
<?php
/**
 * Submit Review - Handle review form submission
 */

$db_host = 'localhost';
$db_name = 'movie_review_db';
$db_user = 'root';
$db_pass = '';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movie_id = intval($_POST['movie_id'] ?? 0);
    $reviewer_name = trim($_POST['reviewer_name'] ?? '');
    $rating = intval($_POST['rating'] ?? 0);
    $review_text = trim($_POST['review_text'] ?? '');
    
    if (empty($movie_id)) {
        $response['message'] = 'Please select a movie';
        echo json_encode($response);
        exit;
    }
    
    if (empty($reviewer_name)) {
        $response['message'] = 'Please enter your name';
        echo json_encode($response);
        exit;
    }
    
    if ($rating < 1 || $rating > 5) {
        $response['message'] = 'Please select a rating (1-5 stars)';
        echo json_encode($response);
        exit;
    }
    
    if (empty($review_text)) {
        $response['message'] = 'Please write your review';
        echo json_encode($response);
        exit;
    }
    
    try {
        $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Insert review
        $stmt = $pdo->prepare("INSERT INTO reviews (movie_id, reviewer_name, rating, review_text) VALUES (?, ?, ?, ?)");
        $stmt->execute([$movie_id, $reviewer_name, $rating, $review_text]);
        
        // Update movie review count
        $stmt = $pdo->prepare("UPDATE movies SET reviews_count = reviews_count + 1 WHERE id = ?");
        $stmt->execute([$movie_id]);
        
        // Recalculate average rating
        $stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating FROM reviews WHERE movie_id = ?");
        $stmt->execute([$movie_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $avg_rating = round($result['avg_rating'], 1);
        
        $stmt = $pdo->prepare("UPDATE movies SET rating = ? WHERE id = ?");
        $stmt->execute([$avg_rating, $movie_id]);
        
        $response['success'] = true;
        $response['message'] = 'Review submitted successfully!';
        
    } catch (PDOException $e) {
        $response['message'] = 'Database error: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);

