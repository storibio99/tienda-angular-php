<style>
    /* Título de la sección */
    .subtitulo {
        text-align: center;
        color: #2a75bb;
        font-size: 1.6em;
        margin-bottom: 25px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Cuadrícula automática para las tarjetas */
    .grid-pokemons {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 20px;
    }

    /* Estilo de carta Pokémon */
    .tarjeta {
        background-color: white;
        border: 3px solid #2a75bb;
        border-radius: 15px;
        padding: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        transition: transform 0.2s;
    }

    .tarjeta:hover {
        transform: translateY(-5px);
        border-color: #ef5350;
        /* Borde rojo al pasar el ratón */
    }

    /* Cabecera de la tarjeta (Nº Pokédex y Shiny) */
    .tarjeta-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .pokedex {
        font-weight: bold;
        color: #777;
        font-size: 0.9em;
    }

    .shiny {
        background-color: #ffcb05;
        color: #222;
        font-size: 0.75em;
        font-weight: bold;
        padding: 3px 8px;
        border-radius: 10px;
    }

    /* Nombre del Pokémon */
    .nombre {
        margin: 5px 0 10px 0;
        color: #222;
        font-size: 1.4em;
        text-transform: capitalize;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 5px;
    }

    /* Etiquetas de tipos */
    .tipos {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
    }

    .badge {
        background-color: #ef5350;
        color: white;
        font-size: 0.8em;
        font-weight: bold;
        padding: 4px 10px;
        border-radius: 12px;
        text-transform: uppercase;
    }

    /* Descripción */
    .descripcion {
        font-size: 0.9em;
        color: #555;
        margin: 0 0 15px 0;
        line-height: 1.4;
    }

    /* Caja con nivel, stock y fecha */
    .detalles {
        background-color: #f8f9fa;
        padding: 10px;
        border-radius: 8px;
        font-size: 0.85em;
        color: #444;
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin-top: auto;
        margin-bottom: 15px;
    }

    /* Destacado del precio abajo */
    .precio {
        background-color: #ffcb05;
        color: #2a75bb;
        font-weight: bold;
        font-size: 1.3em;
        text-align: center;
        padding: 8px;
        border-radius: 10px;
        border: 2px solid #2a75bb;
    }


    /* Contenedor de botones de administración */
    .acciones-tarjeta {
        display: flex;
        gap: 8px;
        margin-top: 10px;
    }

    .btn-accion {
        flex: 1;
        text-align: center;
        text-decoration: none;
        font-weight: bold;
        font-size: 0.85em;
        padding: 8px;
        border-radius: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: transform 0.15s, background-color 0.2s, color 0.2s;
    }

    .btn-accion:hover {
        transform: translateY(-2px);
    }

    .btn-editar {
        background-color: #2a75bb;
        color: white;
        border: 2px solid #2a75bb;
    }

    .btn-editar:hover {
        background-color: #1d568d;
    }

    .btn-borrar {
        background-color: white;
        color: #ef5350;
        border: 2px solid #ef5350;
    }

    .btn-borrar:hover {
        background-color: #ef5350;
        color: white;
    }
</style>





<div class="tarjeta">

    <div class="tarjeta-header">
        <span class="pokedex"><?= $poke["numero_pokedex"] ?></span>
        <?php if ($poke["es_shiny"] == 1): ?>
            <span class="shiny">✨ Shiny</span>
        <?php endif; ?>
    </div>

    <h3 class="nombre"><?= $poke["nombre"] ?></h3>

    <img
        src="../imagenes/<?= $poke["id"] ?>.jpg"
        style="height: 200px; object-fit: contain;"
        onerror="this.onerror=null; this.src='../imagenes/masterball.png';" />



    <div class="tipos">
        <span class="badge"><?= $poke["tipo_principal"] ?></span>
        <?php if (!empty($poke["tipo_secundario"])): ?>
            <span class="badge"><?= $poke["tipo_secundario"] ?></span>
        <?php endif; ?>
    </div>

    <p class="descripcion"><?= $poke["descripcion"] ?></p>

    <div class="detalles">
        <span><strong>Nivel:</strong> <?= $poke["nivel"] ?></span>
        <span><strong>Stock:</strong> <?= $poke["stock"] ?> uds.</span>
        <span><strong>Captura:</strong> <?= $poke["fecha_registro"] ?></span>
    </div>

    <div class="precio">
        <?= $poke["precio"] ?> €
    </div>

    <div class="acciones-tarjeta">
        <a href="editar_producto.php?idProducto=<?= $poke["id"] ?>" class="btn-accion btn-editar">EDITAR</a>
        <a onclick="return confirm('¿Estas seguro?')" href="?idBorrar=<?= $poke["id"] ?>" class="btn-accion btn-borrar">BORRAR</a>
    </div>




</div>