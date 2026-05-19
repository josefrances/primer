
<div class="modal-content modal-cliente">
    <div class="modal-header" style="border: 0 !important;">
        <i class="m-menu__link-icon fas fa-users" style="margin-right: 10px;font-size: 25px;color:#eee"></i><span style="float:left;color:white;font-size: 16px;">Registros guardados por la AEAT relacionados con la factura <?php echo $datosConsulta;?></span>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true" ></button>
    </div>
    <div class="modal-body" style="border: 0 !important;padding-top: 5px !important;">

        <div class="portlet box blue" style="border: 0 !important;margin-bottom: 0 !important">

            <?php
                
      
                $idSistema = "01"; //SISTEMA_V3_" . date('His'); 
                $version = "1.0";

                $referenciaFactura=$datosConsulta;

                $sqlCount = "SELECT r.* FROM facturas f, registros r where idFactura=id_factura and id_usuario=idUsuario and referencia='".$referenciaFactura."' and idUsuario='".$this->session->userdata("usuario")["id"]."' order by id asc";
                $resultado = $this->db->query($sqlCount)->result_array();
                
                $fechaExpArray = explode("-",$resultado[0]["fechaRegistro"]);
                $fechaExp = $fechaExpArray[2]."-".$fechaExpArray[1]."-".$fechaExpArray[0];

                $periodo= explode("-",$resultado[0]["periodo"]);
                $ano = $periodo[1];
                $mes = $periodo[0];

                $contenido="<?xml version='1.0' encoding='UTF-8'?>
                    <soapenv:Envelope xmlns:soapenv='http://schemas.xmlsoap.org/soap/envelope/' 
                    xmlns:con='https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/ConsultaLR.xsd' 
                    xmlns:sum='https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/SuministroInformacion.xsd'>
                   <soapenv:Header/>
                   <soapenv:Body>
                      <con:ConsultaFactuSistemaFacturacion>
                         <!-- 1. Cabecera: Quién consulta -->
                         <con:Cabecera>
                            <sum:IDVersion>1.0</sum:IDVersion>
                            <sum:ObligadoEmision>
                               <sum:NombreRazon>".$this->session->userdata("usuario")["nombre"]."</sum:NombreRazon>
                               <sum:NIF>".$this->session->userdata("usuario")["cif"]."</sum:NIF>
                            </sum:ObligadoEmision>
                         </con:Cabecera>
                         
                         <!-- 2. Filtro: Qué factura buscamos -->
                         <con:FiltroConsulta>
                            <con:PeriodoImputacion>
                                    <sum:Ejercicio>".$ano."</sum:Ejercicio>
                                    <sum:Periodo>".$mes."</sum:Periodo>
                            </con:PeriodoImputacion>
                             <con:NumSerieFactura>".$referenciaFactura."</con:NumSerieFactura>
                             <con:FechaExpedicionFactura>".$fechaExp."</con:FechaExpedicionFactura>
                         </con:FiltroConsulta>
                      </con:ConsultaFactuSistemaFacturacion>
                   </soapenv:Body>
                </soapenv:Envelope>";

                 $nombre_archivo="/hosting/www/factumarc.es/gestor/archivos/FactConsultaOperaciones/consultaHistorial-".$referenciaFactura.".xml";   
                file_put_contents($nombre_archivo, trim($contenido));
                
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
                                
                                // 4. Recorrer los registros de facturas encontrados
                                $registros = $xml->xpath('//tikLRRC:RegistroRespuestaConsultaFactuSistemaFacturacion');
                                
                                foreach ($registros as $reg) {
                                    
                                    // IMPORTANTE: Dentro del nodo, seguimos usando XPath relativo para acceder a hijos
                                    // Nota como mezclamos prefijos: IDFactura es 'tikLRRC', pero NumSerieFactura es 'tik'
                                    
                                    //Cabecera
                                    $IDVersion = $reg->xpath('//tik:IDVersion');
                                    $NombreRazon   = $reg->xpath('//tik:NombreRazon');
                                    $NIF = $reg->xpath('//tik:NIF');
                                    $IDVersion = (string)$IDVersion[0];
                                    $NombreRazon   = (string)$NombreRazon[0];
                                    $NIF = (string)$NIF[0];


                                    // PeriodoImputacion
                                    $Ejercicio = $reg->xpath('//tikLRRC:Ejercicio');
                                    $Periodo   = $reg->xpath('//tikLRRC:Periodo');
                                    $Ejercicio = (string)$Ejercicio[0];
                                    $Periodo   = (string)$Periodo[0];

                                    $IndicadorPaginacion   = $reg->xpath('//tikLRRC:IndicadorPaginacion');
                                    $ResultadoConsulta   = $reg->xpath('//tikLRRC:ResultadoConsulta');
                                    $IndicadorPaginacion   = (string)$IndicadorPaginacion[0];
                                    $ResultadoConsulta   = (string)$ResultadoConsulta[0];

                                    //RegistroRespuestaConsultaFactuSistemaFacturacion

                                    //IDFactura
                                    $IDEmisorFactura = $reg->xpath('//tik:IDEmisorFactura');
                                    $NumSerieFactura = $reg->xpath('//tik:NumSerieFactura');
                                    $FechaExpedicionFactura   = $reg->xpath('//tik:FechaExpedicionFactura');
                                    $IDEmisorFactura = (string)$IDEmisorFactura[0];
                                    $NumSerieFactura = (string)$NumSerieFactura[0];
                                    $FechaExpedicionFactura   = (string)$FechaExpedicionFactura[0];

                                    //DatosRegistroFacturacion
                                    $Subsanacion  = $reg->xpath('//tikLRRC:Subsanacion');                                    
                                    $TipoFactura  = $reg->xpath('//tikLRRC:TipoFactura');
                                    $DescripcionOperacion  = $reg->xpath('//tikLRRC:DescripcionOperacion');
                                    $numeroSubsanacion=count($Subsanacion);
                                    if($numeroSubsanacion>0){ $Subsanacion=(string)$Subsanacion[0]; }else{ $Subsanacion="";}
                                    $TipoFactura  = (string)$TipoFactura[0];
                                    $DescripcionOperacion  = (string)$DescripcionOperacion[0];

                                    //Destinatarios -> IDDestinatario
                                    $NombreRazon  = $reg->xpath('//tik:NombreRazon');
                                    $NIF  = $reg->xpath('//tik:NIF');
                                    $NombreRazon  = (string)$NombreRazon[0];
                                    $NIF  = (string)$NIF[0];
                                    

                                    //Desglose -> DetalleDesglose
                                    $ClaveRegimen  = $reg->xpath('//tik:ClaveRegimen');
                                    $CalificacionOperacion  = $reg->xpath('//tik:CalificacionOperacion');
                                    $TipoImpositivo  = $reg->xpath('//tik:TipoImpositivo');
                                    $BaseImponibleOimporteNoSujeto  = $reg->xpath('//tik:BaseImponibleOimporteNoSujeto');
                                    $CuotaRepercutida  = $reg->xpath('//tik:CuotaRepercutida');
                                    $ClaveRegimen  = (string)$ClaveRegimen[0];
                                    $CalificacionOperacion  = (string)$CalificacionOperacion[0];
                                    $TipoImpositivo  = (string)$TipoImpositivo[0];
                                    $BaseImponibleOimporteNoSujeto  = (string)$BaseImponibleOimporteNoSujeto[0];
                                    $CuotaRepercutida  = (string)$CuotaRepercutida[0];
                                    
                                    $CuotaTotal  = $reg->xpath('//tikLRRC:CuotaTotal');
                                    $ImporteTotal   = $reg->xpath('//tikLRRC:ImporteTotal');
                                    $CuotaTotal  = (string)$CuotaTotal[0];
                                    $ImporteTotal   = (string)$ImporteTotal[0];

                                    //Encadenamiento -> RegistroAnterior
                                    $IDEmisorFactura  = $reg->xpath('//tik:IDEmisorFactura');
                                    $NumSerieFactura  = $reg->xpath('//tik:NumSerieFactura');
                                    $FechaExpedicionFactura  = $reg->xpath('//tik:FechaExpedicionFactura');
                                    $HuellaAnt   = $reg->xpath('//tik:Huella');
                                    $IDEmisorFactura  = (string)$IDEmisorFactura[0];
                                    $NumSerieFactura  = (string)$NumSerieFactura[0];
                                    $FechaExpedicionFactura  = (string)$FechaExpedicionFactura[0];
                                    $HuellaAnt   = (string)$HuellaAnt[0];


                                    $FechaHoraHusoGenRegistro  = $reg->xpath('//tikLRRC:FechaHoraHusoGenRegistro');
                                    $TipoHuella  = $reg->xpath('//tikLRRC:TipoHuella');
                                    $Huella   = $reg->xpath('//tikLRRC:Huella');
                                    $FechaHoraHusoGenRegistro  = (string)$FechaHoraHusoGenRegistro[0];
                                    $TipoHuella  = (string)$TipoHuella[0];
                                    $Huella   = (string)$Huella[0];

                                    //DatosPresentacion
                                    $NIFPresentador  = $reg->xpath('//tik:NIFPresentador');
                                    $TimestampPresentacion  = $reg->xpath('//tik:TimestampPresentacion');
                                    $IdPeticion   = $reg->xpath('//tik:IdPeticion');
                                    $NIFPresentador  = (string)$NIFPresentador[0];
                                    $TimestampPresentacion  = (string)$TimestampPresentacion[0];
                                    $IdPeticion   = (string)$IdPeticion[0];

                                    //EstadoRegistro
                                    $TimestampUltimaModificacion   = $reg->xpath('//tikLRRC:TimestampUltimaModificacion');
                                    $EstadoRegistro  = $reg->xpath('//tikLRRC:EstadoRegistro/tikLRRC:EstadoRegistro');
                                    $TimestampUltimaModificacion   = (string)$TimestampUltimaModificacion[0];
                                    $EstadoRegistro  = (string)$EstadoRegistro[0];

                                }
                
                            } catch (Exception $e) {
                                echo "Error leyendo XML: " . $e->getMessage();
                            }
                        }

                    }
                }

            ?>

            
            <div class="portlet-body" style="padding-top: 20px;">
                <div class="contenedor-section" id="table-section">
                    <div class='contenedor-input-text col-md--12' >

                            <p>Registros guardados por la AEAT relacionados con la factura <?php echo $referenciaFactura; ?></p>

                            <div class='contenedor-input-text col-md-12 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                <div class='contenedor-input-text col-md-6 camposNormales' style="float: left;">
                                    <h3>Cabecera: </h3>
                                    <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                        <label>IDVersion</label>: <?php echo $IDVersion;?>
                                    </div>
                                    
                                    <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                        <label>NombreRazon</label>: <?php echo $NombreRazon;?>
                                    </div>

                                    <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                        <label>NIF</label>: <?php echo $NIF;?>
                                    </div>

                                    <p>&nbsp;</p>

                                    <h3>PeriodoImputacion:</h3>
                                    <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                        <label>Ejercicio</label>: <?php echo $Ejercicio;?>
                                    </div>

                                    <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                        <label>Periodo</label>: <?php echo $Periodo;?>
                                    </div>                                
                                
                                    <p>&nbsp;</p>

                                    <!--<h3>RegistroRespuestaConsultaFactuSistemaFacturacion:</h3>
                                    <p>&nbsp;</p>-->

                                    <h3>IDFactura:</h3>
                                    <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                        <label>IDEmisorFactura</label>: <?php echo $IDEmisorFactura;?>
                                    </div>

                                    <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                        <label>NumSerieFactura</label>: <?php echo $NumSerieFactura;?>
                                    </div> 
                                    <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                        <label>FechaExpedicionFactura</label>: <?php echo $FechaExpedicionFactura;?>
                                    </div>                                
                                    
                                    <p>&nbsp;</p>
                                    
                                    <h3>DatosRegistroFacturacion:</h3>
                                    <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                        <label>Subsanacion</label>: <?php echo $Subsanacion;?>
                                    </div>

                                    <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                        <label>TipoFactura</label>: <?php echo $TipoFactura;?>
                                    </div> 
                                    <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                        <label>DescripcionOperacion</label>: <?php echo $DescripcionOperacion;?>
                                    </div>                                

                                    <p>&nbsp;</p>

                                    <h3>Destinatarios:</h3>
                                    <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                        <label>NombreRazon</label>: <?php echo $NombreRazon;?>
                                    </div>

                                    <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                        <label>NIF</label>: <?php echo $NIF;?>
                                    </div> 

                                    <p>&nbsp;</p>


                                    <h3>Desglose:</h3>
                                    <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                        <label>ClaveRegimen</label>: <?php echo $ClaveRegimen;?>
                                    </div>

                                    <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                        <label>CalificacionOperacion</label>: <?php echo $CalificacionOperacion;?>
                                    </div> 
                                    <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                        <label>TipoImpositivo</label>: <?php echo $TipoImpositivo;?>
                                    </div>

                                    <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                        <label>BaseImponibleOimporteNoSujeto</label>: <?php echo $BaseImponibleOimporteNoSujeto;?>
                                    </div> 
                                    <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                        <label>CuotaRepercutida</label>: <?php echo $CuotaRepercutida;?>
                                    </div>
                            </div>  

                            <div class='contenedor-input-text col-md-6 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                    <label>IndicadorPaginacion</label>: <?php echo $IndicadorPaginacion;?>
                                </div>

                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                    <label>ResultadoConsulta</label>: <?php echo $ResultadoConsulta;?>
                                </div>                                

                                
                                <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0; margin-top: 20px">
                                    <label>CuotaTotal</label>: <?php echo $CuotaTotal;?>
                                </div>

                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                    <label>ImporteTotal</label>: <?php echo $ImporteTotal;?>
                                </div> 

                                
                                
                                <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0; margin-top: 20px">
                                    <label>FechaHoraHusoGenRegistro</label>: <?php echo $FechaHoraHusoGenRegistro;?>
                                </div>

                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                    <label>TipoHuella</label>: <?php echo $TipoHuella;?>
                                </div> 
                                <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                    <label>Huella</label>: <?php echo $Huella;?>
                                </div>
                            
                                <p>&nbsp;</p>

                                <h3>Encadenamiento:</h3>
                                <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                    <label>IDEmisorFactura</label>: <?php echo $IDEmisorFactura;?>
                                </div>

                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                    <label>NumSerieFactura</label>: <?php echo $NumSerieFactura;?>
                                </div> 
                                <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                    <label>FechaExpedicionFactura</label>: <?php echo $FechaExpedicionFactura;?>
                                </div>

                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                    <label>HuellaAnt</label>: <?php echo $HuellaAnt;?>
                                </div> 
                            
                                <p>&nbsp;</p>
                                
                                <h3>DatosPresentacion:</h3>
                                <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                    <label>NIFPresentador</label>: <?php echo $NIFPresentador;?>
                                </div>

                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                    <label>TimestampPresentacion</label>: <?php echo $TimestampPresentacion;?>
                                </div> 
                                <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                    <label>IdPeticion</label>: <?php echo $IdPeticion;?>
                                </div>
                            
                                <p>&nbsp;</p>
                                
                                <h3>EstadoRegistro:</h3>
                                <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                    <label>TimestampUltimaModificacion</label>: <?php echo $TimestampUltimaModificacion;?>
                                </div>

                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                    <label>EstadoRegistro</label>: <?php echo $EstadoRegistro;?>
                                </div> 
                            </div>        
                        </div>               
                    </div>
                </div>
            </div>
            

        </div>



    </div>
    <div class="modal-footer">
        <button type="button" id="btnCerrarModalCliente" class="btn btn-danger btn-outline btnCerrarCliente" data-dismiss="modal" style="font-size:18px;">Cerrar</button>
    </div>
</div>