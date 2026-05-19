<!DOCTYPE html>

<html lang="en">

    <head>
        <?php echo $cabecera; ?>
        <style>
            .card{
                width: 420px;
                background:#fff;
                border-radius:16px;
                box-shadow: 0 12px 34px rgba(0,0,0,.22);
                padding:24px;
                text-align:center;
                width: 100%;
            }
            .drop{
                border: 2px dashed #c7c7c7;
                border-radius: 14px;
                padding: 16px;
                margin: 12px 0 16px;
                background:#fafafa;
            }
            .preview{
                height: 220px;
                border-radius: 12px;
                overflow:hidden;
                display:flex;
                align-items:center;
                justify-content:center;
                background:#f2f2f2;
                margin-bottom: 12px;
            }

            .preview img{ max-width:100%; max-height:100%; display:block; }

            input[type=file]{ display:none; }

            .btnLogo{
                display:inline-block;
                padding: 10px 18px;
                border-radius: 999px;
                background:#667eea;
                color:#fff;
                cursor:pointer;
                border:none;
                font-size:14px;
                margin: 6px 0;
            }
            .btn.secondary{ background:#eee; color:#333; }
            .btn:disabled{ opacity:.55; cursor:not-allowed; }

            .progress-wrap{
                width:100%;
                background:#eee;
                border-radius:999px;
                overflow:hidden;
                height: 12px;
                margin-top: 10px;
                display:none;
            }
            .bar{
                height:100%;
                width:0%;
                background:#05579c;
                transition: width .1s linear;
            }

            .msgLogo{ margin-top: 10px; font-size: 14px; }
            .msg.ok,.msg2.ok{ color: #089d39;font-weight: bold;margin-top: 10px; }
            .msg.err,.msg2.err{ color: #b00020;font-weight: bold;margin-top: 10px; }

            .meta{
                margin-top: 10px;
                font-size: 13px;
                color:#444;
                display:none;
                text-align:left;
                background:#f7f7f7;
                padding:10px;
                border-radius:12px;
            }
            .meta a{ word-break: break-all; }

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
    right: 20px;
    top: 68%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #666;
}            

#renovacion_verde{
          float: left;
     width: 100%;
     padding: 10px 10px;
     margin: 0;
     color: #FFF;
     text-align: center;
     background-color: green;
     }
     #renovacion_amarillo{
          float: left;
     width: 100%;
     padding: 10px 10px;
     margin: 0;
     text-align: center;
     background-color: #9dff00;
     }
     #renovacion_rojo{
          float: left;
     width: 100%;
     padding: 10px 10px;
     margin: 0;
     color: #FFF;
     text-align: center;
     background-color: #ed0202;
     }
        </style>

    </head>

    <!-- begin::Body -->
    <body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default">

        <!-- begin:: Page -->
        <div class="m-grid m-grid--hor m-grid--root m-page">

            <?php echo $topHeader; ?>

            <!-- begin::Body -->
            <div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-body">

                <?php echo $menu; ?>

                <div class="m-grid__item m-grid__item--fluid m-wrapper">

                    <div class="m-content">

                        <div class="m-portlet m-portlet--mobile">
                            <div class="m-portlet__head">
                                <div class="m-portlet__head-caption">
                                    <div class="m-portlet__head-title">
                                        <?php if ($this->session->userdata('usuario')['activo']==0) { ?>
                                        <p style="color:orange;font-weight:bold;font-size:28px;float:right;margin:0"> RELLENA TODOS LOS CAMPOS PARA ACTIVAR EL USUARIO </p>
                                        <?php } else { ?>
                                        <h3 class="m-portlet__head-text">DATOS DE REGISTRO</h3>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="m-portlet__head-tools">
                                </div>
                            </div>
                            <div class="m-portlet__body">
                                <p>En esta sección podrás ver tu fecha y periodo de contratación del software FactuMarc y renovarlo.</p>
                                
                                    <div class="portlet box blue" style="border: 0 !important;margin-bottom: 0 !important">

                                        <?php

                                            $idUsuario='';
                                            $fechaAlta='';
                                            $cuota='';
                                            $periodoContratado ='';
                                            $licenciasContratadas ='';
                                            
                                            if($this->session->userdata("usuario")["idUsuarioOriginal"]!="")
                                                $usuarioSesion = $this->session->userdata("usuario")["idUsuarioOriginal"];
                                            else
                                                $usuarioSesion = $this->session->userdata("usuario")["id"];

                                            $sql_factura = "SELECT COUNT(id) AS numUsuarios from usuarios WHERE usuarioDe='".$usuarioSesion."'";
                                            $datosClientesUsuarios = $this->db->query($sql_factura)->result_array();
                                            $numClientesUsuarios = $datosClientesUsuarios[0]['numUsuarios'];

                                            $sql_factura = "SELECT * from usuarios WHERE id='".$usuarioSesion."'";
                                            $datosUsuario = $this->db->query($sql_factura)->result_array();

                                            if( isset($datosUsuario) && count($datosUsuario)>0 ) { 

                                                $idUsuario = $datosUsuario[0]["id"];
                                                $nombre = $datosUsuario[0]["nombre"];
                                                $email = $datosUsuario[0]["email"];
                                                $idUsuarioCifrado=cifrarAES($idUsuario);
                                                
                                                $fechaC = date('Y-m-d', strtotime($datosUsuario[0]['fechaAlta'] . ' +'.$datosUsuario[0]['periodoContratado'].' month'));
                                                $fechaCad = new DateTime($fechaC);
                                                $fechaCaducidad = $fechaCad->format('Y-m-d');
                                                
                                                $fechaAlt = new DateTime($datosUsuario[0]['fechaAlta']);
                                                $fechaAlta = $fechaAlt->format('Y-m-d');
                                                //$fechaAlta = date ('d/m/Y', $fechaAlt);

                                                $fechaAct = date('Y-m-d');
                                                $fechaActual = new DateTime($fechaAct);
                                                
                                                // Calcula la diferencia
                                                $diferencia = $fechaActual->diff($fechaCad);
                                                $diasDiferencia = $diferencia->days;

                                                $licenciasContratadas = $datosUsuario[0]["licenciasContratadas"];
                                                $periodoContratado = $datosUsuario[0]["periodoContratado"];
                                                $cuota = number_format($datosUsuario[0]["cuota"],"2",",",".");
                                                
                                            }
                                        ?>

                                        
                                        <div class="portlet-body">
                                            <div class="contenedor-section" id="table-section">
                                                <div class='contenedor-input-text col-md--12' >

                                                    <form name="formRegistro" id="formRegistro" role="form">

                                                        
                                                        <div class='contenedor-input-text col-md--12' style="background: #f5f5f5; float: left; width: 100%; margin-bottom: 20px;">
                                                            <div class='contenedor-input-text col-md-6 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px; background: #f5f5f5;">
                                                                 <h3>DATOS PERSONALES: </h3>
                                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                                    <p><label><b>Nombre y apellidos:</b> <?php echo $nombre;?></label></p>
                                                                    <p><label><b>Email:</b> <?php echo $email;?></label></p>
                                                                </div>
                                                                <h3>LICENCIAS CONTRATADAS: </h3>
                                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                                    <p><label><b>Fecha de registro:</b> <?php echo cambiaf_a_normal($fechaAlta);?></label></p>
                                                                    <p><label><b>Periodo contratado:</b> <?php echo $periodoContratado;?> meses</label></p>
                                                                    <p><label><b>Licencias contratadas:</b> <?php echo $licenciasContratadas;?> licencias</label></p>
                                                                    <p><label><b>Licencias utilizadas:</b> <?php echo $numClientesUsuarios;?> licencias</label></p>
                                                                    <p><label><b>Cuota:</b> <?php echo $cuota;?>€/mes</label></p>
                                                                    <p>&nbsp;</p>
                                                                    
                                                                
                                                            <?php
                                                            if($diasDiferencia>30){
                                                                    echo '
                                                                    <p style="color: green;"><label><b>Fecha fín de contrato:</b> '.cambiaf_a_normal($fechaCaducidad).'</label></p>
                                                                    <p style="color: green;"><label><b>Días vigentes:</b> '.$diasDiferencia.' días</label></p>
                                                                    <div id="renovacion_verde">
                                                                        <p>Tu licencia de uso caduca el día '.cambiaf_a_normal($fechaC).' (Quedan '.$diasDiferencia.' días).</a></p>
                                                                    </div>';
                                                                }
                                                                if($diasDiferencia<=30 && $diasDiferencia>15){
                                                                    echo '
                                                                    <p style="color: #9dff00;"><label><b>Fecha fín de contrato:</b> '.cambiaf_a_normal($fechaCaducidad).'</label></p>
                                                                    <p style="color: #9dff00;"><label><b>Días vigentes:</b> '.$diasDiferencia.' días</label></p>
                                                                    <div id="renovacion_amarillo">
                                                                        <p>Precaución! Tu licencia de uso caduca el día '.cambiaf_a_normal($fechaC).' (Quedan '.$diasDiferencia.' días). Acuérdate de renovarla! <a href="/soporte/?asunto=2">PINCHA AQUÍ!</a></p>
                                                                    </div>';
                                                                }
                                                                if($diasDiferencia<=15){
                                                                    echo '<p style="color: #ed0202;"><label><b>Fecha fín de contrato:</b> '.cambiaf_a_normal($fechaCaducidad).'</label></p>
                                                                    <p style="color: #ed0202;"><label><b>Días vigentes:</b> '.$diasDiferencia.' días</label></p>
                                                                    <div id="renovacion_rojo">
                                                                        <p>Precaución! Tu licencia de uso caduca el día '.cambiaf_a_normal($fechaC).' (Quedan '.$diasDiferencia.' días). Acuérdate de renovarla! <a href="/soporte/?asunto=2">PINCHA AQUÍ!</a></p>
                                                                    </div>';
                                                                }
                                                                ?>
                                                            </div>
                                                            </div>
                                                            <div class='contenedor-input-text col-md-6 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 0; background: #f5f5f5;">
                                                                <h3>RENOVAR LICENCIAS DE USO:</h3>
                                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                                <p><label>Asunto: RENOVACIÓN DE CONTRATO</label></p>
                                                                <p><label>Número de licencias (*): </label><br />
                                                                <input type="text" id="licencias" name="licencias" class="input-group"  style="padding: 5px 10px;border:1px solid #ddd; width: 60px;" value="<?php echo $licenciasContratadas;?>" onkeypress="soloDigitos(event)"></input><br />* Actualmente tienes <?php echo $licenciasContratadas;?> licencias contratadas vigentes (<?php echo $numClientesUsuarios;?> licencias utilizadas). Si quieres contratar más, escribe en el campo anterior las licencias totales que necesitas. Si deseas contratar menos, tendrás que desmarcar los clientes que ya no desees gestionar desde la sección CLIENTES.</p>
                                                                <p><label>Periodo de tiempo (*): </label><br />
                                                                <select id="periodo" name="periodo" class="input-group"  style="padding: 5px 10px;border:1px solid #ddd">
                                                                    <option value="">Selecciona alguna opción</option>
                                                                    <option value="1">3 meses</option>
                                                                    <option value="2">6 meses</option>
                                                                    <option value="3">1 año</option>
                                                                    <option value="4">2 años</option>
                                                                </select></p>
                                                                <p><label>Comentario:</label>
                                                                <textarea name="comentario" id="comentario" style="width: 100%; height: 114px;"></textarea></p>
                                                                </div>
                                                            </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                            </div>
                                        </div>
                                                
                                        </div>
                                        <div class="modal-footer">
                                            <p style="float: left;font-size: 12px;margin: 5px 0;width: 100%;text-align: left;">(*) Campos obligatorios</p>
                                            <button type="button" class="btn btn-success btn-outline btn-enviar-registro"data-id="<?php echo $idUsuarioCifrado;?>">ENVIAR</button>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                            <!-- END EXAMPLE TABLE PORTLET-->
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- end:: Page -->

        <!-- begin::Quick Sidebar -->
        <?php echo $sidebar; ?>

        <!-- end::Quick Sidebar -->

        <!-- begin::Scroll Top -->
        <div id="m_scroll_top" class="m-scroll-top">
            <i class="la la-arrow-up"></i>
        </div>

        <!-- end::Scroll Top -->

        <!-- begin::Quick Nav -->
        <ul class="m-nav-sticky" style="margin-top: 30px;">
            <li class="m-nav-sticky__item" data-toggle="m-tooltip" title="Purchase" data-placement="left">
                <a href="https://themeforest.net/item/metronic-responsive-admin-dashboard-template/4021469?ref=keenthemes" target="_blank"><i class="la la-cart-arrow-down"></i></a>
            </li>
            <li class="m-nav-sticky__item" data-toggle="m-tooltip" title="Documentation" data-placement="left">
                <a href="https://keenthemes.com/metronic/documentation.html" target="_blank"><i class="la la-code-fork"></i></a>
            </li>
            <li class="m-nav-sticky__item" data-toggle="m-tooltip" title="Support" data-placement="left">
                <a href="https://keenthemes.com/forums/forum/support/metronic5/" target="_blank"><i class="la la-life-ring"></i></a>
            </li>
        </ul>

        <!-- begin::Quick Nav -->

        <?php echo $footer; ?>
        <?php echo $abajo; ?>


        <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="text/javascript"></script>
        <script src="/assets/global/scripts/datatables.min.js" type="text/javascript"></script>
        <script src="/assets/global/scripts/datatables.bootstrap.js" type="text/javascript"></script>

        	
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/5.4.0/bootbox.min.js" type="text/javascript"></script>
        <script src="/assets/pages/scripts/registro.js" type="text/javascript"></script>





    </body>

    <!-- end::Body -->
</html>



