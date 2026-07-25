<?php
require "../includes.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT
            e.id,
            e.name AS employee_name,
            m.name AS manager_name
        FROM employees e
        LEFT JOIN employees m
            ON e.manager_id = m.id
        ORDER BY e.name";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees & Managers</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-info text-white">
            <h3 class="mb-0">Employees & Managers</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Employee</th>
                        <th>Manager</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                $i = 1;

                while ($row = mysqli_fetch_assoc($result)) {
                ?>

                <tr>

                    <td><?= $i++ ?></td>

                    <td><?= htmlspecialchars($row['employee_name']) ?></td>

                    <td>
                        <?= $row['manager_name']
                            ? htmlspecialchars($row['manager_name'])
                            : "No Manager"; ?>
                    </td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>