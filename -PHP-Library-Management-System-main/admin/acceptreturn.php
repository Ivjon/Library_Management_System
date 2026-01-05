<?php
require('dbconn.php');

$bookid = $_GET['id1'];
$rollno = $_GET['id2'];

$dues = 100;

$sql1 = "UPDATE record SET Date_of_Return = CURDATE(), Dues = '$dues' WHERE BookId = '$bookid' AND RollNo = '$rollno'";

if ($conn->query($sql1) === TRUE) {

    $sql3 = "UPDATE book SET Availability = Availability + 1 WHERE BookId = '$bookid'";
    $conn->query($sql3);

    $sql5 = "INSERT INTO message (RollNo, Msg, Date, Time) VALUES ('$rollno', 'Your request for return of BookId: $bookid has been accepted', CURDATE(), CURTIME())";
    $conn->query($sql5);

    echo "<script type='text/javascript'>alert('Success');</script>";
    echo "<script type='text/javascript'>window.location.href = 'return_requests.php';</script>";
} else {
    echo "<script type='text/javascript'>alert('Error');</script>";
    echo "<script type='text/javascript'>window.location.href = 'return_requests.php';</script>";
}
?>
