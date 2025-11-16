<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/estilosG.css">
</head>
<body>
    <div>
        <h1>Insercion Categoria</h1>
        <hr>
        <form action="" method="post">
            <h3>Nombre:</h3>
            <input type="text" name="txtNom" placelHolder="Ingrese Nombre">
            <br>
            <input type="submit" value="Guardar">
        </form>
    </div>
</body>
</html>

<?php
    require_once '../entidades/Categoria.php';
    require_once '../interfaces/ICategoria.php';
    require_once '../logica/LCategoria.php';
    if ($_POST) {
        $cat = new Categoria();
        $cat->setNombre($_POST['txtNom']);
        $log = new LCategoria();
        $log->guardar($cat);
        header('location: cargarcategorias.php');
    }
?>