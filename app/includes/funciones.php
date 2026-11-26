<?php
/**
 * Calcula la recompensa total de un array de misiones.
 *
 * @param array $listaMisiones Array de misiones (cada una con clave 'recompensa').
 * @return int Suma total de recompensas.
 */
function calcularRecompensaTotal(array $listaMisiones): int {
    $total = 0;
    foreach ($listaMisiones as $mision) {
        $total += $mision['recompensa'];
    }
    return $total;
}

/**
 * Filtra misiones por dificultad.
 *
 * @param array $listaMisiones Array completo de misiones.
 * @param string $dificultad Dificultad a filtrar ('Fácil', 'Media', 'Difícil').
 * @return array Subarray con las misiones que coinciden.
 */
function filtrarPorDificultad(array $listaMisiones, string $dificultad): array {
    $resultado = [];
    foreach ($listaMisiones as $mision) {
        if ($mision['dificultad'] === $dificultad) {
            $resultado[] = $mision;
        }
    }
    return $resultado;
}

/**
 * Genera un saludo personalizado para el agente.
 *
 * @param string $nombre Nombre del personaje.
 * @return string Mensaje de bienvenida.
 */
function saludarAgente(string $nombre): string {
    return "Agente <strong>" . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') . "</strong>, bienvenido a " . CIUDAD . ".";
}

/**
 * Mejora 1: Genera una cadena con emojis de estrellas según la dificultad.
 *
 * @param string $dificultad Nivel de dificultad ('Fácil', 'Media', 'Difícil').
 * @return string Cadena con emojis de estrellas.
 */
function generarEstrellas(string $dificultad): string {
    $estrellas = 1;
    if ($dificultad === 'Media') {
        $estrellas = 2;
    } elseif ($dificultad === 'Difícil') {
        $estrellas = 3;
    }

    $resultado = '';
    for ($i = 0; $i < $estrellas; $i++) {
        $resultado .= '⭐';
    }
    return $resultado;
}

/**
 * Mejora 3: Devuelve la misión con mayor recompensa de un array de misiones.
 *
 * @param array $misiones Array de misiones.
 * @return array|null La misión más cara o null si el array está vacío.
 */
function obtenerMisionMasCara(array $misiones): ?array {
    if (empty($misiones)) {
        return null;
    }

    $misionMasCara = $misiones[0];
    foreach ($misiones as $mision) {
        if ($mision['recompensa'] > $misionMasCara['recompensa']) {
            $misionMasCara = $mision;
        }
    }
    return $misionMasCara;
}