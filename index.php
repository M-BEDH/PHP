<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>

    <!-- <?php
    $names = ["Full", "Metal", "Jacket"];
    foreach($names as $name) {
    ?> 
        <h1>Bonjour <?= $name ?> </h1>;
    <?php
        }
    ?> -->


    <form action="backend.php" method="POST">
        <label for="nom du produit">nom dun produit</label> 
        <input type="text" value="" name="nom" placeholder="nom du produit" required> <br>
        <label for="prix">Prix</label> 
        <input type="number" name="prix" value="20" min="0.01" step="0.01" required> <br>
        <button type="submit">Submit</button>
    </form>



    
</body>
</html>