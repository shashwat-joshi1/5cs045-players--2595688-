<?php
require 'connect.php';

$player_name = '';
$age = '';
$city_id = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $player_name = trim($_POST['player_name'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $city_id = $_POST['city_id'] ?? '';

    if ($player_name === '' || $age === '') {
        $error = 'Player Name and Age required.';
    } elseif ($city_id === '') {
        $error = 'Enter City ID.';
    }else {
        $stmt = $pdo->prepare('INSERT INTO exam_players (player_name, age, city_id) VALUES (?, ?, ?)');
        $stmt->execute([$player_name, $age, $city_id]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Player Info</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add New Player</h1>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <p>
            <label for="player_name">Name:</label>
            <input type="text" id="player_name" name="player_name" value="<?= htmlspecialchars($player_name) ?>">
        </p>

        <p>
            <label for="age">Age:</label>
            <input type="int" id="age" name="age" value="<?= htmlspecialchars($age) ?>">
        </p>

        <p>
            <label for="city_id">City ID:</label>
            <input type="text" id="city_id" name="city_id" value="<?= htmlspecialchars($city_id) ?>">
        </p>
        
        <button type="submit">Add</button>
    </form>
    <p><a href="index.php">Back to books</a></p>
</body>
</html>