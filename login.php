<?php
session_start();
require_once "includes/db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "Tous les champs sont obligatoires";
    } else {

        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = mysqli_prepare($connect, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {


            if ($password === $user['password']) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                header("Location: dashboard.php");
                exit;

            } else {
                $error = "Mot de passe incorrect";
            }

        } else {
            $error = "Nom utilisateur incorrect";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <div class="divpar">
    <div id="leftside"></div>
    <div id="rightside">
    <form method="POST" action="">
        <h2>Login</h2>

        <label>User Name</label>
        <input type="text" name="username" placeholder="User Name" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Password" required>

         <?php if (!empty($error)): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>

        <button type="submit"> Login</button>
    </form>
    </div>
    
</div>
</body>
</html>
