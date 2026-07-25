<?php
require "../includes.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// جلب جميع المدن بدون تكرار
$cityQuery = "SELECT DISTINCT city FROM customers WHERE city IS NOT NULL AND city != ''";
$cities = mysqli_query($conn, $cityQuery);

$result = null;

if (isset($_POST['search']) && !empty($_POST['city'])) {
    $city = mysqli_real_escape_string($conn, $_POST['city']);

    $sql = "SELECT * FROM customers
            WHERE city = '$city'
            ORDER BY name ASC";

    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers By City</title>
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
            <h2 class="card-title text-primary fw-bold mb-4">Customers By City</h2>

            <form method="POST" class="row g-3 align-items-center mb-4">
                <div class="col-md-4 col-sm-8">
                    <select name="city" class="form-select" required>
                        <option value="">-- Select City --</option>
                        <?php while($row = mysqli_fetch_assoc($cities)){ ?>
                            <option value="<?= htmlspecialchars($row['city']); ?>" <?= (isset($_POST['city']) && $_POST['city'] == $row['city']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($row['city']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" name="search" class="btn btn-primary px-4">Submit</button>
                </div>
            </form>

            <?php if ($result) { ?>
                <hr class="my-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle border">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>City</th>
                                <th>Salary</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0) { ?>
                                <?php while($row = mysqli_fetch_assoc($result)){ ?>
                                    <tr>
                                        <td><?= $row['id']; ?></td>
                                        <td class="fw-medium"><?= htmlspecialchars($row['name']); ?></td>
                                        <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['city']); ?></span></td>
                                        <td>$<?= number_format($row['salary'], 2); ?></td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">No customers found in this city.</td>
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