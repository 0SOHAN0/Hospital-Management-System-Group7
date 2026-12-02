<?php
$basePath = "../";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
$bills = $pdo->query("SELECT b.*, p.Full_Name AS Patient_Name FROM Billing b JOIN Patient p ON b.Patient_Id = p.Patient_Id ORDER BY b.Bill_Date DESC")->fetchAll();
?>
<div class="container">
    <h1>Billing Records</h1>
    <div class="card">
        <table>
            <thead><tr><th>Bill ID</th><th>Patient</th><th>Date</th><th>Total</th><th>Discount</th><th>Tax</th><th>Final Amount</th><th>Method</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($bills as $b): ?>
                <tr>
                    <td><?= htmlspecialchars($b['Bill_Id']) ?></td>
                    <td><?= htmlspecialchars($b['Patient_Name']) ?></td>
                    <td><?= htmlspecialchars($b['Bill_Date']) ?></td>
                    <td><?= htmlspecialchars($b['Total_Charge']) ?></td>
                    <td><?= htmlspecialchars($b['Discount']) ?></td>
                    <td><?= htmlspecialchars($b['Tax']) ?></td>
                    <td><strong><?= htmlspecialchars($b['Final_Amount']) ?></strong></td>
                    <td><?= htmlspecialchars($b['Payment_Method']) ?></td>
                    <td><span class="badge badge-<?= $b['Payment_Status'] === 'Paid' ? 'completed' : 'scheduled' ?>"><?= htmlspecialchars($b['Payment_Status']) ?></span></td>
                    <td><a href="edit.php?id=<?= $b['Bill_Id'] ?>" class="btn btn-sm" style="background:#eef2f6; text-decoration:none; color:black;">Edit</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>