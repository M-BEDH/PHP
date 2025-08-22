<?php
session_start();
// session_destroy();  --> permet de destroy la session pour eviter les bugs et partir sur une nouvelle base. Penser à l'enlever car il le fera à chque fois sinon

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) < 1) {

    echo "Aucun produit dans le panier";
} 
else {
    foreach ($_SESSION['cart'] as $name => $price) 
    {
?>
        <p>Produit : <?= $name ?> </p>
        <p>Prix : <?= $price ?> </p>
        <br>
        
<?php
    }
}