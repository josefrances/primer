<!DOCTYPE html>

<html lang="en">

    <head>
        <?php echo $cabecera; ?>
        
        <link href="/assets/pages/css/certificado.css" rel="stylesheet" type="text/css" />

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
                        
                        <?php 
                        $checkSistemaV=""; 
                        $checkSistemaNV="";
                        if ($this->session->userdata('usuario')['sistema']=="1"){ $checkSistemaV="checked";}
                        if ($this->session->userdata('usuario')['sistema']=="2"){ $checkSistemaNV="checked";}

                        if ($this->session->userdata('usuario')['activo']==0) { ?>
                            <?php 
                            if ($this->session->userdata('usuario')['p1']=="1") $classP1="completado"; else $classP1="noCompletado";
                            if ($this->session->userdata('usuario')['p2']=="1") $classP2="completado"; else $classP2="noCompletado";
                            if ($this->session->userdata('usuario')['p3']=="1") $classP3="completado"; else $classP3="noCompletado";
                            ?>
                            <div class="configuracion">
                                    <div class="pasos <?php echo $classP1;?>"><a href="/preferencias">PASO 1. Preferencias</a></div>
                                    <div class="pasos <?php echo $classP2;?>"><a href="/configuracionfacturas">PASO 2. Configuración de facturas</a></div>
                                    <div class="pasos <?php echo $classP3;?>"><a href="/certificado">PASO 3. Certificado</a></div>
                            </div>
                        <?php } ?>                        
                        <div class="m-portlet m-portlet--mobile">
                            <div class="m-portlet__head">
                                <div class="m-portlet__head-caption">
                                    <div class="m-portlet__head-title">
                                        <?php if ($this->session->userdata('usuario')['activo']==0 && $this->session->userdata('usuario')['p3']=="0") { ?>
                                        <p style="color:orange;font-weight:bold;font-size:28px;float:right;margin:0"> RELLENA TODOS LOS CAMPOS PARA ACTIVAR EL USUARIO </p>
                                        <?php } else { ?>
                                        <h3 class="m-portlet__head-text">CERTIFICADO DIGITAL DE LA AEAT</h3>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="m-portlet__head-tools">
                                </div>
                            </div>
                            <div class="m-portlet__body">
                                <p>En esta sección podrás escoger entre las 2 modalidades VeriFactu (Reglamento RD 1007/2023): Verifactu y No Verifactu. </p>
                                
                                    <div class="portlet box blue" style="border: 0 !important;margin-bottom: 0 !important">

                                        <?php

                                            $pass_cert='';
                                            $certificado='';
                                            $vista_certificado ='';
                                            
                                            $usuarioSesion = $this->session->userdata("usuario")["id"];
                                            $sql_factura = "SELECT * from usuarios WHERE id='".$usuarioSesion."'";
                                            $datosUsuario = $this->db->query($sql_factura)->result_array();

                                            if( isset($datosUsuario) && count($datosUsuario)>0 ) { 

                                                $idUsuario = $datosUsuario[0]["id"];
                                                
                                                $certificado = $datosUsuario[0]["certificado"];

                                                if($datosUsuario[0]["pass_cert"]!="" && $this->session->userdata('usuario')['sistema']=="1")
                                                    $pass_cert=descifrarAES($datosUsuario[0]["pass_cert"]);

                                                if($datosUsuario[0]["certificado"]!="" && $this->session->userdata('usuario')['sistema']=="1"){
                                                    $vista_certificado="CERTIFICADO CORRECTO";
                                                    $certificado = $datosUsuario[0]["certificado"];
                                                }

                                            }
                                        ?>

                                        
                                        <div class="portlet-body">
                                            <div class="contenedor-section" id="table-section">
                                                <div class='contenedor-input-text col-md--12' >

                                                    <form name="formCertificado" id="formCertificado" role="form" onsubmit="return false">
                                                        <div class='contenedor-input-text col-md--12 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                                            <h3><input type="radio" id="sistemaV" name="sistema" value="1" <?php echo $checkSistemaV;?> /> SISTEMA VERIFACTU:</h3>
                                                            <p>Envío automático e inmediato de registros a la AEAT, emitiendo facturas verificables con código QR. Es la modalidad recomendada por la Agencia Tributaria. Se define por la capacidad del software de comunicarse directamente con la administración.</p>
                                                            <p>&nbsp;</p>
                                                        
                                                            <h4>CERTIFICADO DIGITAL:</h4>
                                                            <div class="col-md-6" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                <label>Certificado digital (*)</label>
                                                                <div class="card">
                                                                    <div class="preview2" id="preview2">
                                                                        <span><?php echo $vista_certificado;?></span>
                                                                    </div>
                                                                    <div class="box">
                                                                        <label class="btn" for="archivo">Seleccionar certificado (En formato .pem o .p12)</label>
                                                                        <input id="archivo" type="file" accept=".pem, .p12, .pfx" />
                                                                        <button class="btn secondary" id="btnUpload2" disabled>Subir certificado</button>
                                                                        <div class="progress-wrap" id="progressWrap2">
                                                                            <div class="bar" id="bar2"></div>
                                                                        </div>
                                                                        <div class="fileinfo" id="fileinfo2"></div>
                                                                        <div class="msg2" id="msg2"></div>
                                                                        <div class="meta" id="meta2"></div>
                                                                    </div>
                                                                </div>
                                                                <input type="hidden" name="certificado" id="certificado" value="<?php echo $certificado;?>">
                                                            </div>
                                                            
                                                            <div class="col-md-6 password-container" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                <label>Contraseña (*)</label>
                                                                <input type="password" id="pass_cert" name="pass_cert" class="input-group" value="<?php echo $pass_cert;?>" style="padding: 5px 10px;border:1px solid #ddd"></input><i class="fas fa-solid fa-eye" id="togglePassword"></i>
                                                            </div>
                                                            <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                <p>* Debes de poner la contraseña antes de subir el certificado para verificar que es correcto.</p>
                                                            </div>
                                                        </div>

                                                        
                                                        <div class='contenedor-input-text col-md--12 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                                            <h3><input type="radio" id="sistemaNV" name="sistema" value="2" <?php echo $checkSistemaNV;?>/> SISTEMA NO VERIFACTU:</h3>
                                                            <p>Conservación de registros en el sistema emisor sin envío inmediato, pero con requisitos técnicos de seguridad. Es una modalidad de cumplimiento en la que el sistema informático cumple con los requisitos técnicos de la ley, pero no envía los datos a Hacienda de forma inmediata.</p>
                                                        </div>

                                                    </form>

                                                </div>
                                            </div>
                                        </div>
                                                
                                        </div>
                                        <div class="modal-footer">
                                            <p style="float: left;font-size: 12px;margin: 5px 0;width: 100%;text-align: left;">(*) Campos obligatorios</p>
                                            <button type="button" class="btn btn-success btn-outline btn-guardar-certificado">Guardar</button>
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

        <script>

            // OPCIÓN A:   PONERLO DIRECTAMENTE EN ESTE ARCHIVO preferencias.php
            var activo = '<?php echo $this->session->userdata('usuario')['activo'];?>';
            
        </script>

        <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="text/javascript"></script>
        <script src="/assets/global/scripts/datatables.min.js" type="text/javascript"></script>
        <script src="/assets/global/scripts/datatables.bootstrap.js" type="text/javascript"></script>

        	
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/5.4.0/bootbox.min.js" type="text/javascript"></script>
        <script src="/assets/pages/scripts/certificado.js" type="text/javascript"></script>





    </body>

    <!-- end::Body -->
</html>




