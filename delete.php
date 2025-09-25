<?php
// delete.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: admin_login.html");
    exit;
}
require 'dbconnect.php';

$id = intval($_GET['id'] ?? 0);
$errors = [];
$success = "";

if ($id) {
    $stmt = $conn->prepare("DELETE FROM participant WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = "Participant deleted successfully!";
    } else {
        $errors[] = "Database error: Unable to delete.";
    }
    $stmt->close();
} else {
    $errors[] = "Invalid participant ID.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Participant - UK E-Sports League</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php else: ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
            </div>
        <?php endif; ?>
        <a href="view_participants_edit_delete.php" class="btn btn-primary">Back to Participants</a>
    </div>
</body>
</html>