<?php require_once __DIR__ . '/../partials/header.php'; ?>

    <h2>Editar Autor: <?= htmlspecialchars($autor['nombre']) ?></h2>

    <?php if (isset($_GET['error'])): ?>
        <p class="error-message"><?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>

    <form action="index.php?route=autores/update" method="POST">
        <input type="hidden" name="id_autor" value="<?= htmlspecialchars($autor['id_autor']) ?>">
        
        <label for="nombre">Nombre Completo:</label>
        <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($autor['nombre']) ?>" required><br>

        <label for="nacionalidad">Nacionalidad:</label>
        <input type="text" id="nacionalidad" name="nacionalidad" value="<?= htmlspecialchars($autor['nacionalidad']) ?>"><br>

        <button type="submit" class="btn-primary">Actualizar Autor</button>
        <a href="index.php?route=autores" class="btn-secondary">Cancelar</a>
    </form>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
