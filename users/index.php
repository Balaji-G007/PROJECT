<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$result = mysqli_query($conn,
    "SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 40px; }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        h2 { color: #333; font-size: 24px; }
        .btn-add { padding: 10px 22px; background: #4CAF50; color: white; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: bold; }
        .btn-add:hover { background: #43A047; }
        table { width: 100%; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-collapse: collapse; }
        th { background: #2c3e50; color: white; padding: 14px 16px; text-align: left; font-size: 14px; }
        td { padding: 12px 16px; border-bottom: 1px solid #f0f2f5; font-size: 14px; color: #444; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f9fafb; }
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-admin { background: #FFE0E0; color: #c62828; }
        .badge-user  { background: #E3F2FD; color: #1565C0; }
        img.avatar { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 2px solid #ddd; }
        .btn-edit   { padding: 6px 14px; background: #2196F3; color: white; border-radius: 6px; text-decoration: none; font-size: 13px; margin-right: 6px; }
        .btn-edit:hover { background: #1976D2; }
        .btn-delete { padding: 6px 14px; background: #e53935; color: white; border-radius: 6px; text-decoration: none; font-size: 13px; }
        .btn-delete:hover { background: #b71c1c; }
        .no-users { text-align: center; padding: 40px; color: #999; }
    </style>
</head>
<body>

<div class="top">
    <h2>👥 All Users</h2>
    <a href="create.php" class="btn-add">+ Add New User</a>
</div>

<table>
    <tr>
        <th>Photo</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Joined</th>
        <th>Actions</th>
    </tr>
    <?php
    $count = 0;
    while ($row = mysqli_fetch_assoc($result)):
        $count++;
    ?>
    <tr>
        <td>
            <img class="avatar"
                 src="../uploads/<?= htmlspecialchars($row['profile_pic']) ?>"
                 onerror="this.src='../uploads/default.png'"
                 alt="photo">
        </td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td>
            <span class="badge <?= $row['role_id']==1 ? 'badge-admin' : 'badge-user' ?>">
                <?= $row['role_name'] ?>
            </span>
        </td>
        <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">✏️ Edit</a>
            <a href="delete.php?id=<?= $row['id'] ?>"
               class="btn-delete"
               onclick="return confirm('Delete <?= htmlspecialchars($row['name']) ?>? This cannot be undone.')">
               🗑️ Delete
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
    <?php if ($count === 0): ?>
    <tr><td colspan="6" class="no-users">No users found.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>