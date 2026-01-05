<?php
require('dbconn.php');

$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$sql_categories = "SELECT DISTINCT Category FROM book";
$result = $conn->query($sql_categories);

if (!$result) {
    die("Error fetching categories: " . $conn->error);
}

$sql_books = "SELECT * FROM book WHERE 1=1";
if ($category) {
    $sql_books .= " AND Category = '$category'";
}
if ($search) {
    $sql_books .= " AND Title LIKE '%$search%'";
}

$result_books = $conn->query($sql_books);

if (!$result_books) {
    die("Error fetching books: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electronic Library</title>
    <link type="text/css" href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link type="text/css" href="css/theme.css" rel="stylesheet">
</head>
<body>
    <div class="navbar navbar-fixed-top">
        <div class="navbar-inner">
            <div class="container">
                <a class="btn btn-navbar" data-toggle="collapse" data-target=".navbar-inverse-collapse">
                    <i class="icon-reorder shaded"></i></a><a class="brand" href="index.php">Electronic Library</a>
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
                <div class="span3">
                    <div class="sidebar">
                        <ul class="widget widget-menu unstyled">
                            <li><a href="index.php"><i class="menu-icon icon-home"></i>Home</a></li>
                            <li><a href="message.php"><i class="menu-icon icon-inbox"></i>Messages</a></li>
                            <li><a href="book.php"><i class="menu-icon icon-book"></i>All Books</a></li>
                            <li><a href="history.php"><i class="menu-icon icon-tasks"></i>Previously Borrowed Books</a></li>
                            <li><a href="recommendations.php"><i class="menu-icon icon-list"></i>Recommend Books</a></li>
                            <li><a href="current.php"><i class="menu-icon icon-list"></i>Currently Issued Books</a></li>
                        </ul>
                    </div>
                </div>

                <div class="span9">
                    <div class="content">
                        <h3>All Books</h3>

                        <!-- Category Dropdown and Search Bar -->
                        <form method="GET" action="book.php" class="form-inline mb-3">
                            
                            <input type="text" name="search" class="form-control" placeholder="Search by Title" value="<?= htmlspecialchars($search) ?>" />
                            <select name="category" class="form-control">
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <option value="<?= htmlspecialchars($row['Category']) ?>" <?= ($category == $row['Category']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($row['Category']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <button type="submit" class="btn btn-primary">Search</button>
                        </form>

                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Book ID</th>
                                    <th>Title</th>
                                    <th>Publisher</th>
                                    <th>Year</th>
                                    <th>Category</th>
                                    <th>Availability</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result_books->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['BookId']) ?></td>
                                        <td><a href="bookdetails.php?id=<?= htmlspecialchars($row['BookId']) ?>"><?= htmlspecialchars($row['Title']) ?></a></td>
                                        <td><?= htmlspecialchars($row['Publisher']) ?></td>
                                        <td><?= htmlspecialchars($row['Year']) ?></td>
                                        <td><?= htmlspecialchars($row['Category']) ?></td>
                                        <td><?= htmlspecialchars($row['Availability']) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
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
