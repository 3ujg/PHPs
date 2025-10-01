<!doctype html>
<html lang="et">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1>Harjutus 8</h1>
    <?php
      date_default_timezone_set('Europe/Tallinn');
      $sp = mktime(17,31,0,3,20,2023);
      echo "Kasutaja tehti: ".date('d.m.Y', $sp);
      echo "<br>";
      $synniaasta = new DateTime("20.03.2023 17:31");
      $Praegu = new DateTime();
      $vahe = $synniaasta->diff($Praegu);
      $aasta = $vahe->y;
      $kuu = $vahe->m;
      $paev = $vahe->d;
      echo "Kasutaja on $aasta aastat, $kuu kuud, ja $paev päeva vana";
      echo "<br>";
      function paevad($kaasta,$kkuu,$kpaev) {
        $kl = new DateTime("18.06.2026");
        $Praegu = new DateTime();
        $kvahe = $Praegu->diff($kl);
        return $kvahe->days;
      }
      $kaasta = 2026;
      $kkuu = 6;
      $kpaev = 18;
      $kp = paevad($kaasta, $kkuu, $kpaev);
      echo "Kooliaasta lõppeb $kp päeva pärast";
    ?>
    <h1>Harjutus 7</h1>
    <?php


      function tervita(){
        echo "Tere päikesekene";
      }

      function uudiskiri(){
        '<div class="row">
      <div class="col-sm-2">
        <form action="">
          <input type="text" placeholder="Liitu uudiskirjaga" name="Uudiskiri">
          <input type="submit" value="Liitu" class="btn btn-success">
        </form>
      </div>
    </div>';
      }
      function createUser($u){
        $lu = strtolower($u);
        echo $lu."@hkhk.edu.ee";
        $p = substr(password_hash($u, PASSWORD_BCRYPT),7,7);
        echo "<br>";
        echo $p;
      }
      function kylik(){
        $a = $_GET["a"];
        $b = $_GET["b"];
        $c = "";
        if ($a == $b){
          echo "Ei ole ristküllik";
        }else {  
          $c=$a*$b;
          echo "Riskülliku pindala on: ".$c;
        }
        
      }
      kylik();
      echo "<br>";
      tervita();
      echo "<br>";
      uudiskiri();
      echo "<br>";
      createUser("Alar");

    ?>
      <form action="#" method="get">
              a: <input type="text" name="a"><br>
              b: <input type="text" name="b"><br>
              <input type="submit" value="Leia pindala">
      </form>
      
    <div class="row">
      <div class="col-sm-2">
        <form action="">
          <input type="text" placeholder="Liitu uudiskirjaga" name="Uudiskiri">
          <input type="submit" value="Liitu" class="btn btn-success">
        </form>
      </div>
    </div>

    <h1>Harjutus 6</h1>
    <?php
      for ($i = 1; $i <= 10; $i++) {
        echo "*";
      }
      for ($i = 1; $i <= 10; $i++) {
        echo "*<br>";
      }
      for ($i = 1; $i <= 25; $i++) {
        echo "* ";
    
        if ($i % 5 == 0) {
            echo "<br>";
        }
      }
      for ($i = 1; $i <= 100; $i++) {
    
        if ($i % 3 == 0) {
            echo $i."<br>";
        }
    }
    $t = array("Alma", "Ketrin", "Ellu", "Maria", "Gerda");
    $p = array("Juku", "Marko", "Andu", "Riko", "Kaspar");
    for ($i = 0; $i < count($t); $i++) {
      echo $t[$i]." - ".$p[$i]."<br>";
    }
    ?>
     
    <br>
    <?php
	for ($i = 1; $i <= 100; $i++) {
        echo $i . ". ";
    
        if ($i % 10 == 0) {
            echo "<br>";
        }
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>