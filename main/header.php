<?php
if (session_status() == PHP_SESSION_NONE) session_start();
$user_role = $_SESSION['user_role'] ?? 'user';
$username  = $_SESSION['username']  ?? 'Guest';
?>

<html>
<head>
<title>How to Create PHP Crud using OOPS and MySQLi</title>
<link href="web/css/style.css" rel="stylesheet">
</head>
<body>
<h2> How to Create PHP Crud using OOPS and MySQLi </h2>
<div>
<p><?php echo htmlspecialchars($user_role); ?>!</p>

<?php if ($user_role === 'admin') { ?>
    <ul class="menu-list">
        <li><a href="index.php">Student</a></li>
        <li><a href="index.php?action=attendance">Attendance</a></li>
        <li><a href="logout.php" style="color:red;">Logout</a></li>
    </ul>
<?php } else { ?>
    <a href="logout.php" style="color:red;">Logout</a>
<?php } ?>
</div>
</body>
</html>
