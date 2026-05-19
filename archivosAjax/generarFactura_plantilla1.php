<?php


$contenido='
<style>
    /* Estilos generales */
    body { font-family: sans-serif; font-size: 12px; }
    
    /* Adaptación de la tabla */
    table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed; /* Ayuda a controlar el ancho de columnas */
        margin-bottom: 5px;
        border: none;
    }
    
    th, td {
        border: none;
        padding: 5px;
        word-wrap: break-word; /* Evita que el texto largo rompa la tabla */
    }
    
    /* Encabezado repetible */
    thead {
        display: table-header-group;
        background-color: #333;
        color: white;
    }
    
    /* Filas alternas (Zebra) */
    tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    
    /* Controlar anchos específicos de columnas */
    .col-id { width: 10%; }
    .col-desc { width: 70%; }
    .col-precio { width: 20%; text-align: right; }

    /* Evitar que una fila se corte entre dos páginas */
    tr {
        page-break-inside: avoid;
    }
    /* 2. Configurar el pie de página */
    footer {
        position: fixed; 
        margin-bottom: 20px;
        bottom: -30px; /* Se coloca en el margen inferior */
        left: 0px; 
        right: 0px;
        padding: 5px 0;
        text-align: center;
        border-top: 1px solid #C0C0C0;
        font-size:10px;
        background-color: #f9f9f9;
    }
