<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

// Fetch customer's bookings
$query = "SELECT b.id, b.service_date, b.service_time, b.status, 
                 s.service_name, v.make, v.model, v.license_plate, 
                 p.amount, p.payment_status 
          FROM bookings b 
          JOIN services s ON b.service_id = s.id 
          JOIN vehicles v ON b.vehicle_id = v.id 
          LEFT JOIN payments p ON b.id = p.booking_id 
          WHERE b.customer_id = ? 
          ORDER BY b.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute([$customer_id]);
$bookings = $stmt->fetchAll();
?>

<div style="max-width: 1000px; margin: 3rem auto; padding: 0 1rem;">
    <h2 style="color: var(--primary-color); margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        My Bookings
        <a href="book_service.php" class="btn btn-primary" style="font-size: 0.9rem;">+ New Booking</a>
    </h2>

    <?php if(empty($bookings)): ?>
        <div class="card" style="text-align: center; padding: 3rem;">
            <i class="fa-solid fa-calendar-xmark" style="font-size: 3rem; color: var(--text-light); margin-bottom: 1rem;"></i>
            <h3>No Bookings Found</h3>
            <p style="color: var(--text-light); margin-bottom: 1rem;">You haven't booked any services yet.</p>
            <a href="book_service.php" class="btn btn-outline">Book Your First Service</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Vehicle</th>
                        <th>Service</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                        <th>Payment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($bookings as $b): ?>
                        <tr>
                            <td>#<?= str_pad($b['id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td><?= htmlspecialchars($b['make'] . ' ' . $b['model']) ?><br><small style="color: var(--text-light);"><?= htmlspecialchars($b['license_plate']) ?></small></td>
                            <td><?= htmlspecialchars($b['service_name']) ?></td>
                            <td><?= date('M d, Y', strtotime($b['service_date'])) ?><br><small style="color: var(--text-light);"><?= date('h:i A', strtotime($b['service_time'])) ?></small></td>
                            <td>
                                <?php
                                $badge_class = 'badge-warning'; // Pending
                                if($b['status'] == 'In Progress') $badge_class = 'badge-info';
                                elseif($b['status'] == 'Completed') $badge_class = 'badge-success';
                                ?>
                                <span class="badge <?= $badge_class ?>"><?= $b['status'] ?></span>
                            </td>
                            <td>
                                $<?= number_format($b['amount'], 2) ?><br>
                                <?php if($b['payment_status'] == 'Paid'): ?>
                                    <small style="color: var(--success); font-weight: bold;"><i class="fa-solid fa-check"></i> Paid</small>
                                <?php else: ?>
                                    <small style="color: var(--warning);"><i class="fa-solid fa-clock"></i> Pending</small>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>
