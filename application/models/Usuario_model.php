<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class usuario_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }


    //comprubea el acceso del usuario
    public function comprobarAcceso($datos) {

        $user=addslashes(trim($datos['user']));
        $pass=addslashes(trim($datos['pass']));

        if($user!='' && $pass!=''){

            $sql = "select * from usuarios where user='".$user."'";
            

            $query = $this->db->query($sql)->result_array();
            
            $passBDD=descifrarAES($query[0]["pass"]);
            $userDBB=$query[0]["user"];

            if($user!='' && $pass!='' && $pass==$passBDD && $user==$userDBB){

                if($query[0]["pass_cert"]!="" && $query[0]["certificado"]!=""){
                    $pass_cert=descifrarAES($query[0]["pass_cert"]);
                }else
                    $pass_cert="";

                $session_actual = $this->session->userdata('usuario');

                $datos_nuevos = array(
                    'id' => $query[0]["id"],
                    'usuario' => $query[0]["user"],
                    'nombre' => $query[0]["nombre"],
                    'email' => $query[0]["email"],
                    'telefono' => $query[0]["telefono"],
                    'cif' => $query[0]["cif"],
                    'rol' => $query[0]["rol"],
                    'limiteUsuarios' => $query[0]["limiteUsuarios"],
                    'fecha' => date('d/m/Y H:i:s'),
                    'urlFotoPerfil' => $query[0]["urlFotoPerfil"],
                    'trabajarComo' => "",
                    'trabajarComoNombre' => "",
                    'sistema' => $query[0]["sistema"],
                    'certificado' => $query[0]["certificado"],
                    'pass_cert' => $pass_cert,
                    'p1' => $query[0]["p1"],
                    'p2' => $query[0]["p2"],
                    'p3' => $query[0]["p3"],
                    'activo' => $query[0]["activo"],
                    'sistema' => $query[0]["sistema"],
                    'idUsuarioOriginal' => "",
                    'hostname' => $this->session->userdata('usuario')['hostname'],
                    'username' => $this->session->userdata('usuario')['username'],
                    'password' => $this->session->userdata('usuario')['password'],
                    'database' => $this->session->userdata('usuario')['database']
                );

                // Guardamos de nuevo
                $this->session->set_userdata('usuario', $datos_nuevos);

                return $query;
            }
            else{
                $this->session->unset_userdata('usuario');
                return 0;
            }
        }
        else{
            $this->session->unset_userdata('usuario');
            return 0;
        }
        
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

        // Esto es para los roles que son asesoria y están en el listado trabajar como
        if ( isset($this->session->userdata('usuario')['rol']) && trim($this->session->userdata('usuario')['rol'])== "asesoria" &&
             isset($datosDatatable["trabajarcomo"]) && $datosDatatable["trabajarcomo"]== 1) { // Esta variable llega a 1 cuando mostramos el paginado de usuario desde la vista de trabajarcomo
                $condicionUsuariosTrabajarComo='and usuarioDe="'.$this->session->userdata('usuario')['id'].'"';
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

        if(isset($datos['licencia'])){
            unset($datos['licencia']);
        } 

        $vengo = '';
         if(isset($datos['vengo'])){
            $vengo = $datos['vengo'];
            unset($datos['vengo']);
        } 

        if ($datos["id"] == "" || $vengo!='') //Inserción
        {   
            //if( (dameLicenciasContratadas()-dameLicenciasUsadas()) > 0 ){ // Si aun le quedan licencias entonces podrá crear el nuevo usuario

                $datos['usuarioDe'] = $this->session->userdata("usuario")["id"];
                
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
                            <p>Ya puedes entrar en el gestor de facturas Factumarc, tu facturación inteligente, 100% compatible con Verifactu y la AEAT. <a href="https://gestor.factumarc.es" target="_blank" class="button" style="color: #ffffff; font-weight: bold;">Pincha aquí para acceder.</a></p>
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

 //comprubea el acceso del usuario
    public function recuperarPass($datos) {

        $this->load->database('default'); 
        $arrayDevolver["estado"] = "KO";
        $email_usuario=addslashes(trim($datos['email']));

        if($email_usuario!=''){

            $sql = "SELECT * from usuarios WHERE email = '" . $email_usuario . "'";// and (rol='administrador' or rol='asesoria')";
            $resultado = $this->db->query($sql);

            if ($resultado->num_rows() > 0){

                $filaUsuario=$resultado->result_array();
                $nombre=$filaUsuario[0]['nombre'];
                $idCifrada=cifrarAES($filaUsuario[0]['id']); 
                $urlRecuperar=RAIZ_WEB."/recuperarContrasena/?user=".$idCifrada;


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
                                                Hola, '.$nombre.':
                                            </h2>
                                            <p style="margin-top: 0; color: #51545e; font-size: 16px; line-height: 1.625; text-align: left;">
                                                Recibimos una solicitud para restablecer la contraseña de tu cuenta. Si no hiciste esta solicitud, simplemente puedes ignorar este correo electrónico. De lo contrario, puedes restablecer tu contraseña haciendo clic en el botón de abajo:
                                            </p>
                                            
                                            <!-- Botón CTA -->
                                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin: 30px 0; text-align: center;">
                                                <tr>
                                                    <td align="center">
                                                        <a href="'.$urlRecuperar.'" class="button" style="color: #ffffff; font-weight: bold;">
                                                            Restablecer mi contraseña
                                                        </a>
                                                    </td>
                                                </tr>
                                            </table>
                                            
                                            <p style="margin-top: 0; color: #51545e; font-size: 16px; line-height: 1.625; text-align: left;">
                                                Por seguridad, este enlace caducará en 60 minutos.
                                            </p>
                                            
                                            <p style="margin-top: 0; color: #51545e; font-size: 16px; line-height: 1.625; text-align: left;">
                                                Gracias,<br>El equipo de FactuMarc
                                            </p>
                                            
                                            <!-- Fallback Link -->
                                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top: 1px solid #e8e8e8; margin-top: 25px; padding-top: 25px;">
                                                <tr>
                                                    <td>
                                                        <p style="color: #51545e; font-size: 12px; line-height: 1.625;">
                                                            Si tienes problemas con el botón de arriba, copia y pega la siguiente URL en tu navegador:
                                                            <br>
                                                            <span style="color: #3869d4; word-break: break-all;">'.$urlRecuperar.'</span>
                                                        </p>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                                
                                <!-- Footer -->
                                <table cellpadding="0" cellspacing="0" border="0" style="width: 100%; max-width: 600px; margin: 0 auto; text-align: center;">
                                    <tr>
                                        <td style="padding: 30px; color: #949494; font-size: 12px;">
                                            <p>© 2023 FactuMarc S.A. Todos los derechos reservados.</p>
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
                $config['smtp_crypto']  = 'tls';
                $config['mailtype'] = 'html';
                $config['charset'] = 'utf-8';
                $config['newline'] = '"\r\n"';

                $this->email->initialize($config);

                $this->email->from('no-reply@factumarc.es', 'FactuMarc');
                $this->email->to($email_usuario);
                $this->email->subject('Recuperación de contraseña');
                $this->email->message($contenido);
                

                if ($this->email->send()) {
                    $arrayDevolver["mensaje"]="Correo enviado";
                    $arrayDevolver["estado"] = "OK";
                } else {
                    $arrayDevolver["mensaje"]=$this->email->print_debugger();
                    $arrayDevolver["estado"] = "KO";
                } 

            }else{
                    $arrayDevolver["estado"] = "KO";
                    $arrayDevolver["mensaje"] = "El email ".$email_usuario." no existe en nuestra base de datos. Prueba con otro diferente.";
            }

        }
        
    }

    public function guardarPreferencias($datos)
    {
        $arrayDevolver["estado"] = "KO";
        $arrayDevolver["error"] = "";

        $idUsuario = $this->session->userdata('usuario')['id'];
        unset($datos['id']);

        $passCifrado=cifrarAES($datos['pass']);
        $datos['pass']=$passCifrado;
        $datos['p1']="1";

        $usuario = $this->session->userdata('usuario');
        $usuario['nombre'] = $datos['nombre']; 
        $usuario['p1'] = $datos['p1']; 
        $this->session->set_userdata('usuario', $usuario);

        $this->db->where("id", $idUsuario);
        $this->db->update("usuarios", $datos);

        //ACTIVO EL USUARIO SI YA TIENE LOS 3 PASOS COMPLETADOS
        $sql = "SELECT * from usuarios WHERE id = '" . $idUsuario . "'";
        $resultado = $this->db->query($sql)->result_array();

        if($resultado[0]['p1']==1 && $resultado[0]['p2']==1 && $resultado[0]['p3']==1){
            $datos_activo['activo']="1";
            $this->db->where("id", $idUsuario);
            $this->db->update("usuarios", $datos_activo);
            
            $usuario = $this->session->userdata('usuario');
            $usuario['activo'] = "1";
            $this->session->set_userdata('usuario', $usuario);
        }

        //Por defecto, MySQL no realiza una actualización si los datos que envías son exactamente iguales a los que ya existen en la fila.
        //Si intentas hacer un UPDATE con los mismos valores, MySQL devuelve un valor de 0 filas afectadas
            
        $arrayDevolver["idDeUsuarioInsertado"] = 0;
        $arrayDevolver["estado"] = "OK";

        return $arrayDevolver;

    }

    public function guardarConfiguracionfacturas($datos)
    {
        $arrayDevolver["estado"] = "KO";
        $arrayDevolver["error"] = "";

        $idUsuario = $this->session->userdata('usuario')['id'];
        unset($datos['id']);

        $sql = "SELECT * from usuarios WHERE id = '" . $idUsuario . "'";
        $resultado = $this->db->query($sql)->result_array();

        if($datos['logo']!=$resultado[0]['logo'] && $resultado[0]['logo']!=""){
            $logo_guardado=$_SERVER['DOCUMENT_ROOT']."/uploads/logotipos/".$resultado[0]['logo'];
            if(file_exists($logo_guardado))
                unlink($logo_guardado);
        }
        $datos['p2']="1";
        $this->db->where("id", $idUsuario);
        $this->db->update("usuarios", $datos);

        $usuario = $this->session->userdata('usuario');
        $usuario['p2'] = $datos['p2']; 
        $this->session->set_userdata('usuario', $usuario);


        //ACTIVO EL USUARIO SI YA TIENE LOS 3 PASOS COMPLETADOS
        $sql = "SELECT * from usuarios WHERE id = '" . $idUsuario . "'";
        $resultado = $this->db->query($sql)->result_array();

        if($resultado[0]['p1']==1 && $resultado[0]['p2']==1 && $resultado[0]['p3']==1){
            $datos_activo['activo']="1";
            $this->db->where("id", $idUsuario);
            $this->db->update("usuarios", $datos_activo);
            
            $usuario = $this->session->userdata('usuario');
            $usuario['activo'] = "1";
            $this->session->set_userdata('usuario', $usuario);
        }

        $arrayDevolver["idDeUsuarioInsertado"] = 0;
        $arrayDevolver["estado"] = "OK";

        return $arrayDevolver;

    }

    


    public function guardarCertificado($datos)
    {

        /*$configPath = APPPATH . 'config/openssl_legacy.cnf';
        putenv("OPENSSL_CONF=$configPath");*/
        
        $arrayDevolver["estado"] = "KO";
        $arrayDevolver["error"] = "";

        $idUsuario = $this->session->userdata('usuario')['id'];
        unset($datos['id']);

        $sql = "SELECT * from usuarios WHERE id = '" . $idUsuario . "'";
        $resultado = $this->db->query($sql)->result_array();

        // SISTEMA VERIFACTU CON CERTIFICADO Y CONTRASEÑA    SISTEMA=1

        if($datos['sistema']=="1"){

                if($datos['certificado']!=$resultado[0]['certificado'] && $resultado[0]['certificado']!=""){
                    $certificado_guardado="uploads/certificados/".$resultado[0]['certificado'];
                    if(file_exists($certificado_guardado)){
                        unlink($certificado_guardado);
                    }
                }
                

                // TRANSFORMAMOS EL ARCHIVO A .PEM EN CASO DE QUE SEA .P12 
                $error_certificado=0;

                $tipo_archivo=substr($datos['certificado'], -4);
                $p12File = "uploads/certificados/".$datos['certificado'];

                if(($tipo_archivo==".p12" || $tipo_archivo==".pfx") && file_exists($p12File)){

                // Configuración
                    $password = $datos['pass_cert']; // Si no tiene, usa una cadena vacía ''
                    $nombre_archivo_cert= substr($datos['certificado'], 0, -4);
                    $outputPemFile = $nombre_archivo_cert.'.pem';
                    $destPem = "uploads/certificados/".$outputPemFile;
                     
                    // 1. Leer el contenido del archivo .p12
                    $p12Content = file_get_contents($p12File);
                    if (!$p12Content) {
                        unlink($p12File);
                        $error_certificado=1;
                    }

                    // 2. Parsear el archivo PKCS#12
                    $certs = [];
                    //echo OPENSSL_VERSION_TEXT;
                    //var_dump(getenv('OPENSSL_CONF'));
                    // Si el error contiene 'mac' es que el archivo es un P12 bien formado
                    if (openssl_pkcs12_read($p12Content, $certs, $password)) {                
                        // $certs ahora es un array que contiene:
                        // ['cert'] -> El certificado principal
                        // ['pkey'] -> La clave privada
                        // ['extracerts'] -> Certificados intermedios (si existen)

                        $pemData = "";

                        // Agregar la Clave Privada al contenido PEM
                        $pemData .= $certs['pkey'] . "\n";

                        // Agregar el Certificado al contenido PEM
                        $pemData .= $certs['cert'] . "\n";

                        // Agregar certificados adicionales (cadena de confianza) si existen
                        if (!empty($certs['extracerts'])) {
                            foreach ($certs['extracerts'] as $extra) {
                                $pemData .= $extra . "\n";
                            }
                        }

                        // 3. Guardar el resultado en un archivo .pem
                        if (file_put_contents($destPem, $pemData)) {
                            $datos['certificado']=$outputPemFile;
                            //file_put_contents($destPem, $pemData);
                            //print_r("Leo el certificado .p12. Password: ".$password." - ".$p12File." - ".$p12Content);
                            unlink($p12File);

                        } else {
                            unlink($p12File);
                            $error_certificado=1;
                            
                            //echo "Error al guardar el archivo .pem";
                            
                        }

                    } else {
                        $new_p12Content=openssl_x509_parse($p12Content);
                        //print_r(" --- ".$new_p12Content." --- ");
                        if($new_p12Content)
                            print_r("openssl_x509_parse --> FUNCIONA!!!");
                        else{
                            unlink($p12File);
                            $error_certificado=1;
                            $error = openssl_error_string();
                            if (strpos($error, 'unsupported') !== false) {
                                echo "El problema es que el certificado usa cifrado antiguo (Legacy).".$p12Content."<br>".$password.$error . PHP_EOL;
                        }


                        //print_r("error, no puedo leer el certificado .p12. Password: ".$password." - ".$p12File." - ".$p12Content);
                           // die();
                        // Si falla, mostramos el error de OpenSSL (ej: contraseña incorrecta)
                        echo "Error al leer el certificado: " . openssl_error_string();
                        }
                    }
                    // FIN TRANSFORMACIÓN 
                }



                if($error_certificado==0){

                    $pass_certCifrado=cifrarAES($datos['pass_cert']);
                    $datos['pass_cert']=$pass_certCifrado;
                    $datos['p3']="1";

                    $usuario = $this->session->userdata('usuario');
                    $usuario['certificado'] = $datos['certificado']; 
                    $usuario['pass_cert'] = $datos['pass_cert']; 
                    $usuario['p3'] = $datos['p3']; 
                    $usuario['sistema'] = $datos['sistema']; 
                    $this->session->set_userdata('usuario', $usuario);

                    $this->db->where("id", $idUsuario);
                    $this->db->update("usuarios", $datos);

                    //ACTIVO EL USUARIO SI YA TIENE LOS 3 PASOS COMPLETADOS
                    $sql = "SELECT * from usuarios WHERE id = '" . $idUsuario . "'";
                    $resultado = $this->db->query($sql)->result_array();

                    if($resultado[0]['p1']==1 && $resultado[0]['p2']==1 && $resultado[0]['p3']==1){
                        $datos_activo['activo']="1";
                        $this->db->where("id", $idUsuario);
                        $this->db->update("usuarios", $datos_activo);
                        
                        $usuario = $this->session->userdata('usuario');
                        $usuario['activo'] = "1";
                        $this->session->set_userdata('usuario', $usuario);
                    }           
                    
                    //Por defecto, MySQL no realiza una actualización si los datos que envías son exactamente iguales a los que ya existen en la fila.
                    //Si intentas hacer un UPDATE con los mismos valores, MySQL devuelve un valor de 0 filas afectadas
                    
                    //if ($this->db->affected_rows() > 0)
                    //{
                        $arrayDevolver["idDeUsuarioInsertado"] = 0;
                        $arrayDevolver["estado"] = "OK";
                    //}
                }else{
                        $arrayDevolver["idDeUsuarioInsertado"] = 0;
                        $arrayDevolver["estado"] = "KO_CERT";
                        $arrayDevolver["error"] = "El certificado no es válido";
                }
        }else{
                //SISTEMA NO VERIFACTU   SISTEMA=2

                    // SI VIENE DEL SISTEMA VERIFACTU Y QUIERE PASARSE AL NO VERIFACTU NO TIENE QUE TENER NINGUNA FACTURA EN EL AÑO EN CURSO
                    if($datos['sistema']=="2" && $resultado[0]['sistema']==1){
                        $sql = "SELECT count(id) as numRegistros from registros WHERE id_usuario = '" . $idUsuario . "' and fechaRegistro like '".date('Y')."-%'";
                        $resultado = $this->db->query($sql)->result_array();
                        if($resultado[0]['numRegistros']>0){    

                            $arrayDevolver["error"] = "No puede cambiar a sistema NO VERIFACTU haste finalizar el año en vigor";
                            $arrayDevolver["estado"] = "KO";

                        }else{

                            if($resultado[0]['certificado']!=""){
                                $certificado_guardado="uploads/certificados/".$resultado[0]['certificado'];
                                if(file_exists($certificado_guardado)){
                                    unlink($certificado_guardado);
                                }
                            }
                            
                            $datos['p3']=1;
                            $usuario = $this->session->userdata('usuario');
                            $usuario['p3'] = $datos['p3']; 
                            $usuario['sistema'] = $datos['sistema']; 
                            $this->session->set_userdata('usuario', $usuario);

                            $datos['certificado'] = ""; 
                            $datos['pass_cert'] = ""; 
                            $this->db->where("id", $idUsuario);
                            $this->db->update("usuarios", $datos);

                            //ACTIVO EL USUARIO SI YA TIENE LOS 3 PASOS COMPLETADOS
                            $sql = "SELECT * from usuarios WHERE id = '" . $idUsuario . "'";
                            $resultado = $this->db->query($sql)->result_array();

                            if($resultado[0]['p1']==1 && $resultado[0]['p2']==1 && $resultado[0]['p3']==1){
                                $datos_activo['activo']="1";
                                $this->db->where("id", $idUsuario);
                                $this->db->update("usuarios", $datos_activo);
                                
                                $usuario = $this->session->userdata('usuario');
                                $usuario['activo'] = "1";
                                $this->session->set_userdata('usuario', $usuario);
                            }           
                            
                            //Por defecto, MySQL no realiza una actualización si los datos que envías son exactamente iguales a los que ya existen en la fila.
                            //Si intentas hacer un UPDATE con los mismos valores, MySQL devuelve un valor de 0 filas afectadas
                            
                            //if ($this->db->affected_rows() > 0)
                            //{
                                $arrayDevolver["idDeUsuarioInsertado"] = 0;
                                $arrayDevolver["estado"] = "OK";
                        }
                    }

        }
        return $arrayDevolver;

    }

    public function borrarUsuario($idUsuarioCifrado = 0)
    {

        $arrayDevolver["estado"] = "KO";
        $idUsuario=descifrarAES($idUsuarioCifrado);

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

    public function trabajarcomoUsuario($idUsuarioCifrado = 0)
    {
        $idUsuarioOriginal = $this->session->userdata("usuario")["id"];
        $arrayDevolver["estado"] = "KO";
        if ($idUsuarioCifrado != '')
        {
            $idUsuario=descifrarAES($idUsuarioCifrado);
            
            $sql = "SELECT * from usuarios where id='$idUsuario'";
            
            $query = $this->db->query($sql)->result_array();
            $sess_array = array(
                    'id' => $query[0]["id"],
                    'usuario' => $query[0]["user"],
                    'nombre' => $query[0]["nombre"],
                    'email' => $query[0]["email"],
                    'telefono' => $query[0]["telefono"],
                    'cif' =>$query[0]["cif"],
                    'rol' => $query[0]["rol"],
                    'limiteUsuarios' => $query[0]["limiteUsuarios"],
                    'certificado' => $query[0]["certificado"],
                    'pass_cert' => $query[0]["pass_cert"],
                    'p1' => $query[0]["p1"],
                    'p2' => $query[0]["p2"],
                    'p3' => $query[0]["p3"],
                    'activo' => $query[0]["activo"],
                    'sistema' => $query[0]["sistema"],
                    'fecha' => $query[0]["fechaAlta"],
                    'urlFotoPerfil' => $query[0]["urlFotoPerfil"],
                    'idUsuarioOriginal' => $idUsuarioOriginal,
                    'hostname' => $this->session->userdata('usuario')['hostname'],
                    'username' => $this->session->userdata('usuario')['username'],
                    'password' => $this->session->userdata('usuario')['password'],
                    'database' => $this->session->userdata('usuario')['database']
                );

            $this->session->set_userdata('usuario', $sess_array);

            $arrayDevolver["estado"] = "OK";
            
        }
        
        return $arrayDevolver;

    }

     public function volverUsuarioOriginal(){
     
        $idUsuarioOriginal = $this->session->userdata("usuario")["idUsuarioOriginal"];
        
        $arrayDevolver["estado"] = "KO";
        if ($idUsuarioOriginal != '')
        {
            
            $sql = "SELECT * from usuarios where id='$idUsuarioOriginal'";
            
            $query = $this->db->query($sql)->result_array();
            $sess_array = array(
                    'id' => $query[0]["id"],
                    'usuario' => $query[0]["user"],
                    'nombre' => $query[0]["nombre"],
                    'email' => $query[0]["email"],
                    'telefono' => $query[0]["telefono"],
                    'cif' =>$query[0]["cif"],
                    'rol' => $query[0]["rol"],
                    'limiteUsuarios' => $query[0]["limiteUsuarios"],
                    'certificado' => $query[0]["certificado"],
                    'pass_cert' => $query[0]["pass_cert"],
                    'p1' => $query[0]["p1"],
                    'p2' => $query[0]["p2"],
                    'p3' => $query[0]["p3"],
                    'activo' => $query[0]["activo"],
                    'sistema' => $query[0]["sistema"],
                    'fecha' => $query[0]["fechaAlta"],
                    'urlFotoPerfil' => $query[0]["urlFotoPerfil"],
                    'idUsuarioOriginal' => "",
                    'hostname' => $this->session->userdata('usuario')['hostname'],
                    'username' => $this->session->userdata('usuario')['username'],
                    'password' => $this->session->userdata('usuario')['password'],
                    'database' => $this->session->userdata('usuario')['database']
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
        
        $sql = "SELECT count(*) as cantidad from usuarios where email='$emailRepetido' AND id!='$id'";
        
        $query = $this->db->query($sql)->result_array();
        
        if($query[0]["cantidad"]>0){
            $arrayDevolver["estado"] = "KO";
            $arrayDevolver["mensaje"] = "Ya existe un cliente con ese email";
        }
        
        
        return $arrayDevolver;
    }



}