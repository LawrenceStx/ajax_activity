<?php

include 'connection.php';

if (isset($_POST['username'], $_POST['password'], $_POST['display_name'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $display_name = trim($_POST['display_name']);

    // Check if username exists
    $stmt = $connect->prepare("SELECT user_id FROM users WHERE username = ?");
    $stmt->execute([$username]);

    if ($stmt->rowCount() > 0) {
        echo "Username already taken!";
    } else {
        $stmt = $connect->prepare("INSERT INTO users (username, password, display_name) VALUES (?, ?, ?)");
        if ($stmt->execute([$username, $password, $display_name])) {
            echo "User registered successfully!";
        } else {
            echo "Error registering user.";
        }
    }
}
?>