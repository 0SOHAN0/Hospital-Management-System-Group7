<?php
$basePath = "";
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
require_once __DIR__ . '/includes/flash.php';

function renderTable($title, $query, $pdo) {
    echo "<div class='card'><h2>" . htmlspecialchars($title) . "</h2>";
    try {
        $stmt = $pdo->query($query);
        $rows = $stmt->fetchAll();
        if (count($rows) > 0) {
            echo "<table><thead><tr>";
            // Beautify column names (replace underscores with spaces)
            foreach (array_keys($rows[0]) as $col) {
                $cleanCol = ucwords(str_replace('_', ' ', $col));
                echo "<th>" . htmlspecialchars($cleanCol) . "</th>";
            }
            echo "</tr></thead><tbody>";
            foreach ($rows as $row) {
                echo "<tr>";
                foreach ($row as $val) echo "<td>" . htmlspecialchars($val ?? '—') . "</td>";
                echo "</tr>";
            }
            echo "</tbody></table>";
        } else { echo "<p>No records found.</p>"; }
    } catch (PDOException $e) { echo "<p style='color:red;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>"; }
    echo "</div>";
}
?>
<div class="container">
    <h1>Hospital Reports & Analytics</h1>
    
    <?php
    renderTable("Patient Directory", "SELECT Full_Name, Gender, Phone_Number FROM Patient", $pdo);
    
    renderTable("Doctor Roster & Departments", "SELECT Doctor.Full_Name, Doctor.Specialization, Department.Department_Name FROM Doctor INNER JOIN Department ON Doctor.Department_Id = Department.Department_Id", $pdo);
    
    renderTable("Patient Search: 'Rahman'", "SELECT Full_Name, Phone_Number FROM Patient WHERE Full_Name LIKE '%Rahman%'", $pdo);
    
    renderTable("Appointment Schedule", "SELECT Appointment.Appointment_Id, Patient.Full_Name AS Patient_Name, Doctor.Full_Name AS Doctor_Name, Appointment.Appointment_Date FROM Appointment INNER JOIN Patient ON Appointment.Patient_Id = Patient.Patient_Id INNER JOIN Doctor ON Appointment.Doctor_Id = Doctor.Doctor_Id", $pdo);
    
    renderTable("Premium Doctors (Above Average Consultation Fee)", "SELECT Doctor_Id, Full_Name, Specialization, Consultation_Fee FROM Doctor WHERE Consultation_Fee > (SELECT AVG(Consultation_Fee) FROM Doctor)", $pdo);
    
    renderTable("Department Staffing Summary", "SELECT Department.Department_Name, COUNT(Doctor.Doctor_Id) AS Total_Doctors FROM Department LEFT JOIN Doctor ON Department.Department_Id = Doctor.Department_Id GROUP BY Department.Department_Id, Department.Department_Name", $pdo);
    
    renderTable("High-Cost Departments (Avg Fee > 1000 BDT)", "SELECT Department.Department_Name, AVG(Doctor.Consultation_Fee) AS Average_Fee FROM Department INNER JOIN Doctor ON Department.Department_Id = Doctor.Department_Id GROUP BY Department.Department_Id, Department.Department_Name HAVING AVG(Doctor.Consultation_Fee) > 1000", $pdo);
    
    renderTable("Room Availability & Rates", "SELECT Room_Number, Room_Type, Daily_Charge FROM Room", $pdo);
    
    renderTable("Currently Admitted Patients", "SELECT Patient.Full_Name, Admission.Admission_Date FROM Patient INNER JOIN Admission ON Patient.Patient_Id = Admission.Patient_Id WHERE Admission.Admission_Status = 'Admitted'", $pdo);
    
    renderTable("Total Patient Billing Summary", "SELECT Patient.Patient_Id, Patient.Full_Name, SUM(Billing.Total_Charge - Billing.Discount + Billing.Tax) AS Total_Bill_Amount FROM Patient INNER JOIN Billing ON Patient.Patient_Id = Billing.Patient_Id GROUP BY Patient.Patient_Id, Patient.Full_Name", $pdo);
    ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>