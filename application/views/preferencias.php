<?php
    if($this->session->userdata('usuario')['activo']==0){

        if($this->session->userdata('usuario')['p1']==1){
            if($this->session->userdata('usuario')['p2']==1){
                header("location: certificado");
            }else{
                header("location: configuracionfacturas");
            }
        }
    }


?>
<!DOCTYPE html>

<html lang="en">

    <head>
        <?php echo $cabecera; ?>

         <link href="/assets/pages/css/preferencias.css" rel="stylesheet" type="text/css" />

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

                        <?php if ($this->session->userdata('usuario')['activo']==0) { ?>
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
                          <div class="m-portlet__head-title">
                            <div class="m-portlet m-portlet--mobile">

                            <div class="m-portlet__head">
                                <div class="m-portlet__head-caption">
                                    <div class="m-portlet__head-title">
                                        <?php if ($this->session->userdata('usuario')['activo']==0 && $this->session->userdata('usuario')['p1']=="0") { ?>
                                        <p style="color:orange;font-weight:bold;font-size:28px;float:right;margin:0"> RELLENA TODOS LOS CAMPOS PARA ACTIVAR EL USUARIO </p>
                                        <?php } else { ?>
                                        <h3 class="m-portlet__head-text">PREFERENCIAS</h3>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="m-portlet__head-tools">
                                </div>
                            </div>
                            <div class="m-portlet__body">
                                <?php print_r($this->session->userdata('datosBDD')); ?>
                                <p>En esta sección podrás modificar tus datos privados.</p>
                                
                                    <div class="portlet box blue" style="border: 0 !important;margin-bottom: 0 !important">

                                        <?php

                                            $idUsuario = '';
                                            $nombre = '';
                                            $email = '';
                                            $telefono = '';
                                            
                                            $cif = '';
                                            $razonSocial='';
                                            $direccion='';
                                            
                                            $user = '';
                                            $pass = '';
                                            
                                            $usuarioSesion = $this->session->userdata("usuario")["id"];
                                            $sql_factura = "SELECT * from usuarios WHERE id='".$usuarioSesion."'";
                                            $datosUsuario = $this->db->query($sql_factura)->result_array();

                                            if( isset($datosUsuario) && count($datosUsuario)>0 ) { 

                                                $idUsuario = $datosUsuario[0]["id"];
                                                $nombre = $datosUsuario[0]["nombre"];
                                                $email = $datosUsuario[0]["email"];
                                                $telefono = $datosUsuario[0]["telefono"];
                                                
                                                $cif = $datosUsuario[0]["cif"];
                                                $razonSocial = $datosUsuario[0]["razonSocial"];
                                                $direccion = $datosUsuario[0]["direccion"];
                                                
                                                $user = $datosUsuario[0]["user"];
                                                $pass=descifrarAES($datosUsuario[0]["pass"]);
                                                $pass_cert=descifrarAES($datosUsuario[0]["pass_cert"]);
                                                
                                            }
                                        
                                        if ($this->session->userdata('usuario')['rol']!="" ) { 
                                            $anchoColumnas="col-md-4";
                                        }else{
                                            $anchoColumnas="col-md-6";
                                        }
                                        

                                        if($this->session->userdata("usuario")["rol"]!="administrador") $desactivado="readonly"; else $desactivado="";
                                        if($user=="demo") $desactivadoUserPass="readonly"; else $desactivadoUserPass="";

                                        ?>
                                        
                                        <div class="portlet-body">
                                            <div class="contenedor-section" id="table-section">
                                                <div class='contenedor-input-text col-md--12' >

                                                    <form name="formPreferencias" id="formPreferencias" role="form">

                                                        <div class='contenedor-input-text col-md--12' style="background: #f5f5f5; float: left; width: 100%; margin-bottom: 20px;">
                                                            <div class='contenedor-input-text <?php echo $anchoColumnas;?> camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px; background: #f5f5f5;">

                                                                <h3>DATOS PERSONALES: </h3>

                                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                                    <label>Nombre y apellidos (*)</label>
                                                                    <input type="text" id="nombre" name="nombre" class="input-group" value="<?php echo $nombre;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                                </div>

                                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                                    <label>Teléfono  (*)</label>
                                                                    <input type="text" id="telefono" name="telefono" class="input-group" value="<?php echo $telefono;?>" style="padding: 5px 10px;border:1px solid #ddd" onkeypress="soloDigitos(event)" maxlength="9"></input>
                                                                </div>

                                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                                    <label>Email  (*)</label>
                                                                    <input type="text" id="email" <?php echo $desactivado;?> name="email" class="input-group" value="<?php echo $email;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                                </div>

                                                            </div>

                                                        <div class='contenedor-input-text <?php echo $anchoColumnas;?> camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                                                <h3>DATOS FISCALES:</h3>

                                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                                    <label>Razón social  (*)</label>
                                                                    <input type="text" id="razonSocial" name="razonSocial" class="input-group" value="<?php echo $razonSocial;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                                </div>

                                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                                    <label>CIF / NIF (*)</label>
                                                                    <input type="text" id="cif" name="cif" class="input-group" value="<?php echo $cif;?>" style="padding: 5px 10px;border:1px solid #ddd; text-transform: uppercase !important" onkeypress="soloDigitosyLetras(event)"  maxlength="10"></input></input>
                                                                </div>

                                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                                    <label>Dirección fiscal (*)</label>
                                                                    <input type="text" id="direccion" name="direccion" class="input-group" value="<?php echo $direccion;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                                </div>
                                                            </div>

                                                            <?php 
                                            if ($this->session->userdata('usuario')['rol']!="" ) { 

                                            ?>
                                        
                                                            <div class='contenedor-input-text <?php echo $anchoColumnas;?> camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;min-height:316px">
                                                                <h3>DATOS PRIVADOS DE ACCESO:</h3>
                                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                                    <label>Usuario (*)</label>
                                                                    <input type="text" id="user" name="user" <?php echo $desactivadoUserPass;?> class="input-group" value="<?php echo $user;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                                </div>
                                                                <div class="col-md-12 password-container" style="margin-bottom: 0;padding: 10px;">
                                                                    <label>Contraseña (*)</label>
                                                                    <input type="password" id="pass" name="pass" <?php echo $desactivadoUserPass;?> class="input-group" value="<?php echo $pass;?>" style="padding: 5px 10px;border:1px solid #ddd"></input><i class="fas fa-solid fa-eye" id="togglePassword"></i>
                                                                </div>
                                                                <div class="col-md-12 password-container" style="margin-bottom: 0;padding: 10px;">
                                                                    <p>* La contraseña debe de tener un mínimo de 8 caracteres (mínimo una letra minúscula, una letra mayúscula y un número).</p>
                                                                </div>
                                                                <div class="col-md-12 password-container" style="margin-bottom: 0;padding: 10px;">
                                                                    <label>Repita la Contraseña (*)</label>
                                                                    <input type="password" id="pass1" name="pass1" <?php echo $desactivadoUserPass;?> class="input-group" value="<?php echo $pass;?>" style="padding: 5px 10px;border:1px solid #ddd"></input><i class="fas fa-solid fa-eye" id="togglePassword1"></i>
                                                                </div>
                                                            </div>

                                            <?php
                                            }
                                            ?>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                                
                                        </div>
                                        <div class="modal-footer">
                                            <p style="float: left;font-size: 12px;margin: 5px 0;width: 100%;text-align: left;">(*) Campos obligatorios</p>
                                            <button type="button" class="btn btn-success btn-outline btn-guardar-preferencias">Guardar</button>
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
        <script src="/assets/pages/scripts/preferencias.js" type="text/javascript"></script>


      


    </body>

    <!-- end::Body -->
</html>


