<?php if ($idPedido != $idPedidoAnterior): ?>

    <?php if ($idPedidoAnterior != 0): ?>
            </div> <!-- Cierre .pedido-productos del pedido anterior -->
        </div> <!-- Cierre .tarjeta-pedido anterior -->
    <?php endif; ?>

    <div class="tarjeta-pedido">
        <div class="pedido-header">
            <span class="pedido-id">Pedido #<?= $pedido["id"] ?></span>
            <span class="badge-fragil <?= $pedido["fragil"] ? 'es-fragil' : '' ?>">
                ¿Es frágil?: <?= $pedido["fragil"] ? '✅' : '❌' ?>
            </span>
        </div>

        <div class="pedido-info-grid">
            <div class="bloque-datos">
                <h4>Datos de Envío</h4>
                <p><strong>Nombre Completo:</strong> <?= $pedido["nombre_completo"] ?></p>
                <p><strong>Dirección:</strong> <?= $pedido["direccion"] ?></p>
                <p><strong>Teléfono:</strong> <?= $pedido["telefono"] ?></p>
                <p><strong>¿Es frágil?:</strong> <?= $pedido["fragil"] ? '✅' : '❌' ?></p>
            </div>

            <div class="bloque-datos">
                <h4>Datos de Pago</h4>
                <p><strong>Tipo de Tarjeta:</strong> <?= $pedido["tipo_tarjeta"] ?></p>
                <p><strong>Número de Tarjeta:</strong> <?= $pedido["numero_tarjeta"] ?></p>
                <p><strong>Titular de la Tarjeta:</strong> <?= $pedido["titular_tarjeta"] ?></p>
                <p><strong>Contraseña:</strong> <?= $pedido["pass"] ?></p>
            </div>
        </div>

        <h4 class="titulo-productos">Pokémons del pedido</h4>
        <div class="pedido-productos">

<?php endif; ?>

            <div class="item-pokemon">
                <div class="item-pokemon-header">
                    <div class="item-titulo">
                        <span class="pokedex">Nº <?= $pedido["numero_pokedex"] ?></span>
                        <span class="item-nombre"><?= $pedido["nombre"] ?></span>
                        <span class="<?= $pedido["es_shiny"] ? 'shiny' : 'no-shiny' ?>">
                            Shiny: <?= $pedido["es_shiny"] ? '✅' : '❌' ?>
                        </span>
                    </div>

                    <div class="item-precio-cantidad">
                        <span class="cantidad-badge">Cant: <?= $pedido["cantidad"] ?></span>
                        <span class="precio-mini"><?= $pedido["precio"] ?> €</span>
                    </div>
                </div>

                <div class="tipos">
                    <span class="badge"><?= $pedido["tipo_principal"] ?></span>
                    <?php if (!empty($pedido["tipo_secundario"])): ?>
                        <span class="badge badge-secundario"><?= $pedido["tipo_secundario"] ?></span>
                    <?php endif; ?>
                </div>

                <p class="descripcion"><?= $pedido["descripcion"] ?></p>

                <div class="detalles item-meta">
                    <span><strong>Nivel:</strong> <?= $pedido["nivel"] ?></span>
                    <span><strong>Stock:</strong> <?= $pedido["stock"] ?></span>
                    <span><strong>Fecha de registro:</strong> <?= $pedido["fecha_registro"] ?></span>
                </div>
            </div>