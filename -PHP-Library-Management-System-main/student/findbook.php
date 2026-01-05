<?php
require('dbconn.php');
session_start();  // Ensure session is started
?>

<?php 
if (isset($_SESSION['RollNo'])) { // Check if the session variable is set
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electronic Library</title>
    <link type="text/css" href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link type="text/css" href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
    <link type="text/css" href="css/theme.css" rel="stylesheet">
    <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
    <link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600'
        rel='stylesheet'>
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
        }
        .navbar {
            background-color: #2c3e50;
            padding: 10px;
        }
        .navbar a {
            color: white;
        }
        .navbar .navbar-inner {
            padding: 10px;
        }
        .navbar .nav-user {
            margin-right: 10px;
        }
        .sidebar {
            background-color: #ecf0f1;
            padding: 20px;
            border-radius: 5px;
        }
        .sidebar ul.widget-menu li {
            margin-bottom: 15px;
        }
        .sidebar ul.widget-menu li a {
            color: #34495e;
            font-size: 16px;
        }
        .sidebar ul.widget-menu li a:hover {
            color: #2980b9;
        }
        .content {
            margin-left: 30px;
            margin-top: 20px;
        }
        .content .btn-box-row {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
        }
        .btn-box {
            background-color: #2980b9;
            color: white;
            text-align: center;
            padding: 20px;
            border-radius: 5px;
            width: 200px;
            cursor: pointer;
        }
        .btn-box:hover {
            background-color: #3498db;
        }
        .footer {
            background-color: #2c3e50;
            color: white;
            padding: 10px;
            text-align: center;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        .footer .copyright {
            margin: 0;
        }
        @media (max-width: 768px) {
            .content .btn-box-row {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="navbar navbar-fixed-top">
        <div class="navbar-inner">
            <div class="container">
                <a class="btn btn-navbar" data-toggle="collapse" data-target=".navbar-inverse-collapse">
                    <i class="icon-reorder shaded"></i></a>
                <a class="brand" href="index.php">Electronic Library</a>
                <div class="nav-collapse collapse navbar-inverse-collapse">
                    <ul class="nav pull-right">
                        <li class="nav-user dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <img src="images/user.png" class="nav-avatar" />
                                <b class="caret"></b></a>
                            <ul class="dropdown-menu">
                                <li><a href="index.php">Your Profile</a></li>
                                <li class="divider"></li>
                                <li><a href="logout.php">Logout</a></li>
                            </ul>
                        </li>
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
                            <li class="active"><a href="index.php"><i class="menu-icon icon-home"></i>Home</a></li>
                            <li><a href="message.php"><i class="menu-icon icon-inbox"></i>Messages</a></li>
                            <li><a href="book.php"><i class="menu-icon icon-book"></i>All Books</a></li>
                            <li><a href="history.php"><i class="menu-icon icon-tasks"></i>Previously Borrowed Books</a></li>
                            <li><a href="recommendations.php"><i class="menu-icon icon-list"></i>Recommend Books</a></li>
                            <li><a href="current.php"><i class="menu-icon icon-list"></i>Currently Issued Books</a></li>
                        </ul>
                        <ul class="widget widget-menu unstyled">
                            <li><a href="logout.php"><i class="menu-icon icon-signout"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
                <div class="span9">
                    <div class="content">
                        <div class="btn-controls">
                            <div class="btn-box-row row-fluid">
                                <a href="findbook.php" class="btn-box big span4"><i class="icon-search"></i><b>Find Book</b></a>
                            </div>
                        </div>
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
    <script src="scripts/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="scripts/flot/jquery.flot.js" type="text/javascript"></script>
    <script src="scripts/flot/jquery.flot.resize.js" type="text/javascript"></script>
    <script src="scripts/datatables/jquery.dataTables.js" type="text/javascript"></script>
    <script src="scripts/common.js" type="text/javascript"></script>
</body>
</html>

<?php }
else {
    echo "<script type='text/javascript'>alert('Access Denied!!!')</script>";
} ?>
