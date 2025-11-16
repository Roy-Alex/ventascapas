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
        <h1>Modificar Categoria</h1>
        <hr>
        <form action="" method="post">
            <input type="hidden" name="idcat" value="<?=$_GET['idcat']?>">
            <h3>Nombre:</h3>
            <input type="text" name="txtNom"placeHolder="Modifique Nombre">
            <br>
            <input type="submit" value="Modificar">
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
        $cat->setIdCategoria($_POST['idcat']);
        $cat->setNombre($_POST['txtNom']);
        $log = new LCategoria();
        $log->modificar($cat);
        header('location: cargarcategorias.php');
    }
?>