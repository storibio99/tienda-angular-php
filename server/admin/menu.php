<style>
  /* Reset básico para evitar márgenes raros del navegador */
  body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
  }

  /* Cabecera oscura estilo Ultra Ball / Admin */
  .titulo-admin {
    background-color: #222; /* Fondo oscuro de administración */
    color: #ffcb05; /* Amarillo Pikachu para resaltar */
    text-align: center;
    font-size: 1.5em;
    font-weight: bold;
    padding: 20px;
    border-bottom: 6px solid #ef5350; /* Línea roja estilo Pokéball */
    letter-spacing: 1px;
  }

  /* Barra de navegación */
  .menu-admin {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap; /* Por si la pantalla es pequeña */
    gap: 15px;
    padding: 15px;
    background-color: #ffffff;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  }

  /* Botones de gestión (mismo estilo que en Angular) */
  .boton {
    text-decoration: none;
    background-color: #ffcb05; /* Amarillo Pikachu */
    color: #2a75bb; /* Azul Pokémon */
    font-weight: bold;
    padding: 10px 20px;
    border-radius: 25px;
    border: 2px solid #2a75bb;
    transition: transform 0.2s, background-color 0.2s, color 0.2s;
  }

  .boton:hover {
    background-color: #2a75bb;
    color: #ffcb05;
    transform: translateY(-2px);
  }

  /* Botón distintivo para volver a la tienda pública */
  .boton-volver {
    background-color: #ef5350; /* Rojo Pokémon */
    color: white;
    border-color: #c62828;
  }

  .boton-volver:hover {
    background-color: #c62828;
    color: white;
  }
</style>

<div class="titulo-admin">
  PANEL DE CONTROL DE LA TIENDA DE POKEMONS
</div>

<nav class="menu-admin">
  <a href="nuevo_producto.php" class="boton">Nuevo Pokemon</a>
  <a href="gestionar_productos.php" class="boton">Gestionar Pokemon</a>
  <a href="gestionar_pedidos.php" class="boton">Gestionar Pedidos</a>
  <!-- <a href="http://localhost:4200/" class="boton boton-volver">← Volver a la parte pública</a> -->
  <a href="../../index.html" class="boton boton-volver">← Volver a la parte pública</a>
</nav>