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
        <h1>Módulo de Familias</h1>
        <hr>
        <h3><a href="guardarfamilia.php">Crear Nuevo</a></h3>
        <?php
            require_once '../entidades/Familia.php';
            require_once '../interfaces/IFamilia.php';
            require_once '../logica/LFamilia.php';
            $log=new LFamilia();
            $familias= $log->cargar();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($familias as $fam){
                ?> 
                <tr>
                    <td><?=$fam->getIdFamilia()?></td>
                    <td><?=$fam->getNombre()?></td>
                    <td><?=$fam->getDescripcion()?></td>

                    <td><a href="modificarfamilia.php?idfam=<?=$fam->getIdFamilia()?>">Modificar</a></td>
                    <td><a href="borrarfamilia.php?idfam=<?=$fam->getIdFamilia()?>">Borrar</a></td>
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