<?php


$name = filter_input(INPUT_POST, "nom", FILTER_SANITIZE_SPECIAL_CHARS);
$value= filter_input(INPUT_POST, "prix", FILTER_SANITIZE_NUMBER_FLOAT); 

    echo $name ." : " .$value ."<br>";

?>