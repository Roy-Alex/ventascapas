<?php
    require_once '../datos/DB.php';
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php';
    class LCliente implements IFamilia{
        public function cargar(){
            $db =new DB();
            $cn =$db->conectar();
            $sql = "select * from cliente";
            $ps = $cn->prepare($sql);
            $ps->execute();
            $filas = $ps->fetchAll();
            $clientes = array();
            foreach($filas as $f){
                $cli= new Cliente();
                $cli->setIdCliente($f[0]);
                $cli->setNombres($f[1]);
                $cli->setApellidos($f[2]);
                $cli->setDni($f[3]);
                array_push($clientes, $cli);
            }
            return $clientes;
        }

        public function guardar(Cliente $cliente){
            $db =new DB();
            $cn =$db->conectar();
            $sql = "insert into cliente (nombres, apellidos, dni) values (:nom, :ape, :dni)";
            $ps = $cn->prepare($sql);
            $ps->bindParam(':nom', $cliente->getNombres());
            $ps->bindParam(':ape', $cliente->getApellidos());
            $ps->bindParam(':dni', $cliente->getDni());
            $ps->execute();
        }

        public function borrar(Cliente $cliente){
            $db =new DB();
            $cn =$db->conectar();
            $sql ="delete from cliente where idcliente=:idcli";
            $ps = $cn->prepare($sql);
            $ps->bindParam(':idcli', $cliente->getIdCliente());
            $ps->execute();
        }

        public function modificar(Cliente $cliente){
            $db =new DB();
            $cn =$db->conectar();
            $sql ="update cliente set nombres=:nom, apellidos=:ape, dni=:dni where idcliente=:idcli";
            $ps = $cn->prepare($sql);
            $ps->bindParam(':nom', $cliente->getNombres());
            $ps->bindParam(':ape', $cliente->getApellidos());
            $ps->bindParam(':dni', $cliente->getDni());
            $ps->bindParam(':idcli', $cliente->getIdCliente());
            $ps->execute();
        }
    }
?>