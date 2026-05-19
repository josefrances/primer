<!DOCTYPE html>

<html lang="en">
<meta charset="utf-8" />
<title>Recuperar contraseña - FACTUMARC - GESTOR DE FACTURAS VERIFICABLES CON VERIFACTU</title>
<meta name=”robots” content="noindex, nofollow">
<meta name="description" content="Factumarc - Panel de admnistración">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">

<!--begin::Web font -->
<script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.16/webfont.js"></script>
<script>
    WebFont.load({
    google: {"families":["Poppins:300,400,500,600,700","Roboto:300,400,500,600,700"]},
    active: function() {
        sessionStorage.fonts = true;
    }
  });
</script>
    <head>
    <link href="/vendors/vendors/line-awesome/css/line-awesome.css" rel="stylesheet" type="text/css" />
    <link href="/vendors/vendors/flaticon/css/flaticon.css" rel="stylesheet" type="text/css" />
    <link href="/vendors/vendors/fontawesome5/css/all.min.css" rel="stylesheet" type="text/css" />
    <link rel="shortcut icon" href="/assets/images/favicon.png" />
    <style>
        /* Estilos generales para clientes que los soportan */
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f4f4f7;
            color: #51545e;
            margin: 0;
            padding: 0;
            width: 100% !important;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 5px;
            overflow: hidden;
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
        .input{
            padding: 5px 10px;
            border: 1px solid #ddd;
        }
        @media only screen and (max-width: 600px) {
            .container {
                width: 100% !important;
            }
        }
        .btn {
            font-family: "Poppins";
            -webkit-box-shadow: none !important;
            box-shadow: none !important;
            cursor: pointer;
            border-radius: 0;
            border-radius: 0.25rem;
        }

        .btn-success {
            color: #fff;
            background-color: #34bfa3;
            border-color: #34bfa3;
        }
        .btn {
            display: inline-block;
            font-weight: 400;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            border: 1px solid transparent;
            padding: 0.85rem 1.15rem;
            font-size: 1rem;
            line-height: 1.25;
            border-radius: 0.25rem;
            -webkit-transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
            transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
            transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
        }
        .password-container {
            position: relative;
        }

        .password-container input {
            width: 100%;
            padding: 10px;
            padding-right: 40px; /* Espacio para que el texto no tape el ojo */
            box-sizing: border-box;
        }

        .password-container i {
            position: absolute;
            right: 35px;
            top: 70%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }            
        .resultadoOK{
            width: 96%;
            text-align: center;
            padding: 20px 2%;
            color: #FFF;
            background-color: #00D014;
            display: none;
        }
        .resultadoKO{
            width: 96%;
            text-align: center;
            padding: 20px 2%;
            color: #FFF;
            background-color: #EC0000;
            display: none;
        }                
        </style>

    </head>

     <body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default">

        <!-- begin:: Page -->
        <div class="m-grid m-grid--hor m-grid--root m-page " >

            <!-- begin::Body -->
            <div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-body container">

                <div class="m-grid__item m-grid__item--fluid m-wrapper">
                    <?php
                        $idUsuario = '';
                        
                        $idUsuario=descifrarAES($_GET["user"]);
                        $sql_factura = "SELECT * from usuarios WHERE id='".$idUsuario."'";
                        $datosUsuario = $this->db->query($sql_factura)->result_array();

                        if( isset($datosUsuario) && count($datosUsuario)>0 ) { 

                            $nombreUsuario = $datosUsuario[0]["nombre"];
                            
                        }
                    ?>
                    <div class="m-content">
                        <div class="m-portlet m-portlet--mobile">
                            <div class="m-portlet__head">
                                <div class="m-portlet__head-caption">
                                    <div class="m-portlet__head-title">
                                        <a href='https://gestor.factumarc.es' target='_blank'><img src="/assets/images/FactuMarc-email.png" style="width: 100%"></a>
                                    </div>
                                </div>
                                <div class="m-portlet__head-tools">
                                </div>
                            </div>
                            <div class="m-portlet__body">
                            <input type="hidden" id="user" name="user" value="<?php echo $_GET['user'];?>"></input>
                            <div class="col-md-12" style="margin-bottom: 0;padding: 20px 20px 5px 20px;">
                                <h2 style="margin-top: 0; color: #333333; font-size: 19px; font-weight: bold; text-align: left;">
                                    Hola, <?php echo $nombreUsuario;?>!</h2>
                                <p>Repite dos veces tu nueva contraseña para restablecerla.</p>
                                <p>Recuerda que la contraseña debe de tener un mínimo de 8 caracteres (mínimo una letra minúscula, una letra mayúscula y un número).</p>
                            </div>
                            <div id="mensajeRecuperar"></div>
                            <div class="col-md-12 password-container" style="margin-bottom: 0;padding: 10px 20px;">
                                <p>Contraseña (*)</p>
                                <input type="password" id="pass" name="pass" class="input-group" style="border: 1px solid #ddd; height: 50px;padding:10px;background: #f7f7f7"onclick="javascript:tapaResultado()"></input>
                                <i class="fas fa-solid fa-eye" id="togglePassword"></i>
                            </div>
                            <div class="col-md-12 password-container" style="margin-bottom: 0;padding: 10px 20px;">
                                <p>Repite la Contraseña (*)</p>
                                <input type="password" id="pass1" name="pass1" class="input-group" style="border: 1px solid #ddd; height: 50px;padding:10px;background: #f7f7f7" onclick="javascript:tapaResultado()"></input>
                                <i class="fas fa-solid fa-eye" id="togglePassword1"></i>
                            </div>
                            <div  class="col-md-12" style="margin-bottom: 0;padding: 20px;">
                                <p style="float: left;font-size: 12px;margin: 5px 0;width: 100%;text-align: left;">(*) Campos obligatorios</p>
                                <p style="text-align: right;margin: 5px 0;"><button type="button" class="btn btn-success btn-outline btn-recuperarContrasena">RESTABLECER CONTRASEÑA</button></p>
                            </div>
                            <div  class="col-md-12" style="margin-bottom: 0;padding: 20px;">
                                <p>Gracias,<br>El equipo de FactuMarc</p>
                                
                            </div>
                          </div>
                        </div> 
                    </div>
                            <!-- END EXAMPLE TABLE PORTLET-->
                            <!-- Footer -->
                            
             
                </div>
            </div>
            <div  style="width: 100%; max-width: 600px; margin: 0 auto; text-align: center;">
                <div  style="padding: 30px; color: #949494; font-size: 11px;">
                    <p>© 2023 FactuMarc S.A. Todos los derechos reservados.</p>
                    <p>Calle Joaquín Orozco 11, 1ºD - 03006 Alicante (España).</p>
                </div>
            </div>
        </div>
    </div>

</div>  
                            

        <!-- end:: Page -->

        <?php echo $footer; ?>
        <?php echo $abajo; ?>

        <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="text/javascript"></script>
        <script src="/assets/global/scripts/datatables.min.js" type="text/javascript"></script>
        <script src="/assets/global/scripts/datatables.bootstrap.js" type="text/javascript"></script>

        	
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/5.4.0/bootbox.min.js" type="text/javascript"></script>
        <script src="/assets/pages/scripts/recuperarcontrasena.js" type="text/javascript"></script>


    </body>
    <!-- end::Body -->
</html>