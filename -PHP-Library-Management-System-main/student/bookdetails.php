<?php
require('dbconn.php');

// Get the Book ID from the URL
if (isset($_GET['id'])) {
    $bookId = $conn->real_escape_string($_GET['id']);
} else {
    die("Book ID not specified.");
}

// Fetch the book details from the `book` table
$sql = "SELECT * FROM book WHERE BookId = '$bookId'";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Book not found.");
}

$book = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Details</title>
    <link type="text/css" href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link type="text/css" href="css/theme.css" rel="stylesheet">
    <script>
        function checkAvailability() {
            const availability = <?= (int)$book['Availability'] ?>;
            if (availability === 0) {
                alert('There are no books available for issue.');
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="navbar navbar-fixed-top">
        <div class="navbar-inner">
            <div class="container">
                <a class="brand" href="index.php">Electronic Library</a>
                <div class="nav-collapse collapse navbar-inverse-collapse">
                    <ul class="nav pull-right">
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="wrapper">
        <div class="container">
            <div class="row">
                <div class="span9">
                    <div class="content">
                        <h3>Book Details</h3>
                        <table class="table table-bordered">
                            <tr>
                                <th>Book ID</th>
                                <td><?= htmlspecialchars($book['BookId']) ?></td>
                            </tr>
                            <tr>
                                <th>Title</th>
                                <td><?= htmlspecialchars($book['Title']) ?></td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td><?= htmlspecialchars($book['Category']) ?></td>
                            </tr>
                            <tr>
                                <th>Publisher</th>
                                <td><?= htmlspecialchars($book['Publisher']) ?></td>
                            </tr>
                            <tr>
                                <th>Year</th>
                                <td><?= htmlspecialchars($book['Year']) ?></td>
                            </tr>
                            <tr>
                                <th>Availability</th>
                                <td><?= htmlspecialchars($book['Availability']) ?></td>
                            </tr>
                        </table>

                        <!-- Form to send issue request -->
                        <form action="issue_request.php" method="get" onsubmit="return checkAvailability()">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($book['BookId']) ?>">
                            <button type="submit" class="btn btn-success" 
                                <?= $book['Availability'] == 0 ? 'disabled' : '' ?>>Request Issue</button>
                        </form>
                        
                        <a href="book.php" class="btn btn-primary">Back to Book List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <b class="copyright">&copy; 2024 Electronic Library System</b> All rights reserved.
        </div>
    </div>

    <script src="scripts/jquery-1.9.1.min.js" type="text/javascript"></script>
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
</body>
</html>
