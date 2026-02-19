<?php
$conexion = new mysqli("localhost", "root", "", "escuela");

if ($conexion->connect_error) {
    die("Error de conexión");
}

// Si se presiona el botón borrar
if (isset($_POST['borrar'])) {
    $id = $_POST['id'];

    $sql = "DELETE FROM alumnos WHERE id=$id";
    $conexion->query($sql);

    echo "Alumno eliminado correctamente";
}

// Obtener alumnos
$alumnos = $conexion->query("SELECT * FROM alumnos");
?>

<h2>Eliminar Alumno</h2>

<form method="post">
    <select name="id" required>
        <?php while ($fila = $alumnos->fetch_assoc()) { ?>
            <option value="<?= $fila['id'] ?>">
                <?= $fila['nombre'] ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit" name="borrar">Eliminar</button>
</form>
