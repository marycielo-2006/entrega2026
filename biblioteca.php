<?php
session_start();

/* Inicializar datos */
if (!isset($_SESSION['libros'])) {
    $_SESSION['libros'] = [
        "Matemática" => ["copias" => 3, "prestados" => 0],
        "Historia" => ["copias" => 2, "prestados" => 0],
        "Lengua" => ["copias" => 4, "prestados" => 0]
    ];
}

if (!isset($_SESSION['prestamos'])) {
    $_SESSION['prestamos'] = [];
}

/* Prestar libro */
if (isset($_POST['prestar'])) {
    $alumno = $_POST['alumno'];
    $libro = $_POST['libro'];
    $fecha = date("Y-m-d");

    if ($_SESSION['libros'][$libro]['copias'] > 0) {
        $_SESSION['libros'][$libro]['copias']--;
        $_SESSION['libros'][$libro]['prestados']++;

        $_SESSION['prestamos'][] = [
            "alumno" => $alumno,
            "libro" => $libro,
            "fecha" => $fecha
        ];
    }
}

/* Devolver libro */
if (isset($_POST['devolver'])) {
    $index = $_POST['index'];
    $libro = $_SESSION['prestamos'][$index]['libro'];

    $_SESSION['libros'][$libro]['copias']++;
    unset($_SESSION['prestamos'][$index]);
    $_SESSION['prestamos'] = array_values($_SESSION['prestamos']);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Escolar</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        h2 { color: #333; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #ddd; }
        form { margin-bottom: 20px; }
    </style>
</head>
<body>

<h1>📚 Sistema de Biblioteca Escolar</h1>

<h2>Prestar un libro</h2>
<form method="post">
    Alumno:
    <input type="text" name="alumno" required>
    Libro:
    <select name="libro">
        <?php foreach ($_SESSION['libros'] as $nombre => $datos): ?>
            <option value="<?= $nombre ?>"><?= $nombre ?></option>
        <?php endforeach; ?>
    </select>
    <button name="prestar">Prestar</button>
</form>

<h2>Libros disponibles</h2>
<table>
    <tr>
        <th>Libro</th>
        <th>Copias disponibles</th>
        <th>Veces prestado</th>
    </tr>
    <?php foreach ($_SESSION['libros'] as $libro => $datos): ?>
    <tr>
        <td><?= $libro ?></td>
        <td><?= $datos['copias'] ?></td>
        <td><?= $datos['prestados'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>📋 Préstamos activos</h2>
<table>
    <tr>
        <th>Alumno</th>
        <th>Libro</th>
        <th>Fecha</th>
        <th>Días transcurridos</th>
        <th>Acción</th>
    </tr>

    <?php foreach ($_SESSION['prestamos'] as $i => $p): 
        $dias = (strtotime(date("Y-m-d")) - strtotime($p['fecha'])) / 86400;
    ?>
    <tr>
        <td><?= $p['alumno'] ?></td>
        <td><?= $p['libro'] ?></td>
        <td><?= $p['fecha'] ?></td>
        <td><?= floor($dias) ?></td>
        <td>
            <form method="post" style="display:inline;">
                <input type="hidden" name="index" value="<?= $i ?>">
                <button name="devolver">Devolver</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
