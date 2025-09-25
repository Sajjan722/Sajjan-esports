<?php
// edit_participant.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: admin_login.html");
    exit;
}
require 'dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id'] ?? 0);
    $kills = floatval($_POST['kills'] ?? -1);
    $deaths = floatval($_POST['deaths'] ?? -1);

    $errors = [];
    if ($kills < 0) $errors[] = "Kills must be 0 or more.";
    if ($deaths < 0) $errors[] = "Deaths must be 0 or more.";

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE participant SET kills=?, deaths=? WHERE id=?");
        $stmt->bind_param("ddi", $kills, $deaths, $id);
        if ($stmt->execute()) {
            $success = "Participant updated successfully!";
        } else {
            $errors[] = "Database error: Unable to update.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Participant Result</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <?php if (!empty($success)): ?>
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