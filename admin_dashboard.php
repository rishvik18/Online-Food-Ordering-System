<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | CravFoods</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: #212529;
        }
        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
        }
        .sidebar a:hover {
            background: #343a40;
            color: #fff;
        }
        .topbar {
            background: #fff;
            padding: 15px 20px;
            border-bottom: 1px solid #ddd;
        }
        .card-box {
            border-left: 5px solid #0d6efd;
        }
    </style>
</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h4 class="text-white text-center py-3">CravFoods Admin</h4>
        <a href="admin_dashboard.php"><i class="fa fa-home me-2"></i> Dashboard</a>
        <a href="admin_orders.php"><i class="fa fa-receipt me-2"></i> Orders</a>
        <a href="admin_menu.php"><i class="fa fa-burger me-2"></i> Menu</a>
        <a href="admin_support.php"><i class="fa fa-headset me-2"></i> Support</a>
        <a href="admin_logout.php" class="text-danger">
            <i class="fa fa-sign-out-alt me-2"></i> Logout
        </a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="flex-fill">

        <!-- TOP BAR -->
        <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Dashboard</h5>
            <span>Welcome, <strong><?php echo $_SESSION['admin_username']; ?></strong></span>
        </div>

        <!-- CONTENT -->
        <div class="container-fluid p-4">

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card card-box shadow-sm">
                        <div class="card-body">
                            <h6>Total Orders</h6>
                            <h3>120</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-box shadow-sm" style="border-left-color: #198754;">
                        <div class="card-body">
                            <h6>Completed Orders</h6>
                            <h3>95</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-box shadow-sm" style="border-left-color: #dc3545;">
                        <div class="card-body">
                            <h6>Pending Orders</h6>
                            <h3>25</h3>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
