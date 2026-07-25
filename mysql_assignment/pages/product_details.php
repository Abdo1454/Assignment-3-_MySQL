<?php
require "../includes.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$message = "";
$productInfo = null;
$orders = [];

if (isset($_POST['search'])) {

    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

    if ($product_id === false || $product_id <= 0) {

        $message = "Invalid Product ID";

    } else {

        $sql = "SELECT
                    p.name,
                    COUNT(oi.order_id) AS total_sales
                FROM products p
                LEFT JOIN order_items oi
                    ON p.id = oi.product_id
                WHERE p.id = ?
                GROUP BY p.id";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $product_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {

            $productInfo = mysqli_fetch_assoc($result);

            $sql2 = "SELECT
                        o.id AS order_number,
                        c.name,
                        c.salary
                    FROM order_items oi
                    JOIN orders o
                        ON oi.order_id = o.id
                    JOIN customers c
                        ON o.customer_id = c.id
                    WHERE oi.product_id = ?
                    ORDER BY c.salary DESC";

            $stmt2 = mysqli_prepare($conn, $sql2);
            mysqli_stmt_bind_param($stmt2, "i", $product_id);
            mysqli_stmt_execute($stmt2);

            $orders = mysqli_stmt_get_result($stmt2);

        } else {

            $message = "Product Not Found";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Product Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<?php include "../navbar.php"; ?>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-dark text-white">

<h3>Product Details</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label class="form-label">
Product ID
</label>

<input
type="number"
name="product_id"
class="form-control"
required>

</div>

<button
class="btn btn-primary"
name="search">

Search

</button>

</form>

</div>

</div>

<?php if($message){ ?>

<div class="alert alert-danger mt-3">

<?= htmlspecialchars($message) ?>

</div>

<?php } ?>

<?php if($productInfo){ ?>

<div class="card shadow mt-4">

<div class="card-header bg-success text-white">

Product Information

</div>

<div class="card-body">

<p><strong>Product Name:</strong>
<?= htmlspecialchars($productInfo['name']) ?>
</p>

<p><strong>Number of Sales:</strong>
<?= htmlspecialchars($productInfo['total_sales']) ?>
</p>

</div>

</div>

<div class="card shadow mt-4">

<div class="card-header bg-primary text-white">

Orders & Customers

</div>

<div class="card-body">

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>Order ID</th>
<th>Customer</th>
<th>Salary</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($orders)){ ?>

<tr>

<td><?= htmlspecialchars($row['order_number']) ?></td>

<td><?= htmlspecialchars($row['name']) ?></td>

<td><?= htmlspecialchars($row['salary']) ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>