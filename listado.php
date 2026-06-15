<?php include 'conexion.php';?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Estudiantes</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="logo">
        <img src="img/logo.png" alt="Logo">
    </div>

    <h1>
        <a href="#">Anaiz Rocio</a>
    </h1>

    <nav>
        <ul class="menu">
            <li><a href="registro.php">Inicio</a></li>
            <li><a href="listado.php">Registro</a></li>
             <li><a href="listado.php">Listado</a></li>

        </ul>
    </nav>
</header>

<section class="contenedor">
    <h2>LISTA DE ESTUDIANTES</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>DNI</th>
            <th>Apellidos</th>
            <th>Nombres</th>
            <th>F. Nacimiento</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Sexo</th>
            <th>Correo</th>
            <th>Carrera</th>
            <th>Ciclo</th>
            <th>F. Registro</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
        <?php
        $query1 = mysqli_query($conexion, "SELECT * FROM alumno");
        
        while ($listaAlumno = mysqli_fetch_array($query1)) {
        ?>
        <tr>
            <td><?php echo $listaAlumno['alumno_id'] ?></td>
            <td><?php echo $listaAlumno['dni'] ?></td>
            <td><?php echo $listaAlumno['apellidos'] ?></td>
            <td><?php echo $listaAlumno['nombres'] ?></td>
            <td><?php echo $listaAlumno['fecha_nacimiento'] ?></td>
            <td><?php echo $listaAlumno['direccion'] ?></td>
            <td><?php echo $listaAlumno['telefono'] ?></td>
            <td><?php echo $listaAlumno['sexo'] ?></td>
            <td><?php echo $listaAlumno['email'] ?></td>
            <td><?php echo $listaAlumno['carrera'] ?></td>
            <td><?php echo $listaAlumno['ciclo'] ?></td>
            <td><?php echo $listaAlumno['fecha_registro'] ?></td>
            <td><?php echo $listaAlumno['estado'] ?></td>
            <td>
                <a href="editar.php?id=<?php echo $listaAlumno['alumno_id'] ?>" class="btn-editar">Editar</a>
                <a href="eliminar.php?id=<?php echo $listaAlumno['alumno_id'] ?>" class="btn-eliminar" onclick="return confirm('¿Seguro que quieres eliminar?')">Eliminar</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</section>

</body>
</html>