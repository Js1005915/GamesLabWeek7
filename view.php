<?php 

    require __DIR__ . '/includes/functions.php';
    $csvPath = __DIR__ . '/data/games.csv';
    $rows = read_csv_rows($csvPath);
    

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1" cellpadding="6">
        <tr> 
            <th>Game ID</th> 
            <th>Title</th> 
            <th>Console</th> 
            <th>Price</th> 
            <th>Image</th> 
        </tr> 
        <?php foreach($rows as $row): ?>
....    <tr> 
            <td><?= esc_html($row[0] ?? '') ?> </td> 
            <td><?= esc_html($row[1] ?? '') ?> </td> 
            <td><?= esc_html($row[2] ?? '') ?> </td> 
            <td><?= esc_html($row[3] ?? '') ?> </td> 
            <td> <?php if (preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $row[4])) {
                echo "<img src='" . htmlspecialchars($row[4]) . "' alt='Failed To Load Image' width='100'>"; 
            }?>
                </td> 
        </tr>
        <?php endforeach ?>
</body>
</html>