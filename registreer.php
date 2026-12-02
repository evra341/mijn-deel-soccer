<?php

if (isset($_POST['registreer'])) {

    require "database.php";

    $naam = $_POST['naam'];
    $achternaam = $_POST['achternaam'];
    $email = $_POST['email'];
    $wachtwoord = $_POST['wachtwoord'];

    // Controleren of alle velden zijn ingevuld
    if (
        $naam == '' ||
        $achternaam == '' ||
        $email == '' ||
        $wachtwoord == ''
    ) {
        echo "Vul alle velden in.";
    } else {
        $options = [
            'cost' => 11
        ];

        $pass = password_hash($wachtwoord, PASSWORD_DEFAULT, $options);

        // Hier kun je de gebruiker opslaan in de database


        $query = "INSERT INTO gebruikers 
            (naam,email,wachtwoord,rol_id,achternaam)
            VALUES 
            ('$naam','$email','$pass',3,'$achternaam')";

        $pdo->query($query);

        header("Location: login.php");
        exit;
    }
}
?>


<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="index.js"></script>
    <link rel="stylesheet" href="style.css">
    <title>MBO Soccer</title>
</head>

<body>

    <?php require "header.php"; ?>

    <main class="form-container">
        <form action="" method="post" class="register-form">
            <div class="form-group">
                <label for="naam">Naam:</label>
                <input type="text" id="naam" name="naam">
                <br> <br>
                <label for="achternaam">Achternaam</label>
                <input type="text" id="achternaam" name="achternaam">
                <br> <br>
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" placeholder="newuser@gmail.com">
                <br> <br>
                <label for="wachtwoord">Wachtwoord</label>
                <input type="password" id="wachtwoord" name="wachtwoord">
                <br> <br>
                <div class="inloggen">
                    <a href="login.php">al een account?</a>
                </div>
            </div>

            <button type=" submit" class="submit-btn" name="registreer">Registreer</button>


        </form>
    </main>

    <?php require "footer.php"; ?>

</body>

</html>