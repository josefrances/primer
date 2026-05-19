<?php

//if(isset($_GET["plantillaFactura"]) && $_GET["plantillaFactura"]!=""){
//if (isset($datosDatatable["cif"]) && trim($datosDatatable["cif"]) != "")

/*    $url="/archivosAjax/generarFactura_plantilla".$_GET["plantillaFactura"].".php?fact=".$_GET["fact"];
    header("location: ".$url);
    */

    $fact=$_GET["fact"];
    $plantilla='generarFactura_plantilla'.$_GET["plantillaFactura"].'.php';



$idUsuario="";
$idFactura="";


// 1. Obtener el nombre de la cookie de CodeIgniter (por defecto es ci_session)
$cookie_name = 'ci_session'; 

    if (isset($_COOKIE[$cookie_name])) {
        // 2. Preparar la llamada a la URL del controlador Check que creamos antes
        $url = 'https://gestor.factumarc.es/index.php/check/get_session';

        // 3. Configurar la petición para que envíe la cookie del usuario
        $options = [
            'http' => [
                'header' => "Cookie: $cookie_name=" . $_COOKIE[$cookie_name] . "\r\n",
                'method' => 'GET'
            ]
        ];

        $context = stream_context_create($options);
        $response = file_get_contents($url, false, $context);

        // 4. Transformar el JSON a un array de PHP
        $session_data = json_decode($response, true);

        // 5. ¡YA TIENES LAS VARIABLES EN PHP!
        if ($session_data) {
            
            // Conectamos con la BBDD
            $hostname = $session_data['usuario']['hostname'];
            $database = $session_data['usuario']['database'];
            $username = $session_data['usuario']['username'];
            $password = $session_data['usuario']['password'];
            

            // Create connection
            $con = mysqli_connect($hostname, $username, $password, $database);

            // Check connection
            if (!$con) {
                die("Conexión fallida: " . mysqli_connect_error());
            }


        } else {
            echo "No se pudo recuperar la sesión.";
        }
    } else {
        echo "El navegador no tiene la cookie de sesión de CodeIgniter.";
    }


