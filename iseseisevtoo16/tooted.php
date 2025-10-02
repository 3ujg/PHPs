<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iseseisevtöö</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
  <body>
    <div class="container">
    <nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Something</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="index.php">Avaleht</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="Tooted.php">Tooted</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="Kontakt.php">Kontaktid</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="Kalkulaator.php">Kalkulaator</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="Ostukorv.php">Ostukorv</a>
            </li>
        </div>
      </div>
    </nav>

    <?php
    echo '<div class="row">';
    
    $file = fopen("crafts.csv", "r");
    $first_line = true;
    $loend = 0;
    
    while (($rida = fgetcsv($file)) !== FALSE && $loend < 12) {
        if ($first_line) {
            $first_line = false;
            continue;
        }
        
        $name = htmlspecialchars($rida[0]);
        $price = number_format($rida[1], 2);
        $desc = htmlspecialchars($rida[2]);


        echo '<div class="card" style="width: 18rem;">';
        echo '  <img src="..." class="card-img-top" alt="...">';
        echo '  <div class="card-body">';
        echo '    <h5 class="card-title">' . $name . '</h5>';
        echo '    <p class="card-text">' . $desc . '</p>';
        echo '    <p class="card-text">' . $price . ' €</p>';

        echo '<form method="post" action="">';
        echo '<input type="hidden" name="product_name" value="' . $name . '">';
        echo '<input type="hidden" name="product_price" value="' . $rida[1] . '">';
        echo '<input type="hidden" name="product_desc" value="' . $desc . '">';
        echo '<button type="submit" name="add_to_cart" class="btn btn-primary">Lisa ostukorvi</button>';
        echo '</form>';

        echo '  </div>';
        echo '</div>';


        if (isset($_POST['add_to_cart'])) {
            $product_name = $_POST['product_name'];
            $product_price = $_POST['product_price'];
            $product_desc = $_POST['product_desc'];
            
            // Initialize cart if not already done
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            
            // Add product to cart
            $_SESSION['cart'][] = [
                'name' => $product_name,
                'price' => $product_price,
                'desc' => $product_desc
            ];
            
            echo '<div class="alert alert-success mt-2" role="alert">
                    Toode "' . htmlspecialchars($product_name) . '" lisatud ostukorvi!
                  </div>';
        }
        if (isset($_POST['add_to_cart'])) {
        $order_data = array(
                date('Y-m-d H:i:s'),
                $_POST['product_name'],
                $_POST['product_price'],
                $_POST['product_desc'],
                1 // quantity
            );
    
    $file = fopen('orders.csv', 'a');
    fputcsv($file, $order_data);
    fclose($file);
    
    echo '<div class="alert alert-success">Tellimus salvestatud!</div>';
}

        $loend++;
    }
    
    fclose($file);
    echo '</div>';
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>