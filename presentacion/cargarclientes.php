<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document de clientes</title>
    <link rel="stylesheet" href="../css/estilosG.css">
</head>
<body>
    <div>
        <h1>Modulo de Cliente</h1>
        <hr>
        <h3><a href="guardarcliente.php">Ingresar Cliente</a></h3>
        <?php 
            require_once '../entidades/Cliente.php';
            require_once '../interfaces/ICliente.php';
            require_once '../logica/LCliente.php';
            $log = new LCliente();
            $clientes = $log->cargar();
        ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>DNI</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($clientes as $cli){
                ?>
                <tr>
                    <td><?=$cli->getIdCliente()?></td>
                    <td><?=$cli->getNombres()?></td>
                    <td><?=$cli->getApellidos()?></td>
                    <td><?=$cli->getDni()?></td>

                    <td><a href="modificarcliente.php?idcli=<?=$cli->getIdCliente()?>">Modificar</a></td>
                    <td><a href="borrarcliente.php?idcli=<?=$cli->getIdCliente()?>">Borrar</a></td>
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