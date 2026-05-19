<?php
// Configuración de la conexión
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tienda_online";

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre    = $_POST['nombre_producto'];
    $desc      = $_POST['descripcion'];
    $precio    = $_POST['precio'];
    $stock     = $_POST['stock'];
    $categoria = $_POST['id_categoria'];
    $imagen    = $_POST['imagen_url'];

    $sql = "INSERT INTO productos (nombre_producto, descripcion, precio, stock, id_categoria, imagen_url) 
            VALUES ('$nombre', '$desc', '$precio', '$stock', '$categoria', '$imagen')";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('Producto registrado con éxito'); window.location='formulario.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>