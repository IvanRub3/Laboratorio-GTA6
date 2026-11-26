<?php
require_once 'includes/config.php';
include 'includes/datos.php';
include 'includes/funciones.php';
include 'includes/header.php';

// Recoger datos de la URL (GET)
$nombre       = $_GET['nombre'] ?? 'Agente anónimo';
$dificultad   = $_GET['dificultad'] ?? 'Fácil';
$protagonista = $_GET['protagonista'] ?? '';
$comentario   = $_GET['comentario'] ?? '';

// Filtrar misiones según la dificultad seleccionada
$misionesFiltradas = filtrarPorDificultad($misiones, $dificultad);

// Mejora 5: Ordenar las misiones por recompensa de mayor a menor usando usort()
usort($misionesFiltradas, function (array $a, array $b): int {
    return $b['recompensa'] <=> $a['recompensa'];
});

// Calcular recompensa total
$totalRecompensa = calcularRecompensaTotal($misionesFiltradas);

// Mejora 3: Obtener la misión con mayor recompensa
$misionMasCara = obtenerMisionMasCara($misionesFiltradas);
?>

<h2>📋 Resultados de la operación</h2>
<p><?php echo saludarAgente($nombre); ?></p>
<p><strong>Dificultad seleccionada:</strong> <?php echo htmlspecialchars($dificultad, ENT_QUOTES, 'UTF-8'); ?></p>
<p><strong>Protagonista asignado:</strong> <?php echo htmlspecialchars($personajes[$protagonista] ?? $protagonista, ENT_QUOTES, 'UTF-8'); ?></p>
<!-- Mejora 4: Mostrar el comentario escapado -->
<p><strong>Comentario:</strong> <?php echo htmlspecialchars($comentario, ENT_QUOTES, 'UTF-8'); ?></p>

<hr>

<h3>🎯 Misiones asignadas (<?php echo count($misionesFiltradas); ?>)</h3>

<?php if (count($misionesFiltradas) > 0): ?>
    <?php foreach ($misionesFiltradas as $mision): ?>
        <div class="card">
            <h4><?php echo htmlspecialchars($mision['nombre'], ENT_QUOTES, 'UTF-8'); ?></h4>
            <p><?php echo htmlspecialchars($mision['descripcion'], ENT_QUOTES, 'UTF-8'); ?></p>
            <!-- Mejora 1: Estrellas generadas con la función generarEstrellas() -->
            <p>Dificultad: <?php echo generarEstrellas($mision['dificultad']); ?></p>
            <p>
                <span class="badge"><?php echo htmlspecialchars($mision['dificultad'], ENT_QUOTES, 'UTF-8'); ?></span>
                <strong>Recompensa:</strong> <?php echo MONEDA . ' ' . number_format($mision['recompensa'], 0, ',', '.'); ?>
            </p>
            <p><strong>Protagonista original:</strong> <?php echo htmlspecialchars($mision['protagonista'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="card">
        <p>No hay misiones disponibles con esa dificultad. ¡Prueba con otra!</p>
    </div>
<?php endif; ?>

<hr>

<h3>💰 Resumen económico</h3>
<div class="card">
    <p><strong>Recompensa total:</strong> <?php echo MONEDA . ' ' . number_format($totalRecompensa, 0, ',', '.'); ?></p>
    <p><strong>Número de misiones:</strong> <?php echo count($misionesFiltradas); ?></p>
    <!-- Mejora 3: Mostrar la misión con mayor recompensa -->
    <?php if ($misionMasCara !== null): ?>
        <p>
            <strong>Misión con mayor recompensa:</strong>
            <?php echo htmlspecialchars($misionMasCara['nombre'], ENT_QUOTES, 'UTF-8'); ?>
            (<?php echo MONEDA . ' ' . number_format($misionMasCara['recompensa'], 0, ',', '.'); ?>)
        </p>
    <?php endif; ?>
</div>

<p><a href="index.php">← Volver a asignar otra misión</a></p>

<?php include 'includes/footer.php'; ?>