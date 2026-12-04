<?php
require_once "../conexion/conexion.php";

$pedidos = R::getAll(" SELECT p.*, pp.cantidad, pr.nombre, pr.numero_pokedex, pr.tipo_principal, pr.tipo_secundario, pr.precio, pr.stock, pr.nivel, pr.es_shiny, pr.descripcion, pr.fecha_registro from pedidos p join productopedido pp on pp.id_pedido = p.id join productos pr on pr.id = pp.id_producto; ");

require "gestionar_pedidos_html.php";