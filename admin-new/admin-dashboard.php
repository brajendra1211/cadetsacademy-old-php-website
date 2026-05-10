<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f0f2f5; }
        .dashboard { max-width: 800px; margin: 100px auto; background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0px 0px 10px 0px #0000001a; text-align: center; }
        h1 { margin-bottom: 20px; }
        a { display: inline-block; margin-top: 20px; background: #dc3545; padding: 10px 20px; color: #fff; text-decoration: none; border-radius: 5px; }
        a:hover { background: #c82333; }
    </style>
</head>
<body>

<div class="dashboard">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h1>
    <p>This is your secure dashboard.</p>
     <a href="add_keyword_page.php">add keywords</a>
    <a href="admin-logout.php">Logout</a>
</div>

</body>
</html>
