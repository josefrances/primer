<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class usuarioAdmin_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }


     //Devuelve todos los usuarios con paginado
    public function listadoPaginado($datosDatatable)
    {
        //$usuario = $this->session->userdata("usuario");
        $condicionNombre = "";
        $condicionEmail = "";
        $condicionTelefono = "";
        $condicionRazonSocial = "";
        $condicionDireccion = "";
        $condicionCif = "";
        $condicionUsuariosTrabajarComo = "";


        if (isset($datosDatatable["nombre"]) && trim($datosDatatable["nombre"]) != "")
        {
            $condicionNombre = ' AND nombre LIKE "%' . $datosDatatable["nombre"] . '%"';
        }

        if (isset($datosDatatable["email"]) && trim($datosDatatable["email"]) != "")
        {
            $condicionEmail = ' AND email LIKE "%' . $datosDatatable["email"] . '%"';
        }

        if (isset($datosDatatable["direccion"]) && trim($datosDatatable["direccion"]) != "")
        {
            $condicionDireccion = ' AND direccion LIKE "%' . $datosDatatable["direccion"] . '%"';
        }

        if (isset($datosDatatable["telefono"]) && trim($datosDatatable["telefono"]) != "")
        {
            $condicionTelefono = ' AND telefono LIKE "%' . $datosDatatable["telefono"] . '%"';
        }

        if (isset($datosDatatable["razonSocial"]) && trim($datosDatatable["razonSocial"]) != "")
        {
            $condicionRazonSocial = ' AND razonSocial LIKE "%' . $datosDatatable["razonSocial"] . '%"';
        }

        if (isset($datosDatatable["cif"]) && trim($datosDatatable["cif"]) != "")
        {
            $condicionCif = ' AND cif LIKE "%' . $datosDatatable["cif"] . '%"';
        }

        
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
        $sql = "SELECT
                        id,
                        nombre,
                        email,
                        telefono,
                        direccion,                        
                        razonSocial,
                        cif,
                        usuarioDe
                FROM
                        usuarios
                WHERE 1 = 1
                " . $condicionNombre . "
                " . $condicionDireccion . "
                " . $condicionRazonSocial . "
                " . $condicionEmail . "
                " . $condicionTelefono . "
                " . $condicionCif. "
                " . $condicionUsuariosTrabajarComo. "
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
                
                $idUsuarioCifrado=cifrarAES($valor["id"]);

                $botonEditar = '<button type="button" class="btn btn-info btn-sm btn-view-usuario" style="width: 36px;font-size: 16px;height: 36px;margin-right:5px" value="' . $idUsuarioCifrado. '" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#modal_usuario"><i class="fas fa-pencil-alt"></i></button>';

                if (isset($this->session->userdata('usuario')['rol']) && trim($this->session->userdata('usuario')['rol'])== "administrador") {
                    $botonEditar .= '<button class="btn btn-danger btn-sm btn-borrar-usuario" value="' . $idUsuarioCifrado . '" style="width: 36px;font-size: 16px;height: 36px;margin-right:5px"><i class="fas fa-trash-alt"></i>';
                }

                if (isset($this->session->userdata('usuario')['rol']) && trim($this->session->userdata('usuario')['rol'])== "asesoria") {
                    $botonEditar .= '<button class="btn btn-danger btn-sm btn-borrar-usuario" value="' . $idUsuarioCifrado . '" style="width: 36px;font-size: 16px;height: 36px;margin-right:5px"><i class="fas fa-trash-alt"></i></button><button class="btn btn-warning btn-sm btn-trabajarcomo-usuario" value="' . $idUsuarioCifrado. '" style="width: 36px;font-size: 16px;height: 36px;margin-right:5px"><i class="fas fa-user-alt" style="color:white"></i></button>';
                }
                $sql = "SELECT * from usuarios WHERE id = '" . $valor["usuarioDe"] . "'";
                $resultado = $this->db->query($sql);
                $array=$resultado->result_array();
                if ($resultado->num_rows()>0){
                    $usuarioDe=$array[0]['nombre'];
                }else
                    $usuarioDe="";

                $records["data"][] = array
                    (
                    "nombre" => $valor["nombre"],                    
                    "razonSocial" => $valor["razonSocial"],
                    "cif" => $valor["cif"],
                    "email" => $valor["email"],
                    "telefono" => $valor["telefono"],
                    "usuarioDe" => $usuarioDe,
                    "acciones" => $botonEditar
                );
            }
        }

        //$records["draw"] = $sEcho;
        $records["recordsTotal"] = $iTotalRecords;
        $records["recordsFiltered"] = $iTotalRecords;

        return $records;

    }


    public function dameDatosUsuario($idUsuarioCifrado)
    {

        $arrayDevolver = array();

        $idUsuario=descifrarAES($idUsuarioCifrado);

        $sql = "SELECT * from usuarios WHERE id = '" . $idUsuario . "'";
        $resultado = $this->db->query($sql);

        if ($resultado->num_rows() > 0)
        {
            $arrayDevolver["datosUsuario"] = $resultado->result_array();
        }

        return $arrayDevolver;

    }

    public function guardarUsuario($datos, $checkLicencia="")
    {

        $arrayDevolver["estado"] = "KO";
        $enviarEmail=0;
        if(isset($datos['enviarEmail'])){
            $enviarEmail=$datos['enviarEmail'];
            unset($datos['enviarEmail']);
        }
        
        if ($datos["id"] == "") //Inserción
        {   
            //if( (dameLicenciasContratadas()-dameLicenciasUsadas()) > 0 ){ // Si aun le quedan licencias entonces podrá crear el nuevo usuario

                $datos['usuarioDe'] = $this->session->userdata("usuario")["id"];
                
                if(isset($datos['licencia'])){
                    unset($datos['licencia']);
                } 

                if($this->session->userdata('usuario')['rol']=="administrador"){ 
                    if(isset($datos['pass'])){
                        $passSinCifrar=$datos['pass'];  
                        $passCifrado=cifrarAES($datos['pass']);
                        $datos['pass']=$passCifrado;
                    }
                    if(isset($datos['passBDD'])){
                        $passBDDSinCifrar=$datos['passBDD'];  
                        $passBDDCifrado=cifrarAES($datos['passBDD']);
                        $datos['passBDD']=$passBDDCifrado;
                    }
                }

                $this->db->insert("usuarios", $datos);
                
                if ( $this->db->affected_rows() > 0 )
                {
                    $arrayDevolver["idDeUsuarioInsertado"] = $this->db->insert_id();
                    $arrayDevolver["accion"] = "insercion";
                    $arrayDevolver["estado"] = "OK";
                }

            //}
            
        }
        else //Actualización
        {
            $idUsuario=descifrarAES($datos["id"]);

            unset($datos['id']);

            if($this->session->userdata('usuario')['rol']=="administrador"){ 
                if(isset($datos['pass'])){
                    $passSinCifrar=$datos['pass'];  
                    $passCifrado=cifrarAES($datos['pass']);
                    $datos['pass']=$passCifrado;
                }
                if(isset($datos['passBDD'])){
                    $passBDDSinCifrar=$datos['passBDD'];  
                    $passBDDCifrado=cifrarAES($datos['passBDD']);
                    $datos['passBDD']=$passBDDCifrado;
                }
            }

            $this->db->where("id", $idUsuario);
            $this->db->update("usuarios", $datos);
            
            //if ($this->db->affected_rows() > 0)
            //{
                $arrayDevolver["idDeUsuarioInsertado"] = $idUsuario;
                $arrayDevolver["estado"] = "OK";
            //}

        }

        if($enviarEmail==1){
$contenido='<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña</title>
    <style>
        /* Estilos generales para clientes que los soportan */
        body {
            font-family: Helvetica, Arial, sans-serif;
            background-color: #f4f4f7;
            color: #51545e;
            margin: 0;
            padding: 0;
            width: 100% !important;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        .button {
            background-color: #3869d4;
            border-top: 10px solid #3869d4;
            border-right: 18px solid #3869d4;
            border-bottom: 10px solid #3869d4;
            border-left: 18px solid #3869d4;
            display: inline-block;
            color: #fff;
            text-decoration: none;
            border-radius: 3px;
            box-shadow: 0 2px 3px rgba(0, 0, 0, 0.16);
        }
        @media only screen and (max-width: 600px) {
            .container {
                width: 100% !important;
            }
        }
        .datos_user{
            padding: 10px;
            margin: 30px 0; 
            background-color: #f4f4f7; 
            border-radius: 5px;
        }
        .datos_user ul{
            padding: 0 10px;
            list-style-type: none;
        }
        .datos_user ul li.titulo{
            padding: 10px 5px;
            font-size: 14px;
            font-weight: bold;
            margin: 20px 0 0 0;
        }
        .datos_user ul li{
            padding: 5px;
        }
    </style>
</head>
<body>
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f4f4f7; padding: 20px;">
        <tr>
            <td align="center">
                <table class="container" cellpadding="0" cellspacing="0" border="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden;">
                    <!-- Cabecera / Logo -->
                    <tr>
                        <td style="padding: 0; text-align: center; background-color: #222b35;">
                            <img src="'.RAIZ_WEB.'/assets/images/FactuMarc-email.png" style="width: 100%">
                        </td>
                    </tr>
                    
                    <!-- Cuerpo del Mensaje -->
                    <tr>
                        <td style="padding: 35px;">
                            <h2 style="margin-top: 0; color: #333333; font-size: 19px; font-weight: bold; text-align: left;">
                                Hola '.$datos['nombre'].':
                            </h2>
                            <p style="margin-top: 0; color: #51545e; font-size: 16px; line-height: 1.625; text-align: left;">
                                <p>Bienvenido a FactuMarc! Nuestro gestor de facturas verificables con la sede electrónica de la AEAT te pondrá las cosas muy fáciles a la hora de generar facturas para tus clientes y a la vez estar al día con las comunicaciones de las mismas con Hacienda.</p>
                                <p>A continuación te mostramos tus datos de usuario para entrar a nuestra plataforma:</p>
                                
                                <div class="datos_user">
                                <ul>
                                    <li class="titulo">DATOS DE REGISTRO:<hr></li>
                                    <li><b>Fecha de alta:</b> '. date("d/m/Y", strtotime($datos['fechaAlta'])).'</li>
                                    <li><b>Periodo contratado:</b> '.$datos['periodoContratado'].' meses</li>
                                    <li><b>Licencias de usuario:</b> '.$datos['licenciasContratadas'].' licencias</li>
                                    <li><b>Cuota:</b> '.$datos['cuota'].'€/mes</li>
                                    <li></li>

                                    <li class="titulo">DATOS DE CLIENTE:<hr></li>
                                    <li><b>Nombre:</b> '.$datos['nombre'].'</li>
                                    <li><b>Email:</b> '.$datos['email'].'</li>
                                    <li><b>Teléfono:</b> '.$datos['telefono'].'</li>
                                    <li></li>
                                    
                                    <li class="titulo">DATOS DE ACCESO:<hr></li>
                                    <li><b>Usuario:</b> '.$datos['user'].'</li>
                                    <li><b>Password:</b> '.$passSinCifrar.'</li>
                                    <li></li>
                                </ul>
                            </div>
                            <p>Recuerda que debes completar todos tus datos de usuario, fiscales y añadir tu certificado electrónico para poder empezar a crear clientes y facturas.</p>
                            <p>Ya puedes entrar en el gestor de facturas Factumarc, tu facturación inteligente, 100% compatible con Verifactu y la AEAT.</p>
                            <p align="center"><a href="https://gestor.factumarc.es" target="_blank" class="button" style="color: #ffffff; font-weight: bold;">Pincha aquí para acceder.</a></p>
                            <p>&nbsp;</p>
                            <p>
                                Gracias,<br>El equipo de FactuMarc
                            </p>
                        </td>
                    </tr>
                </table>
                
                <!-- Footer -->
                <table cellpadding="0" cellspacing="0" border="0" style="width: 100%; max-width: 600px; margin: 0 auto; text-align: center;">
                    <tr>
                        <td style="padding: 30px; color: #949494; font-size: 12px;">
                            <p>© 2026 FactuMarc S.A. Todos los derechos reservados.</p>
                            <p>Calle Joaquín Orozco 11, 1ºD - 03006 Alicante (España).</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';

        $this->load->library('email');

        $config['protocol'] = 'smtp';
        $config['smtp_host'] = 'smtp.dondominio.com'; // Ejemplo con Gmail
        $config['smtp_port'] = '587';
        $config['smtp_user'] = 'no-reply@factumarc.es';
        $config['smtp_pass'] = 'OR,lv5BfW]GYyq';
        $config['mailtype'] = 'html';
        $config['charset'] = 'utf-8';
        $config['newline'] = '<br />';

        $this->email->initialize($config);

        $this->email->from('no-reply@factumarc.es', 'FactuMarc');
        $this->email->to($datos['email']);
        $this->email->subject('Alta de nuevo usuario FactuMarc');
        $this->email->message($contenido);
        ;

        if ($this->email->send()) {
            $mensaje="Correo enviado";
            $arrayDevolver["estado"] = "OK";
        } else {
            $mensaje=$this->email->print_debugger();
            $arrayDevolver["estado"] = "KO";
            $arrayDevolver["mensaje"] = $mensaje;
        }


        }
        return $arrayDevolver;

    }

 
    public function borrarUsuario($idUsuarioCifrado = 0)
    {

        $arrayDevolver["estado"] = "KO";
        $clave_cifrado=$this->session->userdata("usuario")["clave_cifrado"];
        $idUsuario=descifrarAES($idUsuarioCifrado, $clave_cifrado);

        if ($idUsuario != 0)
        {
            $this->db->where("id", $idUsuario);
            $this->db->delete("usuarios");


            if ($this->db->affected_rows() > 0){
                $arrayDevolver["estado"] = "OK";
            }
           
        }
        
        return $arrayDevolver;

    }

    public function dameLicenciasUsadas(){

        $idUsuarioSesion = $this->session->userdata("usuario")["id"];

        $sqlCuantasLicencias = "SELECT count(*) AS cantidad FROM usuarios WHERE usuarioDe='" . $idUsuarioSesion . "'";
        $resultado = $this->db->query($sqlCuantasLicencias)->row_array();
        $cantidadLicencias = $resultado["cantidad"];

        return $cantidadLicencias;

    }

    public function dameLicenciasContratadas(){

        $idUsuarioSesion = $this->session->userdata("usuario")["id"];

        $sqlCuantasLicencias = "SELECT licenciasContratadas FROM usuarios WHERE id='" . $idUsuarioSesion . "'";
        $resultado = $this->db->query($sqlCuantasLicencias)->row_array();
        $licenciasContratadas = $resultado["licenciasContratadas"];

        return $licenciasContratadas;

    }

 


}