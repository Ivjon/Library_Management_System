<?php
require('dbconn.php');
session_start();

$bookId = $_GET['id'];
$roll = $_SESSION['RollNo'];

if (!$bookId || !$roll) {
    echo "<script type='text/javascript'>
        alert('Invalid Request.');
        window.location.href = 'current.php';
    </script>";
    exit();
}

try {
    $checkDuesQuery = "SELECT Dues FROM record WHERE RollNo = ? AND BookId = ?";
    $stmt = $conn->prepare($checkDuesQuery);
    $stmt->bind_param("ss", $roll, $bookId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row && $row['Dues'] == 1) {
        throw new Exception('Return request has already been processed.');
    } else {
        $updateDuesQuery = "UPDATE record 
                            SET Dues = 1 
                            WHERE RollNo = ? AND BookId = ? AND Date_of_Return IS NULL";
        $stmt = $conn->prepare($updateDuesQuery);
        $stmt->bind_param("ss", $roll, $bookId);

        if ($stmt->execute()) {
            echo "<script type='text/javascript'>
                alert('Return request processed successfully.');
                window.location.href = 'current.php';
            </script>";
        } else {
            throw new Exception('Error updating dues.');
        }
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
