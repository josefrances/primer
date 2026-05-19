<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "https://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!-- saved from url=(0082)https://www.inv24.com/components/Misc/download/templates/es/modelo_de_factura.html -->
<html xmlns="https://www.w3.org/1999/xhtml"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

</head><body style="font-family:Tahoma;font-size:12px;color: #333333;background-color:#FFFFFF;">
<table align="center" border="0" cellpadding="0" cellspacing="0" style="width:1000px;font-size:12px;">
  <tbody><tr>
    <td valign="top"><table width="100%" cellspacing="0" cellpadding="0">
        <tbody><tr>
          <td valign="bottom" width="50%" height="50"><div align="left"><img src="/assets/images/FactuMarc-logo.png" width="300px"></div><br></td>

          <td width="50%">&nbsp;</td>
        </tr>
      </tbody></table>Facturar a: <br><br>
      <table width="100%" cellspacing="0" cellpadding="0">
      <tbody><tr>
        <td valign="top" width="35%" style="font-size:12px;"> <strong><? echo $razonSocial;?></strong><br> 
<? echo $direccion;?><br>NIF: <? echo $cif;?><br>

</td>
        <td valign="top" width="35%">
</td>
        <td valign="top" width="30%" style="font-size:12px;">Fecha de la factura: <? echo $fechaExpedicion;?>
		</td>

      </tr>
    </tbody></table>
    <table width="100%" height="100" cellspacing="0" cellpadding="0">
      <tbody><tr>
        <td><div align="center" style="font-size: 14px;font-weight: bold;">Factura nº:  <? echo $serie;?> </div></td>
      </tr>
    </tbody></table>
<table width="100%" cellspacing="0" cellpadding="2" border="1" bordercolor="#CCCCCC">
      <tbody><tr>

        <td width="35%" bordercolor="#ccc" bgcolor="#f2f2f2" style="font-size:12px;"><strong>Descripción </strong></td>
        <td bordercolor="#ccc" bgcolor="#f2f2f2" style="font-size:12px;"><strong>Cantidad</strong></td>
        <td bordercolor="#ccc" bgcolor="#f2f2f2" style="font-size:12px;"><strong>Precio</strong></td>
        <td bordercolor="#ccc" bgcolor="#f2f2f2" style="font-size:12px;"><strong>Suma</strong></td>
  
        </tr>
      <tr style="display:none;"><td colspan="*"></td></tr><tr>

<td valign="top" style="font-size:12px;"><? echo $concepto;?></td>
<td valign="top" style="font-size:12px;"><? echo $cantidad;?> </td>
<td valign="top" style="font-size:12px;"><? echo $precio;?> </td>
<td valign="top" style="font-size:12px;"><? echo $total;?> </td>

</tr><tr>

<td valign="top" style="font-size:12px;">Mi servicio</td>
<td valign="top" style="font-size:12px;">1 </td>
<td valign="top" style="font-size:12px;">25,00 </td>
<td valign="top" style="font-size:12px;">25 ,00 </td>

</tr><tr>

<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>

</tr><tr>

<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>

</tr><tr>

<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>

</tr><tr>

<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>

</tr><tr>

<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>
<td valign="top" style="font-size:12px;">&nbsp;</td>

</tr>
    </tbody></table>
<table width="100%" cellspacing="0" cellpadding="2" border="0">
      <tbody><tr>
        <td style="font-size:12px;width:50%;"><strong> </strong></td>
        <td><table width="100%" cellspacing="0" cellpadding="2" border="0">
  <tbody><tr>
<td align="right" style="font-size:12px;">Suma</td>
    <td align="right" style="font-size:12px;"><? echo $neto;?> €</td><td>
  </td></tr>
  <tr>
    <td align="right" style="font-size:12px;">IVA(<? echo $iva;?>%)</td>
    <td align="right" style="font-size:12px;"><? echo $total_iva;?> €</td>
  </tr>
  <tr>
    <td align="right" style="font-size:12px;">Retenciones(<? echo $retenciones;?>%)</td>
    <td align="right" style="font-size:12px;"><? echo $total_retenciones;?> €</td>
  </tr>
  <tr>

    <td align="right" style="font-size:12px;"><b>Total</b></td>
    <td align="right" style="font-size:12px;"><b><? echo $importe;?> €</b></td>
  </tr></tbody></table>
</td>
      </tr>
</tbody></table> 
   
   <table width="100%" height="50"><tbody><tr><td style="font-size:12px;text-align:justify;"></td></tr></tbody></table>
    <table width="100%" cellspacing="0" cellpadding="2">
      <tbody><tr>
        <td width="33%" style="border-top:double medium #CCCCCC;font-size:12px;" valign="top"><strong><? echo $razonSocial;?></strong><br> 
<? echo $direccion;?><br>NIF: <? echo $cif;?><br>
</td>
        <td width="33%" style="border-top:double medium #CCCCCC; font-size:12px;" align="center" valign="top">
<br>

</td>

        <td valign="top" width="34%" style="border-top:double medium #CCCCCC;font-size:12px;" align="right">
          <p><? echo $observaciones;?></p>
 </td>
      </tr>
    </tbody></table>
</td>
  </tr>
</tbody></table>

</body></html>