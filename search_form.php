<?php
// search_form.php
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
    <title>Search Participants & Teams - UK E-Sports League</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script>
        function validateSearchForm() {
            const searchType = document.querySelector('input[name="search_type"]:checked');
            const query = document.getElementById("query").value.trim();
            if (!searchType) {
                alert("Please select search type.");
                return false;
            }
            if (!query) {
                alert("Please enter a search value.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Search Participants & Teams</h2>
        <form action="search_result.php" method="GET" onsubmit="return validateSearchForm();" class="needs-validation" novalidate>
            <div class="mb-3">
                <label class="form-label mb-2">Search For:</label>
                <div>
                    <input type="radio" id="participant" name="search_type" value="participant" required>
                    <label for="participant" class="me-4">Participant (email or firstname or surname)</label>
                    <input type="radio" id="team" name="search_type" value="team" required>
                    <label for="team">Team Name</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="query" class="form-label">Search Value</label>
                <input type="text" class="form-control" id="query" name="query" required maxlength="100">
                <div class="invalid-feedback">Please enter a search value.</div>
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="admin_menu.php" class="btn btn-secondary">Back to Admin Menu</a>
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