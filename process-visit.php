<?php
include 'connection.php'; // Include the database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $visit_date = $_POST['visit_date'];
    $animal_id = $_POST['animal_id'];
    $admin_id = $_POST['admin_id'];

    // Additional fields can be added here, or defaults can be used for optional columns
    $reasons =  $_POST['reasons']; // Example default value
    $diagnosis = "N/A"; // Default value
    $treatment = "N/A"; // Default value
    $status = "Pending"; // Default status
    $follow_up_date = null; // Default null

    // Prepare the SQL query
    $stmt = $conn->prepare("
        INSERT INTO Medical_visit (
            visit_date, reasons, diagnosis, treatment, status, follow_up_date, animal_id, admin_id
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    // Bind parameters
    $stmt->bind_param(
        'ssssssii',
        $visit_date,
        $reasons,
        $diagnosis,
        $treatment,
        $status,
        $follow_up_date,
        $animal_id,
        $admin_id
    );

    // Execute the query and check if successful
    if ($stmt->execute()) {
        echo "<script>
                alert('New appointment successfully added.');
                window.location.href = 'medical_visit_list.php'; // Redirect to the main list page
              </script>";
    } else {
        echo "<script>
                alert('Error: Unable to add new record.');
                window.history.back();
              </script>";
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
