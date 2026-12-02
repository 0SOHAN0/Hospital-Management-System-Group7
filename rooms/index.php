<?php
$basePath = "../";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
$rooms = $pdo->query("SELECT r.*, p.Full_Name AS Occupant FROM Room r LEFT JOIN Admission a ON r.Room_Id = a.Room_Id AND a.Admission_Status = 'Admitted' LEFT JOIN Patient p ON a.Patient_Id = p.Patient_Id ORDER BY r.Room_Number")->fetchAll();
?>
<div class="container">
    <h1>Hospital Rooms</h1>
    <div class="card">
        <table>
            <thead><tr><th>Room Number</th><th>Type</th><th>Capacity</th><th>Daily Charge</th><th>Status</th><th>Current Occupant</th></tr></thead>
            <tbody>
                <?php foreach ($rooms as $room): ?>
                <tr>
                    <td><?= htmlspecialchars($room['Room_Number']) ?></td>
                    <td><?= htmlspecialchars($room['Room_Type']) ?></td>
                    <td><?= htmlspecialchars($room['Capacity']) ?></td>
                    <td><?= htmlspecialchars($room['Daily_Charge']) ?></td>
                    <td><span class="badge badge-<?= $room['Availability_Status'] === 'Available' ? 'available' : 'unavailable' ?>"><?= htmlspecialchars($room['Availability_Status']) ?></span></td>
                    <td><?= htmlspecialchars($room['Occupant'] ?? '—') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>