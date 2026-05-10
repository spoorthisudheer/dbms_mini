<?php
session_start();
require_once '../config/db.php';

// Check if logged in
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

// Fetch stats
$total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(amount) FROM payments WHERE payment_status='Paid'")->fetchColumn();
$pending_bookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='Pending'")->fetchColumn();

// Handle search/filter
$where = "1=1";
$params = [];

if (isset($_GET['status']) && $_GET['status'] != '') {
    $where .= " AND b.status = ?";
    $params[] = $_GET['status'];
}

if (isset($_GET['search']) && trim($_GET['search']) != '') {
    $search = '%' . trim($_GET['search']) . '%';
    $where .= " AND (c.name LIKE ? OR c.phone LIKE ? OR v.license_plate LIKE ?)";
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
}

// Fetch bookings
$query = "SELECT b.id, b.service_date, b.service_time, b.status, 
                 c.name as customer_name, c.phone, 
                 v.make, v.model, v.license_plate, 
                 s.service_name, 
                 p.amount, p.payment_status 
          FROM bookings b 
          JOIN customers c ON b.customer_id = c.id
          JOIN services s ON b.service_id = s.id 
          JOIN vehicles v ON b.vehicle_id = v.id 
          LEFT JOIN payments p ON b.id = p.booking_id 
          WHERE $where 
          ORDER BY b.service_date DESC, b.service_time DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AutoCare</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-nav {
            background: var(--text-dark);
            color: var(--white);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .admin-nav a { color: var(--white); text-decoration: none; margin-left: 1.5rem; }
        .admin-nav a:hover { color: var(--primary-color); }
        .stat-card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: var(--radius-md);
            border-left: 4px solid var(--primary-color);
            box-shadow: var(--shadow-sm);
        }
        .stat-card h3 { color: var(--text-light); font-size: 0.875rem; text-transform: uppercase; margin-bottom: 0.5rem; }
        .stat-card p { font-size: 2rem; font-weight: 700; color: var(--text-dark); margin: 0; }
    </style>
</head>
<body>

<div class="admin-nav">
    <div style="font-size: 1.25rem; font-weight: bold;">
        <i class="fa-solid fa-car-wrench text-primary"></i> AutoCare Admin
    </div>
    <div>
        <span>Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
        <a href="../index.php"><i class="fa-solid fa-globe"></i> View Site</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<main class="main-content" style="max-width: 1400px;">
    
    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 2rem;">
        <div class="stat-card">
            <h3>Total Bookings</h3>
            <p><?= $total_bookings ?></p>
        </div>
        <div class="stat-card" style="border-left-color: var(--warning);">
            <h3>Pending Services</h3>
            <p><?= $pending_bookings ?></p>
        </div>
        <div class="stat-card" style="border-left-color: var(--success);">
            <h3>Total Revenue</h3>
            <p>$<?= number_format((float)$total_revenue, 2) ?></p>
        </div>
    </div>

    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-success"><?= $_SESSION['msg'] ?></div>
        <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>
    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="card" style="margin-bottom: 2rem;">
        <form method="GET" action="" style="display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 200px;">
                <label style="display: block; margin-bottom: 0.5rem;">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Name, Phone, License Plate..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
            </div>
            <div style="width: 200px;">
                <label style="display: block; margin-bottom: 0.5rem;">Status</label>
                <select name="status" class="form-control">
                    <option value="">All Statuses</option>
                    <option value="Pending" <?= isset($_GET['status']) && $_GET['status']=='Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="In Progress" <?= isset($_GET['status']) && $_GET['status']=='In Progress' ? 'selected' : '' ?>>In Progress</option>
                    <option value="Completed" <?= isset($_GET['status']) && $_GET['status']=='Completed' ? 'selected' : '' ?>>Completed</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="dashboard.php" class="btn btn-outline">Clear</a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Info</th>
                    <th>Vehicle Details</th>
                    <th>Service & Time</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($bookings)): ?>
                    <tr><td colspan="7" style="text-align: center;">No bookings found.</td></tr>
                <?php else: ?>
                    <?php foreach($bookings as $b): ?>
                        <tr>
                            <td>#<?= $b['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($b['customer_name']) ?></strong><br>
                                <small style="color: var(--text-light);"><?= htmlspecialchars($b['phone']) ?></small>
                            </td>
                            <td>
                                <?= htmlspecialchars($b['make'] . ' ' . $b['model']) ?><br>
                                <small class="badge badge-info" style="font-family: monospace;"><?= htmlspecialchars($b['license_plate']) ?></small>
                            </td>
                            <td>
                                <?= htmlspecialchars($b['service_name']) ?><br>
                                <small style="color: var(--text-light);"><?= date('M d, Y', strtotime($b['service_date'])) ?> @ <?= date('h:i A', strtotime($b['service_time'])) ?></small>
                            </td>
                            <td>
                                <form method="POST" action="update_booking.php" style="display: flex; gap: 0.5rem;">
                                    <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                    <select name="status" class="form-control" style="padding: 0.25rem; font-size: 0.875rem;" onchange="this.form.submit()">
                                        <option value="Pending" <?= $b['status']=='Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="In Progress" <?= $b['status']=='In Progress' ? 'selected' : '' ?>>In Progress</option>
                                        <option value="Completed" <?= $b['status']=='Completed' ? 'selected' : '' ?>>Completed</option>
                                    </select>
                                    <input type="hidden" name="action" value="update_status">
                                </form>
                            </td>
                            <td>
                                $<?= number_format($b['amount'], 2) ?><br>
                                <form method="POST" action="update_booking.php" style="margin-top: 0.25rem;">
                                    <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                    <input type="hidden" name="action" value="update_payment">
                                    <?php if($b['payment_status'] == 'Paid'): ?>
                                        <span class="badge badge-success"><i class="fa-solid fa-check"></i> Paid</span>
                                    <?php else: ?>
                                        <button type="submit" class="badge badge-warning" style="border:none; cursor:pointer; font-family: inherit;">Mark Paid</button>
                                    <?php endif; ?>
                                </form>
                            </td>
                            <td>
                                <a href="javascript:void(0);" onclick="alert('View details feature could be added here.');" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</main>

</body>
</html>
