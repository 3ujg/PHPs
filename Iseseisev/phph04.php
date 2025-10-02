<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
        <h1>Harjutus 04</h1>
    
    
    <h2>4.2 jagamine</h2>
    <form action="#" method="post">
              number a <input type="number" name="esn"><br>
              number b <input type="number" name="tein"><br>
    <input type="submit" value="Küllik">
    </form>
    <?php
        if(isset($_POST["esn"]) && isset($_POST["tein"])) {
          $a = $_POST["esn"];
          $b = $_POST["tein"];
          if($b == 0) {
              echo "nulliga ei saa jagada";
          } else {
              echo $a / $b;
          }
        }
    ?>
    <h2>4.3 vanus</h2>
    <form action="#" method="post">
        sisesta oma vanus <input type="number" name="kasutaja_vanus" required>
        <input type="submit" value="Saada">
    </form>
    <?php
        $minu_vanus = 17; 
        $kasutaja_vanus = $_POST["kasutaja_vanus"];
        if(isset($_POST["kasutaja_vanus"])) {
          if($kasutaja_vanus < $minu_vanus) {
              echo 'Sa oled noorem kui mina';
          } elseif($kasutaja_vanus > $minu_vanus) {
              echo 'Sa oled vanem kui mina';
          } else {
              echo 'Me oleme sama vanad';
          }
        }
    ?>
    <h2>4.4 + 4.5 Küllik</h2>
      <form action="#" method="get">
              Külg a <input type="number" name="a"><br>
              Külg b <input type="number" name="b"><br>
              <input type="submit" value="Küllik">
      </form>
      <?php
          if(isset($_GET["a"]) && isset($_get["b"])) {
            $a = $_GET["a"];
            $b = $_GET["b"];
            if($a==$b){
              echo "RUUUUUUUUUUT!";
            } else {
              echo "Ristküllik";
            }
          }
      ?>
    <h2>4.6 Juubel</h2>
      <form action="#" method="get">
          Sünniaasta <input type="number" name="synniaasta" required><br>
          <input type="submit" value="leia juubel">
      </form>
      <?php
          if(isset($_GET["synniaasta"])) {
            $sa = $_GET["synniaasta"];
            if($sa%5 == 0){
              echo "Juubel";
            } else {
                echo "ei ole juubel";
            }

          }
  
      ?>  
    




    <h2>4.7 Hinne</h2>
      <form action="#" method="get">
            KT punktid <input type="number" name="hinne" required value="5" min="0" max="10"><br>
            <input type="submit" value="leia hinne">
      </form>
      <?php
  	  	  if(isset($_GET["hinne"])) {
            $h = $_GET["hinne"];
            switch($h){
                case ($h>=10): echo '5';
                break;
                case ($h>=5) && ($h<=9): echo '3';
                break;
                default: echo 'MA';
            }
          }

      ?>






    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>