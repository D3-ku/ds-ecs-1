<?php

$nombre = $_POST["nombre"];
$edad = $_POST["edad"];

if($edad < 18 ){
    echo  "hola " . $nombre . " tenes: " . $edad . ". Sos menor de edad";
}else{
    echo "hola " . $nombre . " tenes: " . $edad . ". Sos mayor de edad";
}