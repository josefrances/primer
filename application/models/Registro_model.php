<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class registro_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

public function enviarRegistro($datos)
    {

        $idUsuario=descifrarAES($datos['id']);
        $licencias=$datos['licencias'];
        $periodo=$datos['periodo'];
        if($periodo=='1') $tiempoPeriodo="3 meses";
        if($periodo=='2') $tiempoPeriodo="6 meses";
        if($periodo=='3') $tiempoPeriodo="1 año";
        if($periodo=='4') $tiempoPeriodo="2 años";
        $comentario=$datos['comentario'];

        $sql_factura = "SELECT * from usuarios WHERE id='".$idUsuario."'";
        $datosUsuario = $this->db->query($sql_factura)->result_array();
        $nombre=$datosUsuario[0]['nombre'];
        $email=$datosUsuario[0]['email'];
        $telefono=$datosUsuario[0]['telefono'];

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
                                Formulario de registro de FactuMarc:
                            </h2>
                            <p style="margin-top: 0; color: #51545e; font-size: 16px; line-height: 1.625; text-align: left;">
                                <p>El cliente '.$nombre.' te ha enviado un email de renovación de contrato desde el formulario de registro del gestor FactuMarc:</p>
                                <p><b>Nombre:</b> '.$nombre.'</p>
                                <p><b>Email:</b> '.$email.'</p>
                                <p><b>Teléfono:</b> '.$telefono.'</p>
                                <p><b>Asunto:</b> RENOVACIÓN DE CONTRATO</p>
                                <p><b>Licencias:</b> '.$licencias.' licencias</p>
                                <p><b>Periodo:</b> '.$tiempoPeriodo.'</p>
                                <p><b>Comentario:</b> '.$comentario.'</p>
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
        $config['smtp_user'] = 'soporte@factumarc.es';
        $config['smtp_pass'] = '8NgIdqot]m1o}2';
        $config['mailtype'] = 'html';
        $config['charset'] = 'utf-8';
        $config['newline'] = '<br />';

        $this->email->initialize($config);

        $this->email->from('soporte@factumarc.es', 'FactuMarc');
        $this->email->to('info@factumarc.es');
        $this->email->reply_to($email);
        $this->email->subject('Renovación de contrato FactuMarc');
        $this->email->message($contenido);
        ;

        if ($this->email->send()) {
            $mensaje="Correo enviado";
            $arrayDevolver["estado"] = "OK";
        } else {
            $mensaje=$this->email->print_debugger();
            $arrayDevolver["estado"] = "KO";
        }

        return $arrayDevolver;

        
    }

}