<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokémon Registrado</title>
</head>

<style>
  .confirmacion-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
    font-family: inherit;
  }

  .tarjeta-exito {
    background-color: #ffffff;
    border: 3px solid #2a75bb;
    border-radius: 15px;
    padding: 35px 30px;
    max-width: 460px;
    width: 100%;
    text-align: center;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
    box-sizing: border-box;
    animation: aparecerCarta 0.35s ease-out;
  }

  .tarjeta-exito *,
  .tarjeta-exito *::before,
  .tarjeta-exito *::after {
    box-sizing: border-box;
  }

  @keyframes aparecerCarta {
    from {
      opacity: 0;
      transform: translateY(15px) scale(0.97);
    }
    to {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  /* Icono Pokéball CSS pura */
  .pokeball-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 18px auto;
    border-radius: 50%;
    border: 3px solid #222;
    background: linear-gradient(
      to bottom,
      #ef5350 0%,
      #ef5350 46%,
      #222 46%,
      #222 54%,
      #ffffff 54%,
      #ffffff 100%
    );
    position: relative;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
  }

  .pokeball-icon::after {
    content: "";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 18px;
    height: 18px;
    background-color: #ffffff;
    border: 3px solid #222;
    border-radius: 50%;
  }

  .badge-estado {
    display: inline-block;
    background-color: #ffcb05;
    color: #222;
    font-size: 0.78em;
    font-weight: bold;
    padding: 4px 12px;
    border-radius: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 12px;
  }

  .mensaje-titulo {
    color: #2a75bb;
    font-size: 1.5em;
    margin: 0 0 10px 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .mensaje-detalle {
    background-color: #f8f9fa;
    color: #555;
    font-size: 0.95em;
    padding: 12px 15px;
    border-radius: 8px;
    margin: 0 0 22px 0;
    line-height: 1.4;
  }

  .acciones-exito {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .btn-pokemon {
    display: block;
    width: 100%;
    padding: 11px 16px;
    border-radius: 10px;
    font-weight: bold;
    font-size: 0.95em;
    text-decoration: none;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: transform 0.15s, background-color 0.2s, color 0.2s, border-color 0.2s;
  }

  /* Botón principal (estilo precio amarillo/azul) */
  .btn-primario {
    background-color: #ffcb05;
    color: #2a75bb;
    border: 2px solid #2a75bb;
  }

  .btn-primario:hover {
    background-color: #ef5350;
    color: #ffffff;
    border-color: #ef5350;
    transform: translateY(-2px);
  }

  /* Botón secundario */
  .btn-secundario {
    background-color: #f8f9fa;
    color: #2a75bb;
    border: 2px solid #dce4ec;
  }

  .btn-secundario:hover {
    border-color: #2a75bb;
    background-color: #eef5fc;
  }
</style>

<body>

  <?php require "menu.php"; ?>

  <div class="confirmacion-wrapper">
    <div class="tarjeta-exito">
      
      <div class="pokeball-icon"></div>

      <span class="badge-estado">✨ Captura completada</span>

      <h2 class="mensaje-titulo">Producto registrado correctamente</h2>

      <p class="mensaje-detalle">
        El nuevo Pokémon ya forma parte del catálogo y está listo para mostrarse en el listado.
      </p>

      <div class="acciones-exito">
        <a href="nuevo_producto.php" class="btn-pokemon btn-primario">
          + Registrar otro Pokémon
        </a>
        <a href="index.php" class="btn-pokemon btn-secundario">
          Volver al listado
        </a>
      </div>

    </div>
  </div>

</body>
</html>