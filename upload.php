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
