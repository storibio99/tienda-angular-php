<?php

require "../conexion/conexion.php";

echo json_encode(R::getAll("select * from productos order by id desc"));