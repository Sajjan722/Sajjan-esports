<?php
// admin_menu.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: admin_login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Menu - UK E-Sports League</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Admin Menu</h2>
        <div class="list-group">
            <a href="view_participants_edit_delete.php" class="list-group-item list-group-item-action">View/Edit/Delete Participants</a>
            <a href="search_form.php" class="list-group-item list-group-item-action">Search Participants/Teams</a>
            <a href="logout.php" class="list-group-item list-group-item-action text-danger">Logout</a>
        </div>
    </div>
</body>
</html>