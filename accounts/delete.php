<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

$id = $_GET['id'];

mysqli_query($connect, "DELETE FROM accounts WHERE id = $id");

header("Location: list_accounts.php");
exit();

?>
