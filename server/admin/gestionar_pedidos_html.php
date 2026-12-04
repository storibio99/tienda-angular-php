<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Pedidos</title>
    <link rel="stylesheet" href="pedidos.css">

    <style>

/* Título de la sección */
.subtitulo {
  text-align: center;
  color: #2a75bb;
  font-size: 1.6em;
  margin: 25px 0;
  text-transform: uppercase;
  letter-spacing: 1px;
}

/* Contenedor de pedidos */
.lista-pedidos {
  max-width: 900px;
  margin: 0 auto 40px auto;
  padding: 0 15px;
  display: flex;
  flex-direction: column;
  gap: 25px;
}

/* Tarjeta principal del pedido */
.tarjeta-pedido {
  background-color: white;
  border: 3px solid #2a75bb;
  border-radius: 15px;
  padding: 20px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  transition: transform 0.2s, border-color 0.2s;
}

.tarjeta-pedido:hover {
  transform: translateY(-4px);
  border-color: #ef5350;
}

/* Cabecera del pedido */
.pedido-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 2px solid #f0f0f0;
  padding-bottom: 10px;
  margin-bottom: 15px;
}

.pedido-id {
  font-weight: bold;
  color: #2a75bb;
  font-size: 1.3em;
}

.badge-fragil {
  background-color: #f8f9fa;
  border: 2px solid #dce4ec;
  color: #444;
  font-size: 0.85em;
  font-weight: bold;
  padding: 4px 12px;
  border-radius: 12px;
}

.badge-fragil.es-fragil {
  background-color: #ffcb05;
  border-color: #2a75bb;
  color: #222;
}

/* Grid de Datos de Envío y Datos de Pago */
.pedido-info-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 15px;
  margin-bottom: 20px;
}

.bloque-datos {
  background-color: #f8f9fa;
  border: 1px solid #dce4ec;
  border-radius: 10px;
  padding: 12px 15px;
  font-size: 0.9em;
  color: #444;
}

.bloque-datos h4 {
  margin: 0 0 10px 0;
  color: #2a75bb;
  font-size: 1em;
  text-transform: uppercase;
  border-bottom: 2px solid #e6ecf2;
  padding-bottom: 5px;
}

.bloque-datos p {
  margin: 5px 0;
  line-height: 1.4;
}

.bloque-datos strong {
  color: #222;
}

/* Sección de Pokémon incluidos en el pedido */
.titulo-productos {
  margin: 0 0 12px 0;
  color: #2a75bb;
  font-size: 1.05em;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.pedido-productos {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

/* Sub-tarjeta de cada Pokémon dentro del pedido */
.item-pokemon {
  border: 2px solid #dce4ec;
  border-radius: 12px;
  padding: 14px;
  background-color: #ffffff;
  transition: border-color 0.2s;
}

.item-pokemon:hover {
  border-color: #2a75bb;
}

.item-pokemon-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 8px;
}

.item-titulo {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.pokedex {
  font-weight: bold;
  color: #777;
  font-size: 0.9em;
}

.item-nombre {
  color: #222;
  font-size: 1.2em;
  font-weight: bold;
  text-transform: capitalize;
}

.shiny {
  background-color: #ffcb05;
  color: #222;
  font-size: 0.75em;
  font-weight: bold;
  padding: 3px 8px;
  border-radius: 10px;
}

.no-shiny {
  background-color: #f0f0f0;
  color: #666;
  font-size: 0.75em;
  font-weight: bold;
  padding: 3px 8px;
  border-radius: 10px;
}

/* Cantidad y precio a la derecha */
.item-precio-cantidad {
  display: flex;
  align-items: center;
  gap: 8px;
}

.cantidad-badge {
  background-color: #2a75bb;
  color: white;
  font-weight: bold;
  font-size: 0.85em;
  padding: 5px 10px;
  border-radius: 8px;
}

.precio-mini {
  background-color: #ffcb05;
  color: #2a75bb;
  font-weight: bold;
  font-size: 1em;
  padding: 4px 12px;
  border-radius: 8px;
  border: 2px solid #2a75bb;
}

/* Tipos */
.tipos {
  display: flex;
  gap: 8px;
  margin-bottom: 10px;
}

.badge {
  background-color: #ef5350;
  color: white;
  font-size: 0.75em;
  font-weight: bold;
  padding: 4px 10px;
  border-radius: 12px;
  text-transform: uppercase;
}

.badge-secundario {
  background-color: #2a75bb;
}

/* Descripción */
.descripcion {
  font-size: 0.9em;
  color: #555;
  margin: 0 0 10px 0;
  line-height: 1.4;
}

/* Fila con nivel, stock y fecha */
.detalles.item-meta {
  background-color: #f8f9fa;
  padding: 8px 12px;
  border-radius: 8px;
  font-size: 0.85em;
  color: #444;
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
}

    </style>

</head>
<body>

    <?php include("menu.php"); ?>

    <h2 class="subtitulo">Pedidos realizados en la tienda</h2>

    <div class="lista-pedidos">
        <?php
        $idPedido = 0;
        $idPedidoAnterior = 0;
        
        foreach($pedidos as $pedido){
            $idPedido = $pedido["id"];
            require("gestionar_pedidos_elemento_html.php");
            $idPedidoAnterior = $idPedido;
        }

        if ($idPedidoAnterior != 0) {
            echo '</div></div>';
        }
        ?>
    </div>
    
</body>
</html>