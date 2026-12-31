<?php
require __DIR__ . '/connect.php';

try {

    $sql = "SELECT * FROM table1";


    $stmt = $pdo->query($sql);
    $data = $stmt->fetchAll();

} catch (PDOException $e) {
    exit($e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Display Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Display Data</h1>

    <table border="1">

        <tr>
            <th>Name</th>
            <th>Action</th>
        </tr>

        <?php foreach ($data as $value) { ?>

        <tr>

            <td>
                <?= htmlspecialchars($value["name"]) ?>
            </td>

            <td>
                
            </td>

        </tr>

        <?php } ?>

    </table>

</body>
</html>