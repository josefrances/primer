<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class cliente_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();


    }


    //Devuelve todos los clientes con paginado
    public function listadoPaginado($datosDatatable)
    {
        
        $condicionNombre = "";
        $condicionEmail = "";
        $condicionTelefono = "";
        $condicionDireccion = "";
        $condicionCif = "";
        $condicionRazonSocial = "";
        $condicionClientesDelUsuario = "";
        $condicionUsuariosDelUsuario = "";


        if (isset($datosDatatable["nombre"]) && trim($datosDatatable["nombre"]) != "")
        {
            $condicionNombre = ' AND nombre LIKE "%' . $datosDatatable["nombre"] . '%"';
        }

        if (isset($datosDatatable["email"]) && trim($datosDatatable["email"]) != "")
        {
            $condicionEmail = ' AND email LIKE "%' . $datosDatatable["email"] . '%"';
        }

        if (isset($datosDatatable["telefono"]) && trim($datosDatatable["telefono"]) != "")
        {
            $condicionTelefono = ' AND telefono LIKE "%' . $datosDatatable["telefono"] . '%"';
        }

        if (isset($datosDatatable["direccion"]) && trim($datosDatatable["direccion"]) != "")
        {
            $condicionDireccion = ' AND direccion LIKE "%' . $datosDatatable["direccion"] . '%"';
        }

        if (isset($datosDatatable["cif"]) && trim($datosDatatable["cif"]) != "")
        {
            $condicionCif = ' AND cif LIKE "%' . $datosDatatable["cif"] . '%"';
        }

        if (isset($datosDatatable["razonSocial"]) && trim($datosDatatable["razonSocial"]) != "")
        {
            $condicionRazonSocial = ' AND razonSocial LIKE "%' . $datosDatatable["razonSocial"] . '%"';
        }

        if ( $this->session->userdata("usuario")["rol"] != "administrador" ){ // Si no es admistrador se filtran por clientes del usuario 
            if (isset($datosDatatable["de"]) && trim($datosDatatable["de"]) != "") { //Si tiene variables de cliente de cliente
                $condicionClientesDelUsuario = ' AND perteneceAlCliente = "' . $this->session->userdata("usuario")["trabajarComo"] . '"';
            }
            else{
                $condicionClientesDelUsuario = ' AND idUsuario = "' . $this->session->userdata("usuario")["id"] . '"';
                $condicionUsuariosDelUsuario = ' AND usuarioDe = "' . $this->session->userdata("usuario")["id"] . '"';
            }
        }
        

        /*INICIO  DE ORDENADO*/
        $ordenado="";
        if (isset($datosDatatable["order"]) && count($datosDatatable["order"]) > 0) {
            foreach ($datosDatatable["order"] as $key => $campoOrdenar) {

                if (isset($datosDatatable["columns"][$campoOrdenar["column"]]) && $datosDatatable["columns"][$campoOrdenar["column"]]["orderable"]) {

                    $nombreColumna = $datosDatatable["columns"][$campoOrdenar["column"]]["name"];
                    $ordenado .= $nombreColumna . " " . $campoOrdenar["dir"] . ",";

                }
            }

            if ($ordenado != "") {

                $ordenado = "ORDER BY " . $ordenado;
                $ordenado = trim($ordenado, ",");

            }   
        }
        /*FIN DE ORDENADO*/

        $sql = "SELECT
                        id,
                        nombre,
                        email,
                        telefono,
                        direccion,
                        cif,
                        razonSocial,
                        'Cliente' AS tipo
                FROM
                        clientes
                WHERE 1 = 1 
                " . $condicionNombre . "
                " . $condicionEmail . "
                " . $condicionTelefono . "
                " . $condicionDireccion . "
                " . $condicionCif . "
                " . $condicionRazonSocial . "
                " . $condicionClientesDelUsuario . "
                UNION
                SELECT
                        id,
                        nombre,
                        email,
                        telefono,
                        direccion,
                        cif,
                        razonSocial,
                        'Usuario' AS tipo
                FROM
                        usuarios
                WHERE 1 = 1
                " . $condicionNombre . "
                " . $condicionEmail . "
                " . $condicionTelefono . "
                " . $condicionDireccion . "
                " . $condicionCif . "
                " . $condicionRazonSocial . "
                " . $condicionUsuariosDelUsuario . "
                
                " . $ordenado;
                

        $sqlCount = "SELECT COUNT(*) as cuantos FROM (" . $sql . ") AS cuenta";

        $resultadoCount = $this->db->query($sqlCount);

        $cuantos = $resultadoCount->row_array();

        $iTotalRecords = $cuantos["cuantos"];

        $records = array();
        $records["data"] = array();

        $iDisplayStart = 0;
        $iDisplayLength = 10;
        
        $iDisplayLength = intval($datosDatatable["length"]);
        $iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength;
        $iDisplayStart = intval($datosDatatable["start"]);
        $sEcho = intval($datosDatatable["draw"]);
        
        $end = $iDisplayStart + $iDisplayLength;
        $end = $end > $iTotalRecords ? $iTotalRecords : $end;


        $sql .= " LIMIT " . $iDisplayStart . ", " . $iDisplayLength;

        $resultado = $this->db->query($sql);

        if ($resultado->num_rows() > 0) {

            foreach ($resultado->result_array() as $key => $valor) {

                $idCifrado=cifrarAES($valor["id"]);
                $tipo=$valor["tipo"];

                $licencia = "";
                $btnTrabajarComo = '';
                if($tipo=='Usuario'){
                    $licencia = "<img src='/assets/images/licencia.png' style='width:30px'> </img>";
                    $btnTrabajarComo = '<button class="btn btn-warning btn-sm btn-trabajarcomo-usuario" value="' . $idCifrado. '" title="TRABAJA COMO"><i class="fas fa-user-alt" style="color:white"></i></button>';
                }

                if( $this->session->userdata("usuario")["rol"] == "asesoria" ){
                    $botonEditar = '<button type="button" class="btn btn-info btn-sm btn-view-cliente" data-tipo="' . $tipo . '" value="' . $idCifrado . '" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#modal_cliente" title="EDITAR"><i class="fas fa-pencil-alt" ></i></button><button class="btn btn-danger btn-sm btn-borrar-cliente" data-tipo="' . $tipo . '" value="' . $idCifrado . '" title="BORRAR"><i class="fas fa-trash-alt"></i></button>'.$btnTrabajarComo;
                }
                else{
                    $botonEditar = '<button type="button" class="btn btn-info btn-sm btn-view-cliente" data-tipo="' . $tipo . '" value="' . $idCifrado . '" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#modal_cliente" title="EDITAR"><i class="fas fa-pencil-alt" ></i></button><button class="btn btn-danger btn-sm btn-borrar-cliente" data-tipo="' . $tipo . '" value="' . $idCifrado . '" title="BORRAR"><i class="fas fa-trash-alt"></i></button>';
                }

                $records["data"][] = array
                    (
                    "nombre" => $valor["nombre"],
                    "razonSocial" => $valor["razonSocial"],
                    "email" => $valor["email"],
                    "telefono" => $valor["telefono"],
                    "direccion" => $valor["direccion"],
                    "cif" => $valor["cif"],
                    "licencia" => $licencia,
                    "acciones" => $botonEditar
                );
            }
        }

        //$records["draw"] = $sEcho;
        $records["recordsTotal"] = $iTotalRecords;
        $records["recordsFiltered"] = $iTotalRecords;

        return $records;

    }

    
    public function dameDatosCliente($idClienteCifrado)
    {

        $arrayDevolver = array();

        $idCliente=descifrarAES($idClienteCifrado);

        $sql = "SELECT * from clientes WHERE id = '" . $idCliente . "'";
        $resultado = $this->db->query($sql);

        if ($resultado->num_rows() > 0)
        {
            $arrayDevolver["datosCliente"] = $resultado->result_array();
        }

        return $arrayDevolver;

    }

    public function dameEmailCliente($idCliente)
    {

        $arrayDevolver = array();
        $arrayDevolver['estado']="KO";
        
        $sqlClientes = "SELECT nombre, email FROM clientes WHERE id='".$idCliente."'";
        $resultadoClientes = $this->db->query($sqlClientes);
        if($resultadoClientes->num_rows() > 0){ 
            $arrayResultado=$resultadoClientes->result_array();
            $arrayDevolver['email']=$arrayResultado[0]['email'];
            $arrayDevolver['nombre']=$arrayResultado[0]['nombre'];
            $arrayDevolver['estado']="OK";
        }
        
        $sqlUsuarios = "SELECT nombre, email FROM usuarios WHERE id='".$idCliente."'";
        $resultadoUsuarios = $this->db->query($sqlUsuarios);
        if($resultadoUsuarios->num_rows() > 0){ 
            $arrayResultado=$resultadoUsuarios->result_array();
            $arrayDevolver['email']=$arrayResultado[0]['email'];
            $arrayDevolver['nombre']=$arrayResultado[0]['nombre'];
            $arrayDevolver['estado']="OK";
        }
        

        return $arrayDevolver;

    }


    public function dameDatosClientes()
    {

        $arrayDevolver = array();

        $sql = "SELECT id, nombre, email FROM clientes WHERE idUsuario='".$this->session->userdata("usuario")["id"]."'
        UNION
        SELECT id, nombre, email FROM usuarios WHERE usuarioDe='".$this->session->userdata("usuario")["id"]."'
        ORDER BY nombre ASC";

        $resultado = $this->db->query($sql)->result_array();

        return $resultado;

    }


    public function guardarCliente($datos)
    {
        $arrayDevolver["estado"] = "KO";

         if ( $this->session->userdata("usuario")["rol"] != "administrador" ){ // Si no es administrador se filtran por clientes del usuario 
            if (isset($datos["de"]) && trim($datos["de"]) != "") { //Si tiene variables de cliente de cliente. Guardando cliente como cliente de asesoria
                $datos["perteneceAlCliente"] = $this->session->userdata("usuario")["trabajarComo"];
            }
            else{ // Guardando cliente como rol asesoria
                $datos["idUsuario"] = $this->session->userdata("usuario")["id"];
            }
        }
        else{ // Guardando cliente como rol administrador
            $datos["idUsuario"] = $this->session->userdata("usuario")["id"];
        }

        if(isset($datos['licencia'])){
            unset($datos['licencia']);
        } 
        
        $vengo = '';
         if(isset($datos['vengo'])){
            $vengo = $datos['vengo'];
            unset($datos['vengo']);
        } 


        //CASO E EL QUE SE PASA DE USUARIO A CLIENTE
        // COMPROBAMOS SI EXISTE COMO USUARIO EL NUEVO CLIENTE
        

        if ($datos["id"] == '' || $vengo!='') //Inserción
        {   
            
            $this->db->insert("clientes", $datos);

            //if ($this->db->affected_rows() > 0)
            //{
                $arrayDevolver["idDeClienteInsertado"] = $this->db->insert_id();
                $arrayDevolver["accion"] = "insercion";
                $arrayDevolver["estado"] = "OK";
            //}
            
        }
        else //Actualización
        {
            $idCliente=descifrarAES($datos["id"]);
            unset($datos['id']);
            
            $this->db->where("id", $idCliente);
            $this->db->update("clientes", $datos);
            
            $arrayDevolver["idDeClienteInsertado"] = 0;
            $arrayDevolver["estado"] = "OK";

        }

        return $arrayDevolver;

    }


    public function borrarCliente($idClienteCifrado = 0)
    {

        $arrayDevolver["estado"] = "KO";
        $idCliente=descifrarAES($idClienteCifrado);


        if ($idCliente != 0)
        {
            $this->db->where("id", $idCliente);
            $this->db->delete("clientes");

            if ($this->db->affected_rows() > 0){
                $arrayDevolver["estado"] = "OK";
            }
           
        }
        
        return $arrayDevolver;

    }


    //Devuelve todos los nombres de clientes
    public function dameNombres()
    {
        $sql = "SELECT DISTINCT(nombre) from clientes where nombre!='' ORDER BY nombre ASC";

        $query = $this->db->query($sql)->result_array();

        return $query;
    }

    //Devuelve todos los apellidos1 de clientes
    public function dameApellidos1()
    {
        $sql = "SELECT DISTINCT(apellido1) from clientes where apellido1!='' ORDER BY apellido1 ASC";
        
        $query = $this->db->query($sql)->result_array();

        return $query;
    }

    //Devuelve todos los apellidos2 de clientes
    public function dameApellidos2()
    {
        $sql = "SELECT DISTINCT(apellido2) from clientes where apellido2!='' ORDER BY apellido2 ASC";
        
        $query = $this->db->query($sql)->result_array();

        return $query;
    }

    //Devuelve todos los telefonos1 de clientes
    public function dameTelefonos1()
    {
        $sql = "SELECT DISTINCT(telefono) from clientes where telefono!='' ORDER BY telefono ASC";
        
        $query = $this->db->query($sql)->result_array();

        return $query;
    }

    //Devuelve todos los telefono2 de clientes
    public function dameTelefonos2()
    {
        $sql = "SELECT DISTINCT(telefono2) from clientes where telefono2!='' ORDER BY telefono2 ASC";
        
        $query = $this->db->query($sql)->result_array();

        return $query;
    }

    //Devuelve todos los emails de clientes
    public function dameEmails()
    {
        $sql = "SELECT DISTINCT(email) from clientes where email!='' ORDER BY email ASC";
        
        $query = $this->db->query($sql)->result_array();

        return $query;
    }

    //Devuelve todos los direcciones de clientes
    public function dameDirecciones()
    {
        $sql = "SELECT DISTINCT(direccion) from clientes where direccion!='' ORDER BY direccion ASC";
        
        $query = $this->db->query($sql)->result_array();

        return $query;
    }

    
    public function trabajarcomoCliente($idCliente = 0)
    {

        $arrayDevolver["estado"] = "KO";

        if ($idCliente != 0)
        {

            $sql = "SELECT nombre from clientes where id='$idCliente'";
            
            $query = $this->db->query($sql)->result_array();

            $sess_array = array(
                    'id' => $this->session->userdata("usuario")["id"],
                    'usuario' => $this->session->userdata("usuario")["usuario"],
                    'nombre' => $this->session->userdata("usuario")["nombre"],
                    'email' => $this->session->userdata("usuario")["email"],
                    'telefono' => $this->session->userdata("usuario")["telefono"],
                    'cif' => $this->session->userdata("usuario")["cif"],
                    'rol' => $this->session->userdata("usuario")["rol"],
                    'limiteUsuarios' => $this->session->userdata("usuario")["limiteUsuarios"],
                    'certificado' => $query[0]["certificado"],
                    'pass_cert' => $query[0]["pass_cert"],
                    'p1' => $query[0]["p1"],
                    'p2' => $query[0]["p2"],
                    'p3' => $query[0]["p3"],
                    'activo' => $query[0]["activo"],
                    'fecha' => $this->session->userdata("usuario")["fecha"],
                    'urlFotoPerfil' => $this->session->userdata("usuario")["urlFotoPerfil"],
                    'trabajarComo' => $idCliente,
                    'trabajarComoNombre' => $query[0]["nombre"]
                );

            $this->session->set_userdata('usuario', $sess_array);

            $arrayDevolver["estado"] = "OK";
            
        }
        
        return $arrayDevolver;

    }

    //Comprobación de email repetido
    public function emailRepetido($emailRepetido,$id)
    {
        
        $arrayDevolver["estado"] = "OK";
        $id=descifrarAES($id);

        $sql = "SELECT count(*) as cantidad from clientes where email='$emailRepetido' and id!='$id'";
        
        $query = $this->db->query($sql)->result_array();
        
        if($query[0]["cantidad"]>0){
            $arrayDevolver["estado"] = "KO";
            $arrayDevolver["mensaje"] = "Ya existe un usuario con ese email";
        }
        
        
        return $arrayDevolver;
    }



}