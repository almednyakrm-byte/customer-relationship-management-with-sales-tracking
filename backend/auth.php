<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their user data
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    echo json_encode($user);
    exit;
}

// Handle the login request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'login') {
    // Check if the username and password are provided
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Prepare the SQL query to select the user
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Check if the user exists and the password is correct
        if ($user && password_verify($password, $user['password'])) {
            // If the password is correct, log the user in and return a JSON response
            $_SESSION['user_id'] = $user['id'];
            echo json_encode(['message' => 'Login successful']);
            exit;
        } else {
            // If the password is incorrect, return an error message
            echo json_encode(['message' => 'Invalid username or password']);
            exit;
        }
    } else {
        // If the username or password is missing, return an error message
        echo json_encode(['message' => 'Missing username or password']);
        exit;
    }
}

// Handle the registration request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'register') {
    // Check if the username, email, and password are provided
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if the username is already taken
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        if ($user) {
            // If the username is taken, return an error message
            echo json_encode(['message' => 'Username already taken']);
            exit;
        }

        // Check if the email is already taken
        $query = "SELECT * FROM users WHERE email = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        if ($user) {
            // If the email is taken, return an error message
            echo json_encode(['message' => 'Email already taken']);
            exit;
        }

        // Hash the password and insert the user into the database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("sss", $username, $email, $hashed_password);
        $stmt->execute();

        // Log the user in and return a JSON response
        $_SESSION['user_id'] = $mysqli->insert_id;
        echo json_encode(['message' => 'Registration successful']);
        exit;
    } else {
        // If the username, email, or password is missing, return an error message
        echo json_encode(['message' => 'Missing username, email, or password']);
        exit;
    }
}

// Handle the logout request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'logout') {
    // Destroy the session and return a JSON response
    session_destroy();
    echo json_encode(['message' => 'Logout successful']);
    exit;
}

// Handle the session status request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Return a JSON response with the session status
    echo json_encode(['logged_in' => isset($_SESSION['user_id'])]);
    exit;
}