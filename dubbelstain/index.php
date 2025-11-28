<?php
session_start();
require_once "game.php";

if (!isset($_SESSION['game'])) {
    $_SESSION['game'] = new Game();
}

$game = $_SESSION['game'];
$result = [];
$special = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["reset"])) {
        session_destroy();
        header("Location: index.php");
        exit;
    }

    $result = $game->throw();

    if (!isset($result["error"])) {
        $special = $game->checkSpecial($result);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dobbelspel</title>
</head>
<body>

<h1>Dobbelspel</h1>

<p>Worp: <?= $game->getThrowCount() ?>/3</p>

<form method="post">
    <button type="submit">Gooi</button>
    <button type="submit" name="reset">Reset</button>
</form>

<hr>

<?php if (!empty($result) && !isset($result["error"])): ?>
    <h2>Resultaat:</h2>

    <?php
    foreach ($result as $value) {
        echo $game->svg($value);
    }
    ?>

    <p><strong><?= $special ?></strong></p>

<?php elseif (isset($result["error"])): ?>
    <p style="color:red;"><?= $result["error"] ?></p>
<?php endif; ?>

</body>
</html>
