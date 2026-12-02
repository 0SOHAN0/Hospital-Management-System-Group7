<?php
$basePath = "../";
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/nav.php';
require_once __DIR__ . '/../includes/flash.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $total = $_POST['Total_Charge'];
    $discount = $_POST['Discount'];
    $tax = $_POST['Tax'];
    $method = $_POST['Payment_Method'];
    $status = $_POST['Payment_Status'];

    $stmt = $pdo->prepare("UPDATE Billing SET Total_Charge=?, Discount=?, Tax=?, Payment_Method=?, Payment_Status=? WHERE Bill_Id=?");
    $stmt->execute([$total, $discount, $tax, $method, $status, $id]);
    
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Bill updated. Final_Amount recalculated automatically by MySQL.'];
    header("Location: index.php"); exit;
}

$stmt = $pdo->prepare("SELECT * FROM Billing WHERE Bill_Id = ?");
$stmt->execute([$id]);
$bill = $stmt->fetch();
if (!$bill) { header("Location: index.php"); exit; }
?>
<div class="container">
    <h1>Edit Bill #<?= htmlspecialchars($id) ?></h1>
    <div class="card">
        <form method="POST" class="form-grid">
            <div><label>Total Charge</label><input type="number" step="0.01" name="Total_Charge" id="total" value="<?= htmlspecialchars($bill['Total_Charge']) ?>" required oninput="calcFinal()"></div>
            <div><label>Discount</label><input type="number" step="0.01" name="Discount" id="discount" value="<?= htmlspecialchars($bill['Discount']) ?>" required oninput="calcFinal()"></div>
            <div><label>Tax</label><input type="number" step="0.01" name="Tax" id="tax" value="<?= htmlspecialchars($bill['Tax']) ?>" required oninput="calcFinal()"></div>
            <div><label>Final Amount Preview</label><input type="text" id="final_preview" value="<?= htmlspecialchars($bill['Final_Amount']) ?>" readonly style="background:#eee; font-weight:bold;"></div>
            <div><label>Payment Method</label>
                <select name="Payment_Method">
                    <option value="Cash" <?= $bill['Payment_Method'] == 'Cash' ? 'selected' : '' ?>>Cash</option>
                    <option value="Card" <?= $bill['Payment_Method'] == 'Card' ? 'selected' : '' ?>>Card</option>
                    <option value="bKash" <?= $bill['Payment_Method'] == 'bKash' ? 'selected' : '' ?>>bKash</option>
                </select>
            </div>
            <div><label>Payment Status</label>
                <select name="Payment_Status">
                    <option value="Pending" <?= $bill['Payment_Status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="Paid" <?= $bill['Payment_Status'] == 'Paid' ? 'selected' : '' ?>>Paid</option>
                </select>
            </div>
            <div style="grid-column: 1/-1;"><button type="submit" class="btn btn-primary">Update Bill</button> <a href="index.php" class="btn">Cancel</a></div>
        </form>
    </div>
</div>
<script>
function calcFinal() {
    let total = parseFloat(document.getElementById('total').value) || 0;
    let discount = parseFloat(document.getElementById('discount').value) || 0;
    let tax = parseFloat(document.getElementById('tax').value) || 0;
    document.getElementById('final_preview').value = (total - discount + tax).toFixed(2);
}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>