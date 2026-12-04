<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
</head>

<style>
  .admin-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 50px 20px;
    font-family: inherit;
  }

  .tarjeta-admin {
    background-color: #ffffff;
    border: 3px solid #2a75bb;
    border-radius: 15px;
    padding: 40px 35px;
    max-width: 540px;
    width: 100%;
    text-align: center;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
    box-sizing: border-box;
    transition: transform 0.2s, border-color 0.2s;
  }

  .tarjeta-admin:hover {
    transform: translateY(-4px);
    border-color: #ef5350;
  }

  .tarjeta-admin *,
  .tarjeta-admin *::before,
  .tarjeta-admin *::after {
    box-sizing: border-box;
  }

  /* Icono Pokéball decorativo */
  .admin-pokeball {
    width: 58px;
    height: 58px;
    margin: 0 auto 16px auto;
    border-radius: 50%;
    border: 3px solid #222;
    background: linear-gradient(
      to bottom,
      #2a75bb 0%,
      #2a75bb 46%,
      #222 46%,
      #222 54%,
      #ffffff 54%,
      #ffffff 100%
    );
    position: relative;
  }

  .admin-pokeball::after {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 16px;
    height: 16px;
    background-color: #ffcb05;
    border: 3px solid #222;
    border-radius: 50%;
  }

  .admin-badge {
    display: inline-block;
    background-color: #ffcb05;
    color: #222;
    font-size: 0.78em;
    font-weight: bold;
    padding: 4px 12px;
    border-radius: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 14px;
  }

  .admin-titulo {
    color: #2a75bb;
    font-size: 1.6em;
    margin: 0 0 14px 0;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 12px;
  }

  .admin-subtexto {
    background-color: #f8f9fa;
    color: #555;
    font-size: 0.95em;
    padding: 14px 18px;
    border-radius: 10px;
    margin: 0;
    line-height: 1.5;
  }
</style>

<body>
    
    <?php require "menu.php" ?>

    <div class="admin-wrapper">
      <div class="tarjeta-admin">
        
        <div class="admin-pokeball"></div>

        <span class="admin-badge">Centro Pokémon • Admin</span>

        <h1 class="admin-titulo">Bienvenido a la parte de administración</h1>

        <p class="admin-subtexto">
          Utiliza las opciones del menú superior para gestionar el catálogo, registrar nuevas capturas o actualizar el inventario.
        </p>

      </div>
    </div>

</body>
</html>