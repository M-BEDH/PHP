<?php
session_start();

$name = filter_input(INPUT_POST, "nom", FILTER_SANITIZE_SPECIAL_CHARS);
$price= filter_input(INPUT_POST, "prix", FILTER_SANITIZE_NUMBER_FLOAT); 

    echo $name ." : " .$price ."<br>";

        if (!isset($_SESSION['cart'])) {

             $_SESSION['cart'] = [];   

             }

            $_SESSION['cart'] [$name] = $price;
