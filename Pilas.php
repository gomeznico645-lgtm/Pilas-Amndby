<?php
$pila = array();

array_push($pila,"elemento 1");
array_push($pila,"elemento 2");
array_push($pila,"elemento 3");
array_push($pila,"elemento 4");
array_push($pila,"elemento 5");
array_push($pila,"elemento 6");
array_push($pila,"elemento 7");
array_push($pila,"elemento 8");
array_push($pila,"elemento 9");
array_push($pila,"elemento 10");

$elementos = array_pop($pila);

echo "cual es el primer elemento en salir: ",$elementos;
?>