<?php
if (isset($_POST['login'])) {

    require "database.php";

    $e = $_POST['email'];
    $w = $_POST['wachtwoord'];

    $query = "SELECT * FROM gebruikers WHERE email = :email";
    $statement = $pdo->prepare($query);
    $statement->bindParam(':email', $e);
    $statement->execute();

    $resultaat = $statement->fetch(PDO::FETCH_OBJ);

    if ($resultaat && password_verify($w, $resultaat->wachtwoord)) {
        session_start();

        $_SESSION['username'] = $resultaat->naam;
        $_SESSION['speler_id'] = $resultaat->id;
        $_SESSION['rol_id'] = $resultaat->rol_id;

        header("Location: profiel.php");
        exit;
    } else {
        echo "Onjuist e-mailadres of wachtwoord!";
    }
}
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>MBO Soccer</title>
</head>

<body>
    <?php require "header.php" ?>
    <main class="form-container2">
        <form action="" method="POST" class="register-form">
            <div class="form-group">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email">
            </div>

            <div class="form-group">
                <label for="wachtwoord">Wachtwoord</label>
                <input type="password" id="wachtwoord" name="wachtwoord">
            </div>
            <div class="registreren">
                <a href="registreer.php">nog geen account?</a>
            </div>

            <button type=" submit" class="submit-btn" name="login">Log in</button>
        </form>
    </main>
    <?php require "footer.php" ?>
</body>

</html>