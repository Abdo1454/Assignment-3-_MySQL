<?php
require "../includes.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$result = null;
$message = "";

if (isset($_POST['search'])) {

    $city = trim($_POST['city']);

    if (strlen($city) < 2 || strlen($city) > 50) {
        $message = "Please enter a valid city name.";
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, name, city, salary
             FROM customers
             WHERE city = ?
             ORDER BY salary DESC
             LIMIT 3"
        );

        mysqli_stmt_bind_param($stmt, "s", $city);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top 3 Richest Customers</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-danger text-white">
            <h3 class="mb-0">Top 3 Richest Customers</h3>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">City Name</label>

                    <input
                        type="text"
                        name="city"
                        class="form-control"
                        placeholder="Enter city name"
                        required>
                </div>

                <button
                    type="submit"
                    name="search"
                    class="btn btn-danger">
                    Search
                </button>

            </form>

        </div>

    </div>

<?php if ($message) { ?>

    <div class="alert alert-danger mt-3">
        <?= htmlspecialchars($message) ?>
    </div>

<?php } ?>

<?php if ($result && mysqli_num_rows($result) > 0) { ?>

<div class="card shadow mt-4">

    <div class="card-header bg-success text-white">
        Search Result
    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped table-hover">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>City</th>
                    <th>Salary</th>
                </tr>

            </thead>

            <tbody>

            <?php while($row = mysqli_fetch_assoc($result)){ ?>

                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['city']) ?></td>
                    <td><?= htmlspecialchars($row['salary']) ?></td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php } elseif ($result) { ?>

<div class="alert alert-warning mt-3">
    No customers found in this city.
</div>

<?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>