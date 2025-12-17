<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$clients = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS total FROM clients"))['total'];
$accounts = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS total FROM accounts"))['total'];
$transactions = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) AS total FROM transactions"))['total'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Bankly V2</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="layout">

        <?php include "includes/sidebar.php"; ?>

        <main class="contentdas">
            <h1>Dashboard</h1>

            <div class="cards">
                <div class="card">
                    <h3>Clients</h3>
                    <p> <?= $clients ?> </p>
                </div>

                <div class="card">
                    <h3>Comptes</h3>
                    <p> <?= $accounts ?></p>
                </div>

                <div class="card">
                    <h3>Transactions</h3>
                    <p> <?= $transactions ?> </p>
                </div>
            </div>

        </main>

    </div>

</body>
</html>
