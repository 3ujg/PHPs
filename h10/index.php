<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
</head>
<body>
<div class="banner">
    </div>
    <div class="list">
        <hr>
        <a href="veebileht2.php?leht=portfoolio">veebileht2</a>
        <a href="veebileht3.php?leht=kaart">veebileht3</a>
        <a href="veebileht4.php?leht=kontakt">veebileht4</a>
        <hr>
    </div>
    <?php
    if(!empty($_GET['leht'])){
	$leht = htmlspecialchars($_GET['leht']);
	$lubatud = array('portfoolio','kaart','kontakt');
	$kontroll = in_array($leht, $lubatud);
	if($kontroll==true){
		include($leht.'.php');
	} else {
		echo 'Valitud lehte ei eksisteeri!';
	}
    } else {
        echo ' leht puudub';
    }
    ?>
<h1>Avaleht</h1>
<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Perferendis dolorem odio nesciunt. Similique expedita necessitatibus reiciendis minus officia voluptas corrupti nam laboriosam a, nihil voluptatum pariatur illum sit eum exercitationem?</p>
</div>
</body>
</html>