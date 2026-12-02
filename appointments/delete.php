<?php
require_once __DIR__ . '/../config/db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $stmt = $pdo->prepare("DELETE FROM Appointment WHERE Appointment_Id = ?");
    $stmt->execute([$_POST['id']]);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Appointment deleted. Trigger logged it!'];
}
header("Location: index.php"); exit;