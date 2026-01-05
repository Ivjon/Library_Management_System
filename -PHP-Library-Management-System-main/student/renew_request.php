<?php
require('dbconn.php');
session_start();

$id = $_GET['id'];
$roll = $_SESSION['RollNo'];

if (!$id || !$roll) {
    echo "<script type='text/javascript'>
        alert('Invalid Request.');
        window.location.href = 'current.php';
    </script>";
    exit();
}

try {
    $updateRenewalsQuery = "UPDATE record 
                            SET Renewals_left = 1
                            WHERE RollNo = ? AND BookId = ? AND Date_of_Return IS NULL";
    $stmt = $conn->prepare($updateRenewalsQuery);
    $stmt->bind_param("ss", $roll, $id);

    if ($stmt->execute()) {
        echo "<script type='text/javascript'>
            alert('Renewal request processed successfully.');
            window.location.href = 'current.php';
        </script>";
    } else {
        throw new Exception('Error updating Renewals.');
    }

    $stmt->close();
} catch (Exception $e) {
    echo "<script type='text/javascript'>
        alert('{$e->getMessage()}');
        window.location.href = 'current.php';
    </script>";
} finally {
    $conn->close();
}
?>
