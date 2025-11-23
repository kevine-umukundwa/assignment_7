<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: signin.php");
    exit();
}
?>

<h2>Welcome, @<?php echo $_SESSION['username']; ?></h2>

<a href="crud/index.php">
   <button>Go to CRUD</button>
</a>

<a href="logout.php">
   <button>Logout</button>
</a>
