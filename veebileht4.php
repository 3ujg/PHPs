<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
</head>
<body>
<div class="banner">
    </div>
    <div class="list">
        <hr>
        <li><a href="veebileht1.php">veebileht1</a></li>
        <li><a href="veebileht2.php">veebileht2</a></li>
        <li><a href="veebileht3.php">veebileht3</a></li>
        <li><a href="veebileht5.php" >veebileht5</a></li>
        <hr>
    </div>
    <?php
    $page = basename($_SERVER['PHP_SELF']);
    $validPages = ['veebileht1.php', 'veebileht2.php', 'veebileht3.php', 'veebileht4.php'];

    if (!in_array($page, $validPages)) {
        echo "<h1>Lehte ei leitud</h1><p>Palun kontrollige linki.</p>";
        exit;
    }
    ?>
</div>
</body>
</html>