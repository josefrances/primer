<?php

//if(isset($_GET["plantillaFactura"]) && $_GET["plantillaFactura"]!=""){
//if (isset($datosDatatable["cif"]) && trim($datosDatatable["cif"]) != "")

/*    $url="/archivosAjax/generarFactura_plantilla".$_GET["plantillaFactura"].".php?fact=".$_GET["fact"];
    header("location: ".$url);
    */
    $plantilla='generarFactura_plantilla'.$plantillaFactura.'.php';
    $cadena_descifrada=descifrarAES($idFacturaCifrada);
    $arrayFacturaDescifrada=explode("-",$cadena_descifrada);
    $idFactura=$arrayFacturaDescifrada[0];
    $idUsuario=$arrayFacturaDescifrada[1];
    

    define('__ROOT__', dirname(dirname(__FILE__)));
    
    //require_once (__ROOT__.'/dompdf-master/dompdf_config.inc.php');
    require_once(__ROOT__.'/application/helpers/util_helper.php');
    require_once(__ROOT__.'/phpqrcode-master/lib/qrlib.php');
    require_once(__ROOT__.'/phpqrcode-master/lib/qrconfig.php'); 
    //ob_start();

    $sql = "SELECT * from usuarios where id='".$this->session->userdata('usuario')['id']."'";
    $datosUsuario = $this->db->query($sql)->result_array();
    
    $sql = "SELECT * from facturas where idFactura='".$idFactura."' and idUsuario='".$idUsuario."'";
    $datosFactura = $this->db->query($sql)->result_array();


    if($datosFactura!='' && $datosUsuario!='' ){

        $urlLogo="";
        $urlWeb="https://gestor.factumarc.es";

        $razonSocial_usuario=$datosUsuario[0]["razonSocial"];
        $cif_usuario=$datosUsuario[0]["cif"];
        $direccion_usuario=$datosUsuario[0]["direccion"];
        $email_usuario=$datosUsuario[0]["email"];
        $telefono_usuario=$datosUsuario[0]["telefono"];
        $logo=$datosUsuario[0]["logo"];
        if($logo!="")
            $urlLogo=$urlWeb."/uploads/logotipos/".$logo;

        $metalico = $datosUsuario[0]["metalico"];
        $transferencia = $datosUsuario[0]["transferencia"];
        $tarjeta = $datosUsuario[0]["tarjeta"];
        $bizum = $datosUsuario[0]["bizum"];
        $telefonoBizum = $datosUsuario[0]["telefonoBizum"];
        $cuenta1 = $datosUsuario[0]["cuenta1"];
        $cuenta2 = $datosUsuario[0]["cuenta2"];
        $cuenta3 = $datosUsuario[0]["cuenta3"];
        $cuenta4 = $datosUsuario[0]["cuenta4"];
        $cuenta5 = $datosUsuario[0]["cuenta5"];
        $cuenta6 = $datosUsuario[0]["cuenta6"];
        $banco = $datosUsuario[0]["banco"];
        $observaciones = $datosUsuario[0]["observaciones"]; 

        $sistema = $datosUsuario[0]['sistema'];       

        $fechaFactura = cambiaf_a_normal($datosFactura[0]["fechaFactura"]);
        $referencia = $datosFactura[0]["referencia"];
        $idCliente = $datosFactura[0]["idCliente"];
        $estado = $datosFactura[0]["estado"];
        $iva = $datosFactura[0]["iva"];
        $retenciones = $datosFactura[0]["retenciones"];
        $neto = $datosFactura[0]["neto"];
        $total_iva = $datosFactura[0]["total_iva"];
        $total_retenciones = $datosFactura[0]["total_retenciones"];
        $importe = $datosFactura[0]["importe"];     

        $sql = "SELECT * from clientes where id='".$idCliente."' and idUsuario='".$this->session->userdata('usuario')['id']."'";
        $datosCliente = $this->db->query($sql)->result_array();
        if(!empty($datosCliente)){
            $razonSocial_cliente = $datosCliente[0]["razonSocial"];
            $cif_cliente = $datosCliente[0]["cif"];
            $email_cliente=$datosCliente[0]["email"];
            $direccion_cliente = $datosCliente[0]["direccion"];
        }

        $sql = "SELECT * from usuarios where id='".$idCliente."' and usuarioDe='".$this->session->userdata('usuario')['id']."'";
        $datosUsuario = $this->db->query($sql)->result_array();
        if(!empty($datosUsuario)){
            $razonSocial_cliente = $datosUsuario[0]["razonSocial"];
            $cif_cliente = $datosUsuario[0]["cif"];
            $email_cliente=$datosUsuario[0]["email"];
            $direccion_cliente = $datosUsuario[0]["direccion"];
        }

        $sql = "SELECT * from registros where id_factura='".$idFactura."' and id_usuario='".$this->session->userdata('usuario')['id']."'";
        $datosRegistro = $this->db->query($sql)->result_array();
        $csv = $datosRegistro[0]["csv"];
        

        //CREO EL QR
        $tempDir = "QR/";
        $cif_QR=$cif_usuario;
        $numserie_QR=$referencia;
        $fecha_QR=darVueltaFecha($datosFactura[0]["fechaFactura"]);
        $importe_QR=$neto+$total_iva;

        
        // URL ENTORNO DE PRUEBAS
        $codeContents = "https://prewww2.aeat.es/wlpl/TIKE-CONT/ValidarQR?nif=".$cif_QR."&numserie=".$numserie_QR."&fecha=".$fecha_QR."&importe=".$importe_QR;

        $fileNameQR = $numserie_QR."_QRfile.png";
        $pngAbsoluteFilePathQR = FCPATH . "archivosAjax/QR/".$fileNameQR;
        $urlRelativeFilePath = $tempDir.$fileNameQR;
        
        QRcode::png($codeContents, $pngAbsoluteFilePathQR);


        include($plantilla);

        /*//ME GUARDO EL RESGISTRO DEL ENVÍO DEL EMAIL
        $time_stamp = date('Y-m-d\TH:i:sP'); // Ej: 2025-11-25T10:00:00+01:00

        $insertSQL="INSERT INTO registrosEmails (idFactura, idUsuario, razonSocialCliente, emailCliente, time_stamp) VALUES 
        ('".$idFactura."','".$idUsuario."','".$razonSocial_cliente."','".$email_cliente."','".$time_stamp."')";
        $resultadoInsertSQL = $this->db->query($insertSQL);*/

    }else{
        echo "El número de factura no coincide con el Id del Usuario";
    }



        $html=$contenido;

        require_once(__ROOT__.'/archivosAjax/dompdf/autoload.inc.php');
        require_once(__ROOT__.'/archivosAjax/dompdf/vendor/autoload.php');

        use Dompdf\Dompdf;
        use Dompdf\Options;


        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html);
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

      //  unlink($pngAbsoluteFilePathQR);

        //ENVIAR POR EMAIL

        $pdf_string = $dompdf->output(); // El PDF está en esta variable
        //FORZAR GUARDAR PDF
    //    $dompdf->stream("factura-".$referencia.".pdf");

    
    
    
?>


