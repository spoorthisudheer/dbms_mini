<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];
$success = '';
$error = '';

// Fetch available services
$stmt = $pdo->query("SELECT * FROM services");
$services = $stmt->fetchAll();

// Fetch customer's vehicles
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE customer_id = ?");
$stmt->execute([$customer_id]);
$vehicles = $stmt->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $service_id = $_POST['service_id'];
    $service_date = $_POST['service_date'];
    $service_time = $_POST['service_time'];
    $vehicle_choice = $_POST['vehicle_choice'];
    
    $vehicle_id = null;

    try {
        $pdo->beginTransaction();

        if ($vehicle_choice === 'new') {
            $make = trim($_POST['make']);
            $model = trim($_POST['model']);
            $year = trim($_POST['year']);
            $license_plate = trim($_POST['license_plate']);
            
            if (empty($make) || empty($model) || empty($year) || empty($license_plate)) {
                throw new Exception("Please fill all vehicle details.");
            }

            // Insert new vehicle
            $stmt = $pdo->prepare("INSERT INTO vehicles (customer_id, make, model, year, license_plate) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$customer_id, $make, $model, $year, $license_plate]);
            $vehicle_id = $pdo->lastInsertId();
        } else {
            $vehicle_id = $vehicle_choice;
            if (empty($vehicle_id)) {
                throw new Exception("Please select a vehicle.");
            }
        }

        // Get service price
        $stmt = $pdo->prepare("SELECT price FROM services WHERE id = ?");
        $stmt->execute([$service_id]);
        $service = $stmt->fetch();
        if (!$service) {
            throw new Exception("Invalid service selected.");
        }
        $amount = $service['price'];

        // Insert booking
        $stmt = $pdo->prepare("INSERT INTO bookings (customer_id, vehicle_id, service_id, service_date, service_time) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$customer_id, $vehicle_id, $service_id, $service_date, $service_time]);
        $booking_id = $pdo->lastInsertId();

        // Insert payment record
        $stmt = $pdo->prepare("INSERT INTO payments (booking_id, amount) VALUES (?, ?)");
        $stmt->execute([$booking_id, $amount]);

        $pdo->commit();
        $success = "Service booked successfully!";
        
        // Refresh vehicles list if new one was added
        if ($vehicle_choice === 'new') {
            $stmt = $pdo->prepare("SELECT * FROM vehicles WHERE customer_id = ?");
            $stmt->execute([$customer_id]);
            $vehicles = $stmt->fetchAll();
        }

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}
?>

<div class="form-container" style="max-width: 800px; margin-top: 3rem;">
    <h2 style="color: var(--primary-color); margin-bottom: 2rem;">Book a Service</h2>
    
    <?php if(!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <?php if(!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="grid">
            <!-- Left Column: Vehicle Details -->
            <div>
                <h3 style="margin-bottom: 1rem;">Vehicle Details</h3>
                
                <div class="form-group">
                    <label for="vehicle_choice">Select Vehicle</label>
                    <select id="vehicle_choice" name="vehicle_choice" class="form-control" onchange="toggleNewVehicleForm()" required>
                        <option value="">-- Choose a Vehicle --</option>
                        <?php foreach($vehicles as $v): ?>
                            <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['make'] . ' ' . $v['model'] . ' (' . $v['license_plate'] . ')') ?></option>
                        <?php endforeach; ?>
                        <option value="new">+ Add New Vehicle</option>
                    </select>
                </div>

                <div id="new_vehicle_form" style="display: none; background: var(--bg-light); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem; border: 1px dashed var(--border-color);">
                    <div class="form-group">
                        <label>Make</label>
                        <input type="text" name="make" class="form-control" placeholder="e.g., Toyota">
                    </div>
                    <div class="form-group">
                        <label>Model</label>
                        <input type="text" name="model" class="form-control" placeholder="e.g., Camry">
                    </div>
                    <div class="grid" style="gap: 1rem;">
                        <div class="form-group">
                            <label>Year</label>
                            <input type="number" name="year" class="form-control" placeholder="2020">
                        </div>
                        <div class="form-group">
                            <label>License Plate</label>
                            <input type="text" name="license_plate" class="form-control" placeholder="ABC-1234">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Service Details -->
            <div>
                <h3 style="margin-bottom: 1rem;">Service Details</h3>
                
                <div class="form-group">
                    <label for="service_id">Service Type</label>
                    <select id="service_id" name="service_id" class="form-control" required>
                        <option value="">-- Select Service --</option>
                        <?php foreach($services as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['service_name']) ?> - $<?= number_format($s['price'], 2) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="service_date">Preferred Date</label>
                    <input type="date" id="service_date" name="service_date" class="form-control" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                </div>

                <div class="form-group">
                    <label for="service_time">Preferred Time</label>
                    <input type="time" id="service_time" name="service_time" class="form-control" required>
                </div>
            </div>
        </div>

        <div style="text-align: right; margin-top: 1rem;">
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; font-size: 1.1rem;">Book Now</button>
        </div>
    </form>
</div>

<script>
function toggleNewVehicleForm() {
    var choice = document.getElementById('vehicle_choice').value;
    var form = document.getElementById('new_vehicle_form');
    var inputs = form.querySelectorAll('input');
    
    if(choice === 'new') {
        form.style.display = 'block';
        inputs.forEach(input => input.setAttribute('required', 'required'));
    } else {
        form.style.display = 'none';
        inputs.forEach(input => input.removeAttribute('required'));
    }
}
</script>

<?php
require_once 'includes/footer.php';
?>
