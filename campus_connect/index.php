<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CampusConnect</title>
    <style>
        body{
            font-family: Arial;
            text-align: center;
            background-color: #f4f4f4;
        }
        .container{
            margin-top: 100px;
        }
        a{
            display: inline-block;
            padding: 10px 20px;
            margin: 10px;
            background: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover{
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">

<h1>Welcome to CampusConnect</h1>
<p>The smart marketplace and student hub for your campus.</p>

<?php if(isset($_SESSION['user_id'])){ ?>
    <a href="dashboard.php">Go to Dashboard</a>
    <a href="logout.php">Logout</a>
<?php } else { ?>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
<?php } ?>

</div>

</body>
</html>