<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class consulta_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();


    }



    //Devuelve todos las consultas con paginado SISTEMA VERIFACTU
    public function listadoPaginado($datosDatatable)
    {
        
        $año = 0; //date('Y'); //$fechaExplotada[0];
        $mes = 0;//date('m'); //$fechaExplotada[1];
        $cadenaperiodo=$mes."-".$año;

        if($datosDatatable["selectperiodo"]==""){
            return;
        }

        if (isset($datosDatatable["selectperiodo"]) && trim($datosDatatable["selectperiodo"]) != "")
        {
            $cadenaperiodo=$datosDatatable["selectperiodo"];
            $vectorperiodo=explode("-", $cadenaperiodo);
            $mes = $vectorperiodo[0];
            $año = $vectorperiodo[1];
        }

        $usuarioSesion = $this->session->userdata("usuario")["id"];

        $sqlCount = "SELECT COUNT(*) as cuantos FROM registros where id_usuario='".$usuarioSesion."' and periodo='".$cadenaperiodo."'";
        $resultadoCount = $this->db->query($sqlCount);
        $cuantos = $resultadoCount->row_array();
        $iTotalRecords = $cuantos["cuantos"];
        $records = array();
        $records["data"] = array();
        $iDisplayStart = 0;
        $iDisplayLength = intval($datosDatatable["length"]);
        $iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength;
        $iDisplayStart = intval($datosDatatable["start"]);
        $sEcho = intval($datosDatatable["draw"]);
        
        $end = $iDisplayStart + $iDisplayLength;
        $end = $end > $iTotalRecords ? $iTotalRecords : $end;



        // HACEMOS LA CONSULTA A LA AEAT
        
        // Generación del archivo XML
        $contenido="<?xml version='1.0' encoding='UTF-8'?>
                    <soapenv:Envelope xmlns:soapenv='http://schemas.xmlsoap.org/soap/envelope/'
                    xmlns:con='https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/ConsultaLR.xsd'
                    xmlns:sum='https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/SuministroInformacion.xsd'>
                    <soapenv:Header/>
                    <soapenv:Body>
                        <con:ConsultaFactuSistemaFacturacion>
                            <con:Cabecera>
                            <sum:IDVersion>1.0</sum:IDVersion>
                            <sum:ObligadoEmision>
                                <sum:NombreRazon>".$this->session->userdata("usuario")["nombre"]."</sum:NombreRazon>
                                <sum:NIF>".$this->session->userdata("usuario")["cif"]."</sum:NIF>
                            </sum:ObligadoEmision>
                            </con:Cabecera>
                            <con:FiltroConsulta>
                                <con:PeriodoImputacion>
                                    <sum:Ejercicio>".$año ."</sum:Ejercicio>
                                    <sum:Periodo>".$mes."</sum:Periodo>
                                </con:PeriodoImputacion>
                            </con:FiltroConsulta>
                        </con:ConsultaFactuSistemaFacturacion>
                    </soapenv:Body>
                    </soapenv:Envelope>";        

                // Guardado del archivo XML
                $nombre_archivo="/hosting/www/factumarc.es/gestor/archivos/FactConsultaOperaciones/consulta-".$this->session->userdata("usuario")["cif"].".xml";   
                file_put_contents($nombre_archivo, $contenido);

                // 5. ENVÍO CURL
                $xml_payload = trim($contenido);
                $ch = curl_init();
                $headers = [
                    "Content-Type: text/xml;charset=UTF-8",
                    "SOAPAction: \"\"", 
                    "Content-Length: " . strlen($contenido),
                    "Connection: Keep-Alive"
                ];

                // INICIO CURL
                $certPath = "/hosting/www/factumarc.es/gestor/uploads/certificados/".$this->session->userdata("usuario")["certificado"];
                $pass_cert = $this->session->userdata("usuario")["pass_cert"]; // pon tu contraseña
                
                $location = "https://prewww1.aeat.es/wlpl/TIKE-CONT/ws/SistemaFacturacion/VerifactuSOAP";
                
                curl_setopt($ch, CURLOPT_URL, $location);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $xml_payload);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSLCERT, $certPath);
                curl_setopt($ch, CURLOPT_KEYPASSWD, $pass_cert);

                // Opciones SSL
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

                $botonInfo="";
                if ($response === false) {
                    echo "Error cURL: " . curl_error($ch);
                } else {
                    //echo "HTTP CODE: " . $httpCode . "\n";
                    //echo "RESPUESTA:\n" . $response;
                    $arrayDevolver["RESPUESTA"] = $httpCode." ".$response;

                    if (strpos($response, '<schema') !== false) {
                        $botonInfo .= "ERROR: El servidor sigue devolviendo el esquema XSD en lugar de procesar.\n";
                        $botonInfo .= "Intenta cambiar la URL a: https://prewww2.aeat.es/wlpl/TIKE-CONT/ws/SistemaFacturacion/AltaFactuSFV1SOAP<br />".$response;
                    } else {
                    
                        $dom = new DOMDocument('1.0');
                        $dom->preserveWhiteSpace = false;
                        $dom->formatOutput = true;
                        $xml_response = substr($response, strpos($response, '<'));
                        
                        /*print_r($xml_response);
                        die();
    */                  
                        if ($dom->loadXML($xml_response, LIBXML_NOERROR)) {

                            $xmlString=trim($dom->saveXML());
                            $nombre_archivo="/hosting/www/factumarc.es/gestor/archivos/FactConsultaOperaciones/respuesta-consulta-".$this->session->userdata("usuario")["cif"].".xml";   
                
                            file_put_contents($nombre_archivo, $xmlString);

                            try {

                                // 1. Cargar el XML
                                $xml = new SimpleXMLElement($xmlString);

                                // 2. Registrar los Namespaces EXACTOS que vienen en el XML
                                // Esto es obligatorio para usar XPath con los prefijos 'tik' y 'tikLRRC'
                                $xml->registerXPathNamespace('tik', 'https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/SuministroInformacion.xsd');
                                $xml->registerXPathNamespace('tikLRRC', 'https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/RespuestaConsultaLR.xsd');

                                // 3. Obtener datos globales de la respuesta
                                // Usamos (string) para convertir el objeto SimpleXML a texto plano
                                $resultado = $xml->xpath('//tikLRRC:ResultadoConsulta');
                                $ejercicio = $xml->xpath('//tikLRRC:Ejercicio');
                                $periodo   = $xml->xpath('//tikLRRC:Periodo');

                                // 4. Recorrer los registros de facturas encontrados
                                // Buscamos todos los nodos 'RegistroRespuesta...'
                                $registros = $xml->xpath('//tikLRRC:RegistroRespuestaConsultaFactuSistemaFacturacion');

                                $i=0;
                                foreach ($registros as $reg) {
                                    $i++;

                                    // IMPORTANTE: Dentro del nodo, seguimos usando XPath relativo para acceder a hijos
                                    // Nota como mezclamos prefijos: IDFactura es 'tikLRRC', pero NumSerieFactura es 'tik'
                                    
                                    // Identificación
                                    $numSerie = $reg->xpath('tikLRRC:IDFactura/tik:NumSerieFactura');
                                    $fechaExp = $reg->xpath('tikLRRC:IDFactura/tik:FechaExpedicionFactura');
                                    $emisor   = $reg->xpath('tikLRRC:IDFactura/tik:IDEmisorFactura');
                                    
                                    // Datos económicos
                                    $importe  = $reg->xpath('tikLRRC:DatosRegistroFacturacion/tikLRRC:ImporteTotal');
                                    $huella   = $reg->xpath('tikLRRC:DatosRegistroFacturacion/tikLRRC:Huella');
                                        
                                    $time_stamp   = $reg->xpath('tikLRRC:DatosRegistroFacturacion/tikLRRC:FechaHoraHusoGenRegistro');
                                    $EstadoRegistro   = $reg->xpath('tikLRRC:EstadoRegistro/tikLRRC:EstadoRegistro');
                                    $CodigoErrorRegistro   = $reg->xpath('tikLRRC:EstadoRegistro/tikLRRC:CodigoErrorRegistro');
                                    $DescripcionErrorRegistro   = $reg->xpath('tikLRRC:EstadoRegistro/tikLRRC:DescripcionErrorRegistro');

                                    $huellaAnteriorAEAT   = $reg->xpath('tikLRRC:DatosRegistroFacturacion/tikLRRC:Encadenamiento/tikLRRC:RegistroAnterior/tik:Huella');
                                    $NumSerieFacturaAnteriorAEAT   = $reg->xpath('tikLRRC:DatosRegistroFacturacion/tikLRRC:Encadenamiento/tikLRRC:RegistroAnterior/tik:NumSerieFactura');

                                    $datetime = new DateTime($time_stamp[0]);
                                    $time_stamp=$datetime->format('d/m/Y H:i:s');

                                    $EstadoRegistro=(string)$EstadoRegistro[0];
                                    $huella=(string)$huella[0];
                                    $numfact=(string)$numSerie[0];
                                    $emisor=(string)$emisor[0];
                                    $fechaExp=(string)$fechaExp[0];
                                    $importe=(string)$importe[0];
                                    $huellaAnteriorAEAT=(string)$huellaAnteriorAEAT[0];
                                    $NumSerieFacturaAnteriorAEAT=(string)$NumSerieFacturaAnteriorAEAT[0];
                                    $tipo="";

                                    $masRegistros=0;
                                    $modalMasReg="";



                                    //$fact = array();
                                    //$fact=dameIdFactura($numfact);
                                    
                                    $sql_factura = "SELECT * from facturas WHERE referencia='".$numfact."' AND idUsuario='".$usuarioSesion."'";
                                    $query1 = $this->db->query($sql_factura)->result_array();
                                    $huellaAntBDD='';
                                    $tipo='';
                                    $idRegistro='';
                                    $idfacturaactual=0;
                                    if( isset($query1[0]["idFactura"]) && $query1[0]["idFactura"]>0){
                                        $idfacturaactual = $query1[0]["idFactura"];
                                        
                                        $sqlreg = "SELECT * FROM registros WHERE id_usuario='".$usuarioSesion."' AND id_factura='".$idfacturaactual."' order by id desc";
                                        $query2 = $this->db->query($sqlreg)->result_array();
                                        if( isset($query2[0]["huellaAnt"]) && $query2[0]["huellaAnt"]!=''){
                                            $huellaAntBDD = $query2[0]["huellaAnt"];
                                            $tipo = $query2[0]["tipo"];
                                            $idRegistro = $query2[0]["id"];
                                        
                                            /*$sqlreg = "SELECT * FROM registros WHERE id_usuario='".$usuarioSesion."' AND id_factura='".$idfacturaactual."' and id<'".$idRegistro."' order by id desc";
                                            $resultado = $this->db->query($sqlreg);
                                            if ($resultado->num_rows() > 0){*/
                                                $masRegistros=1;
                                                $modalMasReg=" <button type='button' class='btn btn-info btn-sm btn-view-consulta' style='margin-right:5px;font-size:16px;'' value='" . $numfact . "' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#modal_consulta'><i class='fas fa-solid fa-plus'></i><span>";
                                                //" (+)";
                                            //}

                                        }

                                    }
                                    
                                    $spanEstadoRegistro=$EstadoRegistro;
                                    if($EstadoRegistro=="Anulado"){
                                        $spanEstadoRegistro="<span style='color:#f4516c;'>".$EstadoRegistro."</span>";
                                    }
                                    if($EstadoRegistro=="Correcto"){
                                        $spanEstadoRegistro="<span style='color:#13CC00;'>".$EstadoRegistro."</span>";
                                    }
                                    if($EstadoRegistro=="ParcialmenteCorrecto"){
                                        $spanEstadoRegistro="<span style='color:#ffc600;'>".$EstadoRegistro."</span>";
                                    }
                                    if($huellaAnteriorAEAT!=""){
                                        $spanHuellaAnteriorAEAT="<b>AEAT: ".substr($huellaAnteriorAEAT,0,10)."... </b><br />BDD: ".substr($huellaAntBDD,0,10)."...<i class='fas fa-regular fa-copy' alt='".$huellaAntBDD."' title='".$huellaAntBDD."' style='height:20px; cursor: pointer' onclick=\"javascript: copyToClipboard('".$huellaAntBDD."')\"></i>";
                                    }else
                                        $spanHuellaAnteriorAEAT="";
                                                
                                    $records["data"][] = array
                                        (
                                        "referencia" => "<b>".$numfact.$modalMasReg."</b>",
                                        "fechaFactura" => "<b>".$fechaExp."<br />(".$time_stamp.")</b>",
                                        "tipo" => "<b>".$tipo."</b>",
                                        "emisor" => "<b>".$emisor."</b>",
                                        "importe" => "<b>".number_format($importe,2,",",".")." €"."<b>",
                                        "huella" => "<b>AEAT: ".substr($huella,0,10)."... </b><br />BDD: ".substr($huella,0,10)."... </b><i class='fas fa-regular fa-copy' alt='".$huella."' title='".$huella."' style='height:20px; cursor: pointer' onclick=\"javascript: copyToClipboard('".$huella."')\">",
                                        "huellaAnterior" =>  $spanHuellaAnteriorAEAT,
                                        "EstadoRegistro" => "<b>".$spanEstadoRegistro."</b>",
                                        "acciones" => $botonInfo
                                        );

                                        if($idfacturaactual>0){

                                    // BUSCAMOS REGISTROS ANTERIORES DE LA MISMA FACTURA
                                        $sqlreg = "SELECT * FROM registros WHERE id_usuario='".$usuarioSesion."' AND id_factura='".$idfacturaactual."' and id<'".$idRegistro."' order by id desc";
                                        $resultado = $this->db->query($sqlreg);
                                        foreach ($resultado->result_array() as $key => $valor) {

                                            $spanEstadoRegistroBDD=$valor['estado'];
                                            if($valor['estado']=="Anulado"){
                                                $spanEstadoRegistroBDD="<span style='color:#f4516c;'>".$valor['estado']."</span>";
                                            }
                                            if($valor['estado']=="Correcto"){
                                                $spanEstadoRegistroBDD="<span style='color:#13CC00;'>".$valor['estado']."</span>";
                                            }
                                            if($valor['estado']=="ParcialmenteCorrecto"){
                                                $spanEstadoRegistroBDD="<span style='color:#ffc600;'>".$valor['estado']."</span>";
                                            }

                                            if($valor['huellaAnt']!=""){
                                                $spanHuellaAnt="BDD: ".substr($valor['huellaAnt'],0,10)."... <i class='fas fa-regular fa-copy' alt='".$valor['huellaAnt']."' title='".$valor['huellaAnt']."' style='height:20px; cursor: pointer' onclick=\"javascript: copyToClipboard('".$valor['huellaAnt']."')\"></i>";
                                            }else
                                                $spanHuellaAnt="";

                                            $datetime = new DateTime($valor['time_stamp']);
                                            $time_stamp=$datetime->format('d/m/Y H:i:s');

                                            $records["data"][] = array
                                            (
                                            "referencia" => $numfact,
                                            "fechaFactura" => darVueltaFecha($valor['fechaExpedicion'])."<br />(".$time_stamp.")",
                                            "tipo" => $valor['tipo'],
                                            "emisor" => $emisor,
                                            "importe" => number_format($valor['importe'],2,",",".")." €",
                                            "huella" => "BDD: ".substr($valor['huella'],0,10)."... <i class='fas fa-regular fa-copy' alt='".$valor['huella']."' title='".$valor['huella']."' style='height:20px; cursor: pointer' onclick=\"javascript: copyToClipboard('".$valor['huella']."')\">",
                                            "huellaAnterior" =>  $spanHuellaAnt,
                                            "EstadoRegistro" => $spanEstadoRegistroBDD,
                                            "acciones" => $botonInfo
                                            );
                                        }
                                    }
                                }
                                

                            } catch (Exception $e) {
                                echo "Error leyendo XML: " . $e->getMessage();
                            }
                        }

                    }
                                   
            $records["recordsTotal"] = $iTotalRecords;
            $records["recordsFiltered"] = $iTotalRecords;

            curl_close($ch);

            return $records;
        }
    }              



    //Devuelve todos las consultas con paginado SISTEMA NO VERIFACTU
    public function listadoPaginadoNV($datosDatatable)
    {
        
        $año = 0; //date('Y'); //$fechaExplotada[0];
        $mes = 0;//date('m'); //$fechaExplotada[1];
        $cadenaperiodo=$mes."-".$año;
        $records = array();
        if($datosDatatable["selectperiodo"]==""){
            return $records;
        }

        if (isset($datosDatatable["selectperiodo"]) && trim($datosDatatable["selectperiodo"]) != "")
        {
            $cadenaperiodo=$datosDatatable["selectperiodo"];
            $vectorperiodo=explode("-", $cadenaperiodo);
            $mes = $vectorperiodo[0];
            $año = $vectorperiodo[1];
        }

        $usuarioSesion = $this->session->userdata("usuario")["id"];

        $sqlCount = "SELECT COUNT(*) as cuantos FROM registros where id_usuario='".$usuarioSesion."' and periodo='".$cadenaperiodo."'";
        $resultadoCount = $this->db->query($sqlCount);
        $cuantos = $resultadoCount->row_array();
        $iTotalRecords = $cuantos["cuantos"];
        
        //$records = array();
        
        $records["data"] = array();
        $iDisplayStart = 0;
        $iDisplayLength = intval($datosDatatable["length"]);
        $iDisplayLength = $iDisplayLength < 0 ? $iTotalRecords : $iDisplayLength;
        $iDisplayStart = intval($datosDatatable["start"]);
        $sEcho = intval($datosDatatable["draw"]);
        
        $end = $iDisplayStart + $iDisplayLength;
        $end = $end > $iTotalRecords ? $iTotalRecords : $end;



        
                                $i=0;
                                $idfacturaactual=0;
                                $query = "SELECT * FROM registros WHERE id_usuario='".$usuarioSesion."' and periodo='".$cadenaperiodo."' order by id desc";
                                $resultado = $this->db->query($query);
                                foreach ($resultado->result_array() as $key => $datosOrden) {
                                    $i++;
                                    $time_stamp = $datosOrden['time_stamp'];

                                    $EstadoRegistro = $datosOrden['estado'];
                                    $huella = $datosOrden['huella'];
                                    
                                    $fechaExp  = $datosOrden['fechaRegistro'];
                                    $importe = $datosOrden['importe'];
                                    $huellaAnterior = $datosOrden['huellaAnt'];

                                    $tipo=$datosOrden['tipo'];                                    
                                    $botonInfo="";

                                    $masRegistros=0;
                                    $modalMasReg="";

                                    $sql_factura = "SELECT * from facturas WHERE idUsuario='".$usuarioSesion."' and idFactura='".$datosOrden['id_factura']."'";
                                    $query2 = $this->db->query($sql_factura)->result_array();
                                    $numfact = $query2[0]['referencia'];
                                    $emisor = $this->session->userdata("usuario")["nombre"];

                                    $huellaAntBDD='';
                                    $idRegistro='';
                                    
                                    
                                    $spanEstadoRegistro=$EstadoRegistro;
                                    if($EstadoRegistro=="Anulado"){
                                        $spanEstadoRegistro="<span style='color:#f4516c;'>".$EstadoRegistro."</span>";
                                    }
                                    if($EstadoRegistro=="Correcto"){
                                        $spanEstadoRegistro="<span style='color:#13CC00;'>".$EstadoRegistro."</span>";
                                    }
                                    if($EstadoRegistro=="ParcialmenteCorrecto"){
                                        $spanEstadoRegistro="<span style='color:#ffc600;'>".$EstadoRegistro."</span>";
                                    }
                                    if($huellaAnterior!=""){
                                        $spanHuellaAnteriorAEAT=substr($huellaAnterior,0,10)."...<i class='fas fa-regular fa-copy' alt='".$huellaAnterior."' title='".$huellaAnterior."' style='height:20px; cursor: pointer' onclick=\"javascript: copyToClipboard('".$huellaAnterior."')\"></i>";
                                    }else
                                        $spanHuellaAnteriorAEAT="";
                                                
                                    if($idfacturaactual!=$numfact){
                                        $records["data"][] = array
                                            (
                                            "referencia" => "<b>".$numfact."</b>",
                                            "fechaFactura" => "<b>".$fechaExp."<br />(".$time_stamp.")</b>",
                                            "tipo" => "<b>".$tipo."</b>",
                                            "emisor" => "<b>".$emisor."</b>",
                                            "importe" => "<b>".number_format($importe,2,",",".")." €"."<b>",
                                            "huella" => "<b>".substr($huella,0,10)."... </b><i class='fas fa-regular fa-copy' alt='".$huella."' title='".$huella."' style='height:20px; cursor: pointer' onclick=\"javascript: copyToClipboard('".$huella."')\">",
                                            "huellaAnterior" =>  "<b>".$spanHuellaAnteriorAEAT."</b>",
                                            "EstadoRegistro" => "<b>".$spanEstadoRegistro."</b>",
                                            "acciones" => $botonInfo
                                            );
                                        $idfacturaactual=$numfact;
                                    }
                                    else{
                                        $records["data"][] = array
                                            (
                                            "referencia" => $numfact,
                                            "fechaFactura" => $fechaExp."<br />(".$time_stamp.")",
                                            "tipo" => $tipo,
                                            "emisor" => $emisor,
                                            "importe" => number_format($importe,2,",",".")." €",
                                            "huella" => substr($huella,0,10)."... </b><i class='fas fa-regular fa-copy' alt='".$huella."' title='".$huella."' style='height:20px; cursor: pointer' onclick=\"javascript: copyToClipboard('".$huella."')\">",
                                            "huellaAnterior" =>  $spanHuellaAnteriorAEAT,
                                            "EstadoRegistro" => $spanEstadoRegistro,
                                            "acciones" => $botonInfo
                                            );
                                    }
                                }
                                
                                

            $records["recordsTotal"] = $iTotalRecords;
            $records["recordsFiltered"] = $iTotalRecords;

            return $records;
        //}
    }                  


    public function dameDatosConsulta()
    {

        $arrayDevolver = array();
        $idFactura = $this->input->post('idFactura');

        $resultado = $this->db->query($sql)->result_array();

        return $resultado;

    }




}