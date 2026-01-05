<?php
require('dbconn.php');

if ($_SESSION['RollNo']) {
    $bookid = $_GET['id1'];
    $rollno = $_GET['id2'];

    // Reduce the availability of the book by 1
    $sql1 = "UPDATE book SET Availability = Availability - 1 WHERE BookId = '$bookid' AND Availability > 0";

    if ($conn->query($sql1) === TRUE && $conn->affected_rows > 0) {
        // Log the issue in the record table and set the Due_Date
        $sql2 = "UPDATE record 
                 SET Date_of_Issue = CURDATE(), 
                     Due_Date = DATE_ADD(CURDATE(), INTERVAL 1 MONTH) 
                 WHERE RollNo = '$rollno' AND BookId = '$bookid'";

        if ($conn->query($sql2) === TRUE) {
            // Notify the student with a success message
            $message = "Your request for the issue of BookId: $bookid has been approved. Due Date: " . date('Y-m-d', strtotime('+1 month')) . ".";
            $sql3 = "INSERT INTO message (RollNo, Msg, Date, Time) VALUES ('$rollno', '$message', CURDATE(), CURTIME())";

            if ($conn->query($sql3) === TRUE) {
                echo "<script type='text/javascript'>alert('Book issue approved successfully!');</script>";
                header("Refresh:0.01; url=issue_requests.php", true, 303);
                exit();
            } else {
                echo "<script type='text/javascript'>alert('Error sending message to student.');</script>";
            }
        } else {
            echo "<script type='text/javascript'>alert('Error updating issue record.');</script>";
        }
    } else {
        echo "<script type='text/javascript'>alert('No books available or error updating availability.');</script>";
    }
    header("Refresh:0.01; url=issue_requests.php", true, 303);
    exit();
} else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
}
?>
