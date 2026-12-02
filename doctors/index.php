<?php
$basePath = "../";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
require_once __DIR__ . '/../includes/flash.php';

$docs = $pdo->query("SELECT d.*, dep.Department_Name FROM Doctor d JOIN Department dep ON d.Department_Id = dep.Department_Id")->fetchAll();
?>
<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Doctors</h1>
        <a href="create.php" class="btn btn-primary">+ Add Doctor</a>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Specialization</th><th>Department</th><th>Fee</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($docs as $d): ?>
                <tr>
                    <td><?= $d['Doctor_Id'] ?></td>
                    <td><?= htmlspecialchars($d['Full_Name']) ?></td>
                    <td><?= htmlspecialchars($d['Specialization']) ?></td>
                    <td><?= htmlspecialchars($d['Department_Name']) ?></td>
                    <td><?= htmlspecialchars($d['Consultation_Fee']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $d['Doctor_Id'] ?>" class="btn btn-sm" style="background:#eef2f6; text-decoration:none; color:black; margin-right:5px;">Edit</a>
                        <form method="POST" action="delete.php" style="display:inline;" onsubmit="return confirm('Delete doctor?');">
                            <input type="hidden" name="id" value="<?= $d['Doctor_Id'] ?>">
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