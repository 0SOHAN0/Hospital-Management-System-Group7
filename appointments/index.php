<?php
$basePath = "../";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
require_once __DIR__ . '/../includes/flash.php';

$apps = $pdo->query("SELECT a.*, p.Full_Name AS PName, d.Full_Name AS DName FROM Appointment a JOIN Patient p ON a.Patient_Id = p.Patient_Id JOIN Doctor d ON a.Doctor_Id = d.Doctor_Id ORDER BY a.Appointment_Date DESC")->fetchAll();
$logs = $pdo->query("SELECT * FROM Appointment_Log ORDER BY Log_Id DESC LIMIT 5")->fetchAll();
?>
<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Appointments</h1>
        <a href="create.php" class="btn btn-primary">+ Book Appointment</a>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($apps as $a): ?>
                <tr>
                    <td><?= $a['Appointment_Id'] ?></td>
                    <td><?= htmlspecialchars($a['PName']) ?></td>
                    <td><?= htmlspecialchars($a['DName']) ?></td>
                    <td><?= htmlspecialchars($a['Appointment_Date']) ?></td>
                    <td><?= htmlspecialchars($a['Status']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $a['Appointment_Id'] ?>" class="btn btn-sm" style="background:#eef2f6; text-decoration:none; color:black; margin-right:5px;">Edit</a>
                        <form method="POST" action="delete.php" style="display:inline;" onsubmit="return confirm('Delete? Trigger will log this.');">
                            <input type="hidden" name="id" value="<?= $a['Appointment_Id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card" style="background:#f0fdf4; border: 1px solid #bbf7d0;">
        <h2>Deletion Log (Trigger Output)</h2>
        <table>
            <thead><tr><th>Log ID</th><th>Appt ID</th><th>Status</th><th>Deleted At</th></tr></thead>
            <tbody>
                <?php foreach ($logs as $l): ?>
                <tr><td><?= $l['Log_Id'] ?></td><td><?= $l['Appointment_Id'] ?></td><td><?= $l['Status'] ?></td><td><?= $l['Deletion_DateTime'] ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>