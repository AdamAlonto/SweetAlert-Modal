<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Invalid request'];

if (isset($_POST['action'])) {
    if ($_POST['action'] == 'register') {
        $username = $_POST['username'];
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $password = $_POST['password'];

        if (empty($username) || empty($firstname) || empty($lastname) || empty($password)) {
            $response['message'] = 'All fields are required';
        } elseif (strlen($password) < 8) {
            $response['message'] = 'Password must be at least 8 characters long';
        } else {
            $sql = "SELECT * FROM users WHERE username = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $response['message'] = 'Username already exists';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $is_admin = 0;
                if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] && isset($_POST['is_admin']) && $_POST['is_admin'] == 1) {
                    $is_admin = 1;
                }
                $sql = "INSERT INTO users (username, firstname, lastname, password, is_admin) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('ssssi', $username, $firstname, $lastname, $hashed_password, $is_admin);

                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'User registered successfully';
                } else {
                    $response['message'] = 'Error: ' . $stmt->error;
                }
            }
        }
    }

    if ($_POST['action'] == 'login') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        if (empty($username) || empty($password)) {
            $response['message'] = 'All fields are required';
        } else {
            $sql = "SELECT * FROM users WHERE username = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['is_admin'] = $user['is_admin'];
                    $response['success'] = true;
                } else {
                    $response['message'] = 'Invalid password';
                }
            } else {
                $response['message'] = 'User not found';
            }
        }
    }
}

if (isset($_GET['action'])) {
    if ($_GET['action'] == 'get_users') {
        if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
            $response['message'] = 'Unauthorized';
        } else {
            $sql = "SELECT id, username, firstname, lastname, is_admin, date_added FROM users";
            $result = $conn->query($sql);
            $users = [];
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
            $response['success'] = true;
            $response['users'] = $users;
        }
    }
}

echo json_encode($response);
?>