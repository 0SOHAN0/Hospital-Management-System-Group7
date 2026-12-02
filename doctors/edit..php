<?php
$basePath = "../";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
require_once __DIR__ . '/../includes/flash.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: index.php"); exit; }

$departments = $pdo->query("SELECT Department_Id, Department_Name FROM Department ORDER BY Department_Name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE Doctor SET Full_Name=?, Specialization=?, Phone_Number=?, Email=?, Qualification=?, Joining_Date=?, Consultation_Fee=?, Department_Id=? WHERE Doctor_Id=?");
    $stmt->execute([$_POST['Full_Name'], $_POST['Specialization'], $_POST['Phone_Number'], $_POST['Email'], $_POST['Qualification'], $_POST['Joining_Date'], $_POST['Consultation_Fee'], $_POST['Department_Id'], $id]);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Doctor updated successfully!'];
    header("Location: index.php"); exit;
}

$stmt = $pdo->prepare("SELECT * FROM Doctor WHERE Doctor_Id = ?");
$stmt->execute([$id]);
$d = $stmt->fetch();
if (!$d) { header("Location: index.php"); exit; }
?>
<div class="container">
    <h1>Edit Doctor</h1>
    <div class="card">
        <form method="POST" class="form-grid">
            <div><label>Full Name</label><input type="text" name="Full_Name" value="<?= htmlspecialchars($d['Full_Name']) ?>" required></div>
            <div><label>Specialization</label><input type="text" name="Specialization" value="<?= htmlspecialchars($d['Specialization']) ?>" required></div>
            <div><label>Phone Number</label><input type="text" name="Phone_Number" value="<?= htmlspecialchars($d['Phone_Number']) ?>" required></div>
            <div><label>Email</label><input type="email" name="Email" value="<?= htmlspecialchars($d['Email']) ?>" required></div>
            <div><label>Qualification</label><input type="text" name="Qualification" value="<?= htmlspecialchars($d['Qualification']) ?>"></div>
            <div><label>Joining Date</label><input type="date" name="Joining_Date" value="<?= htmlspecialchars($d['Joining_Date']) ?>" required></div>
            <div><label>Consultation Fee</label><input type="number" step="0.01" name="Consultation_Fee" value="<?= htmlspecialchars($d['Consultation_Fee']) ?>" required></div>
            <div><label>Department</label>
                <select name="Department_Id" required>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= $dept['Department_Id'] ?>" <?= $dept['Department_Id'] == $d['Department_Id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dept['Department_Name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="grid-column: 1/-1;"><button type="submit" class="btn btn-primary">Update Doctor</button> <a href="index.php" class="btn">Cancel</a></div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>