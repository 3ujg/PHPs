<!doctype html>
<html lang="et">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

    <h1>Harjutus 09</h1>
    <div class="row">
      <div class="col-sm-2">
        <form action="">
          Sisesta nimi: <input type="text" name="Nimi"><br>
          Sistesta text: <input type="text" name="Punktid"><br>
          Sisesta sõnum: <input type="text" name="sonum"><br>
          <input type="submit" value="Liitu">
        </form>
      </div> 
    </div>
    <?php
        $Nimi = $_GET["Nimi"];
        $n = "STALKER";
        function punktid($sisend) {
            $sisend = strtoupper($sisend);
            $valjund = '';
            for ($i = 0; $i < strlen($sisend); $i++) {
                $valjund .= $sisend[$i] . '.';
            }
            return rtrim($valjund, '.');
        }
        $sisendtekst = $_GET["Punktid"];
        $vastus = punktid($sisendtekst);
        echo $vastus."<br>";
        echo "Tere, ".ucfirst(strtolower($Nimi))."<br>";
    ?>
    <?php
    $roppused = ['noob', 'pede', 'homo', 'putsi'];
    function asendaRoppused($sisends, $roppused) {
        foreach ($roppused as $roppus) {
            $sisends = str_ireplace($roppus, str_repeat('*', strlen($roppus)), $sisends);
        }
        return $sisends;
    }
    if (isset($_GET["sonum"])) {
    $sisendtekst = $_GET["sonum"];
    $vastus = asendaRoppused($sisendtekst, $roppused);
    echo $vastus;
    }
    ?>
    <div class="row">
      <div class="col-sm-2">
        <form action="">
          Eesnimi: <input type="text" name="En"><br>
          Perenimi: <input type="text" name="Pn"><br>
          <input type="submit" value="Liitu">
        </form>
      </div> 
    </div>
    <?php
        $En = $_GET["En"];
        $Pn = $_GET["Pn"];
        function Email($eesnimi, $perenimi) {
            $eesnimi = str_replace(['ä', 'ö', 'ü', 'õ'], ['a', 'o', 'y', 'o'], $eesnimi);
            $perenimi = str_replace(['ä', 'ö', 'ü', 'õ'], ['a', 'o', 'y', 'o'], $perenimi);
            $email = strtolower($eesnimi.".".$perenimi.'@hkhk.edu.ee');
            if (empty($perenimi)) {
                $email = strtolower($eesnimi.'@hkhk.edu.ee');
            } elseif (empty($eesnimi)) {
                $email = strtolower($perenimi.'@hkhk.edu.ee');
            } else {
                echo "Midagi läks valesti xoxo";
            }
            return $email;
        }
        echo Email($En, $Pn);
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>