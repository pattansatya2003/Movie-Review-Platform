
<?php
/**
 * Subscribe - Handle newsletter subscription
 */

$db_host = 'localhost';
$db_name = 'movie_review_db';
$db_user = 'root';
$db_pass = '';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    
    if (empty($email)) {
        $response['message'] = 'Please enter your email address';
        echo json_encode($response);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Please enter a valid email address';
        echo json_encode($response);
        exit;
    }
    
    try {
        $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM subscribers WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $response['message'] = 'This email is already subscribed!';
            echo json_encode($response);
            exit;
        }
        
        // Insert subscriber
        $stmt = $pdo->prepare("INSERT INTO subscribers (email) VALUES (?)");
        $stmt->execute([$email]);
        
        $response['success'] = true;
        $response['message'] = 'Thank you for subscribing!';
        
    } catch (PDOException $e) {
        $response['message'] = 'Subscription failed. Please try again.';
    }
} else {
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);

