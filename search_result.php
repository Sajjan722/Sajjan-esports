<?php
// search_result.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: admin_login.html");
    exit;
}
require 'dbconnect.php';

$searchType = $_GET['search_type'] ?? '';
$query = trim($_GET['query'] ?? '');
$errors = [];

if (!$searchType || !$query) {
    $errors[] = "Search type and query value are required.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results - UK E-Sports League</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Search Results</h2>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?php echo implode("<br>", array_map('htmlspecialchars', $errors)); ?></div>
    <?php else: ?>
        <?php
        if ($searchType === "participant") {
            // Search by email, firstname, or surname
            $stmt = $conn->prepare("SELECT p.*, t.name AS team_name FROM participant p LEFT JOIN team t ON p.team_id = t.id WHERE p.email=? OR p.firstname=? OR p.surname=?");
            $stmt->bind_param("sss", $query, $query, $query);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                $kd = ($row['deaths'] > 0) ? round($row['kills'] / $row['deaths'], 2) : $row['kills'];
                ?>
                <table class="table table-bordered">
                    <tr><th>ID</th><td><?= htmlspecialchars($row['id']) ?></td></tr>
                    <tr><th>Firstname</th><td><?= htmlspecialchars($row['firstname']) ?></td></tr>
                    <tr><th>Surname</th><td><?= htmlspecialchars($row['surname']) ?></td></tr>
                    <tr><th>Email</th><td><?= htmlspecialchars($row['email']) ?></td></tr>
                    <tr><th>Team</th><td><?= htmlspecialchars($row['team_name']) ?></td></tr>
                    <tr><th>Kills</th><td><?= htmlspecialchars($row['kills']) ?></td></tr>
                    <tr><th>Deaths</th><td><?= htmlspecialchars($row['deaths']) ?></td></tr>
                    <tr><th>K/D Ratio</th><td><?= $kd ?></td></tr>
                </table>
                <?php
            } else {
                echo "<div class='alert alert-warning'>No participant found with that email, firstname, or surname.</div>";
            }
            $stmt->close();
        } elseif ($searchType === "team") {
            // Search team by name
            $teamStmt = $conn->prepare("SELECT id FROM team WHERE name=?");
            $teamStmt->bind_param("s", $query);
            $teamStmt->execute();
            $teamRes = $teamStmt->get_result();
            if ($teamRow = $teamRes->fetch_assoc()) {
                $team_id = $teamRow['id'];
                $stmt = $conn->prepare("SELECT * FROM participant WHERE team_id=?");
                $stmt->bind_param("i", $team_id);
                $stmt->execute();
                $result = $stmt->get_result();

                $players = [];
                $totalKills = 0;
                $totalDeaths = 0;
                while ($row = $result->fetch_assoc()) {
                    $players[] = $row;
                    $totalKills += $row['kills'];
                    $totalDeaths += $row['deaths'];
                }
                if ($players) {
                    ?>
                    <h4 class="mb-3">Team: <?= htmlspecialchars($query) ?></h4>
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Firstname</th>
                                <th>Surname</th>
                                <th>Email</th>
                                <th>Kills</th>
                                <th>Deaths</th>
                                <th>K/D Ratio</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($players as $player):
                            $kd = ($player['deaths'] > 0) ? round($player['kills'] / $player['deaths'], 2) : $player['kills'];
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($player['firstname']) ?></td>
                                <td><?= htmlspecialchars($player['surname']) ?></td>
                                <td><?= htmlspecialchars($player['email']) ?></td>
                                <td><?= htmlspecialchars($player['kills']) ?></td>
                                <td><?= htmlspecialchars($player['deaths']) ?></td>
                                <td><?= $kd ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php
                    $teamKD = ($totalDeaths > 0) ? round($totalKills / $totalDeaths, 2) : $totalKills;
                    ?>
                    <div class="alert alert-info">
                        <strong>Team Kill/Death Ratio:</strong> <?= $teamKD ?>
                    </div>
                    <?php
                } else {
                    echo "<div class='alert alert-warning'>No players found for this team.</div>";
                }
                $stmt->close();
            } else {
                echo "<div class='alert alert-warning'>Team not found.</div>";
            }
            $teamStmt->close();
        } else {
            echo "<div class='alert alert-danger'>Invalid search type!</div>";
        }
        ?>
    <?php endif; ?>
    <a href="search_form.php" class="btn btn-primary">New Search</a>
    <a href="admin_menu.php" class="btn btn-secondary">Back to Admin Menu</a>
</div>
</body>
</html>