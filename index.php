<?php
$basePath = "";
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
require_once __DIR__ . '/includes/flash.php';

$patients = $pdo->query("SELECT COUNT(*) FROM Patient")->fetchColumn();
$doctors = $pdo->query("SELECT COUNT(*) FROM Doctor")->fetchColumn();
$todayApps = $pdo->query("SELECT COUNT(*) FROM Appointment WHERE Appointment_Date = CURDATE()")->fetchColumn();
$occupiedRooms = $pdo->query("SELECT COUNT(*) FROM Room WHERE Availability_Status = 'Unavailable'")->fetchColumn();

$recent = $pdo->query("
    SELECT a.Appointment_Id, p.Full_Name AS Patient, d.Full_Name AS Doctor, a.Appointment_Date, a.Appointment_Time, a.Status
    FROM Appointment a
    JOIN Patient p ON a.Patient_Id = p.Patient_Id
    JOIN Doctor d ON a.Doctor_Id = d.Doctor_Id
    ORDER BY a.Appointment_Date DESC LIMIT 5
")->fetchAll();
?>
<div class="container">
    <h1>Dashboard</h1>
    <div class="stat-grid">
        <div class="stat-card"><h3><?= $patients ?></h3><p>Total Patients</p></div>
        <div class="stat-card"><h3><?= $doctors ?></h3><p>Total Doctors</p></div>
        <div class="stat-card"><h3><?= $todayApps ?></h3><p>Today's Appointments</p></div>
        <div class="stat-card"><h3><?= $occupiedRooms ?></h3><p>Occupied Rooms</p></div>
    </div>
    <div class="card">
        <h2>Recent Appointments</h2>
        <table>
            <thead><tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($recent as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['Appointment_Id']) ?></td>
                    <td><?= htmlspecialchars($r['Patient']) ?></td>
                    <td><?= htmlspecialchars($r['Doctor']) ?></td>
                    <td><?= htmlspecialchars($r['Appointment_Date']) ?></td>
                    <td><?= htmlspecialchars($r['Appointment_Time']) ?></td>
                    <td><span class="badge badge-<?= strtolower($r['Status']) ?>"><?= htmlspecialchars($r['Status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>