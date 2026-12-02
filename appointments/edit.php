<?php
$basePath = "../";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
require_once __DIR__ . '/../includes/flash.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: index.php"); exit; }

$patients = $pdo->query("SELECT Patient_Id, Full_Name FROM Patient ORDER BY Full_Name")->fetchAll();
$doctors = $pdo->query("SELECT Doctor_Id, Full_Name FROM Doctor ORDER BY Full_Name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE Appointment SET Appointment_Date=?, Appointment_Time=?, Purpose=?, Status=?, Consultation_Notes=?, Patient_Id=?, Doctor_Id=? WHERE Appointment_Id=?");
    $stmt->execute([$_POST['Appointment_Date'], $_POST['Appointment_Time'], $_POST['Purpose'], $_POST['Status'], $_POST['Consultation_Notes'], $_POST['Patient_Id'], $_POST['Doctor_Id'], $id]);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Appointment updated!'];
    header("Location: index.php"); exit;
}

$stmt = $pdo->prepare("SELECT * FROM Appointment WHERE Appointment_Id = ?");
$stmt->execute([$id]);
$a = $stmt->fetch();
if (!$a) { header("Location: index.php"); exit; }
?>
<div class="container">
    <h1>Edit Appointment</h1>
    <div class="card">
        <form method="POST" class="form-grid">
            <div><label>Patient</label><select name="Patient_Id" required><?php foreach ($patients as $p): ?><option value="<?= $p['Patient_Id'] ?>" <?= $p['Patient_Id'] == $a['Patient_Id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['Full_Name']) ?></option><?php endforeach; ?></select></div>
            <div><label>Doctor</label><select name="Doctor_Id" required><?php foreach ($doctors as $d): ?><option value="<?= $d['Doctor_Id'] ?>" <?= $d['Doctor_Id'] == $a['Doctor_Id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['Full_Name']) ?></option><?php endforeach; ?></select></div>
            <div><label>Date</label><input type="date" name="Appointment_Date" value="<?= htmlspecialchars($a['Appointment_Date']) ?>" required></div>
            <div><label>Time</label><input type="time" name="Appointment_Time" value="<?= htmlspecialchars($a['Appointment_Time']) ?>" required></div>
            <div><label>Purpose</label><input type="text" name="Purpose" value="<?= htmlspecialchars($a['Purpose']) ?>"></div>
            <div><label>Status</label>
                <select name="Status">
                    <option value="Scheduled" <?= $a['Status'] == 'Scheduled' ? 'selected' : '' ?>>Scheduled</option>
                    <option value="Completed" <?= $a['Status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="Cancelled" <?= $a['Status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </div>
            <div style="grid-column: 1/-1;"><label>Consultation Notes</label><textarea name="Consultation_Notes" rows="3" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;"><?= htmlspecialchars($a['Consultation_Notes']) ?></textarea></div>
            <div style="grid-column: 1/-1;"><button type="submit" class="btn btn-primary">Update Appointment</button> <a href="index.php" class="btn">Cancel</a></div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>