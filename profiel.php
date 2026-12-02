<?php
session_start();

require "database.php";

if (!isset($_SESSION['speler_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['aanwezig'])) {
    $training_id = $_POST['training_id'];
    $speler_id = $_SESSION['speler_id'];
    $aanwezig = 1;

    $query = "SELECT id FROM aanwezig
              WHERE training_id = :training_id
              AND speler_id = :speler_id";

    $stmt = $pdo->prepare($query);
    $stmt->execute([
        'training_id' => $training_id,
        'speler_id' => $speler_id
    ]);

    if ($stmt->fetch()) {
        $query = "UPDATE aanwezig
                  SET aanwezig = :aanwezig
                  WHERE training_id = :training_id
                  AND speler_id = :speler_id";
    } else {
        $query = "INSERT INTO aanwezig
                  (training_id, speler_id, aanwezig)
                  VALUES (:training_id, :speler_id, :aanwezig)";
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute([
        'training_id' => $training_id,
        'speler_id' => $speler_id,
        'aanwezig' => $aanwezig
    ]);
}

?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <script src="index.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:ital,wght@0,400&display=swap" rel="stylesheet">
    <title>MBO Soccer</title>
</head>

<body>
    <?php
    require "header.php";
    ?>
    <main>
        <article class="profiel">
            <h1>Hallo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <br>
            <article class="training-kaart">
                <h2>Training</h2>
                <p>Ga je naar de training?</p>

                <form method="POST">
                    <input type="hidden" name="training_id" value="1">
                    <button type="submit" name="aanwezig" value="1">
                        ✓ Ik kom
                    </button>
                </form>
            </article>
            </form>
        </article>
    </main>
</body>

</html>