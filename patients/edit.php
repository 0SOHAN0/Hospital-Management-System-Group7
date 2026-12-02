<?php
$basePath = "../";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
require_once __DIR__ . '/../includes/flash.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE Patient SET Full_Name=?, Gender=?, Date_Of_Birth=?, Blood_Group=?, Phone_Number=?, Address=? WHERE Patient_Id=?");
    $stmt->execute([$_POST['Full_Name'], $_POST['Gender'], $_POST['Date_Of_Birth'], $_POST['Blood_Group'], $_POST['Phone_Number'], $_POST['Address'], $id]);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Patient updated!'];
    header("Location: index.php"); exit;
}

$stmt = $pdo->prepare("SELECT * FROM Patient WHERE Patient_Id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { header("Location: index.php"); exit; }
?>
<div class="container">
    <h1>Edit Patient</h1>
    <div class="card">
        <form method="POST" class="form-grid">
            <div><label>Full Name</label><input type="text" name="Full_Name" value="<?= htmlspecialchars($p['Full_Name']) ?>" required></div>
            <div><label>Phone Number</label><input type="text" name="Phone_Number" value="<?= htmlspecialchars($p['Phone_Number']) ?>" required></div>
            <div><label>Gender</label>
                <select name="Gender">
                    <option value="M" <?= $p['Gender'] == 'M' ? 'selected' : '' ?>>Male</option>
                    <option value="F" <?= $p['Gender'] == 'F' ? 'selected' : '' ?>>Female</option>
                    <option value="O" <?= $p['Gender'] == 'O' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>
            <div><label>Date of Birth</label><input type="date" name="Date_Of_Birth" value="<?= htmlspecialchars($p['Date_Of_Birth']) ?>" required></div>
            <div><label>Blood Group</label><input type="text" name="Blood_Group" value="<?= htmlspecialchars($p['Blood_Group']) ?>"></div>
            <div><label>Address</label><input type="text" name="Address" value="<?= htmlspecialchars($p['Address']) ?>"></div>
            <div style="grid-column: 1/-1;">
                <button type="submit" class="btn btn-primary">Update Patient</button> 
                <a href="index.php" class="btn">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>