</style>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "https://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="https://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>FACTURA '.$referencia.'</title>
</head>
<body>
<table align="center" style="border:none">
    <tbody>
        <tr>
            <td valign="top">
                <table width="100%" cellspacing="0" cellpadding="0">
                    <tbody>
                        <tr>
                            <td valign="bottom" width="50%" height="50"><div align="left">';
                                if($urlLogo!=""){ 
                                    $contenido.='<img src="'.$urlLogo.'" height="100px">';
                                } 
                            $contenido.='</div><br></td>
                            <td width="50%">&nbsp;</td>
                        </tr>
                    </tbody>
                </table>
                <table width="100%" cellspacing="0" cellpadding="0">
                    <tbody>
                        <tr>
                            <td valign="top" width="35%" style="font-size:12px;">
                                <p>Facturar a: </p>
                                '.$razonSocial_cliente.'<br> 
                                CIF/NIF: '.$cif_cliente.'<br>
                                '.$direccion_cliente.'
                            </td>
                            <td valign="top" width="35%"></td>
                            <td valign="top" width="30%" style="font-size:12px;"><h3>Fecha de la factura: '.$fechaFactura.'</h3></td>
                      </tr>
                    </tbody>
                </table>';
                if($estado==3){
                    $contenido.='<table width="100%" height="100" cellspacing="0" cellpadding="0">
                        <tbody>
                            <tr>
                                <td><div align="center" style="font-size: 20px; color: #B60000; font-weight: bold;">ANULADA</div></td>
                            </tr>
                        </tbody>
                    </table>';
                }
                $contenido.='<table width="100%" height="100" cellspacing="0" cellpadding="0">
                    <tbody>
                        <tr>
                            <td><div align="center" style="font-size: 14px;font-weight: bold;"><p>Factura nº:  '.$referencia.'</p></div></td>
                        </tr>
                    </tbody>
                </table>
                <table width="100%" cellspacing="0" cellpadding="2" border="1" bordercolor="#CCCCCC">
                    <tbody>
                        <tr>
                            <td width="55%" bordercolor="#ccc" bgcolor="#f2f2f2" style="font-size:12px;"><strong>Descripción </strong></td>
                            <td width="15%" bordercolor="#ccc" bgcolor="#f2f2f2" style="font-size:12px;" align="center"><strong>Cantidad</strong></td>
                            <td width="15%" bordercolor="#ccc" bgcolor="#f2f2f2" style="font-size:12px;" align="right"><strong>Precio</strong></td>
                            <td width="15%" bordercolor="#ccc" bgcolor="#f2f2f2" style="font-size:12px;" align="right"><strong>Suma</strong></td>
                        </tr>';

                        if(isset($con)){
                            $query=mysqli_query($con,"SELECT * from ordenesFactura WHERE idFactura='".$idFactura."' and idUsuario='".$idUsuario."' order by idOrdenFactura asc");
                            while($datosOrden = mysqli_fetch_array($query)){ 

                                $contenido.='<tr>
                                    <td valign="top" style="font-size:12px;">'.$datosOrden['concepto'].'</td>
                                    <td valign="top" style="font-size:12px;" align="center">'.$datosOrden['cantidad'].'</td>
                                    <td valign="top" style="font-size:12px;" align="right">'.$datosOrden['precio'].' €</td>
                                    <td valign="top" style="font-size:12px;" align="right">'.$datosOrden['total'].' €</td>
                                </tr>';
                            }
                        }else{
                            $sql = "SELECT * from ordenesFactura WHERE idFactura='".$idFactura."' and idUsuario='".$idUsuario."' order by idOrdenFactura asc";
                            $resultado = $this->db->query($sql);
                            foreach ($resultado->result_array() as $key => $valor) {

                                $contenido.='<tr>
                                    <td valign="top" style="font-size:12px;">'.$valor['concepto'].'</td>
                                    <td valign="top" style="font-size:12px;" align="center">'.$valor['cantidad'].'</td>
                                    <td valign="top" style="font-size:12px;" align="right">'.$valor['precio'].' €</td>
                                    <td valign="top" style="font-size:12px;" align="right">'.$valor['total'].' €</td>
                                </tr>';
                            }
                        }

                        $contenido.='<tr>
                            <td valign="top" style="font-size:12px;">&nbsp;</td>
                            <td valign="top" style="font-size:12px;">&nbsp;</td>
                            <td valign="top" style="font-size:12px;">&nbsp;</td>
                            <td valign="top" style="font-size:12px;">&nbsp;</td>
                        </tr>
                    </tbody>
                </table>
                <table width="100%" cellspacing="0" cellpadding="2" border="0">
                    <tbody>
                        <tr>
                            <td style="font-size:12px;width:50%;">
                            <br /><center>QR tributario<br />
                                <img src="'.$urlWeb.'/archivosAjax/'.$urlRelativeFilePath.'" height="120"/>';
                                
                                if($sistema==1){ // SISTEMA VERIFACTU
                                    $contenido.='<br />'.$csv.'<br />
                                    <img src="'.$urlWeb.'/assets/images/Verifactu-logo.png" height="40" /><br />Factura verificable en la sede electrónica de la AEAT</center><br />';
                                }else{
                                     $contenido.='<br /><br />';
                                }


                            $contenido.='</td>
                            <td valign="top">
                                <table width="100%" cellspacing="0" cellpadding="2" border="0">
                                    <tbody>
                                        <tr>
                                            <td align="right" style="font-size:12px;">Suma</td>
                                            <td align="right" style="font-size:12px;">'.$neto.' €</td>
                                        </tr>
                                        <tr>
                                            <td align="right" style="font-size:12px;">IVA ('.$iva.'%)</td>
                                            <td align="right" style="font-size:12px;">'.$total_iva.' €</td>
                                        </tr>
                                        <tr>
                                            <td align="right" style="font-size:12px;">Retenciones ('.$retenciones.'%)</td>
                                            <td align="right" style="font-size:12px;">'.$total_retenciones.' €</td>
                                        </tr>
                                        <tr>
                                            <td align="right" style="font-size:12px;"><b>Total</b></td>
                                            <td align="right" style="font-size:12px;"><b>'.$importe.' €</b></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table> 
                <table width="100%" cellspacing="0" cellpadding="2">
                    <tbody>
                        <tr>
                            <td width="45%" style="border-top:double medium #CCCCCC;font-size:12px;" valign="top">
                                <p><strong>'.$razonSocial_usuario.'</strong><br> 
                                CIF/NIF: '.$cif_usuario.'<br>
                                '.$direccion_usuario.'</p>
                            </td>
                            <td width="10%" style="border-top:double medium #CCCCCC; font-size:12px;" align="center" valign="top"><br></td>
                            <td valign="top" width="45%" style="border-top:double medium #CCCCCC;font-size:12px;" align="left">
                                <p>'.$banco.': ES'.$cuenta1.' '.$cuenta2.' '.$cuenta3.' '.$cuenta4.' '.$cuenta5.' '.$cuenta6.'</p>
                                <p>Formas de pago permitidas:';

                                if($metalico==1)        $contenido.='<br/> - Metálico';
                                if($transferencia==1)   $contenido.='<br/> - Transferencia';
                                if($tarjeta==1)         $contenido.='<br/> - Tarjeta';
                                if($bizum==1)           $contenido.='<br/> - Bizum (teléfono '.$telefonoBizum.')';
                                if($observaciones!="")           $contenido.='<p>'.$observaciones.'</p>';

                                $contenido.='</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>
</table>
<footer>
    <p>Factura generada por el software FactuMarc, gestor de facturas verificables con la sede electrónica de la AEAT.</p>
</footer>
</body>
</html>';

/*$nombre_archivo=randomPassword().".html";
file_put_contents($nombre_archivo, $contenido);*/





?>

