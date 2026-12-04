<?php
require "../conexion/conexion.php"; // Asegúrate de que el nombre de tu archivo de conexión coincida

// 1. Recoger el parámetro 'idProducto' de la URL
if (!isset($_GET['idProducto']) || !is_numeric($_GET['idProducto'])) {
    header("Location: index.php"); // Cambia esto por la página de tu listado si tiene otro nombre
    exit;
}

$idProducto = (int) $_GET['idProducto'];

// 2. Consultar los datos actuales del Pokémon en la BD
// (Si usas mysqli en vez de PDO, dime y te lo adapto en un segundo)
$pokemon = R::findOne('productos', 'id = ?', [$idProducto]);

if (!$pokemon) {
    die("Error: No se encontró ningún Pokémon con ese ID.");
}

// 3. Lista de tipos disponibles para los desplegables
$tipos = [
    'Normal', 'Fuego', 'Agua', 'Planta', 'Eléctrico', 'Hielo',
    'Lucha', 'Veneno', 'Tierra', 'Volador', 'Psíquico', 'Bicho',
    'Roca', 'Fantasma', 'Dragón', 'Siniestro', 'Acero', 'Hada'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pokémon - <?= htmlspecialchars($pokemon['nombre'] ?? '') ?></title>
    <style>
      .form-productos {
        font-family: inherit;
        background-color: #ffffff;
        border: 3px solid #2a75bb;
        border-radius: 15px;
        padding: 25px;
        max-width: 520px;
        margin: 25px auto;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        box-sizing: border-box;
        transition: border-color 0.2s;
      }

      .form-productos *,
      .form-productos *::before,
      .form-productos *::after {
        box-sizing: border-box;
      }

      .form-productos .form-title {
        margin: 0 0 20px 0;
        text-align: center;
        color: #2a75bb;
        font-size: 1.5em;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 12px;
      }

      .form-productos .form-group {
        margin-bottom: 15px;
      }

      .form-productos .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
      }

      .form-productos .detalles-box {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 15px;
        border: 1px solid #eceff1;
      }

      .form-productos label {
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
        font-size: 0.9em;
        color: #444;
      }

      .form-productos input[type="text"],
      .form-productos input[type="number"],
      .form-productos select,
      .form-productos textarea {
        width: 100%;
        padding: 10px 12px;
        border: 2px solid #dce4ec;
        border-radius: 8px;
        font-size: 0.95em;
        font-family: inherit;
        color: #222;
        background-color: #ffffff;
        transition: border-color 0.2s, box-shadow 0.2s;
      }

      .form-productos input[type="text"]:focus,
      .form-productos input[type="number"]:focus,
      .form-productos select:focus,
      .form-productos textarea:focus {
        outline: none;
        border-color: #ef5350;
        box-shadow: 0 0 0 3px rgba(239, 83, 80, 0.15);
      }

      /* Vista previa de imagen actual */
      .form-productos .imagen-actual {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f8f9fa;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 8px;
        border: 1px solid #eceff1;
      }

      .form-productos .imagen-actual img {
        width: 155px;
        height: 155px;
        object-fit: contain;
        background: #fff;
        border-radius: 6px;
        border: 1px solid #dce4ec;
        padding: 3px;
      }

      .form-productos .imagen-actual span {
        font-size: 0.85em;
        color: #666;
      }

      .form-productos input[type="file"] {
        width: 100%;
        padding: 8px;
        background-color: #f8f9fa;
        border: 2px dashed #2a75bb;
        border-radius: 8px;
        font-size: 0.9em;
        color: #555;
        cursor: pointer;
      }

      .form-productos input[type="file"]::file-selector-button {
        background-color: #2a75bb;
        color: #ffffff;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: bold;
        margin-right: 10px;
        cursor: pointer;
        transition: background-color 0.2s;
      }

      .form-productos input[type="file"]::file-selector-button:hover {
        background-color: #ef5350;
      }

      .form-productos .checkbox-group {
        display: flex;
        align-items: center;
        gap: 10px;
        background-color: #fff9db;
        border: 2px solid #ffcb05;
        padding: 10px 14px;
        border-radius: 10px;
        cursor: pointer;
      }

      .form-productos .checkbox-group input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #2a75bb;
        margin: 0;
        cursor: pointer;
      }

      .form-productos .checkbox-group label {
        margin-bottom: 0;
        font-weight: bold;
        color: #222;
        cursor: pointer;
      }

      .form-productos button[type="submit"] {
        width: 100%;
        padding: 12px;
        background-color: #ffcb05;
        color: #2a75bb;
        border: 2px solid #2a75bb;
        border-radius: 10px;
        font-size: 1.1em;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: transform 0.15s, background-color 0.2s, color 0.2s, border-color 0.2s;
      }

      .form-productos button[type="submit"]:hover {
        background-color: #ef5350;
        color: #ffffff;
        border-color: #ef5350;
        transform: translateY(-2px);
      }

      @media (max-width: 480px) {
        .form-productos .form-row {
          grid-template-columns: 1fr;
          gap: 0;
        }
      }
    </style>
