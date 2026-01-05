<?php
require('dbconn.php');

if(isset($_GET['id'])) {
    $bookid = $_GET['id'];

    $stmt1 = $conn->prepare("DELETE FROM record WHERE BookId=?");
    $stmt1->bind_param("s", $bookid);

    if ($stmt1->execute()) {
        $stmt2 = $conn->prepare("DELETE FROM author WHERE BookId=?");
        $stmt2->bind_param("s", $bookid);

        if ($stmt2->execute()) {
            $stmt3 = $conn->prepare("DELETE FROM book WHERE BookId=?");
            $stmt3->bind_param("s", $bookid);

            if ($stmt3->execute()) {
                echo "<script type='text/javascript'>alert('Book and associated records deleted successfully!')</script>";
                header("Location: book.php");
            } else {
                error_log("Error deleting book: " . $stmt3->error, 0);
                echo "<script type='text/javascript'>alert('Error deleting book')</script>";
                header("Location: book.php");
            }
            $stmt3->close();
        } else {
            error_log("Error deleting author: " . $stmt2->error, 0);
            echo "<script type='text/javascript'>alert('Error deleting author')</script>";
            header("Location: book.php");
        }
        $stmt2->close();
    } else {
        error_log("Error deleting record: " . $stmt1->error, 0);
        echo "<script type='text/javascript'>alert('Error deleting book from record table')</script>";
        header("Location: book.php");
    }
    $stmt1->close();
} else {
    echo "<script type='text/javascript'>alert('Invalid Request!')</script>";
    header("Location: book.php");
}
?>