if(isset($fact) && $fact!=''){

    $clave_cifrado="ZidaneRMadrid";
    $clave_hash = hash('sha256', $clave_cifrado, true);
    $textoCifradoBase64=str_replace(" ", "+", $fact);

    $metodo = 'aes-256-cbc';
    $datosPuros = base64_decode($textoCifradoBase64);
    $iv_length = openssl_cipher_iv_length($metodo); // Para aes-256-cbc es 16
    $iv = substr($datosPuros, 0, $iv_length);
    $data_cifrada = substr($datosPuros, $iv_length);
    $cadena_descifrada = openssl_decrypt($data_cifrada, $metodo, $clave_hash, OPENSSL_RAW_DATA, $iv);

    $arrayFacturaDescifrada=explode("-",$cadena_descifrada);
    $idFactura=$arrayFacturaDescifrada[0];
    $idUsuario=$arrayFacturaDescifrada[1];

    define('__ROOT__', dirname(dirname(__FILE__)));
    
    //require_once (__ROOT__.'/dompdf-master/dompdf_config.inc.php');
    require_once(__ROOT__.'/application/helpers/util_helper.php');
    require_once(__ROOT__.'/phpqrcode-master/lib/qrlib.php');
    require_once(__ROOT__.'/phpqrcode-master/lib/qrconfig.php'); 
    //ob_start();


    $query=mysqli_query($con,"SELECT * from usuarios WHERE id='".$idUsuario."'");
    $datosUsuario = mysqli_fetch_array($query);

    $query_factura=mysqli_query($con,"SELECT * from facturas WHERE idFactura='".$idFactura."' and idUsuario='".$idUsuario."'");
    $datosFactura = mysqli_fetch_array($query_factura);
 
    if($datosFactura!='' && $datosUsuario!='' ){

        $urlLogo="";
        $urlWeb="https://gestor.factumarc.es";

        $razonSocial_usuario=$datosUsuario["razonSocial"];
        $cif_usuario=$datosUsuario["cif"];
        $direccion_usuario=$datosUsuario["direccion"];
        $email_usuario=$datosUsuario["email"];
        $telefono_usuario=$datosUsuario["telefono"];
        $logo=$datosUsuario["logo"];
        if($logo!="")
            $urlLogo=$urlWeb."/uploads/logotipos/".$logo;

        $metalico = $datosUsuario["metalico"];
        $transferencia = $datosUsuario["transferencia"];
        $tarjeta = $datosUsuario["tarjeta"];
        $bizum = $datosUsuario["bizum"];
        $telefonoBizum = $datosUsuario["telefonoBizum"];
        $cuenta1 = $datosUsuario["cuenta1"];
        $cuenta2 = $datosUsuario["cuenta2"];
        $cuenta3 = $datosUsuario["cuenta3"];
        $cuenta4 = $datosUsuario["cuenta4"];
        $cuenta5 = $datosUsuario["cuenta5"];
        $cuenta6 = $datosUsuario["cuenta6"];
        $banco = $datosUsuario["banco"];
        $observaciones = $datosUsuario["observaciones"]; 

        $sistema = $datosUsuario['sistema'];       

        $fechaFactura = cambiaf_a_normal($datosFactura["fechaFactura"]);
        $referencia = $datosFactura["referencia"];
        $idCliente = $datosFactura["idCliente"];
        $estado = $datosFactura["estado"];
        $iva = $datosFactura["iva"];
        $retenciones = $datosFactura["retenciones"];
        $neto = $datosFactura["neto"];
        $total_iva = $datosFactura["total_iva"];
        $total_retenciones = $datosFactura["total_retenciones"];
        $importe = $datosFactura["importe"];     

        $query=mysqli_query($con,"SELECT * from clientes WHERE id='".$idCliente."' and idUsuario='".$idUsuario."'");
        $datosCliente = mysqli_fetch_array($query);
        if($datosCliente == ""){
            $query=mysqli_query($con,"SELECT * from usuarios WHERE id='".$idCliente."' and usuarioDe='".$idUsuario."'");
            $datosCliente = mysqli_fetch_array($query);
        }
        $razonSocial_cliente = $datosCliente["razonSocial"];
        $cif_cliente = $datosCliente["cif"];
        $email_cliente=$datosCliente["email"];
        $direccion_cliente = $datosCliente["direccion"];

        $query=mysqli_query($con,"SELECT * from registros WHERE id_factura='".$idFactura."' and id_usuario='".$idUsuario."'");
        $datosRegistro = mysqli_fetch_array($query);
        $csv = $datosRegistro["csv"];
        

        //CREO EL QR
            $tempDir = "QR/";
            $cif_QR=$cif_usuario;
            $numserie_QR=$referencia;
            $fecha_QR=darVueltaFecha($datosFactura["fechaFactura"]);
            $importe_QR=$neto+$total_iva;

            
            // URL ENTORNO DE PRUEBAS
            $codeContents = "https://prewww2.aeat.es/wlpl/TIKE-CONT/ValidarQR?nif=".$cif_QR."&numserie=".$numserie_QR."&fecha=".$fecha_QR."&importe=".$importe_QR;

            $fileNameQR = $numserie_QR."_QRfile.png";
            $pngAbsoluteFilePathQR = "QR/".$fileNameQR;
            $urlRelativeFilePath = $tempDir.$fileNameQR;
            
            QRcode::png($codeContents, $pngAbsoluteFilePathQR);


    include($plantilla);

    }else{
        echo "El número de factura no coincide con el Id del Usuario";
    }

}else{
        echo "Faltan datos para montar la factura";
}

    $html=$contenido;

    require_once 'dompdf/autoload.inc.php';
    include_once "dompdf/vendor/autoload.php";

    use Dompdf\Dompdf;
    use Dompdf\Options;


    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);

    //$dompdf->loadHtml($html);
    $dompdf->loadHtml($html, 'UTF-8'); 
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // --- INICIO CÓDIGO PAGINACIÓN ---
    $canvas = $dompdf->getCanvas();
    $font = $dompdf->getFontMetrics()->get_font("helvetica", "normal");
    $size = 10;
    $color = array(0, 0, 0); // Negro
    $text = "Página {PAGE_NUM} de {PAGE_COUNT}";

    // Parámetros: x, y, texto, fuente, tamaño, color, espacio_palabras, espacio_letras, angulo
    // x=520 y y=820 suelen ser buenas coordenadas para el pie derecho en A4
    $canvas->page_text(520, 820, $text, $font, $size, $color);
    // --- FIN PAGINACIÓN ---

    unlink($pngAbsoluteFilePathQR);

    $dompdf->stream("factura-".$referencia.".pdf", array("Attachment" => 0));

    //FORZAR GUARDAR PDF
    //$dompdf->stream("factura-".$referencia.".pdf");

    
?>



