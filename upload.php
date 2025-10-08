<?php 

    include __DIR__ . '/includes/functions.php';


    $file = $_FILES['datafile'];

    

    $dir = __DIR__ . '/data';

    if(!is_dir($dir)){
        mkdir($dir, 0755);
    }

    $destDir = __DIR__ . '/data'; $destFile = $destDir . '/games.csv';
    move_uploaded_file($_FILES['datafile']['tmp_name'], $destFile);

    $rows = read_csv_rows($destFile);

    if (write_csv_rows($destFile, $rows) === true) {
        echo("Succeeded! <a href='view.php'>View Here</a> ");
    }
    


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=BBH+Sans+Bartle&display=swap" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    
</body>
</html>