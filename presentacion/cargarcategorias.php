<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document de categoria</title>
    <link rel="stylesheet" href="../css/estilosG.css">
</head>
<body>
    <div>
        <h1>Módulo Categoria</h1>
        <hr>
        <h3><a href="guardarcategoria.php">Crear Nuevo</a></h3>
        <?php
            require_once '../entidades/Categoria.php';
            require_once '../interfaces/ICategoria.php';
            require_once '../logica/LCategoria.php';
            $log = new LCategoria();
            $categorias = $log->cargar();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id Categoria</th>
                    <th>Nombre</th>
                    <th>Id Familia</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($categorias as $cat){
                ?>
                <tr>
                    <td><?=$cat->getIdCategoria()?></td>
                    <td><?=$cat->getNombre()?></td>
                    <td><?=$cat->getIdFamilia()?></td>

                    <td><a href="modificarcategoria.php?idcat=<?=$cat->getIdCategoria()?>">Modificar</a></td>
                    <td><a href="borrarcategoria.php?idcat=<?=$cat->getIdCategoria()?>">Borrar</a></td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>

        <h3><a href="index.php">PAGINA PRINCIPAL</a></h3>
    </div>
</body>
</html>