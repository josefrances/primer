<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class factura_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();


    }


    //Devuelve todos las facturas con paginado
    public function listadoPaginado($datosDatatable)
    {

        $condicionReferencia = "";
        $condicionFecha = "";
        $condicionCliente = "";
        $condicionImporte = "";
        $condicionFacturaClientesUsuario = "";
        $condicionFacturaClientesUsuarioTrabajarComo = "";


        if (isset($datosDatatable["referencia"]) && trim($datosDatatable["referencia"]) != "")
        {
            $condicionReferencia = ' AND referencia LIKE "%' . $datosDatatable["referencia"] . '%"';
        }

        if (isset($datosDatatable["fechaDesde"]) && trim($datosDatatable["fechaDesde"]) != "" && isset($datosDatatable["fechaHasta"]) && trim($datosDatatable["fechaHasta"]) != "")
        {
            $condicionFecha = ' AND fechaFactura BETWEEN "' . $datosDatatable["fechaDesde"] . '" AND  "' . $datosDatatable["fechaHasta"] . '"';
        }

        if (isset($datosDatatable["importe"]) && trim($datosDatatable["importe"]) != "")
        {
            $condicionImporte = ' AND importe LIKE "%' . $datosDatatable["importe"] . '%"';
        }


        if (isset($datosDatatable["idCliente"]) && trim($datosDatatable["idCliente"]) != "")
        {
            $condicionCliente = ' AND idCliente = "' . $datosDatatable["idCliente"] . '"';
        }


        if ( $this->session->userdata("usuario")["rol"] != "administrador" ){ // Si no es admistrador se filtran por clientes del usuario 
            
            //$condicionFacturaClientesUsuario = ' AND idUsuario = "' . $this->session->userdata("usuario")["id"] . '"';
                
            if( isset($this->session->userdata("usuario")["trabajarComo"]) && $this->session->userdata("usuario")["trabajarComo"] != "" ){
                $condicionFacturaClientesUsuarioTrabajarComo = ' AND idCliente = "' . $this->session->userdata("usuario")["trabajarComo"] . '"';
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
                        idFactura, referencia, fechaFactura, importe, nombre, idCliente, estado
                FROM
                        facturas f LEFT JOIN clientes c ON idCliente=c.id WHERE f.idUsuario=".$this->session->userdata("usuario")['id']." 
                " . $condicionReferencia . "
                " . $condicionFecha . "
                " . $condicionImporte . "
                " . $condicionCliente . "
                " . $condicionFacturaClientesUsuario . "
                " . $condicionFacturaClientesUsuarioTrabajarComo . "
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

                $idFacturaCifrada=cifrarAES($valor["idFactura"]);

                $sql2 = "SELECT * from registrosEmails WHERE idUsuario = '" . $this->session->userdata("usuario")["id"] . "' and idFactura='".$valor["idFactura"]."'";
                $resultadoRegistros = $this->db->query($sql2)->result_array();
                $emailsEnviados=count($resultadoRegistros);
                if(count($resultadoRegistros)>0) $style_boton_email='style="color: green;"'; else $style_boton_email='';

                if($valor["estado"]==0){
                    $botonEditar = '<button type="button" class="btn btn-info btn-sm btn-view-factura" style="margin-right:5px;font-size:16px;" value="' . $idFacturaCifrada . '" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#modal_factura"><i class="fas fa-pencil-alt"></i><span>EDITAR</span></button>

                        <button class="btn btn-warning btn-sm btn-alta-factura" value="' . $idFacturaCifrada . '" style="font-size:16px;margin-left:5px;color:white"><i class="fas fa-pencil-alt"></i><span>AEAT</span></button>';

                        /* <button class="btn btn-danger btn-sm btn-borrar-factura" value="' . $idFacturaCifrada . '" style="font-size:16px;">
                        <i class="fas fa-trash-alt"></i><span>BORRAR</span></button>*/
                }
                else{
                    if($valor["estado"]==1 || $valor["estado"]==2){
                        $botonEditar = '<button type="button" class="btn btn-info btn-sm btn-view-factura" style="margin-right:5px;font-size:16px;" value="' . $idFacturaCifrada . '" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#modal_factura" title="EDITAR"><i class="fas fa-pencil-alt"></i></button>

                        <button type="button" class="btn btn-email btn-sm btn-view-facturaEmails" style="margin-right:5px;font-size:16px;" value="' . $idFacturaCifrada . '" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#modal_facturaEmails" title="FACTURA ENVIADA POR EMAIL ('.$emailsEnviados.')"><i class="fas fa-solid fa-envelope" '.$style_boton_email.'></i></button>

                        <button class="btn btn-danger btn-sm btn-anular-factura" value="' . $idFacturaCifrada . '" style="font-size:16px;color:white" title="ANULAR"><i class="fas fa-trash-alt"></i></button>';

                        /* 
                        <button class="btn btn-warning btn-sm btn-modificar-factura" value="' . $idFacturaCifrada . '" style="font-size:16px;margin-left:5px;color:white"><i class="fas fa-pencil-alt"></i><span>AEAT</span></button>

                        <button class="btn btn-danger btn-sm btn-borrar-factura" value="' . $idFacturaCifrada . '" style="font-size:16px;">
                        <i class="fas fa-trash-alt"></i><span>BORRAR</span></button> */

                    }else{
                        if($valor["estado"]==3){
                            $botonEditar = '<span style="color: #f4516c;">FACTURA ANULADA</span>';

                            /*<button type="button" class="btn btn-info btn-sm btn-view-factura" style="margin-right:5px;font-size:16px;" value="' . $idFacturaCifrada . '" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#modal_factura"><i class="fas fa-regular fa-eye"></i><span>VER</span></button>

                                <button class="btn btn-warning btn-sm btn-anular-factura" value="' . $idFacturaCifrada . '" style="font-size:16px;margin-left:5px;color:white"><i class="fas fa-trash-alt"></i><span>AEAT</span></button>';*/
                        }
                    }
                }

                $nombreCliente='';
                if($valor["idCliente"] != 0){
                    $nombreCliente = $valor["nombre"];
                }
                
                $sql2 = "SELECT * from usuarios WHERE id = '" . $this->session->userdata("usuario")["id"] . "'";
                $resultado2 = $this->db->query($sql2)->result_array();
                $plantillaFactura=$resultado2[0]["plantillaFactura"];

                $cadena=$valor["idFactura"]."-".$this->session->userdata("usuario")["id"];
                $facturaCifradaIdUsuario=cifrarAES($cadena);

                $pdf="<img src='/assets/images/pdf.png' width='32px' alt='Descargar factura en PDF' title='Descargar la factura ".$valor["referencia"]." en PDF' onclick='javascript:generarFactura(\"".$facturaCifradaIdUsuario."\",\"".$plantillaFactura."\")' style='cursor:pointer'>";

                $records["data"][] = array
                    (
                    "referencia" => $valor["referencia"],
                    "pdf" => $pdf,
                    "fechaFactura" => darVueltaFecha($valor["fechaFactura"]),
                    "importe" => number_format($valor["importe"],"2",",",".")." €",
                    "idCliente" => $nombreCliente,
                    "acciones" => $botonEditar
                );
            }
        }

        //$records["draw"] = $sEcho;
        $records["recordsTotal"] = $iTotalRecords;
        $records["recordsFiltered"] = $iTotalRecords;

        return $records;

    }


    //Devuelve todos las ordenes de factura paginado
    public function listadoOrdenesFacturaPaginado($datosDatatable)
    {

        $condicionConcepto = "";
        $condicionPrecio= "";
        $condicionCantidad = "";
        $condicionTotal = "";

        if($datosDatatable["idFacturaPasada"]==''){
            $idFacturaPasada=0;
        }
        else{

            $idFacturaPasada=descifrarAES($datosDatatable["idFacturaPasada"]);

//            $idFacturaPasada=$datosDatatable["idFacturaPasada"];
        }

        if (isset($datosDatatable["idFacturaPasada"]) && trim($datosDatatable["idFacturaPasada"]) != "")
        {

            $idFacturaPasada=descifrarAES($datosDatatable["idFacturaPasada"]);

            $condicionIDFactura = ' AND idFactura = "' . $idFacturaPasada . '"';
        }

        $sql = "SELECT
                        idOrdenFactura,
                        concepto,
                        precio,
                        cantidad,
                        total
                FROM
                        ordenesFactura
                WHERE 1 = 1 AND idFactura= " . $idFacturaPasada . " 
                " . $condicionConcepto . "
                " . $condicionPrecio . "
                " . $condicionCantidad . "
                " . $condicionTotal . "
                ORDER BY idOrdenFactura asc";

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

                $botonEditar = '<a class="btn btn-danger btn-sm btn-borrar-orden-factura" style="margin-right:2px;width: 37px;color:white" data-id="'.$valor["idOrdenFactura"].'"  data-precio="'.$valor["total"].'" data-concepto="'.$valor["concepto"].'" ><i class="fas fa-trash-alt"></i></a>';

                $records["data"][] = array
                    (
                    //"idOrdenFactura" => $valor["idOrdenFactura"],
                    "concepto" => $valor["concepto"],
                    "precio" => number_format($valor["precio"],"2",",",".")." €",
                    "cantidad" => $valor["cantidad"],
                    "total" => number_format($valor["total"],"2",",",".")." €",
                    "acciones" => $botonEditar
                );
            }
        }

        //$records["draw"] = $sEcho;
        $records["recordsTotal"] = $iTotalRecords;
        $records["recordsFiltered"] = $iTotalRecords;

        return $records;

    }
  

    public function dameDatosFactura($idFacturaCifrada)
    {

        $arrayDevolver = array();

        $idFactura=descifrarAES($idFacturaCifrada);

        $sql = "SELECT * from facturas WHERE idFactura = '" . $idFactura . "'";

        $resultado = $this->db->query($sql)->result_array();

        if ( isset($resultado[0]) > 0)
        {
            $arrayDevolver["idFactura"] = $resultado[0]["idFactura"];
            $arrayDevolver["referencia"] = $resultado[0]["referencia"];
            $arrayDevolver["fechaFactura"] = $resultado[0]["fechaFactura"];
            $arrayDevolver["iva"] = $resultado[0]["iva"];
            $arrayDevolver["retenciones"] = $resultado[0]["retenciones"];
            $arrayDevolver["idCliente"] = $resultado[0]["idCliente"];
            $arrayDevolver["periodo"] = $resultado[0]["periodo"];
            $arrayDevolver["estado"] = $resultado[0]["estado"];
            $arrayDevolver["importe"] = $resultado[0]["importe"];
            $arrayDevolver["total_iva"] = $resultado[0]["total_iva"];
            $arrayDevolver["total_retenciones"] = $resultado[0]["total_retenciones"];
            $arrayDevolver["neto"] = $resultado[0]["neto"];


            $sql_ordenes = "SELECT * from ordenesFactura WHERE idFactura = '" . $idFactura . "'";
            $resultado_ordenes = $this->db->query($sql_ordenes);

            if ($resultado_ordenes->num_rows() > 0)
            {
                $arrayDevolver["ordenesFactura"] = $resultado_ordenes->result_array();
            }

        }

        return $arrayDevolver;

    }

    public function guardarFactura($datos)
    {

        $arrayDevolver["estado"] = "KO";
        $arrayDevolver["idDeFacturaInsertada"]="";
        $arrayDevolver["idDeFacturaModificada"]="";
        $enviarEmail=$datos["enviarEmail"];
        unset($datos['enviarEmail']);
        $idUsuario=$this->session->userdata("usuario")["id"];

        if ($datos["idFactura"] == '') //Inserción
        {   
            $datos["idUsuario"]=$this->session->userdata("usuario")["id"];

            $periodo = explode('-',$datos["fechaFactura"]);
            $datos["periodo"] = $periodo[1]."-".$periodo[0];  
            $datos["sistema"] = $this->session->userdata("usuario")["sistema"];

            $this->db->insert("facturas", $datos);

            $arrayDevolver["idDeFacturaInsertada"] = $this->db->insert_id();
            $arrayDevolver["idDeFacturaModificada"] ="";
            $arrayDevolver["accion"] = "insercion";
            $arrayDevolver["estado"] = "OK";
            $idFactura=$arrayDevolver["idDeFacturaInsertada"];

            // ACTUALIZO LOS CONCEPTOS INSERTADOS
            $datos_concepto["idFactura"] = $arrayDevolver["idDeFacturaInsertada"];  
            $this->db->where("idFactura", "0");
            $this->db->where("idUsuario", $this->session->userdata("usuario")["id"]);
            $this->db->update("ordenesFactura", $datos_concepto);
            
            // ACTUALIZO EL NUMERO DE SERIE DE LAS FACTURAS DEL USUARIO
            $sql = "SELECT * from usuarios where id='".$this->session->userdata("usuario")["id"]."'";
            $resultado = $this->db->query($sql)->result_array();
            $numSerie2=$resultado[0]["numSerie2"]+1;
            $datos_usuario["numSerie2"] = $numSerie2;  
            $this->db->where("id", $this->session->userdata("usuario")["id"]);
            $this->db->update("usuarios", $datos_usuario);


        }
        else //Actualización
        {

            $idFactura=descifrarAES($datos["idFactura"]);
            
            unset($datos['idFactura']);

            $periodo = explode('-',$datos["fechaFactura"]);
            $datos["periodo"] = $periodo[1]."-".$periodo[0];  
            $datos["sistema"] = $this->session->userdata("usuario")["sistema"];

            $this->db->where("idFactura", $idFactura);
            $this->db->update("facturas", $datos);

            $arrayDevolver["idDeFacturaModificada"] = $idFactura;
            $arrayDevolver["idDeFacturaInsertada"] ="";
            $arrayDevolver["estado"] = "OK";

        }

        
        return $arrayDevolver;

    }


    public function borrarFactura($idFactura = 0)
    {

        $arrayDevolver["estado"] = "KO";

        if ($idFactura != 0)
        {
            $this->db->where("idFactura", $idFactura);
            $this->db->delete("facturas");

            if ($this->db->affected_rows() > 0){

                $arrayDevolver["estado"] = "OK";

                $this->db->where("idFactura", $idFactura);
                $this->db->delete("ordenesFactura");
            }

        }
        
        return $arrayDevolver;

    }

    public function dameDatosFacturas()
    {

        $arrayDevolver = array();

        $sql = "SELECT * from facturas";

        $resultado = $this->db->query($sql)->result_array();

        return $resultado;

    }

    //Guarda una orden de factura
    public function anadirOrdenFactura($datos)
    {

        $arrayDevolver["estado"] = "KO";

        if ($datos["idOrdenFactura"] == 0) //Inserción
        {   
            $idFactura=descifrarAES($datos["idFactura"]);

            $datos["idFactura"]=$idFactura;
            $datos['precio'] = str_replace(',', '.', $datos['precio']);
            $datos['idUsuario'] = $this->session->userdata("usuario")["id"];
            $this->db->insert("ordenesFactura", $datos);

            if ($this->db->affected_rows() > 0)
            {
                $arrayDevolver["idDeOrdenFacturaInsertada"] = $this->db->insert_id();
                $arrayDevolver["accion"] = "insercion";
                $arrayDevolver["estado"] = "OK";
            }
            
        }

        return $arrayDevolver;

    }



    public function borrarOrdenFactura($idOrdenFactura = 0)
    {

        $arrayDevolver["estado"] = "KO";
        
        if ($idOrdenFactura != 0)
        {
            $this->db->where("idOrdenFactura", $idOrdenFactura);
            $this->db->delete("ordenesFactura");

            if ($this->db->affected_rows() > 0){
                $arrayDevolver["estado"] = "OK";
            }            
           
        }
        
        return $arrayDevolver;

    }


    public function altaFactura($idFactura = 0)
    {

        $arrayDevolver["estado"] = "KO";
        $huellaAntConsultada="";
        $fechaAntConsultada="";
        if ($idFactura != "")
        {
            

            ////////////////////// DATOS NECESARIOS PARA EL XML //////////////////////
            $time_stamp = date('Y-m-d\TH:i:sP'); // Ej: 2025-11-25T10:00:00+01:00
            
            //$idFactura=descifrarAES($idFactura);
            
            // DATOS DE LA FACTURA
            $sql = "SELECT * from facturas WHERE idFactura = '" . $idFactura . "'";
            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]) > 0)
            {
                $idCliente = $resultado[0]["idCliente"];
                $serie = $resultado[0]["referencia"];
                $fechaExpedicion =  darVueltaFecha($resultado[0]["fechaFactura"]); //date('d-m-Y')
                $tipoiva = $resultado[0]["iva"];
                $importeneto = $resultado[0]["neto"];
                $cuota = $resultado[0]["total_iva"];
                $importe = $importeneto + $cuota;

                $sql2 = "SELECT * FROM ordenesFactura WHERE idFactura = '" . $idFactura . "' order by idOrdenFactura asc";
                $resultado2 = $this->db->query($sql2)->result_array();
                if ( isset($resultado2[0]) > 0)
                {            
                    $concepto_general = $resultado2[0]["concepto"]; 
                }

                
            }

            // DATOS DEL USUARIO
            $sql = "SELECT * from usuarios WHERE id = '" . $this->session->userdata("usuario")["id"] . "'";
            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]) > 0)
            {
                $emisor = $resultado[0]["nombre"];
                $nif = $resultado[0]["cif"];
            }

            // DATOS DEL CLIENTE
            $sql = "SELECT * from clientes c, facturas f WHERE f.idCliente=c.id AND  c.id = '" . $idCliente . "'";
            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]) > 0)
            {
                $cliente = $resultado[0]["nombre"];
                $nif_cliente = $resultado[0]["cif"];
            }

             // DATOS DEL REGISTRO DE LA ÚLTIMA FACTURA INSERTADA DEL USUARIO
            if( isset($this->session->userdata("usuario")["trabajarComo"])  && $this->session->userdata("usuario")["trabajarComo"] != '' ){
                $sql = "SELECT huella, fechaExpedicion FROM registros WHERE id_usuario = '" . $this->session->userdata("usuario")["trabajarComo"] . "'ORDER BY id_factura desc, id DESC limit 1";
            }
            else{
                $sql = "SELECT huella, fechaExpedicion FROM registros WHERE id_usuario = '" . $this->session->userdata("usuario")["id"] . "' ORDER BY id_factura desc, id DESC limit 1";                
            }
            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]) > 0)
            {
                $huellaAntConsultada = $resultado[0]["huella"];
                $fechaAntConsultada = darVueltaFecha(str_replace('/','-',$resultado[0]["fechaExpedicion"]));
            }

            $tipo = "F1"; 
            $idSistema = "01"; //SISTEMA_V3_" . date('His'); 
            $version = "1.0";
            $numRegistro = "01";
            $modo = "S";
            $tipoHuella = "01"; 
            $xmlEnvio="";
            $estado="Correcto";
            $descripcionEstado="";
            $csv = "";
            $cadenaCSV="";
            $xmlRespuesta="";

            // FACTURA ANTERIOR
            $huellaAnt = $huellaAntConsultada;
            $fechaExpedicionAnt = $fechaAntConsultada; // dia/mes/año
            $serieAnt = $serie;

            $cadenaHuella = 'IDEmisorFactura='.$nif.'&NumSerieFactura='.$serie.'&FechaExpedicionFactura='.$fechaExpedicion.'&TipoFactura='.$tipo.'&CuotaTotal='.$cuota.'&ImporteTotal='.$importe.'&Huella='.$huellaAnt.'&FechaHoraHusoGenRegistro='.$time_stamp;
            
            $huella=trim(strtoupper(hash('sha256', $cadenaHuella)));

            // SISTEMA VERIFACTU
            if($this->session->userdata("usuario")["sistema"]=='1'){

                $contenido="<?xml version='1.0' encoding='UTF-8'?>
                    <soapenv:Envelope
                    xmlns:soapenv='http://schemas.xmlsoap.org/soap/envelope/'
                    xmlns:sum='https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/SuministroLR.xsd'
                    xmlns:sum1='https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/SuministroInformacion.xsd'
                    xmlns:xd='http://www.w3.org/2000/09/xmldsig#'>
                    <soapenv:Header/>
                    <soapenv:Body>
                        <sum:RegFactuSistemaFacturacion>
                        <sum:Cabecera>
                            <sum1:ObligadoEmision>
                                <sum1:NombreRazon>".$emisor."</sum1:NombreRazon>
                                <sum1:NIF>".$nif."</sum1:NIF>
                            </sum1:ObligadoEmision>
                        </sum:Cabecera>
                        <sum:RegistroFactura>
                            <sum1:RegistroAlta>
                                <sum1:IDVersion>1.0</sum1:IDVersion>
                                <sum1:IDFactura>
                                    <sum1:IDEmisorFactura>".$nif."</sum1:IDEmisorFactura>
                                    <sum1:NumSerieFactura>".$serie."</sum1:NumSerieFactura>
                                    <sum1:FechaExpedicionFactura>".$fechaExpedicion."</sum1:FechaExpedicionFactura>
                                </sum1:IDFactura>
                                <sum1:NombreRazonEmisor>".$emisor."</sum1:NombreRazonEmisor>
                                <sum1:TipoFactura>F1</sum1:TipoFactura>
                                <sum1:DescripcionOperacion>".$concepto_general."</sum1:DescripcionOperacion>
                                <sum1:Destinatarios>
                                    <sum1:IDDestinatario>
                                        <sum1:NombreRazon>".$cliente."</sum1:NombreRazon>
                                        <sum1:NIF>".$nif_cliente."</sum1:NIF>
                                    </sum1:IDDestinatario>
                                </sum1:Destinatarios>
                                <sum1:Desglose>
                                    <sum1:DetalleDesglose>
                                        <sum1:ClaveRegimen>01</sum1:ClaveRegimen>
                                        <sum1:CalificacionOperacion>S1</sum1:CalificacionOperacion>
                                        <sum1:TipoImpositivo>".$tipoiva."</sum1:TipoImpositivo>
                                        <sum1:BaseImponibleOimporteNoSujeto>".$importeneto."</sum1:BaseImponibleOimporteNoSujeto>
                                        <sum1:CuotaRepercutida>".$cuota."</sum1:CuotaRepercutida>
                                    </sum1:DetalleDesglose>
                                </sum1:Desglose>
                                <sum1:CuotaTotal>".$cuota."</sum1:CuotaTotal>
                                <sum1:ImporteTotal>".$importe."</sum1:ImporteTotal>
                                <sum1:Encadenamiento>";
                                if($huellaAnt!=""){
                                    $contenido.="<sum1:RegistroAnterior>
                                    <sum1:IDEmisorFactura>".$nif."</sum1:IDEmisorFactura>
                                    <sum1:NumSerieFactura>".$serieAnt."</sum1:NumSerieFactura>
                                    <sum1:FechaExpedicionFactura>".$fechaExpedicionAnt."</sum1:FechaExpedicionFactura>
                                    <sum1:Huella>".$huellaAnt."</sum1:Huella>
                                    </sum1:RegistroAnterior>";
                                }else{
                                    $contenido.="<sum1:PrimerRegistro>S</sum1:PrimerRegistro>";
                                }
                                    $contenido.="</sum1:Encadenamiento>
                                <sum1:SistemaInformatico>
                                    <sum1:NombreRazon>".$emisor."</sum1:NombreRazon>
                                    <sum1:NIF>".$nif."</sum1:NIF>
                                    <sum1:NombreSistemaInformatico>DESARROLLO PROPIO</sum1:NombreSistemaInformatico>
                                    <sum1:IdSistemaInformatico>".$idSistema."</sum1:IdSistemaInformatico>
                                    <sum1:Version>".$version."</sum1:Version>
                                    <sum1:NumeroInstalacion>01</sum1:NumeroInstalacion>
                                    <sum1:TipoUsoPosibleSoloVerifactu>S</sum1:TipoUsoPosibleSoloVerifactu>
                                    <sum1:TipoUsoPosibleMultiOT>N</sum1:TipoUsoPosibleMultiOT>
                                    <sum1:IndicadorMultiplesOT>N</sum1:IndicadorMultiplesOT>
                                </sum1:SistemaInformatico>
                                <sum1:FechaHoraHusoGenRegistro>".$time_stamp."</sum1:FechaHoraHusoGenRegistro>
                                <sum1:TipoHuella>".$tipoHuella."</sum1:TipoHuella>
                                <sum1:Huella>".$huella."</sum1:Huella>
                            </sum1:RegistroAlta>
                        </sum:RegistroFactura>
                    </sum:RegFactuSistemaFacturacion>
                    </soapenv:Body>
                </soapenv:Envelope>";

                $nombre_archivo="/hosting/www/factumarc.es/gestor/archivos/FactAlta-".$serie.".xml";   
                file_put_contents($nombre_archivo, $contenido."<br>".$cadenaHuella);
                $xmlEnvio=$contenido;
                //operacionesXML($nombre_archivo, "alta", $_SESSION['id_usuario'], $huella, $huellaAnt, $id_factura);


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
                    curl_setopt($ch, CURLOPT_KEYPASSWD, $pass_cert); // Descomentar si el PEM tiene pass

                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

                    $response = curl_exec($ch);
                    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

                    if ($response === false) {
                        echo "Error cURL: " . curl_error($ch);
                    } else {
                        //echo "HTTP CODE: " . $httpCode . "\n";
                        //echo "RESPUESTA:\n" . $response;
                        $arrayDevolver["RESPUESTA"] = $httpCode." ".$response;
                        
                        if (strpos($response, '<schema') !== false) {
                            echo "ERROR: El servidor sigue devolviendo el esquema XSD en lugar de procesar.\n";
                            echo "Intenta cambiar la URL a: https://prewww2.aeat.es/wlpl/TIKE-CONT/ws/SistemaFacturacion/AltaFactuSFV1SOAP<br />".$response;
                        } else {

                            $dom = new DOMDocument('1.0');
                            $dom->preserveWhiteSpace = false;
                            $dom->formatOutput = true;
                            $xml_response = substr($response, strpos($response, '<'));

                            if ($dom->loadXML($xml_response, LIBXML_NOERROR)) {
                                //header('Content-Type: text/xml');
                                $xmlString=trim($dom->saveXML());
                            
                                try {

                                    // 1. Cargar el XML
                                    $xml = new SimpleXMLElement($xmlString);
                                    $nombre_archivo="/hosting/www/factumarc.es/gestor/archivos/FactAlta-".$serie."-respuesta.xml";   
                                    file_put_contents($nombre_archivo, $xmlString); 
                                    $xmlRespuesta=$xmlString;

                                    // 2. Registrar los Namespaces
                                    // tikR: Para la estructura de la respuesta (RespuestaSuministro.xsd)
                                    // tik:  Para los datos comunes como NIF, NumSerie, etc. (SuministroInformacion.xsd)
                                    $xml->registerXPathNamespace('tikR', 'https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/RespuestaSuministro.xsd');
                                    $xml->registerXPathNamespace('tik', 'https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/SuministroInformacion.xsd');

                                    // 3. Obtener Estado Global del Envío
                                    // Si envías varias facturas, este estado puede ser "ParcialmenteCorrecto" o "Incorrecto"
                                    $estadoGlobal = $xml->xpath('//tikR:EstadoEnvio');
                                    $estado=(string)$estadoGlobal[0];
                                    $RespuestaLinea = $xml->xpath('//tikR:RespuestaLinea');
                                    /*$descripcionEstadoReg = (string)$RespuestaLinea[2];
                                    $descripcionEstadoCod = (string)$RespuestaLinea[3];
                                    $descripcionEstadoDesc = (string)$RespuestaLinea[4];*/
                                    $descripcionEstado=""; //$descripcionEstadoReg." - ".$descripcionEstadoCod." - ".$descripcionEstadoDesc;
                                    $csv = $xml->xpath('//tikR:CSV');
                                    $cadenaCSV=(string)$csv[0];

                                } catch (Exception $e) {
                                    echo "Error leyendo XML: " . $e->getMessage();
                                }
                            }
                        }
                    
                    curl_close($ch);
                    }

                } // IF SISTEMA VERIFACTU


                $arrayDevolver["estado"] = "KO";

                // ACTUALIZACIÓN ESTADO DE LA FACTURA
                $actualizacionFactura["estado"] = 1;
                $this->db->where("idFactura", $idFactura);
                $this->db->update("facturas", $actualizacionFactura);

                
                // INSERCIÓN DEL ALTA DEL REGISTRO
                $registro["id_usuario"] = $this->session->userdata("usuario")["id"];
                $registro["id_factura"] = $idFactura;
                $registro["tipo"] = "alta";
                $registro["huella"] = $huella;
                $registro["estado"] = $estado;
                $registro["descripcionEstado"] = $descripcionEstado;
                $registro["time_stamp"] = $time_stamp;
                $registro["importe"] = $importe;
                $registro["fechaRegistro"] = date('Y-m-d');
                $registro["huellaAnt"] = $huellaAnt;
                $registro["csv"] = $cadenaCSV;
                $registro["xmlEnvio"] = $xmlEnvio;
                $registro["xmlRespuesta"] = $xmlRespuesta;
                $registro["sistema"] = $this->session->userdata("usuario")["sistema"];
                $registro["fechaExpedicion"] = darVueltaFecha($fechaExpedicion);
                $registro["periodo"] = damePeriodo($fechaExpedicion);

                //Inserción
                $this->db->insert("registros", $registro); 
                
                if ($this->db->affected_rows() > 0)
                {
                    $arrayDevolver["idDeRegistroInsertado"] = $this->db->insert_id();
                    $arrayDevolver["estado"] = "OK";
                    $arrayDevolver["tipo"]="alta";
                }
            
        }    
        
        return $arrayDevolver;
    }




    public function modificarFactura($idFactura = 0){

        $arrayDevolver["estado"] = "KO";
        $idFacturaSigConsultada=0;

        if ($idFactura != "")
        {

            //$idFactura=descifrarAES($idFactura);

            ////////////////////// DATOS NECESARIOS PARA EL XML //////////////////////
            $time_stamp = date('Y-m-d\TH:i:sP'); // Ej: 2025-11-25T10:00:00+01:00

            // DATOS DE LA FACTURA
            $sql = "SELECT * from facturas WHERE idFactura = '" . $idFactura . "'";
            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]) > 0)
            {
                $idCliente = $resultado[0]["idCliente"];
                $serie = $resultado[0]["referencia"];
                $fechaExpedicion =  darVueltaFecha($resultado[0]["fechaFactura"]); //date('d-m-Y')
                $tipoiva = $resultado[0]["iva"];
                $importeneto = $resultado[0]["neto"];
                $cuota = $resultado[0]["total_iva"];
                $importe = $importeneto + $cuota;

                $sql2 = "SELECT * FROM ordenesFactura WHERE idFactura = '" . $idFactura . "' order by idOrdenFactura asc";
                $resultado2 = $this->db->query($sql2)->result_array();
                if ( isset($resultado2[0]) > 0)
                {            
                    $concepto_general = $resultado2[0]["concepto"]; 
                }

                
            }

            // DATOS DEL USUARIO
            $sql = "SELECT * from usuarios WHERE id = '" . $this->session->userdata("usuario")["id"] . "'";
            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]) > 0)
            {
                $emisor = $resultado[0]["nombre"];
                $nif = $resultado[0]["cif"];
                $plantillaFactura=$resultado[0]["plantillaFactura"];
            }

            // DATOS DEL CLIENTE
            $sql = "SELECT * from clientes c, facturas f WHERE f.idCliente=c.id AND  c.id = '" . $idCliente . "'";
            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]) > 0)
            {
                $cliente = $resultado[0]["nombre"];
                $nif_cliente = $resultado[0]["cif"];
                $emailCliente = $resultado[0]["email"];
            }


            // DATOS DEL ÚLTIMO REGISTRO INSERTADO DE LA MISMA FACTURA
            if( $this->session->userdata("usuario")["trabajarComo"] == '' ){
                $sql = "SELECT distinct id_factura, huella, fechaExpedicion FROM registros WHERE id_usuario = '" . $this->session->userdata("usuario")["id"] . "' and id_factura='".$idFactura."'  ORDER BY id_factura desc, id desc limit 1";
            }
            else{
                $sql = "SELECT distinct id_factura, huella, fechaExpedicion FROM registros WHERE id_usuario = '" . $this->session->userdata("usuario")["trabajarComo"] . "'  and id_factura='".$idFactura."'  ORDER BY id_factura desc, id desc limit 1";
            }

            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]))
            {
                $id_facturaAntConsultada = $resultado[0]["id_factura"];
                $huellaAntConsultada = $resultado[0]["huella"];
                $fechaAntConsultada = darVueltaFecha(str_replace('/','-',$resultado[0]["fechaExpedicion"]));
            }
            //**** FIN DATOS DEL ÚLTIMO REGISTRO INSERTADO DE LA MISMA FACTURA


            // DATOS DEL REGISTRO DE LA SIGUIENTE FACTURA INSERTADA
            if( $this->session->userdata("usuario")["trabajarComo"] == '' ){
                $sql = "SELECT id, id_factura, huella, fechaExpedicion FROM registros WHERE id_usuario = '" . $this->session->userdata("usuario")["id"] . "' and id_factura>'".$idFactura."' ORDER BY id_factura ASC, id asc limit 1";
            }
            else{
                $sql = "SELECT id, id_factura, huella, fechaExpedicion FROM registros WHERE id_usuario = '" . $this->session->userdata("usuario")["trabajarComo"] . "'  and id_factura>'".$idFactura."' ORDER BY id_factura ASC, id asc limit 1";
            }

            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]))
            {
                $huellaSigConsultada = $resultado[0]["huella"];
                $idFacturaSigConsultada = $resultado[0]["id"];
            }
            //**** FIN DATOS DEL REGISTRO DE LA SIGUIENTE FACTURA INSERTADA


            $tipo = "F1"; 
            $idSistema = "01"; //SISTEMA_V3_" . date('His'); 
            $version = "1.0";
            $numRegistro = "01";
            $modo = "S";
            $tipoHuella = "01"; 

            $xmlEnvio="";
            $estado="Correcto";
            $descripcionEstado="";
            $csv = "";
            $cadenaCSV="";
            $xmlRespuesta="";

            // FACTURA ANTERIOR
            $huellaAnt = $huellaAntConsultada;
            $fechaExpedicionAnt = $fechaAntConsultada; // dia/mes/año
            $serieAnt = $serie;

            $cadenaHuella = 'IDEmisorFactura='.$nif.'&NumSerieFactura='.$serie.'&FechaExpedicionFactura='.$fechaExpedicion.'&TipoFactura='.$tipo.'&CuotaTotal='.$cuota.'&ImporteTotal='.$importe.'&Huella='.$huellaAnt.'&FechaHoraHusoGenRegistro='.$time_stamp;
        
            $huella=trim(strtoupper(hash('sha256', $cadenaHuella)));

            //ACTUALIZAMOS LA HUELLA_ANT DEL REGISTRO DE LA SIGUIENTE FACTURA INSERTADA
            if ($idFacturaSigConsultada>0)
            {
                $actualizacionRegistro["huellaAnt"] = $huella;
                $this->db->where("id", $idFacturaSigConsultada);
                $this->db->update("registros", $actualizacionRegistro);
            }            

            // SISTEMA VERIFACTU
            if($this->session->userdata("usuario")["sistema"]=='1'){
                $contenido="<?xml version='1.0' encoding='UTF-8'?>
                        <soapenv:Envelope
                        xmlns:soapenv='http://schemas.xmlsoap.org/soap/envelope/'
                        xmlns:sum='https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/SuministroLR.xsd'
                        xmlns:sum1='https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/SuministroInformacion.xsd'
                        xmlns:xd='http://www.w3.org/2000/09/xmldsig#'>
                        <soapenv:Header/>
                        <soapenv:Body>
                           <sum:RegFactuSistemaFacturacion>
                            <sum:Cabecera>
                                <sum1:ObligadoEmision>
                                    <sum1:NombreRazon>".$emisor."</sum1:NombreRazon>
                                    <sum1:NIF>".$nif."</sum1:NIF>
                                </sum1:ObligadoEmision>
                            </sum:Cabecera>
                            <sum:RegistroFactura>
                                <sum1:RegistroAlta>
                                    <sum1:IDVersion>1.0</sum1:IDVersion>
                                    <sum1:IDFactura>
                                        <sum1:IDEmisorFactura>".$nif."</sum1:IDEmisorFactura>
                                        <sum1:NumSerieFactura>".$serie."</sum1:NumSerieFactura>
                                        <sum1:FechaExpedicionFactura>".$fechaExpedicion."</sum1:FechaExpedicionFactura>
                                    </sum1:IDFactura>
                                    <sum1:NombreRazonEmisor>".$emisor."</sum1:NombreRazonEmisor>
                                    <sum1:Subsanacion>S</sum1:Subsanacion>
                                    <sum1:TipoFactura>F1</sum1:TipoFactura>
                                    <sum1:DescripcionOperacion>".$concepto_general."</sum1:DescripcionOperacion>
                                    <sum1:Destinatarios>
                                        <sum1:IDDestinatario>
                                            <sum1:NombreRazon>".$cliente."</sum1:NombreRazon>
                                            <sum1:NIF>".$nif_cliente."</sum1:NIF>
                                        </sum1:IDDestinatario>
                                    </sum1:Destinatarios>
                                    <sum1:Desglose>
                                        <sum1:DetalleDesglose>
                                            <sum1:ClaveRegimen>01</sum1:ClaveRegimen>
                                            <sum1:CalificacionOperacion>S1</sum1:CalificacionOperacion>
                                            <sum1:TipoImpositivo>".$tipoiva."</sum1:TipoImpositivo>
                                            <sum1:BaseImponibleOimporteNoSujeto>".$importeneto."</sum1:BaseImponibleOimporteNoSujeto>
                                            <sum1:CuotaRepercutida>".$cuota."</sum1:CuotaRepercutida>
                                        </sum1:DetalleDesglose>
                                    </sum1:Desglose>
                                    <sum1:CuotaTotal>".$cuota."</sum1:CuotaTotal>
                                    <sum1:ImporteTotal>".$importe."</sum1:ImporteTotal>
                                    <sum1:Encadenamiento>
                                        <sum1:RegistroAnterior>
                                            <sum1:IDEmisorFactura>".$nif."</sum1:IDEmisorFactura>
                                            <sum1:NumSerieFactura>".$serieAnt."</sum1:NumSerieFactura>
                                            <sum1:FechaExpedicionFactura>".$fechaExpedicionAnt."</sum1:FechaExpedicionFactura>
                                            <sum1:Huella>".$huellaAnt."</sum1:Huella>
                                        </sum1:RegistroAnterior>
                                    </sum1:Encadenamiento>
                                    <sum1:SistemaInformatico>
                                        <sum1:NombreRazon>".$emisor."</sum1:NombreRazon>
                                        <sum1:NIF>".$nif."</sum1:NIF>
                                        <sum1:NombreSistemaInformatico>DESARROLLO PROPIO</sum1:NombreSistemaInformatico>
                                        <sum1:IdSistemaInformatico>".$idSistema."</sum1:IdSistemaInformatico>
                                        <sum1:Version>".$version."</sum1:Version>
                                        <sum1:NumeroInstalacion>01</sum1:NumeroInstalacion>
                                        <sum1:TipoUsoPosibleSoloVerifactu>S</sum1:TipoUsoPosibleSoloVerifactu>
                                        <sum1:TipoUsoPosibleMultiOT>N</sum1:TipoUsoPosibleMultiOT>
                                        <sum1:IndicadorMultiplesOT>N</sum1:IndicadorMultiplesOT>
                                    </sum1:SistemaInformatico>
                                    <sum1:FechaHoraHusoGenRegistro>".$time_stamp."</sum1:FechaHoraHusoGenRegistro>
                                    <sum1:TipoHuella>".$tipoHuella."</sum1:TipoHuella>
                                    <sum1:Huella>".$huella."</sum1:Huella>
                                </sum1:RegistroAlta>
                            </sum:RegistroFactura>
                        </sum:RegFactuSistemaFacturacion>
                        </soapenv:Body>
                    </soapenv:Envelope>";


                $nombre_archivo="/hosting/www/factumarc.es/gestor/archivos/FactMod-".$serie.".xml";   
                file_put_contents($nombre_archivo, $contenido);
                $xmlEnvio=$contenido;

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
                curl_setopt($ch, CURLOPT_KEYPASSWD, $certPath); // Descomentar si el PEM tiene pass

                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

                if ($response === false) {
                    echo "Error cURL: " . curl_error($ch);
                } else {
                    //echo "HTTP CODE: " . $httpCode . "\n";
                    //echo "RESPUESTA:\n" . $response;
                    $arrayDevolver["RESPUESTA"] = $httpCode." ".$response;
                    
                    if (strpos($response, '<schema') !== false) {
                        echo "ERROR: El servidor sigue devolviendo el esquema XSD en lugar de procesar.\n";
                        echo "Intenta cambiar la URL a: https://prewww2.aeat.es/wlpl/TIKE-CONT/ws/SistemaFacturacion/AltaFactuSFV1SOAP<br />".$response;
                    } else {

                        $dom = new DOMDocument('1.0');
                        $dom->preserveWhiteSpace = false;
                        $dom->formatOutput = true;
                        $xml_response = substr($response, strpos($response, '<'));

                        if ($dom->loadXML($xml_response, LIBXML_NOERROR)) {
                            //header('Content-Type: text/xml');
                            $xmlString=trim($dom->saveXML());
                        
                            try {

                                // 1. Cargar el XML
                                $xml = new SimpleXMLElement($xmlString);
                                $nombre_archivo="/hosting/www/factumarc.es/gestor/archivos/FactMod-".$serie."-respuesta.xml";   
                                file_put_contents($nombre_archivo, $xmlString); 
                                $xmlRespuesta=$xmlString;

                                // 2. Registrar los Namespaces
                                // tikR: Para la estructura de la respuesta (RespuestaSuministro.xsd)
                                // tik:  Para los datos comunes como NIF, NumSerie, etc. (SuministroInformacion.xsd)
                                $xml->registerXPathNamespace('tikR', 'https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/RespuestaSuministro.xsd');
                                $xml->registerXPathNamespace('tik', 'https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/SuministroInformacion.xsd');

                                // 3. Obtener Estado Global del Envío
                                // Si envías varias facturas, este estado puede ser "ParcialmenteCorrecto" o "Incorrecto"
                                $estadoGlobal = $xml->xpath('//tikR:EstadoEnvio');
                                $estado=(string)$estadoGlobal[0];
                                $descripcionEstado="";
                                $csv = $xml->xpath('//tikR:CSV');
                                $cadenaCSV=(string)$csv[0];

                            } catch (Exception $e) {
                                echo "Error leyendo XML: " . $e->getMessage();
                            }
                        }
                    }
                    curl_close($ch);
                    }
                } // IF SISTEMA VERIFACTU


                $arrayDevolver["estado"] = "KO";

                // ACTUALIZACIÓN DEL ESTADO DE LA FACTURA
                $actualizacionFactura["estado"] = 2;
                $this->db->where("idFactura", $idFactura);
                $this->db->update("facturas", $actualizacionFactura);

                
                // INSERCIÓN DEL REGISTRO DE MODIFICACIÓN
                $registro["id_usuario"] = $this->session->userdata("usuario")["id"];
                $registro["id_factura"] = $idFactura;
                $registro["tipo"] = "modificada";
                $registro["estado"] = $estado;
                $registro["descripcionEstado"] = $descripcionEstado;
                $registro["importe"] = $importe;
                $registro["time_stamp"] = $time_stamp;
                $registro["fechaRegistro"] = date('Y-m-d');
                $registro["huella"] = $huella;
                $registro["huellaAnt"] = $huellaAnt;
                $registro["csv"] = $cadenaCSV;
                $registro["xmlEnvio"] = $xmlEnvio;
                $registro["xmlRespuesta"] = $xmlRespuesta;
                $registro["sistema"] = $this->session->userdata("usuario")["sistema"];
                $registro["fechaExpedicion"] = darVueltaFecha($fechaExpedicion);
                $registro["periodo"] = damePeriodo($fechaExpedicion);

                $this->db->insert("registros", $registro);
                if ($this->db->affected_rows() > 0)
                {
                    $arrayDevolver["idDeRegistroInsertado"] = $this->db->insert_id();
                    $arrayDevolver["estado"] = "OK";
                    $arrayDevolver["tipo"]="modificacion";
                }
                
                
            
            
        }
        
        return $arrayDevolver;
    }

    public function anularFactura($idFactura = 0)
    {

        $arrayDevolver["estado"] = "KO";
        $idFacturaSigConsultada=0;

        if ($idFactura != "")
        {

            $idFactura=descifrarAES($idFactura);
            
            ////////////////////// DATOS NECESARIOS PARA EL XML //////////////////////
            $time_stamp = date('Y-m-d\TH:i:sP'); // Ej: 2025-11-25T10:00:00+01:00

            // DATOS DE LA FACTURA
            $sql = "SELECT * from facturas WHERE idFactura = '" . $idFactura . "'";
            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]) > 0)
            {
                $idCliente = $resultado[0]["idCliente"];
                $serie = $resultado[0]["referencia"];
                $fechaExpedicion =  darVueltaFecha($resultado[0]["fechaFactura"]); //date('d-m-Y')
                $tipoiva = $resultado[0]["iva"];
                
                $tipoiva = $resultado[0]["iva"];
                $importeneto = $resultado[0]["neto"];
                $cuota = $resultado[0]["total_iva"];
                $importe = $importeneto + $cuota;

            }

            // DATOS DEL USUARIO
            $sql = "SELECT * from usuarios WHERE id = '" . $this->session->userdata("usuario")["id"] . "'";
            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]) > 0)
            {
                $emisor = $resultado[0]["nombre"];
                $nif = $resultado[0]["cif"];
            }

            // DATOS DEL CLIENTE
            $sql = "SELECT * from clientes c, facturas f WHERE f.idCliente=c.id AND  c.id = '" . $idCliente . "'";
            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]) > 0)
            {
                $cliente = $resultado[0]["nombre"];
                $nif_cliente = $resultado[0]["cif"];
            }


            // DATOS DEL ÚLTIMO REGISTRO INSERTADO DE LA MISMA FACTURA
            if( $this->session->userdata("usuario")["trabajarComo"] == '' ){
                $sql = "SELECT distinct id_factura, huella, fechaExpedicion FROM registros WHERE id_usuario = '" . $this->session->userdata("usuario")["id"] . "' and id_factura='".$idFactura."'  ORDER BY id_factura desc, id desc limit 1";
            }
            else{
                $sql = "SELECT distinct id_factura, huella, fechaExpedicion FROM registros WHERE id_usuario = '" . $this->session->userdata("usuario")["trabajarComo"] . "'  and id_factura='".$idFactura."'  ORDER BY id_factura desc, id desc limit 1";
            }

            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]))
            {
                $id_facturaAntConsultada = $resultado[0]["id_factura"];
                $huellaAntConsultada = $resultado[0]["huella"];
                $fechaAntConsultada = darVueltaFecha(str_replace('/','-',$resultado[0]["fechaExpedicion"]));
            }
            //**** FIN DATOS DEL ÚLTIMO REGISTRO INSERTADO DE LA MISMA FACTURA


            // DATOS DEL REGISTRO DE LA SIGUIENTE FACTURA INSERTADA
            if( $this->session->userdata("usuario")["trabajarComo"] == '' ){
                $sql = "SELECT id, id_factura, huella, fechaExpedicion FROM registros WHERE id_usuario = '" . $this->session->userdata("usuario")["id"] . "' and id_factura>'".$idFactura."' ORDER BY id_factura ASC, id asc limit 1";
            }
            else{
                $sql = "SELECT id, id_factura, huella, fechaExpedicion FROM registros WHERE id_usuario = '" . $this->session->userdata("usuario")["trabajarComo"] . "'  and id_factura>'".$idFactura."' ORDER BY id_factura ASC, id asc limit 1";
            }

            $resultado = $this->db->query($sql)->result_array();
            if ( isset($resultado[0]))
            {
                $huellaSigConsultada = $resultado[0]["huella"];
                $idFacturaSigConsultada = $resultado[0]["id"];
            }
            //**** FIN DATOS DEL REGISTRO DE LA SIGUIENTE FACTURA INSERTADA

            $tipo = "F1"; 
            $idSistema = "01"; //SISTEMA_V3_" . date('His'); 
            $version = "1.0";
            $numRegistro = "01";
            $modo = "S";
            $tipoHuella = "01"; 

            $xmlEnvio="";
            $estado="Anulado";
            $descripcionEstado="";
            $csv = "";
            $cadenaCSV="";
            $xmlRespuesta="";

            // FACTURA ANTERIOR
            $huellaAnt = $huellaAntConsultada;
            $fechaExpedicionAnt = date('d-m-Y'); // dia/mes/año
            $serieAnt = $serie;

            $cadenaHuella = 'IDEmisorFacturaAnulada='.$nif.'&NumSerieFacturaAnulada='.$serie.'&FechaExpedicionFacturaAnulada='.$fechaExpedicion.'&Huella='.$huellaAnt.'&FechaHoraHusoGenRegistro='.$time_stamp;

        
            $huella=trim(strtoupper(hash('sha256', $cadenaHuella)));

            //ACTUALIZAMOS LA HUELLA_ANT DEL PRIMER REGISTRO DE LA SIGUIENTE FACTURA INSERTADA
            if ($idFacturaSigConsultada>0)
            {
                $actualizacionRegistro["huellaAnt"] = $huella;
                $this->db->where("id", $idFacturaSigConsultada);
                $this->db->update("registros", $actualizacionRegistro);
            }            

            // SISTEMA VERIFACTU
            if($this->session->userdata("usuario")["sistema"]=='1'){

                $contenido="<?xml version='1.0' encoding='UTF-8'?>
                        <soapenv:Envelope xmlns:soapenv='http://schemas.xmlsoap.org/soap/envelope/'
                    xmlns:sum='https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/SuministroLR.xsd'
                    xmlns:sum1='https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/SuministroInformacion.xsd'
                    xmlns:xd='http://www.w3.org/2000/09/xmldsig#'>
                        <soapenv:Header/>
                            <soapenv:Body>
                                <sum:RegFactuSistemaFacturacion>
                                    <sum:Cabecera>
                                        <sum1:ObligadoEmision>
                                            <sum1:NombreRazon>".$emisor."</sum1:NombreRazon>
                                            <sum1:NIF>".$nif."</sum1:NIF>
                                        </sum1:ObligadoEmision>
                                    </sum:Cabecera>
                                    <sum:RegistroFactura>
                                        <sum1:RegistroAnulacion>
                                            <sum1:IDVersion>1.0</sum1:IDVersion>
                                            <sum1:IDFactura>
                                                <sum1:IDEmisorFacturaAnulada>".$nif."</sum1:IDEmisorFacturaAnulada>
                                                <sum1:NumSerieFacturaAnulada>".$serie."</sum1:NumSerieFacturaAnulada>
                                                <sum1:FechaExpedicionFacturaAnulada>".$fechaExpedicion."</sum1:FechaExpedicionFacturaAnulada>
                                            </sum1:IDFactura>
                                            <sum1:Encadenamiento>
                                                <sum1:RegistroAnterior>
                                                    <sum1:IDEmisorFactura>".$nif."</sum1:IDEmisorFactura>
                                                    <sum1:NumSerieFactura>".$serieAnt."</sum1:NumSerieFactura>
                                                    <sum1:FechaExpedicionFactura>".$fechaExpedicionAnt."</sum1:FechaExpedicionFactura>
                                                    <sum1:Huella>".$huellaAnt."</sum1:Huella>
                                                </sum1:RegistroAnterior>
                                            </sum1:Encadenamiento>
                                            <sum1:SistemaInformatico>
                                                <sum1:NombreRazon>".$emisor."</sum1:NombreRazon>
                                                <sum1:NIF>".$nif."</sum1:NIF>
                                                <sum1:NombreSistemaInformatico>DESARROLLO PROPIO</sum1:NombreSistemaInformatico>
                                                <sum1:IdSistemaInformatico>".$idSistema."</sum1:IdSistemaInformatico>
                                                <sum1:Version>".$version."</sum1:Version>
                                                <sum1:NumeroInstalacion>01</sum1:NumeroInstalacion>
                                                <sum1:TipoUsoPosibleSoloVerifactu>S</sum1:TipoUsoPosibleSoloVerifactu>
                                                <sum1:TipoUsoPosibleMultiOT>N</sum1:TipoUsoPosibleMultiOT>
                                                <sum1:IndicadorMultiplesOT>N</sum1:IndicadorMultiplesOT>
                                            </sum1:SistemaInformatico>
                                            <sum1:FechaHoraHusoGenRegistro>".$time_stamp."</sum1:FechaHoraHusoGenRegistro>
                                            <sum1:TipoHuella>".$tipoHuella."</sum1:TipoHuella>
                                            <sum1:Huella>".$huella."</sum1:Huella>
                                        </sum1:RegistroAnulacion>
                                    </sum:RegistroFactura>
                                </sum:RegFactuSistemaFacturacion>
                            </soapenv:Body>
                        </soapenv:Envelope>";


                $nombre_archivo="/hosting/www/factumarc.es/gestor/archivos/FactAnul-".$serie.".xml";   
                file_put_contents($nombre_archivo, $contenido."<br>".$cadenaHuella);
                $xmlEnvio=$contenido;
                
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
                curl_setopt($ch, CURLOPT_KEYPASSWD, $pass_cert); // Descomentar si el PEM tiene pass

                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($response === false) {
                    echo "Error cURL: " . curl_error($ch);
                } else {
                    //echo "HTTP CODE: " . $httpCode . "\n";
                    //echo "RESPUESTA:\n" . $response;
                    $arrayDevolver["RESPUESTA"] = $httpCode." ".$response;
                    
                    if (strpos($response, '<schema') !== false) {
                        echo "ERROR: El servidor sigue devolviendo el esquema XSD en lugar de procesar.\n";
                        echo "Intenta cambiar la URL a: https://prewww2.aeat.es/wlpl/TIKE-CONT/ws/SistemaFacturacion/AltaFactuSFV1SOAP<br />".$response;
                    } else {

                        $dom = new DOMDocument('1.0');
                        $dom->preserveWhiteSpace = false;
                        $dom->formatOutput = true;
                        $xml_response = substr($response, strpos($response, '<'));

                        if ($dom->loadXML($xml_response, LIBXML_NOERROR)) {
                            //header('Content-Type: text/xml');
                            $xmlString=trim($dom->saveXML());
                        
                            try {

                                // 1. Cargar el XML
                                $xml = new SimpleXMLElement($xmlString);
                                $nombre_archivo="/hosting/www/factumarc.es/gestor/archivos/FactAnul-".$serie."-respuesta.xml";   
                                file_put_contents($nombre_archivo, $xmlString);
                                $xmlRespuesta=$xmlString;

                                // 2. Registrar los Namespaces
                                // tikR: Para la estructura de la respuesta (RespuestaSuministro.xsd)
                                // tik:  Para los datos comunes como NIF, NumSerie, etc. (SuministroInformacion.xsd)
                                $xml->registerXPathNamespace('tikR', 'https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/RespuestaSuministro.xsd');
                                $xml->registerXPathNamespace('tik', 'https://www2.agenciatributaria.gob.es/static_files/common/internet/dep/aplicaciones/es/aeat/tike/cont/ws/SuministroInformacion.xsd');

                                // 3. Obtener Estado Global del Envío
                                // Si envías varias facturas, este estado puede ser "ParcialmenteCorrecto" o "Incorrecto"
                                $estadoGlobal = $xml->xpath('//tikR:EstadoEnvio');
                                $estado=(string)$estadoGlobal[0];
                                $csv = $xml->xpath('//tikR:CSV');
                                $cadenaCSV=(string)$csv[0];

                            } catch (Exception $e) {
                                echo "Error leyendo XML: " . $e->getMessage();
                            }
                        }
                    }
                }
                } // IF SISTEMA VERIFACTU


                $arrayDevolver["estado"] = "KO";

                $actualizacionFactura["estado"] = 3;
                $this->db->where("idFactura", $idFactura);
                $this->db->update("facturas", $actualizacionFactura);

                
                // AÑADIMOS REGISTRO DE ANULACIÓN
                $registro["id_usuario"] = $this->session->userdata("usuario")["id"];
                $registro["id_factura"] = $idFactura;
                $registro["tipo"] = "anulada";
                $registro["estado"] = $estado;
                $registro["importe"] = $importe;
                $registro["time_stamp"] = $time_stamp;
                $registro["fechaRegistro"] = date('Y-m-d');
                $registro["huella"] = $huella;
                $registro["huellaAnt"] = $huellaAnt;
                $registro["csv"] = $cadenaCSV;
                $registro["xmlEnvio"] = $xmlEnvio;
                $registro["xmlRespuesta"] = $xmlRespuesta;
                $registro["sistema"] = $this->session->userdata("usuario")["sistema"];
                $registro["fechaExpedicion"] = darVueltaFecha($fechaExpedicion);
                $registro["periodo"] = damePeriodo($fechaExpedicion);

                
                $this->db->insert("registros", $registro); //Inserción
                if ($this->db->affected_rows() > 0)
                {
                    $arrayDevolver["idDeRegistroInsertado"] = $this->db->insert_id();
                    $arrayDevolver["estado"] = "OK";
                    $arrayDevolver["hash"]=$cadenaHuella;
                }
            

        }    
        return $arrayDevolver;
    }


