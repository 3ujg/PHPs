<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>