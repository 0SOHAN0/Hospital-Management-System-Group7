<?php
$basePath = "../";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
require_once __DIR__ . '/../includes/flash.php';

$search = $_GET['q'] ?? '';
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM Patient WHERE Full_Name LIKE ? ORDER BY Full_Name");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM Patient ORDER BY Full_Name");
}
$patients = $stmt->fetchAll();
?>
<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Patients</h1>
        <a href="create.php" class="btn btn-primary">+ Add Patient</a>
    </div>
    <div class="card">
        <form method="GET" style="margin-bottom: 20px; display:flex; gap:10px;">
            <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search by name..." style="padding:8px; border:1px solid #ccc; border-radius:6px; width:300px;">
            <button type="submit" class="btn">Search</button>
            <a href="index.php" class="btn">Clear</a>
        </form>
        <p><?= count($patients) ?> patients found.</p>
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Gender</th><th>Blood</th><th>Phone</th><th>Registered</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($patients as $p): ?>
                <tr>
                    <td><?= $p['Patient_Id'] ?></td>
                    <td><?= htmlspecialchars($p['Full_Name']) ?></td>
                    <td><?= htmlspecialchars($p['Gender']) ?></td>
                    <td><?= htmlspecialchars($p['Blood_Group']) ?></td>
                    <td><?= htmlspecialchars($p['Phone_Number']) ?></td>
                    <td><?= htmlspecialchars($p['Registration_Date']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $p['Patient_Id'] ?>" class="btn btn-sm" style="background:#eef2f6; text-decoration:none; color:black; margin-right:5px;">Edit</a>
                        <form method="POST" action="delete.php" style="display:inline;" onsubmit="return confirm('Delete patient?');">
                            <input type="hidden" name="id" value="<?= $p['Patient_Id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>