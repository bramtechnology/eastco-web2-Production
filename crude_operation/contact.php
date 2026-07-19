<?php
// =============================================
// Contact Form Handler
// Member 6: Daud Mustafa Daud (EASTC/BDTS/26/04206)
// =============================================

require_once 'config.php';

// Set response header to JSON
header('Content-Type: application/json');

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);
    $ip_address = $_SERVER['REMOTE_ADDR'];
    
    // Validate inputs
    $errors = array();
    
    if (empty($full_name)) {
        $errors[] = 'Full name is required';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    
    if (empty($subject)) {
        $errors[] = 'Subject is required';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    }
    
    if (count($errors) > 0) {
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }
    
    // Insert into database
    $sql = "INSERT INTO contacts (full_name, email, subject, message, ip_address) 
            VALUES ('$full_name', '$email', '$subject', '$message', '$ip_address')";
    
    if ($conn->query($sql)) {
        // Send email notification (in production)
        $to = 'eastcso@eastc.ac.tz';
        $email_subject = 'New Contact Form Message: ' . $subject;
        $email_body = "Name: $full_name\nEmail: $email\n\nMessage:\n$message";
        $headers = "From: $email\r\nReply-To: $email";
        
        // Uncomment in production
        // mail($to, $email_subject, $email_body, $headers);
        
        echo json_encode(['success' => true, 'message' => 'Your message has been sent successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to send message. Please try again.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}

$conn->close();
?>