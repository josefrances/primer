<?php



//carga vistas plantilla general.
function cargaVistas($principal, $datos = "")
{

    $ci = & get_instance();

    $usuario = $ci->session->userdata("usuario");
    //$usuario["datos_config"] = $ci->session->userdata("datos_config");
    //$usuario["permisos_global"] = $ci->session->userdata("permisos_global");
    //$usuario["lenguajes"] = $ci->Lenguaje_model->dameLenguajes();

    /*
    $usuario["notificacionesNoVistas"] = array();

    if (isset($usuario["id"]) > 0)
    {
        $usuario["notificacionesNoVistas"] = $ci->Notificaciones_model->dameNotificacionesNoVistas($usuario["id"]);

        $ci->Inventario_model->rechazaSolicitudesPasadas();
    }

    if (!isset($_SESSION["mostrarAvisosNotificaciones"]))
    {
        $_SESSION["mostrarAvisosNotificaciones"] = $ci->Notificaciones_model->revisaExistenciaNotificaciones();
    }
    */

    $cabecera = $ci->load->view('comun/cabecera', $usuario, true);
    $menu = $ci->load->view('comun/menu', $usuario, true);
    $topHeader = $ci->load->view('comun/topHeader', $usuario, true);
    $sidebar = $ci->load->view('comun/sidebar', $usuario, true);
    $footer = $ci->load->view('comun/footer', $usuario, true);
    $abajo = $ci->load->view('comun/abajo', $usuario, true);

    $data["cabecera"] = $cabecera;
    $data["menu"] = $menu;
    $data["topHeader"] = $topHeader;
    $data["sidebar"] = $sidebar;
    $data["footer"] = $footer;
    $data["abajo"] = $abajo;

    if (is_array($datos)) {
        foreach ($datos as $key => $value){
            $data[$key] = $value;
        }
    }

    $ci->load->view($principal, $data);

}


function darVueltaFecha($fecha)
{

    $fecha = explode('-', $fecha);
    return $fecha[2]."-".$fecha[1]."-".$fecha[0];

}

function darVueltaFecha_TimeStamp($fecha)
{

    $fechaTimeStamp = explode(' ', $fecha);
    $fecha = explode('-', $fechaTimeStamp[0]);
    return $fecha[2]."/".$fecha[1]."/".$fecha[0]." a las ".$fechaTimeStamp[1];

}
function damePeriodo($fecha){ // ENTRA FECHA EN FORMATO d-m-Y

    $fecha = explode('-', $fecha);
    return $fecha[1]."-".$fecha[2];
    
}

function cambiaf_a_normal($fecha){ 
    if($fecha!=""){
        $mifecha = explode('-', $fecha);
        $lafecha=$mifecha[2]."/".$mifecha[1]."/".$mifecha[0]; 
    }else{
        $lafecha="";
    }
    return $lafecha; 
}

function randomPassword()
{
    $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
    $pass = array(); //remember to declare $pass as an array
    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
    for ($i = 0; $i < 8; $i++)
    {
        $n = rand(0, $alphaLength);
        $pass[] = $alphabet[$n];
    }
    return implode($pass); //turn the array into a string

}

function checkFotoPerfil($url)
{
    if (!strpos($url, "assets/pages/media/fotosPerfil/"))
    {
        $url = "assets/pages/media/fotosPerfil/" . $url;
    }

    if (is_file("./" . $url) === FALSE)
        $url = "/assets/pages/media/pages/avatar.png";

    return base_url() . $url;

}


function dameDiferenciaTiempo($fecha)
{
    $devolver = "";

    $fechaActual = time();
    $fechaDada = strtotime($fecha);

    $segundos = $fechaActual - $fechaDada;

    $d = floor($segundos / 86400);
    $h = floor($segundos % 86400 / 3600);
    $m = floor($segundos % 86400 % 3600 / 60);

    if ($d != 0)
    {
        $devolver = $d . " días";
    }
    else if ($h != 0)
    {
        $devolver = $h . " horas";
    }
    else if ($m != 0)
    {
        $devolver = $m . " minutos";
    }
    else
    {

        $devolver = "Justo ahora";
    }



    return $devolver;

}

function subirFicheros($ruta, $ficheros, $arrayExtensiones = array())
{
    $devolver["estado"] = "OK";
    $devolver["error"] = "";
    $devolver["ficheros"] = array();

    foreach ($ficheros as $nombreInput => $propiedades)
    {

        if (is_array($propiedades["name"]))
        {
            for ($i = 0; $i < count($propiedades["name"]); $i++)
            {
                $ext = pathinfo($propiedades["name"][$i], PATHINFO_EXTENSION);

                if (count($arrayExtensiones) > 0 && !in_array(strtolower($ext), $arrayExtensiones))
                {

                    $devolver["estado"] = "KO";
                    $devolver["error"] = "El formato del archivo " . $propiedades["name"][$i] . " no está admitido";
                }
            }

            if ($devolver["estado"] == "OK")
            {
                for ($i = 0; $i < count($propiedades["name"]); $i++)
                {

                    $ext = pathinfo($propiedades["name"][$i], PATHINFO_EXTENSION);

                    $nombreDocumento = time() . "-" . mt_rand(0, 999) . "-" . mt_rand(0, 999) . "." . $ext;

                    if (move_uploaded_file($propiedades["tmp_name"][$i], $ruta . "/" . $nombreDocumento))
                    {
                        $devolver["ficheros"][] = $nombreDocumento;
                    }
                }
            }
        }
        else
        {
            $ext = pathinfo($propiedades["name"], PATHINFO_EXTENSION);

            $nombreDocumento = time() . "-" . mt_rand(0, 999) . "-" . mt_rand(0, 999) . "." . $ext;

            if (count($arrayExtensiones) > 0 && !in_array(strtolower($ext), $arrayExtensiones))
            {

                $devolver["estado"] = "KO";
                $devolver["error"] = "El formato del archivo " . $propiedades["name"] . " no está admitido";
            }
            else
            {
                if (move_uploaded_file($propiedades["tmp_name"], $ruta . "/" . $nombreDocumento))
                {
                    $devolver["ficheros"][] = $nombreDocumento;
                }
            }
        }
    }


    return $devolver;

}

