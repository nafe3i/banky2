<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once "../includes/db.php";

$sql = "SELECT 
            transactions.*, 
            clients.full_name,
            users.username
        FROM transactions
        JOIN accounts ON transactions.account_id = accounts.id
        JOIN clients ON accounts.client_id = clients.id
        LEFT JOIN users ON transactions.user_id = users.id";

$result = mysqli_query($connect, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="layout">
        <?php include "../includes/sidebar.php"; ?>
        <div class="rightside">
            <main class="contentdas">
                <h1>Liste des transactions</h1>

                <a href="add.php" class="btn">+ Ajouter une transaction</a>

                <table class="table">
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Montant</th>
                        <th>Type</th>
                        <th>Utilisateur</th>
                        <th>Date</th>
                    </tr>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['full_name'] ?></td>
                            <td><?= $row['amount'] ?> DH</td>
                            <td><?= ucfirst($row['type']) ?></td>
                            <td><?= $row['username'] ?></td>
                            <td><?= $row['created_at'] ?></td>
                        </tr>
                    <?php endwhile; ?>

                </table>
            </main>
        </div>

    </div>
</body>

</html>