<?php
// Start the session so we can read who is logged in
session_start();

// Load the database connection
require '../config/db.php';

// If the user is NOT logged in, send them to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Get the logged-in user's ID from the session
$id = $_SESSION['user_id'];

// Fetch this user's data from the database
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <style>
        body        { font-family: Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; padding: 40px; }
        .card       { background: white; padding: 30px; border-radius: 12px; width: 400px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        img.avatar  { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid #4CAF50; }
        h2          { margin: 14px 0 4px; color: #333; }
        p           { color: #666; margin: 4px 0; }
        .btn        { display: inline-block; margin-top: 20px; padding: 10px 24px; background: #4CAF50; color: white; border-radius: 8px; text-decoration: none; }
        .btn-logout { background: #e53935; margin-left: 10px; }
    </style>
</head>
<body>
<div class="card">

    <!-- Profile picture — shows default.png if no picture uploaded -->
    <img 
        class="avatar" 
        src="../uploads/<?= htmlspecialchars($user['profile_pic']) ?>" 
        alt="Profile Picture"
        onerror="this.src='../uploads/default.png'"
    >

    <!-- User's name and email from database -->
    <h2><?= htmlspecialchars($user['name']) ?></h2>
    <p><?= htmlspecialchars($user['email']) ?></p>
    <p>Joined: <?= date('d M Y', strtotime($user['created_at'])) ?></p>

    <!-- Button to go to edit page -->
    <a href="edit.php" class="btn">Edit Profile</a>

    <!-- Logout button -->
    <a href="../auth/logout.php" class="btn btn-logout">Logout</a>

</div>
</body>
</html>