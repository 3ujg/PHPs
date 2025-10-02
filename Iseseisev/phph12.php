<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1>Harjutus 12</h1>
    <h2>Sõiduaeg</h2>
    <form action="#" method="post">
            Algus<input type="datetime-local" name="algus" required>
            Lõpp<input type="datetime-local" name="lopp" required>
        <button type="submit" class="btn btn-primary">Arvuta</button>
    </form>
    <?php
        if (isset($_POST["algus"]) && isset($_POST["lopp"])) {
            $algus = new DateTime($_POST["algus"]);
            $lopp = new DateTime($_POST["lopp"]);
            if ($lopp > $algus) {
                $vahe = $algus->diff($lopp);
                echo "Sõiduaeg on ".$vahe->h." tundi ja ".$vahe->i." minutit"."<br>";
            } else {
                echo "Sa ei saa ajast tagasi minna!"."<br>";
            }
        }
    ?>
    <h2>Palkade võrdlus</h2>
    <?php
    $allikas = 'tootajad.csv';
    $mkokku = 0;
    $nkokku = 0;
    $mpalk = 0;
    $npalk = 0;

    if (($minu_csv = fopen($allikas, 'r')) !== false) {
        while (($rida = fgetcsv($minu_csv, 1000, ';')) !== false) {
            if (count($rida) < 3) {
                continue; 
            }
            if ($rida[1] == "m") {
                $mkokku += 1;
                $mpalk += (float)$rida[2];
            } else {
                $nkokku += 1;
                $npalk += (float)$rida[2];
            }
        }
        fclose($minu_csv);

        if ($mkokku > 0 && $nkokku > 0) {
            $avg_m = $mpalk / $mkokku;
            $avg_n = $npalk / $nkokku;

            if ($avg_m > $avg_n) {
                echo "Naise ahistatakse";
            } elseif ($avg_m < $avg_n) {
                echo "Mehi ahistatakse";
            } else {
                echo "Ahistamine on tasakaalus.";
            }
        } else {
            echo "Andmeid ei leitud.";
        }
    } else {
        echo "Ei leia faili!";
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>