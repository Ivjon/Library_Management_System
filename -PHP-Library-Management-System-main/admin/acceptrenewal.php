<?php
require('dbconn.php');

$bookid = $_GET['id1'];
$rollno = $_GET['id2'];

    $sql1 = "UPDATE record SET Due_Date = DATE_ADD(Due_Date, INTERVAL 30 DAY), Renewals_left = 0 WHERE BookId = '$bookid' AND RollNo = '$rollno'";

    if ($conn->query($sql1) === TRUE) {

        $message = "Your request for the issue of BookId: $bookid has been approved.";
        $sql3 = "INSERT INTO message (RollNo, Msg, Date, Time) VALUES ('$rollno', '$message', CURDATE(), CURTIME())";
        $conn->query($sql3);
        
        echo "<script type='text/javascript'>alert('Success')</script>";
        header("Refresh:0.01; url=renew_requests.php", true, 303);
    } else {
        echo "<script type='text/javascript'>alert('Error')</script>";
        header("Refresh:0.01; url=renew_requests.php", true, 303);
    }
?>
