<?php
// register.php
require 'dbconnect.php';

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = trim($_POST['firstname'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $terms = isset($_POST['terms']) && $_POST['terms'] === 'yes' ? 1 : 0;

    // Server-side validation
    if (!$firstname) $errors[] = "Firstname is required.";
    if (!$surname) $errors[] = "Surname is required.";
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if ($terms !== 1) $errors[] = "You must accept the terms and conditions.";

    if (count($errors) == 0) {
        $stmt = $conn->prepare("INSERT INTO merchandise (firstname, surname, email, terms) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            $errors[] = "Prepare failed: " . $conn->error;
        } else {
            $stmt->bind_param("sssi", $firstname, $surname, $email, $terms);
            if ($stmt->execute()) {
                $success = "Registration successful!";
            } else {
                $errors[] = "Database error: Unable to register.";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Merchandise Registration Result</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <a href="register_form.html" class="btn btn-primary">Register another</a>
        <a href="index.html" class="btn btn-secondary">Back to index</a>
    <?php else: ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
        </div>
        <a href="register_form.html" class="btn btn-primary">Go back</a>
    <?php endif; ?>
</div>
</body>
</html>