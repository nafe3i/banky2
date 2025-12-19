<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once "../includes/db.php";

$sql = "SELECT * FROM clients ORDER BY id DESC";
$result = mysqli_query($connect, $sql);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Clients</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="layout">

        <?php include "../includes/sidebar.php"; ?>

        <main class="contentdas">
            <h1>Liste des Clients</h1>

            <a href="add.php" class="btn">+ Ajouter un client</a>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>CIN</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($client = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $client['id'] ?></td>
                            <td><?= $client['full_name'] ?></td>
                            <td><?= $client['email'] ?></td>
                            <td><?= $client['cin'] ?></td>
                            <td>
                                <a href="edit.php?id=<?= $client['id'] ?>">Modifier</a>
                                <a href="delete.php?id=<?= $client['id'] ?>" class="delete">Supprimer</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>
        </main>
    </div>
</body>

</html>