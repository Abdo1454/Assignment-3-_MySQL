<?php
require "../includes.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT
            products.name,
            SUM(order_items.quantity) AS total_quantity,
            SUM(order_items.quantity * products.price) AS total_profit
        FROM products
        JOIN order_items
            ON products.id = order_items.product_id
        GROUP BY products.id, products.name
        ORDER BY total_quantity DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include "../navbar.php"; ?>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h3 class="mb-0">Top Selling Products</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Total Sold</th>
                        <th>Total Profit</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                $i = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                ?>

                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['total_quantity']) ?></td>
                        <td>$<?= number_format($row['total_profit'], 2) ?></td>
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