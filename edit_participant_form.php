<?php
// edit_participant_form.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: admin_login.html");
    exit;
}
require 'dbconnect.php';

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM participant WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()):
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Participant - UK E-Sports League</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Edit Participant</h2>
        <form action="edit_participant.php" method="POST" class="needs-validation" novalidate>
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <div class="mb-3">
                <label class="form-label">Firstname</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($row['firstname']) ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Surname</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($row['surname']) ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Kills</label>
                <input type="number" class="form-control" name="kills" required min="0" value="<?= htmlspecialchars($row['kills']) ?>">
                <div class="invalid-feedback">Enter a valid number of kills.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Deaths</label>
                <input type="number" class="form-control" name="deaths" required min="0" value="<?= htmlspecialchars($row['deaths']) ?>">
                <div class="invalid-feedback">Enter a valid number of deaths.</div>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="view_participants_edit_delete.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
    <script>
        (() => {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>
<?php
else:
    echo "<div class='container mt-5'><div class='alert alert-danger'>Participant not found.</div></div>";
endif;
$stmt->close();
?>