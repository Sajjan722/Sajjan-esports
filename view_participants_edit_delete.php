<?php
// view_participants_edit_delete.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: admin_login.html");
    exit;
}
require 'dbconnect.php';

$sql = "SELECT p.id, p.firstname, p.surname, p.email, p.kills, p.deaths, t.name AS team_name FROM participant p LEFT JOIN team t ON p.team_id=t.id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Participants - UK E-Sports League</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script>
        function confirmDelete(id) {
            if (confirm('Are you sure you want to delete this participant?')) {
                window.location.href = 'delete.php?id=' + id;
            }
        }
    </script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Participants List</h2>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Firstname</th>
                    <th>Surname</th>
                    <th>Email</th>
                    <th>Team</th>
                    <th>Kills</th>
                    <th>Deaths</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['firstname']) ?></td>
                    <td><?= htmlspecialchars($row['surname']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['team_name']) ?></td>
                    <td><?= htmlspecialchars($row['kills']) ?></td>
                    <td><?= htmlspecialchars($row['deaths']) ?></td>
                    <td>
                        <a href="edit_participant_form.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <button onclick="confirmDelete(<?= $row['id'] ?>)" class="btn btn-danger btn-sm">Delete</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="admin_menu.php" class="btn btn-secondary">Back to Admin Menu</a>
    </div>
</body>
</html>