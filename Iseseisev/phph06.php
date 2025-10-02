<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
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