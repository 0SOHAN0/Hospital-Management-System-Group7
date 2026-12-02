<?php
$basePath = "../";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
require_once __DIR__ . '/../includes/flash.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO Patient (Full_Name, Gender, Date_Of_Birth, Blood_Group, Phone_Number, Address, Registration_Date) VALUES (?, ?, ?, ?, ?, ?, CURDATE())");
    $stmt->execute([$_POST['Full_Name'], $_POST['Gender'], $_POST['Date_Of_Birth'], $_POST['Blood_Group'], $_POST['Phone_Number'], $_POST['Address']]);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Patient added!'];
    header("Location: index.php"); exit;
}
?>
<div class="container">
    <h1>Add Patient</h1>
    <div class="card">
        <form method="POST" class="form-grid">
            <div><label>Full Name</label><input type="text" name="Full_Name" required></div>
            <div><label>Phone Number</label><input type="text" name="Phone_Number" required></div>
            <div><label>Gender</label><select name="Gender"><option value="M">Male</option><option value="F">Female</option><option value="O">Other</option></select></div>
            <div><label>Date of Birth</label><input type="date" name="Date_Of_Birth" required></div>
            <div><label>Blood Group</label><input type="text" name="Blood_Group"></div>
            <div><label>Address</label><input type="text" name="Address"></div>
            <div style="grid-column: 1/-1;"><button type="submit" class="btn btn-primary">Save</button> <a href="index.php" class="btn">Cancel</a></div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>