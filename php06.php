<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1>Harjutus 14</h1>
        <?php
        $kataloog = 'pildid';
        $pildid = glob($kataloog . "/*.{jpg,jpeg,png,gif}", GLOB_BRACE);
        if (count($pildid) > 0) {
            $pilt = $pildid[array_rand($pildid)];
            echo '<img src="' . $pilt . '" alt="">';
        } else {
            echo 'Pilte ei ole kaustas';
        }
        ?>
        <h3>vajuta pildi peale, et suurendada</h3>
        <?php
        $asukoht=opendir($kataloog);
        $loend = 0;
        echo "<br>";
        while($rida = readdir($asukoht)){
            if($rida!='.' && $rida!='..'){
                echo '<a href="' . $kataloog . '/' . $rida . '" target="_blank"><img src="' . $kataloog . '/' . $rida . '" width="100" height="100" style="margin:5px"></a>';
                $loend++;
                if ($loend % 3 == 0) {
                    echo "<br>";
                }
            }
        }
        ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>