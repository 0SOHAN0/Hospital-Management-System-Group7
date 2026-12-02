<?php
require_once __DIR__ . '/../config/db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Admission_Id'])) {
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("SELECT Room_Id FROM Admission WHERE Admission_Id = ?");
        $stmt->execute([$_POST['Admission_Id']]);
        $room_id = $stmt->fetchColumn();

        $pdo->prepare("UPDATE Admission SET Discharge_Date = CURDATE(), Admission_Status = 'Discharged' WHERE Admission_Id = ?")->execute([$_POST['Admission_Id']]);
        $pdo->exec("UPDATE Room SET Availability_Status = 'Available' WHERE Room_Id = " . (int)$room_id);
        
        $pdo->commit();
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Patient discharged successfully.'];
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Error discharging patient.'];
    }
}
header("Location: index.php"); exit;