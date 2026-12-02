<?php
$basePath = "../";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
require_once __DIR__ . '/../includes/flash.php';

$patients = $pdo->query("SELECT Patient_Id, Full_Name FROM Patient ORDER BY Full_Name")->fetchAll();
$doctors = $pdo->query("SELECT Doctor_Id, Full_Name FROM Doctor ORDER BY Full_Name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO Appointment (Appointment_Date, Appointment_Time, Purpose, Status, Consultation_Notes, Patient_Id, Doctor_Id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['Appointment_Date'], $_POST['Appointment_Time'], $_POST['Purpose'], $_POST['Status'], $_POST['Consultation_Notes'], $_POST['Patient_Id'], $_POST['Doctor_Id']]);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Appointment booked!'];
    header("Location: index.php"); exit;
}
?>
<div class="container">
    <h1>Book Appointment</h1>
    <div class="card">
        <form method="POST" class="form-grid">
            <div><label>Patient</label><select name="Patient_Id" required><option value="">Select Patient</option><?php foreach ($patients as $p): ?><option value="<?= $p['Patient_Id'] ?>"><?= htmlspecialchars($p['Full_Name']) ?></option><?php endforeach; ?></select></div>
            <div><label>Doctor</label><select name="Doctor_Id" required><option value="">Select Doctor</option><?php foreach ($doctors as $d): ?><option value="<?= $d['Doctor_Id'] ?>"><?= htmlspecialchars($d['Full_Name']) ?></option><?php endforeach; ?></select></div>
            <div><label>Date</label><input type="date" name="Appointment_Date" required></div>
            <div><label>Time</label><input type="time" name="Appointment_Time" required></div>
            <div><label>Purpose</label><input type="text" name="Purpose"></div>
            <div><label>Status</label><select name="Status"><option value="Scheduled">Scheduled</option><option value="Completed">Completed</option><option value="Cancelled">Cancelled</option></select></div>
            <div style="grid-column: 1/-1;"><label>Consultation Notes</label><textarea name="Consultation_Notes" rows="3" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;"></textarea></div>
            <div style="grid-column: 1/-1;"><button type="submit" class="btn btn-primary">Book Appointment</button> <a href="index.php" class="btn">Cancel</a></div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>