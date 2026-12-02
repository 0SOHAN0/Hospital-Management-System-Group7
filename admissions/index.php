<?php
$basePath = "../";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
require_once __DIR__ . '/../includes/flash.php';

$admissions = $pdo->query("SELECT a.Admission_Id, p.Full_Name AS Patient_Name, r.Room_Number, a.Admission_Date, a.Discharge_Date, a.Admission_Status FROM Admission a JOIN Patient p ON a.Patient_Id = p.Patient_Id JOIN Room r ON a.Room_Id = r.Room_Id ORDER BY a.Admission_Date DESC")->fetchAll();
?>
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h1>Patient Admissions</h1>
        <a href="create.php" class="btn btn-primary">+ Admit Patient</a>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>ID</th><th>Patient Name</th><th>Room</th><th>Admission Date</th><th>Discharge Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($admissions as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['Admission_Id']) ?></td>
                    <td><?= htmlspecialchars($row['Patient_Name']) ?></td>
                    <td><?= htmlspecialchars($row['Room_Number']) ?></td>
                    <td><?= htmlspecialchars($row['Admission_Date']) ?></td>
                    <td><?= htmlspecialchars($row['Discharge_Date'] ?? '—') ?></td>
                    <td><span class="badge badge-<?= $row['Admission_Status'] === 'Admitted' ? 'unavailable' : 'completed' ?>"><?= htmlspecialchars($row['Admission_Status']) ?></span></td>
                    <td>
                        <?php if ($row['Admission_Status'] === 'Admitted'): ?>
                            <form method="POST" action="discharge.php" style="display:inline;" onsubmit="return confirm('Discharge this patient?');">
                                <input type="hidden" name="Admission_Id" value="<?= $row['Admission_Id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Discharge</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>