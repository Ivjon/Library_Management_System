<?php
require('dbconn.php');

if(isset($_GET['id'])) {
    $rollno = $_GET['id'];

    $stmt1 = $conn->prepare("DELETE FROM record WHERE RollNo=?");
    $stmt1->bind_param("s", $rollno);

    if ($stmt1->execute()) {

        $stmt2 = $conn->prepare("DELETE FROM recommendations WHERE RollNo=?");
        $stmt2->bind_param("s", $rollno);

        if ($stmt2->execute()) {

            $stmt3 = $conn->prepare("DELETE FROM message WHERE RollNo=?");
            $stmt3->bind_param("s", $rollno);

            if ($stmt3->execute()) {

                $stmt4 = $conn->prepare("DELETE FROM user WHERE RollNo=?");
                $stmt4->bind_param("s", $rollno);

                if ($stmt4->execute()) {
                    echo "<script type='text/javascript'>alert('Student and associated records deleted successfully!')</script>";
                    header("Location: student.php");
                } else {

                    error_log("Error deleting student: " . $stmt4->error, 0);
                    echo "<script type='text/javascript'>alert('Error deleting student')</script>";
                    header("Location: student.php");
                }
                $stmt4->close();
            } else {

                error_log("Error deleting messages: " . $stmt3->error, 0);
                echo "<script type='text/javascript'>alert('Error deleting messages')</script>";
                header("Location: student.php");
            }
            $stmt3->close();
        } else {

            error_log("Error deleting recommendations: " . $stmt2->error, 0);
            echo "<script type='text/javascript'>alert('Error deleting recommendations')</script>";
            header("Location: student.php");
        }
        $stmt2->close();
    } else {

        error_log("Error deleting record: " . $stmt1->error, 0);
        echo "<script type='text/javascript'>alert('Error deleting records from record table')</script>";
        header("Location: student.php");
    }
    $stmt1->close();
} else {
    echo "<script type='text/javascript'>alert('Invalid Request!')</script>";
    header("Location: student.php");
}
?>
