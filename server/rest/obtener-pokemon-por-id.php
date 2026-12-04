<?php

$id_producto = $_GET["id"];

require "../conexion/conexion.php";

echo json_encode(R::getRow("SELECT * FROM productos WHERE id = ?",[$id_producto]));