<?php
/* Conexión segura con PDO */
$pdo = new PDO("mysql:host=localhost;dbname=biblioteca;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

/* Registrar préstamo */
if (isset($_POST['prestar'])) {
    $alumno = $_POST['alumno'];
    $libro_id = $_POST['libro_id'];

    $stmt = $pdo->prepare("SELECT copias_disponibles FROM libros WHERE id = ?");
    $stmt->execute([$libro_id]);
    $libro = $stmt->fetch();

    if ($libro && $libro['copias_disponibles'] > 0) {
        $pdo->prepare("INSERT INTO prestamos (alumno, libro_id, fecha_prestamo)
                       VALUES (?, ?, CURDATE())")->execute([$alumno, $libro_id]);

        $pdo->prepare("UPDATE libros 
                        SET copias_disponibles = copias_disponibles - 1,
                            veces_prestado = veces_prestado + 1
                        WHERE id = ?")->execute([$libro_id]);
    }
}

/* Devolver libro */
if (isset($_GET['devolver'])) {
    $id = $_GET['devolver'];

    $stmt = $pdo->prepare("SELECT libro_id FROM prestamos WHERE id = ?");
    $stmt->execute([$id]);
    $prestamo = $stmt->fetch();

    if ($prestamo) {
        $pdo->prepare("DELETE FROM prestamos WHERE id = ?")->execute([$id]);
        $pdo->prepare("UPDATE libros SET copias_disponibles = copias_disponibles + 1
                        WHERE id = ?")->execute([$prestamo['libro_id']]);
    }
}

/* Consultas */
$libros = $pdo->query("SELECT * FROM libros")->fetchAll();
$prestamos = $pdo->query("
    SELECT p.id, p.alumno, l.titulo, p.fecha_prestamo,
    DATEDIFF(CURDATE(), p.fecha_prestamo) AS dias
    FROM prestamos p
    JOIN libros l ON p.libro_id = l.id
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Biblioteca Escolar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.c
