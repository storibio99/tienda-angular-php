<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos</title>

    <style>
      .subtitulo {
        text-align: center;
        color: #2a75bb;
        font-size: 1.6em;
        font-weight: bold;
        margin: 25px 0;
        text-transform: uppercase;
        letter-spacing: 1px;
      }

      /* Cuadrícula automática para las tarjetas */
      .grid-pokemons {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 20px;
        max-width: 1200px;
        margin: 0 auto 40px auto;
        padding: 0 20px;
      }
    </style>

</head>
<body>

    <?php include ("menu.php") ?>

    <div class="subtitulo">
        Gestion de los productos de la tienda
    </div>

    <div class="grid-pokemons">
        <?php 
            foreach ($pokemons as $poke){
                require("gestionar_productos_elemento_html.php");
            }
        ?>
    </div>
    
</body>
</html>