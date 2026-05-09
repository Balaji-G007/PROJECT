<?php
session_start();
require '../config/db.php';

// Protect this page — only logged-in users can access it
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id    = $_SESSION['user_id'];
$error = "";
$success = "";

// -----------------------------------------------
// WHEN THE FORM IS SUBMITTED (user clicked Save)
// -----------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Clean the name input
    $name = htmlspecialchars(strip_tags(trim($_POST["name"])));

    // Start with the old picture (in case no new one is uploaded)
    $stmt = mysqli_prepare($conn, "SELECT profile_pic FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    $pic = $row['profile_pic'];

    // -----------------------------------------------
    // Handle profile picture upload (if user chose a file)
    // -----------------------------------------------
    if (!empty($_FILES['profile_pic']['name'])) {

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size      = 2 * 1024 * 1024; // 2MB limit

        $file_type = $_FILES['profile_pic']['type'];
        $file_size = $_FILES['profile_pic']['size'];

        if (!in_array($file_type, $allowed_types)) {
            $error = "Only JPG, PNG, GIF or WEBP images are allowed.";

        } elseif ($file_size > $max_size) {
            $error = "Image must be smaller than 2MB.";

        } else {
            // Create a unique filename so files don't overwrite each other
            $ext     = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
            $newname = uniqid('pic_') . '.' . strtolower($ext);

            // Move the uploaded file into the uploads folder
            $destination = "../uploads/" . $newname;
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $destination)) {
                $pic = $newname; // Update the pic variable to the new filename
            } else {
                $error = "Upload failed. Check that the uploads folder exists.";
            }
        }
    }

    // -----------------------------------------------
    // Save name and picture to the database
    // -----------------------------------------------
    if (!$error) {
        $stmt = mysqli_prepare($conn, "UPDATE users SET name = ?, profile_pic = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $name, $pic, $id);

        if (mysqli_stmt_execute($stmt)) {
            // Update the session name so the page reflects new name immediately
            $_SESSION['user_name'] = $name;
            $success = "Profile updated successfully!";
        } else {
            $error = "Database error. Please try again.";
        }
    }
}

// -----------------------------------------------
// Load the current user data to pre-fill the form
// -----------------------------------------------
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <style>
        body        { font-family: Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; padding: 40px; }
        .card       { background: white; padding: 30px; border-radius: 12px; width: 420px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2          { margin: 0 0 20px; color: #333; text-align: center; }
        img.avatar  { display: block; margin: 0 auto 20px; width: 90px; height: 90px; border-radius: 50%; object-fit: cover; border: 3px solid #4CAF50; }
        label       { display: block; font-size: 13px; color: #555; margin-bottom: 4px; }
        input[type=text], input[type=file] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; box-sizing: border-box; margin-bottom: 16px; }
        button      { width: 100%; padding: 12px; background: #4CAF50; color: white; border: none; border-radius: 8px; font-size: 15px; cursor: pointer; }
        button:hover { background: #43A047; }
        .back       { display: block; text-align: center; margin-top: 14px; color: #888; font-size: 13px; text-decoration: none; }
        .error      { background: #FFEBEE; color: #c62828; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
        .success    { background: #E8F5E9; color: #2e7d32; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
    </style>
</head>
<body>
<div class="card">
    <h2>Edit Profile</h2>

    <!-- Show error or success messages -->
    <?php if ($error):   ?><div class="error"><?= $error ?></div><?php endif; ?>
    <?php if ($success): ?><div class="success"><?= $success ?></div><?php endif; ?>

    <!-- Current profile picture preview -->
    <img 
        class="avatar" 
        src="../uploads/<?= htmlspecialchars($user['profile_pic']) ?>" 
        alt="Current Photo"
        onerror="this.src='../uploads/default.png'"
    >

    <!-- enctype is REQUIRED for file uploads to work -->
    <form method="POST" enctype="multipart/form-data">

        <label>Your Name</label>
        <input 
            type="text" 
            name="name" 
            value="<?= htmlspecialchars($user['name']) ?>" 
            required
        >

        <label>Change Profile Picture (optional)</label>
        <input type="file" name="profile_pic" accept="image/*">

        <button type="submit">Save Changes</button>
    </form>

    <a href="view.php" class="back">← Back to my profile</a>
</div>
</body>
</html>