function recortaImagen($datos)
{
    $ext = '';
    $jpeg_quality = 100;

    $data = $datos['srcImagen'];
    $pos = strpos($data, ';');
    $type = explode(':', substr($data, 0, $pos))[1];

    $type = explode('/', $type);


    if (isset($type[1]))
    {
        if ($type[1] == 'jpeg' || $type[1] == 'jpg')
        {
            $ext = 'jpg';
            $img_r = imagecreatefromjpeg($datos['srcImagen']);
        }
        else
        {
            $ext = $type[1];
            $img_r = imagecreatefrompng($datos['srcImagen']);
        }
    }


    $dst_r = ImageCreateTrueColor($datos['w'], $datos['h']);

    imagecopyresampled($dst_r, $img_r, 0, 0, $datos['x'], $datos['y'], $datos['w'], $datos['h'], $datos['w'], $datos['h']);

    ob_clean();
    //header('Content-type: image/jpeg');




    if ($ext != '')
    {
        $nombreFichero = time() . "-" . mt_rand(0, 999) . "." . $ext;
        imagejpeg($dst_r, 'assets/pages/media/fotosPerfil/' . $nombreFichero, $jpeg_quality);

        return $nombreFichero;
    }

    return '';

}

function getRealIP() {

    if (!empty($_SERVER['HTTP_CLIENT_IP']))
        return $_SERVER['HTTP_CLIENT_IP'];
       
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
   
    return $_SERVER['REMOTE_ADDR'];

}




// Función para cifrar un texto en AES 256 CBC con clave y vector de inicialización
function cifrarAES($data) {
    $metodo = 'aes-256-cbc';
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($metodo));
    $cifrado = openssl_encrypt($data, $metodo, CLAVE_HASH, OPENSSL_RAW_DATA, $iv);
    // Unimos IV + Data y codificamos una sola vez a Base64
    return base64_encode($iv . $cifrado);
}

// Función para descifrar un texto cifrado en AES 256 CBC con clave y vector de inicialización
function descifrarAES($textoCifradoBase64) {
    $metodo = 'aes-256-cbc';
    $textoCifradoBase64=str_replace(" ", "+", $textoCifradoBase64);
    $datosPuros = base64_decode($textoCifradoBase64);
    $iv_length = openssl_cipher_iv_length($metodo); // Para aes-256-cbc es 16
    $iv = substr($datosPuros, 0, $iv_length);
    $data_cifrada = substr($datosPuros, $iv_length);
    $cadena_descifrada = openssl_decrypt($data_cifrada, $metodo, CLAVE_HASH, OPENSSL_RAW_DATA, $iv);
    return $cadena_descifrada;
}

function caducidadLicencia(){

    $ci = & get_instance();
    $usuario = $ci->session->userdata("usuario");
    
    if($usuario["idUsuarioOriginal"]!="")
        $usuarioSesion =$usuario["idUsuarioOriginal"];
    else
        $usuarioSesion = $usuario["id"];
    $sql = "select * from usuarios where id='".$usuarioSesion."'";

    $query = $ci->db->query($sql)->result_array();
    $fechaC = date('Y-m-d', strtotime($query[0]['fechaAlta'] . ' +'.$query[0]['periodoContratado'].' month'));
    $fechaAlta = new DateTime($query[0]['fechaAlta']);
    $fechaA = date('Y-m-d');
    $fechaCaducidad = new DateTime($fechaC);
    $fechaActual = new DateTime($fechaA);
    
    // Calcula la diferencia
    $diferencia = $fechaActual->diff($fechaCaducidad);
    $diasDiferencia = $diferencia->days;
 
    if($diasDiferencia>30){
        echo '<div id="renovacion_verde">
                <p>Tu licencia de uso caduca el día '.cambiaf_a_normal($fechaC).' (Quedan '.$diasDiferencia.' días).</a></p>
    </div>';
    }
    if($diasDiferencia<=30 && $diasDiferencia>15){
        echo '<div id="renovacion_amarillo">
                <p>Precaución! Tu licencia de uso caduca el día '.cambiaf_a_normal($fechaC).' (Quedan '.$diasDiferencia.' días). Acuérdate de renovarla! <a href="/registro">PINCHA AQUÍ!</a></p>
    </div>';
    }
    if($diasDiferencia<=15){
        echo '<div id="renovacion_rojo">
                <p>Precaución! Tu licencia de uso caduca el día '.cambiaf_a_normal($fechaC).' (Quedan '.$diasDiferencia.' días). Acuérdate de renovarla! <a href="/registro">PINCHA AQUÍ!</a></p>
    </div>';
    }
}

?>