<?php

//usar redbean para pedir los productos que hay

require "../conexion/conexion.php";


//si he recibido como parametro in id_borrar antes de nada, borro dicho registro
if (isset($_GET["idBorrar"])) {

    //por seguridad voy a comprobar que la id sea un numero
    $idBorrar = filter_var($_GET["idBorrar"], FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1]
    ]);

    if ($idBorrar !== false) {
        R::exec(
            "delete from productos where id = ? ",
            [$idBorrar]
        );

        //hay que borrar la imagen del producto tambien
        // Ruta de la imagen
        $rutaImagen = "../server/imagenes/$idBorrar.jpg";

        // Comprobar si existe antes de borrar
        if (is_file($rutaImagen)) {
            unlink($rutaImagen);
        }
    }
}


$pokemons = R::getAll("select * from productos order by id desc");

//listarlos en gestionar_productos_html.php
// este ultimo php usara gestionar_productos_elemento_html.php por cada producto

require "gestionar_productos_html.php";
