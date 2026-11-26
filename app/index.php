<?php
require_once 'includes/config.php';
include 'includes/datos.php';
include 'includes/header.php';
?>

<h2>Registro de personaje</h2>

<?php if (isset($_GET['error'])): ?>
    <div class="card" style="border-left-color: #e74c3c;">
        <strong>Error:</strong> <?php echo htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php endif; ?>

<form action="procesar.php" method="POST">
    <label for="nombre">Nombre del personaje:</label>
    <input type="text" id="nombre" name="nombre" placeholder="Ej: Michael" required>

    <label for="dificultad">Dificultad de la misión:</label>
    <select id="dificultad" name="dificultad" required>
        <option value="">-- Selecciona --</option>
        <?php foreach ($dificultades as $d): ?>
            <option value="<?php echo htmlspecialchars($d, ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars($d, ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="protagonista">Protagonista:</label>
    <select id="protagonista" name="protagonista" required>
        <option value="">-- Selecciona --</option>
        <?php foreach ($personajes as $clave => $nombreCompleto): ?>
            <option value="<?php echo htmlspecialchars($clave, ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo htmlspecialchars($nombreCompleto, ENT_QUOTES, 'UTF-8'); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <!-- Mejora 4: Campo de texto comentario -->
    <label for="comentario">Comentario:</label>
    <input type="text" id="comentario" name="comentario" placeholder="Ej: Operación nocturna sin bajas" required>

    <button type="submit">Asignar misión</button>
</form>

<?php include 'includes/footer.php'; ?>