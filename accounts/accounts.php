<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

require_once "../includes/db.php";

// récupérer les comptes + nom du client
$sql = "
    SELECT accounts.*, clients.full_name 
    FROM accounts
    JOIN clients ON accounts.client_id = clients.id
    ORDER BY accounts.id DESC
";
$result = mysqli_query($connect, $sql);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Comptes</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="layout">
        <?php include "../includes/sidebar.php"; ?>

        <main class="contentdas">
            <h1>Liste des Comptes</h1>
            <a href="add.php" class="btn">+ Ajouter un compte</a>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Type</th>
                        <th>Solde</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($acc = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $acc['id'] ?></td>
                            <td><?= $acc['full_name'] ?></td>
                            <td><?= $acc['type'] ?></td>
                            <td><?= $acc['balance'] ?> DH</td>
                            <td>
                                <a href="edit.php?id=<?= $acc['id'] ?>">Modifier</a>
                                <a href="delete.php?id=<?= $acc['id'] ?>" class="delete">Supprimer</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>

</html>