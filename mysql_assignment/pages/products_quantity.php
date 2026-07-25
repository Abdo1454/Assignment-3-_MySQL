<?php
require "../includes.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$result = null;

if (isset($_POST['search'])) {
    $quantity = (int)$_POST['quantity'];

    $sql = "SELECT
                products.name,
                SUM(order_items.quantity) AS total_quantity
            FROM products
            JOIN order_items
                ON products.id = order_items.product_id
            GROUP BY products.id
            HAVING SUM(order_items.quantity) > $quantity";

    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products By Quantity</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-light">

<!-- تضمين شريط التنقل Navbar -->
<?php include "../navbar.php"; ?>

<div class="container my-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2 class="card-title text-primary fw-bold mb-4">Products By Quantity</h2>

            <form method="POST" class="row g-3 align-items-center mb-4">
                <div class="col-md-4 col-sm-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white">Min Quantity</span>
                        <input
                            type="number"
                            name="quantity"
                            class="form-control"
                            min="100"
                            max="5000"
                            placeholder="e.g. 100"
                            value="<?= isset($_POST['quantity']) ? htmlspecialchars($_POST['quantity']) : '' ?>"
                            required>
                    </div>
                </div>
                <div class="col-auto">
                    <button type="submit" name="search" class="btn btn-primary px-4">
                        Search
                    </button>
                </div>
            </form>

            <?php if ($result) { ?>
                <hr class="my-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle border">
                        <thead class="table-dark">
                            <tr>
                                <th>Product Name</th>
                                <th class="text-end">Total Quantity Sold</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0) { ?>
                                <?php while($row = mysqli_fetch_assoc($result)){ ?>
                                    <tr>
                                        <td class="fw-medium"><?= htmlspecialchars($row['name']); ?></td>
                                        <td class="text-end">
                                            <span class="badge bg-success fs-6">
                                                <?= number_format($row['total_quantity']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-3">
                                        No products found with quantity greater than <?= $quantity; ?>.
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>