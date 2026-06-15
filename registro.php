<?php include 'conexion.php';?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Estudiantes</title>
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
            <li><a href="listado.php">Listado</a></li>
        </ul>
    </nav>
</header>

<div class="form-contenedor">
    <div class="form-titulo">REGISTRO DE ESTUDIANTE</div>

    <form action="ingresar.php" method="POST" class="form-grid">

        <div class="contenedor-campos">
            <label>Apellidos</label>
            <input type="text" name="apellidos" class="campo" placeholder="Ingrese sus apellidos" required>
        </div>

        <div class="contenedor-campos">
            <label>Nombres</label>
            <input type="text" name="nombres" class="campo" placeholder="Ingrese sus nombres" required>
        </div>

        <div class="contenedor-campos">
            <label>DNI</label>
            <input type="text" name="dni" class="campo" placeholder="Ingrese su DNI" required>
        </div>

        <div class="contenedor-campos">
            <label>Fecha de nacimiento</label>
            <input type="date" name="nacimiento" class="campo" required>
        </div>

        <div class="contenedor-campos">
            <label>Carrera que estudia</label>
            <select name="carrera" class="campo" required>
                <option value="CONTABILIDAD">CONTABILIDAD</option>
                <option value="ADMINISTRACION">ADMINISTRACIÓN</option>
                <option value="ENFERMERIA">ENFERMERÍA</option>
                <option value="DERECHO">DERECHO</option>
            </select>
        </div>

        <div class="contenedor-campos">
            <label>Ciclo</label>
            <select name="ciclo" class="campo" required>
                <option value="I">I</option>
                <option value="II">II</option>
                <option value="III">III</option>
                <option value="IV">IV</option>
                <option value="V">V</option>
                <option value="VI">VI</option>
            </select>
        </div>

        <div class="contenedor-campos">
            <label>Dirección</label>
            <input type="text" name="direccion" class="campo" placeholder="Ingrese su dirección" required>
        </div>

        <div class="contenedor-campos">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="campo" placeholder="Ingrese su teléfono" required>
        </div>

        <div class="contenedor-campos">
            <label>Sexo</label>
            <select name="sexo" class="campo" required>
                <option value="M">M</option>
                <option value="F">F</option>
            </select>
        </div>

        <div class="contenedor-campos">
            <label>Correo Electrónico</label>
            <input type="email" name="email" class="campo" placeholder="Ingrese su correo" required>
        </div>

        <input type="submit" value="GUARDAR" class="btn-envio">

    </form>
</div>

</body>
</html>