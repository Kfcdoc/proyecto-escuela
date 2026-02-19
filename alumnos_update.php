<?php
$conexion = new mysqli("localhost", "root", "", "escuela");

if ($conexion->connect_error) {
    die("Error de conexión");
}

// Si se envió el formulario
if (isset($_POST['actualizar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];

    $sql = "UPDATE alumnos SET nombre='$nombre', edad='$edad' WHERE id=$id";
    $conexion->query($sql);

    echo "Alumno actualizado correctamente";
}

// Obtener datos actuales
$alumnos = $conexion->query("SELECT * FROM alumnos");
?>

<h2>Actualizar Alumno</h2>

<form method="post">
    <select name="id" required>
        <?php while ($fila = $alumnos->fetch_assoc()) { ?>
            <option value="<?= $fila['id'] ?>">
                <?= $fila['nombre'] ?>
            </option>
        <?php } ?>
    </select><br><br>

    <input type="text" name="nombre" placeholder="Nuevo nombre" required><br><br>
    <input type="number" name="edad" placeholder="Nueva edad" required><br><br>

    <button type="submit" name="actualizar">Actualizar</button>
</form>