public function enviarFacturaPorEmail($idFacturaCifrada, $plantillaFactura)
    {
        

        //DEVUELVE FACTURA PDF EN CADENA $pdf_string
        include(FCPATH . "archivosAjax/enviarFactura.php");

        //'.$datos['nombre'].'

        //CREACIÓN DE EMAIL 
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
                                Factura enviada:
                            </h2>
                            <p style="margin-top: 0; color: #51545e; font-size: 16px; line-height: 1.625; text-align: left;">
                                <p>'.$razonSocial_usuario.' te ha enviado una factura con referencia '.$referencia.' y fecha de expedición '.$fechaFactura.' a través de FactuMarc, el gestor de facturas verificables con la sede electrónica de la AEAT.</p>
                            </p>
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
        $this->email->to($email_cliente);
        $this->email->reply_to($email_usuario);
        $this->email->subject('Factura enviada por '.$razonSocial_usuario.' a través de FactuMarc');
        $this->email->message($contenido);
        $this->email->attach($pdf_string, 'attachment', 'factura-'.$referencia.'.pdf', 'application/pdf');

        $this->email->send();


        //GUARDO REGISTRO EMAIL ENVIADO
        $time_stamp = date('Y-m-d\TH:i:sP'); // Ej: 2025-11-25T10:00:00+01:00
        $registroEmails["idUsuario"] = $this->session->userdata("usuario")["id"];
        $registroEmails["razonSocialCliente"] = $razonSocial_cliente;
        $registroEmails["idFactura"] = $idFactura;
        $registroEmails["time_stamp"] = $time_stamp;
        $registroEmails["emailCliente"] = $email_cliente;

        $this->db->insert("registrosEmails", $registroEmails); //Inserción
        
    }



}