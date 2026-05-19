<!DOCTYPE html>

<html lang="en">

    <head>
        <?php echo $cabecera; ?>
        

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
                                        <h3 class="m-portlet__head-text">FORMULARIO DE SOPORTE</h3>
                                    </div>
                                </div>
                                <div class="m-portlet__head-tools">
                                </div>
                            </div>
                            <div class="m-portlet__body">
                                <p>En esta sección podrás enviar un email con tus dudas o comentarios acerca del software FactuMarc. Te contestaremos a la mayor brevedad posible. Muchas gracias. </p>
                                
                                    <div class="portlet box blue" style="border: 0 !important;margin-bottom: 0 !important">

                                        <?php

                                            $pass_cert='';
                                            $nombre='';
                                            $email='';
                                            $telefono='';
                                            
                                            if($this->session->userdata("usuario")["idUsuarioOriginal"]!="")
                                                $usuarioSesion = $this->session->userdata("usuario")["idUsuarioOriginal"];
                                            else
                                                $usuarioSesion = $this->session->userdata("usuario")["id"];
                                            
                                            $sql_factura = "SELECT * from usuarios WHERE id='".$usuarioSesion."'";
                                            $datosUsuario = $this->db->query($sql_factura)->result_array();

                                            if( isset($datosUsuario) && count($datosUsuario)>0 ) { 

                                                $idUsuario = $datosUsuario[0]["id"];
                                                $idUsuarioCifrado=cifrarAES($idUsuario);

                                                $nombre = $datosUsuario[0]["nombre"];
                                                $email = $datosUsuario[0]["email"];
                                                $telefono = $datosUsuario[0]["telefono"];
                                            }
                                        ?>

                                        
                                        <div class="portlet-body">
                                            <div class="contenedor-section" id="table-section">
                                                <div class='contenedor-input-text col-md--12' >

                                                    <form name="formCertificado" id="formCertificado" role="form">
                                                        <div class='contenedor-input-text col-md--12 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                                            <div class="col-md-6" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                <p><label>Nombre y apellidos (*): </label>
                                                                <input type="text" id="nombre" name="nombre" class="input-group" value="<?php echo $nombre;?>" style="padding: 5px 10px;border:1px solid #ddd" readonly></input></p>
                                                                <p><label>Email (*): </label><br />
                                                                <input type="text" id="email" name="email" class="input-group" value="<?php echo $email;?>" style="padding: 5px 10px;border:1px solid #ddd" readonly></input></p>
                                                                <p><label>Teléfono (*): </label><br />
                                                                <input type="text" id="telefono" name="telefono" class="input-group" value="<?php echo $telefono;?>" style="padding: 5px 10px;border:1px solid #ddd" readonly></input></p>
                                                            </div>
                                                            <div class="col-md-6" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                <p><label>Asunto: CONSULTA</label></p>
                                                                <p><label>Comentario: (*)</label>
                                                                <textarea name="comentario" id="comentario" style="width: 100%; height: 150px;"></textarea></p>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                                
                                        </div>
                                        <div class="modal-footer">
                                            <p style="float: left;font-size: 12px;margin: 5px 0;width: 100%;text-align: left;">(*) Campos obligatorios</p>
                                            <button type="button" class="btn btn-success btn-outline btn-enviar-comentario" data-id="<?php echo $idUsuarioCifrado;?>">ENVIAR COMENTARIO</button>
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
        <script src="/assets/pages/scripts/soporte.js" type="text/javascript"></script>





    </body>

    <!-- end::Body -->
</html>