</head>
<body>

<?php require "menu.php"; ?>

<!-- FORMULARIO DE EDICIÓN -->
<form class="form-productos" action="actualizar_producto.php" method="POST" enctype="multipart/form-data">
  <h3 class="form-title">Editar Pokémon</h3>

  <!-- Campo oculto con el ID del producto -->
  <input type="hidden" name="id" value="<?= (int) $pokemon['id'] ?>">

  <!-- nombre y numero_pokedex -->
  <div class="form-row">
    <div class="form-group">
      <label for="nombre">Nombre del Pokémon</label>
      <input type="text" id="nombre" name="nombre" maxlength="100" value="<?= htmlspecialchars($pokemon['nombre'] ?? '') ?>" required>
    </div>

    <div class="form-group">
      <label for="numero_pokedex">Nº Pokédex</label>
      <input type="number" id="numero_pokedex" name="numero_pokedex" min="1" max="65535" value="<?= htmlspecialchars($pokemon['numero_pokedex'] ?? '') ?>" required>
    </div>
  </div>

  <!-- IMAGEN -->
  <div class="form-group">
    <label for="imagen">Imagen del Pokémon (dejar vacío para mantener la actual)</label>
    
    <?php 
    $rutaImagen = "../imagenes/" . (int)$pokemon['id'] . ".jpg";
    
    if (!empty($rutaImagen)): ?>
      <div class="imagen-actual">
        <img src="<?= $rutaImagen ?>" alt="Imagen actual"
        onerror="this.onerror=null; this.src='../imagenes/masterball.png';" />
        <span>Imagen actual guardada.<br>Sube una nueva solo si quieres cambiarla.</span>
      </div>
    <?php endif; ?>

    <input type="file" id="imagen" name="imagen" accept="image/jpeg, image/png, image/webp, image/gif">
  </div>

  <!-- tipos -->
  <div class="form-row">
    <div class="form-group">
      <label for="tipo_principal">Tipo Principal</label>
      <select id="tipo_principal" name="tipo_principal" required>
        <option value="">Selecciona un tipo</option>
        <?php foreach ($tipos as $tipo): ?>
          <option value="<?= htmlspecialchars($tipo) ?>" <?= (strcasecmp(trim($pokemon['tipo_principal'] ?? ''), $tipo) === 0) ? 'selected' : '' ?>>
            <?= htmlspecialchars($tipo) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group">
      <label for="tipo_secundario">Tipo Secundario</label>
      <select id="tipo_secundario" name="tipo_secundario">
        <option value="">Ninguno</option>
        <?php foreach ($tipos as $tipo): ?>
          <option value="<?= htmlspecialchars($tipo) ?>" <?= (strcasecmp(trim($pokemon['tipo_secundario'] ?? ''), $tipo) === 0) ? 'selected' : '' ?>>
            <?= htmlspecialchars($tipo) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <!-- Bloque estilo .detalles para nivel, stock y precio -->
  <div class="detalles-box">
    <div class="form-row">
      <div class="form-group">
        <label for="nivel">Nivel</label>
        <input type="number" id="nivel" name="nivel" min="1" max="100" value="<?= htmlspecialchars($pokemon['nivel'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label for="stock">Stock disponible</label>
        <input type="number" id="stock" name="stock" min="0" value="<?= htmlspecialchars($pokemon['stock'] ?? '') ?>">
      </div>
    </div>

    <div class="form-group" style="margin-bottom: 0;">
      <label for="precio">Precio (€)</label>
      <input type="number" id="precio" name="precio" step="0.01" min="0" max="99999999.99" value="<?= htmlspecialchars($pokemon['precio'] ?? '') ?>">
    </div>
  </div>

  <!-- es_shiny -->
  <div class="form-group checkbox-group">
    <input type="checkbox" id="es_shiny" name="es_shiny" value="1" <?= !empty($pokemon['es_shiny']) ? 'checked' : '' ?>>
    <label for="es_shiny">✨ ¿Es Shiny? (Variocolor)</label>
  </div>

  <!-- descripcion -->
  <div class="form-group">
    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="4"><?= htmlspecialchars($pokemon['descripcion'] ?? '') ?></textarea>
  </div>

  <button type="submit">Actualizar Pokémon</button>
</form>

</body>
</html>