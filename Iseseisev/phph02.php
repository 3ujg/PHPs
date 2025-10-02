<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1>Harjutus 02</h1>
    <?php

        $a1 = 7;
        $a2 = 5;

        printf("%d + %d = %d <br>",$a1,$a2,$a1+$a2);
        printf("%d / %d = %0.2f <br>",$a1,$a2,$a1/$a2);
        printf("%d jääk %d = %d <br>",$a1,$a2,$a1%$a2);
        printf("%d * %d = %d <br>",$a1,$a2,$a1*$a2);
        printf("%d - %d = %d <br>",$a1,$a2,$a1-$a2);
      $a3 = 8;
      $u = $a1+$a2+$a3;
      $p = $a1*$a2/2;
      echo "Ümbermõõt: ".$u."<br>";
      echo "Pindala: ".$p."<br>";
    ?>
    <h2>Millimeetrid</h2>
    <h3>Sisesta arv</h3>
    <form action="#" method="post">
            a <input type="number" name="millimeetrid" required><br>
            <input type="submit" value="leia" class="btn btn-danger"><br>
    </form>
    <?php
        $mm = $_POST["millimeetrid"];
        $cm = $mm/10;
        $m = $mm/1000;
        echo $mm." mm on ".$cm." cm<br>";
        echo $mm." mm on ".$m." m<br>";
    ?>
    <h2>Täisnurkne kolmnurk</h2>
    <h3>Sisesta külg</h3>
    <form action="#" method="post">
            a <input type="number" name="taisnurk" required><br>
            <input type="submit" value="leia" class="btn btn-danger"><br>
    </form>
    <?php
        $klg = round($_POST["taisnurk"]);
        $pindala = ($klg * $klg)/2;
        $ym = $klg * 3;
        echo "Külg: ".$klg."<br>";
        echo "Pindala: ".$pindala."²"."<br>";
        echo "Ümbermõõt: ".$ym."<br>";
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>