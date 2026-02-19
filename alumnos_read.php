<?php
$conexion = new mysqli("localhost", "root", "", "escuela");

if ($conexion->connect_error) {
    die("Error de conexión");
}

$sql = "SELECT * FROM alumnos";
$resultado = $conexion->query($sql);
?>

<h2>Lista de Alumnos</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Edad</th>
</tr>

<?php
while ($fila = $resultado->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$fila['id']."</td>";
    echo "<td>".$fila['nombre']."</td>";
    echo "<td>".$fila['edad']."</td>";
    echo "</tr>";
}
?>
</table>
