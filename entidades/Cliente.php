<?php
    #Seagrego la tabla de cliente
    class Cliente{
        private $idcliente;
        private $nombres;
        private $apellidos;
        private $dni;
        //get y set de idecliente
        public function getIdCliente(){
            return $this->idcliente;
        }
        public function setIdCliente($idcliente){
            $this->idcliente = $idcliente;
        }
        //get y set de nombres
        public function getNombres(){
            return $this->nombres;
        }
        public function setNombres($nombres){
            $this->nombres = $nombres;
        }
        //get y set de apellidos
        public function getApellidos(){
            return $this->apellidos;
        }
        public function setApellidos($apellidos){
            $this->apellidos = $apellidos;
        }
        //get y set de DNI
        public function getDni(){
            return $this->dni;
        }
        public function setDni($dni){
            $this->dni = $dni;
        }
    }
?>