<?php
require_once __DIR__ . '/../config/db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM Patient WHERE Patient_Id = ?");
        $stmt->execute([$_POST['id']]);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Patient deleted.'];
    } catch (PDOException $e) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Cannot delete: patient has linked records.'];
    }
}
header("Location: index.php"); exit;