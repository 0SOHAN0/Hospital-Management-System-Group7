<?php
$basePath = "../";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
require_once __DIR__ . '/../includes/flash.php';

$patients = $pdo->query("SELECT Patient_Id, Full_Name FROM Patient ORDER BY Full_Name")->fetchAll();
$rooms = $pdo->query("SELECT Room_Id, Room_Number, Room_Type, Availability_Status FROM Room ORDER BY Room_Number")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        // Trigger A will fire here and block if room is unavailable
        $stmt = $pdo->prepare("INSERT INTO Admission (Patient_Id, Room_Id, Admission_Date, Admission_Status) VALUES (?, ?, ?, 'Admitted')");
        $stmt->execute([$_POST['Patient_Id'], $_POST['Room_Id'], $_POST['Admission_Date']]);
        
        $pdo->exec("UPDATE Room SET Availability_Status = 'Unavailable' WHERE Room_Id = " . (int)$_POST['Room_Id']);
        $pdo->commit();
        
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Patient admitted successfully.'];
        header("Location: index.php"); exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = (strpos($e->getMessage(), 'Room is unavailable') !== false) 
            ? "Trigger Alert: Room is unavailable. Admission cannot be completed." 
            : "Error: " . $e->getMessage();
    }
}
?>
<div class="container">
    <h1>Admit Patient</h1>
    <div class="card">
        <?php if (isset($error)): ?><div class="flash-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" class="form-grid">
            <div><label>Patient</label><select name="Patient_Id" required><option value="">Select Patient</option><?php foreach ($patients as $p): ?><option value="<?= $p['Patient_Id'] ?>"><?= htmlspecialchars($p['Full_Name']) ?></option><?php endforeach; ?></select></div>
            <div><label>Room</label><select name="Room_Id" required><option value="">Select Room</option><?php foreach ($rooms as $r): ?><option value="<?= $r['Room_Id'] ?>"><?= htmlspecialchars($r['Room_Number'] . ' - ' . $r['Room_Type'] . ' (' . $r['Availability_Status'] . ')') ?></option><?php endforeach; ?></select></div>
            <div><label>Admission Date</label><input type="date" name="Admission_Date" value="<?= date('Y-m-d') ?>" required></div>
            <div style="grid-column: 1 / -1;"><button type="submit" class="btn btn-primary">Admit Patient</button> <a href="index.php" class="btn">Cancel</a></div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>