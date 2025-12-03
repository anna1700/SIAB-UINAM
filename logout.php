<?php
session_start();
session_destroy(); // Hancurkan session
header("Location: login.php"); // Kembalikan ke login
exit;
?>