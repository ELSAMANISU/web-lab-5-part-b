<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
include 'db.php';

$matric = $_GET['matric'] ?? '';

$sql = "SELECT matric, name, role FROM users WHERE matric = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $matric);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];

    $update = "UPDATE users SET name = ?, role = ? WHERE matric = ?";
    $stmt2 = mysqli_prepare($conn, $update);
    mysqli_stmt_bind_param($stmt2, 'sss', $name, $role, $matric);

    if (mysqli_stmt_execute($stmt2)) {
        header("Location: read.php");
        exit;
    } else {
        $error = "Update failed: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f0f2f5;
        }
        .form-container {
            background: #fff;
            padding: 36px 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.12);
            width: 360px;
        }
        h2 {
            margin-top: 0;
            margin-bottom: 24px;
            text-align: center;
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"], select {
            width: 100%;
            padding: 9px 11px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        input[disabled] {
            background-color: #e9ecef;
            color: #666;
        }
        .btn-row {
            display: flex;
            gap: 12px;
            margin-top: 6px;
        }
        button[type="submit"] {
            flex: 1;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
        }
        button[type="submit"]:hover {
            background-color: #43a047;
        }
        .cancel-btn {
            flex: 1;
            padding: 10px;
            background-color: #e0e0e0;
            color: #333;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            box-sizing: border-box;
        }
        .cancel-btn:hover {
            background-color: #bdbdbd;
        }
        .error {
            color: red;
            margin-bottom: 14px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Update User</h2>
        <?php if (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="POST" action="update.php?matric=<?= urlencode($matric) ?>">
            <label for="matric">Matric</label>
            <input type="text" id="matric" name="matric"
                   value="<?= htmlspecialchars($user['matric']) ?>" disabled>

            <label for="name">Name</label>
            <input type="text" id="name" name="name"
                   value="<?= htmlspecialchars($user['name']) ?>" required>

            <label for="role">Access Level</label>
            <select id="role" name="role" required>
                <option value="student" <?= $user['role'] === 'student' ? 'selected' : '' ?>>Student</option>
                <option value="lecturer" <?= $user['role'] === 'lecturer' ? 'selected' : '' ?>>Lecturer</option>
            </select>

            <div class="btn-row">
                <button type="submit">Update</button>
                <a href="read.php" class="cancel-btn">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
