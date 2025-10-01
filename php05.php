<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1>harjutus 13</h1>
    <?php
    if(!empty($_FILES['minu_fail']['name'])){
        $sinu_faili_nimi = $_FILES['minu_fail']['name'];
        $ajutine_fail= $_FILES['minu_fail']['tmp_name'];
        
        $faili_suurus = $_FILES['minu_fail']['size'];
        $max_suurus = 1048576;
        
        $faili_tyyp = $_FILES['minu_fail']['type'];
        
        if($faili_suurus <= $max_suurus && $faili_tyyp=='image/jpg'){
            $kataloog = 'pildid';
            if(move_uploaded_file($ajutine_fail, $kataloog.'/'.$sinu_faili_nimi)){
                echo 'Faili üleslaadimine oli edukas';	
            } else {
                echo 'Faili üleslaadimine ebaõnnestus';
            }
        } else {
            echo 'Faili ei letud üles!';	
        }
    }
    ?>
    <form action="" method="post" enctype="multipart/form-data">
    <input type="file" name="minu_fail"><br>
    <input type="submit" value="Lae üles!">
    </form>
    <?php
    $kataloog = 'pildid';
    $asukoht=opendir($kataloog);
    while($rida = readdir($asukoht)){
        if($rida!='.' && $rida!='..'){
            echo '<a href="' . $kataloog . '/' . $rida . '" target="_blank"><img src="' . $kataloog . '/' . $rida . '" width="100" height="100" style="margin:5px"></a>';
            echo '<a href="'.$kataloog.'/'.$rida.'">'.$rida.'</a><br>';
            
        }
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>