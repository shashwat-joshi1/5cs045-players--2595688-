<?php
require 'connect.php';
$players = $pdo->query('SELECT * FROM exam_players ORDER BY player_id')->fetchAll();
?>
<!DOCTYPE html>
<html> 
<head>
    <meta charset="utf-8">
    <title>Players</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Players</h1>
    <i><h4><p><a href="add.php">Add Players</a></p></h4></i>

    <table>
        <tr>
            <th>Player Name</th>
            <th>Age</th>
            <th>City ID</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($players as $player): ?>
            <tr>
                <td><?= htmlspecialchars($player['player_name']) ?></td>
                <td><?= htmlspecialchars($player['age']) ?></td>
                <td><?= htmlspecialchars($player['city_id']) ?></td>
                <td>
                    <a href="edit.php?id=<?= (int) $player['player_id'] ?>">Edit</a>
                    <a href="edit.php?id=<?= (int) $player['player_id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>