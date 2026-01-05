<?php
require('dbconn.php');
session_start();

$bookId = $_GET['id'];
$roll = $_SESSION['RollNo'];

if (!$bookId || !$roll) {
    echo "<script type='text/javascript'>
        alert('Invalid Request.');
        window.location.href = 'bookdetails.php?id=$bookId';
    </script>";
    exit();
}

$checkQuery = "SELECT * FROM record WHERE RollNo = ? AND BookId = ? AND Date_of_Issue IS NULL";
$stmt = $conn->prepare($checkQuery);
$stmt->bind_param("ss", $roll, $bookId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script type='text/javascript'>
        alert('Request Already Sent.');
        window.location.href = 'bookdetails.php?id=$bookId';
    </script>";
} else {
    $insertQuery = "INSERT INTO record (RollNo, BookId, Time) VALUES (?, ?, CURRENT_TIMESTAMP)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("ss", $roll, $bookId);

    if ($stmt->execute()) {
        echo "<script type='text/javascript'>
            alert('Request Sent to Admin.');
            window.location.href = 'bookdetails.php?id=$bookId';
        </script>";
    } else {
        echo "<script type='text/javascript'>
            alert('An error occurred while sending the request.');
            window.location.href = 'bookdetails.php?id=$bookId';
        </script>";
    }
}

$stmt->close();
$conn->close();
?>
