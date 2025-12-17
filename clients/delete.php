<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM clients WHERE id = $id";

    if (mysqli_query($connect, $sql)) {
        header("Location: clients.php?deleted=1");
    } else {
        echo "Erreur lors de la suppression : " . mysqli_error($connect);
    }
} else {
    header("Location: clients.php");
}
?>
