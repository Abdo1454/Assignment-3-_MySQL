<?php
require "includes.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MySQL Assignment</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            MySQL Assignment
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/high_salary.php">
                        High Salary
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/customer_by_id.php">
                        Customer By ID
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/orders_count.php">
                        Orders Count
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/top_products.php">
                        Top Products
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/employees.php">
                        Employees
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/search_customer.php">
                        Search Customer
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/customers_by_city.php">
                        Customers By City
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/products_quantity.php">
                        Products Quantity
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/richest.php">
                        Richest Customers
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pages/product_details.php">
                        Product Details
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php">
                        Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>

<!-- Hero Section -->

<section class="bg-primary text-white text-center py-5">

    <div class="container">

        <h1 class="display-3 fw-bold">
            Welcome To MySQL
        </h1>

        <p class="lead mt-3">
            PHP & MySQL Assignment
        </p>

    </div>

</section>

<!-- Cards -->

<div class="container my-5">

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>High Salary</h5>
                    <a href="pages/high_salary.php" class="btn btn-primary mt-2">
                        Open
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Customer By ID</h5>
                    <a href="pages/customer_by_id.php" class="btn btn-success mt-2">
                        Open
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Orders Count</h5>
                    <a href="pages/orders_count.php" class="btn btn-warning mt-2">
                        Open
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Top Products</h5>
                    <a href="pages/top_products.php" class="btn btn-info mt-2">
                        Open
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Employees</h5>
                    <a href="pages/employees.php" class="btn btn-secondary mt-2">
                        Open
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Search Customer</h5>
                    <a href="pages/search_customer.php" class="btn btn-dark mt-2">
                        Open
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Customers By City</h5>
                    <a href="pages/customers_by_city.php" class="btn btn-primary mt-2">
                        Open
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Products Quantity</h5>
                    <a href="pages/products_quantity.php" class="btn btn-success mt-2">
                        Open
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Richest Customers</h5>
                    <a href="pages/richest.php" class="btn btn-danger mt-2">
                        Open
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mx-auto">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Product Details</h5>
                    <a href="pages/product_details.php" class="btn btn-dark mt-2">
                        Open
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>