<?php
session_start();
header('Content-Type: application/json');

$jsonInfo = json_decode(file_get_contents("php://input"));

if (isset($jsonInfo->id) && isset($_SESSION["carrito"])) {
    
    // Recorremos el carrito buscando la posición [0] (donde guardas el ID)
    for ($i = 0; $i < count($_SESSION["carrito"]); $i++) {
        
        if ($_SESSION["carrito"][$i][0] == $jsonInfo->id) {
            // Eliminamos ese elemento del array
            unset($_SESSION["carrito"][$i]);
            // Reindexamos el array para que no queden huecos en los índices (0, 1, 2...)
            //$_SESSION["carrito"] = array_values($_SESSION["carrito"]);
            break;
        }
    }

    echo json_encode("Producto eliminado: " . $jsonInfo->id);
} else {
    echo json_encode("Error: no se recibió ID o el carrito está vacío");
}
?>