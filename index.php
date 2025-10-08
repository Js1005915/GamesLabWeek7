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
    <h2>Welcome!</h2>

    <form action="upload.php" method="post" enctype="multipart/form-data">
        Upload Here:
        <input type="file" name="datafile" id="datafile">
        <input type="submit" value="Upload">
    </form>
</body>
</html>