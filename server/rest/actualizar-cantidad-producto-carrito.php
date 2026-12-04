<?php

session_start();

$jsonInfo = json_decode(file_get_contents("php://input"));

$id = $jsonInfo->id;
$cantidad = $jsonInfo->cantidad;

// vamos a recorrer todos los productos que hay en el carrito que esta en sesion 
// y actualizamos la cantidad del producto indicado
for($i = 0; $i<count($_SESSION["carrito"]); $i++){
    if ($_SESSION["carrito"][$i][0] == $id){
        $_SESSION["carrito"][$i][1] = $cantidad;
    }
}

echo json_encode("ok producto actualizado");