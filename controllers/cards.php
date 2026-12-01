<?php
function pintarcard($item) { ?>
    <div class="card">
        <img src="<?= $item['imagen'] ?>" alt="<?= $item['titulo'] ?>">
        <div class="card-contenido">
            <h3><?= $item['titulo'] ?></h3>
            <p class="universo <?= strtolower($item['universo']) ?>"><?= $item['universo'] ?></p>
            <p><strong>Año:</strong> <?= $item['anyo'] ?> | <strong>Duración:</strong> <?= $item['duracion'] ?> min</p>
            <p><strong>Puntuación:</strong> ⭐ <?= $item['puntuacion'] ?></p>
            <?php if ($item['disponible']): ?>
                <button class="boton-reproducir">▶ Ver Película</button>
            <?php else: ?>
                <span class="etiqueta-no-disponible">No disponible</span>
            <?php endif; ?>
        </div>
    </div>
<?php } ?>