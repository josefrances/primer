<!DOCTYPE html>

<html lang="en">

    <head>
        <?php echo $cabecera; ?>
        
         <link href="/assets/pages/css/configuracionfacturas.css" rel="stylesheet" type="text/css" />
            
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
                        <div class="m-portlet m-portlet--mobile">
                            <div class="m-portlet__head">
                                <div class="m-portlet__head-caption">
                                    <div class="m-portlet__head-title">
                                        <?php if ($this->session->userdata('usuario')['activo']==0 && $this->session->userdata('usuario')['p2']=="0") { ?>
                                        <p style="color:orange;font-weight:bold;font-size:28px;float:right;margin:0"> RELLENA TODOS LOS CAMPOS PARA ACTIVAR EL USUARIO </p>
                                        <?php } else { ?>
                                        <h3 class="m-portlet__head-text">CONFIGURACIÓN FACTURAS</h3>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div class="m-portlet__head-tools">
                                </div>
                            </div>
                            <div class="m-portlet__body">
                                <p>En esta sección podrás configurar las características de tus facturas.</p>
                                
                                    <div class="portlet box blue" style="border: 0 !important;margin-bottom: 0 !important">

                                        <?php

                                            $idUsuario = '';
                                            $numSerie1='FACTURA_';
                                            $numSerie2='0';
                                            $img_logo='Vista previa';
                                            $logo='';
                                            $borrarlogo='';
                                            $plantillaFactura='1';
                                            $retenciones='';
                                            $iva='';
                                            $observaciones='';
                                            $metalico='';
                                            $transferencia='';
                                            $tarjeta='';
                                            $bizum='';
                                            $telefonoBizum = '';
                                            $cuenta1='';
                                            $cuenta2='';
                                            $cuenta3='';
                                            $cuenta4='';
                                            $cuenta5='';
                                            $cuenta6='';
                                            $banco='';

                                            $usuarioSesion = $this->session->userdata("usuario")["id"];
                                            $sql_factura = "SELECT * from usuarios WHERE id='".$usuarioSesion."'";
                                            $datosUsuario = $this->db->query($sql_factura)->result_array();

                                            if( isset($datosUsuario) && count($datosUsuario)>0 ) { 

                                                $idUsuario = $datosUsuario[0]["id"];
                                                
                                                $numSerie1 = $datosUsuario[0]["numSerie1"];
                                                $numSerie2 = $datosUsuario[0]["numSerie2"];
                                                if($datosUsuario[0]["logo"]!=""){
                                                    $img_logo = "<img src='/uploads/logotipos/".$datosUsuario[0]["logo"]."'>";
                                                    $borrarlogo = "<label id='btnDelete' class='btn'><i class='fas fa-solid fa-trash'></i> BORRAR LOGOTIPO</label>";
                                                    $logo = $datosUsuario[0]["logo"];
                                                }
                                                if($datosUsuario[0]["plantillaFactura"]!=0)
                                                    $plantillaFactura = $datosUsuario[0]["plantillaFactura"];

                                                $retenciones = $datosUsuario[0]["retenciones"];
                                                $iva = $datosUsuario[0]["iva"];
                                                $observaciones = $datosUsuario[0]["observaciones"];
                                                $metalico = $datosUsuario[0]["metalico"];
                                                $transferencia = $datosUsuario[0]["transferencia"];
                                                $tarjeta = $datosUsuario[0]["tarjeta"];
                                                $bizum = $datosUsuario[0]["bizum"];
                                                $telefonoBizum = $datosUsuario[0]["telefonoBizum"];
                                                $cuenta1 = $datosUsuario[0]["cuenta1"];
                                                $cuenta2 = $datosUsuario[0]["cuenta2"];
                                                $cuenta3 = $datosUsuario[0]["cuenta3"];
                                                $cuenta4 = $datosUsuario[0]["cuenta4"];
                                                $cuenta5 = $datosUsuario[0]["cuenta5"];
                                                $cuenta6 = $datosUsuario[0]["cuenta6"];
                                                $banco = $datosUsuario[0]["banco"];

                                            }
                                        ?>

                                        
                                        <div class="portlet-body">
                                            <div class="contenedor-section" id="table-section">
                                                <div class='contenedor-input-text col-md--12' >

                                                    <form name="formConfiguracionfacturas" id="formConfiguracionfacturas" role="form" onsubmit="return false">

                                                        

                                                        <div class='contenedor-input-text col-md--12 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                                            <h3>CONFIGURACIÓN DE FACTURAS:</h3>
                                                            <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                <p><b>Número de serie de las facturas</b></p>
                                                                <div class="col-md-6" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                    <label>Prefijo (*)</label>
                                                                    <input type="text" id="numSerie1" name="numSerie1" class="input-group" value="<?php echo $numSerie1;?>" style="padding: 5px 10px;border:1px solid #ddd; text-transform: uppercase !important" onkeypress="caracteresPrefijo(event)" maxlength="10"></input>
                                                                    <p><em>* El prefijo (letras, - y _) es el código que va delante de la numeración de la factura. Ejemplo: <b>Fact-FM</b>00001.</em></p>
                                                                </div>
                                                                <div class="col-md-6" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                    <label>Numeración (*)</label>
                                                                    <input type="text" id="numSerie2" name="numSerie2" class="input-group" value="<?php echo $numSerie2;?>" style="padding: 5px 10px;border:1px solid #ddd" onkeypress="soloDigitos(event)" maxlength="4"></input>
                                                                    <p><em>* La numeración son los dígitos que van después del prefijo de la factura. Ejemplo: Fact-FM<b>00001</b>.<br />** Poner el número de la última factura insertada. Si es la primera, poner 0.</em></p>
                                                                </div>                
                                                                <p>Tú número de serie para tu siguiente factura: <b>
                                                                    <?php if($numSerie1!="") echo $numSerie1.str_pad($numSerie2+1, 5, '0', STR_PAD_LEFT);?></b>.</p>               
                                                            </div>
                                                            <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                <p><b>IVA y retenciones</b></p>
                                                                <div class="col-md-6" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                    <label>IVA (*)</label>
                                                                    <input type="text" id="iva" name="iva" class="input-group" value="<?php echo $iva;?>" style="padding: 5px 10px;border:1px solid #ddd" onkeypress="soloDigitos(event)" maxlength="2"></input>
                                                                    <p><em>* Porcentajes de IVA permitidos: <br />
                                                                        - Tipo general: 21%<br />
                                                                        - Tipo reducido: 10%<br />
                                                                        - Tipo superreducido: 4%.</em></p>
                                                                </div>
                                                                <div class="col-md-6" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                    <label>Retenciones (*)</label>
                                                                    <input type="text" id="retenciones" name="retenciones" class="input-group" value="<?php echo $retenciones;?>" style="padding: 5px 10px;border:1px solid #ddd" onkeypress="soloDigitos(event)" maxlength="2"></input>
                                                                    <p><em>* Porcentajes de retenciones permitidos: <br />
                                                                        - Alquiler de locales u oficinas: 19%<br />
                                                                        - Autónomos profesionales: 15%<br />
                                                                        - Nuevos autónomos: 7%<br />
                                                                        - Actividades agrícolas, ganaderas y forestales: 2%.<br />
                                                                        - Sin retenciones: 0%.</em></p>

                                                                </div>                
                                                            </div>  
                                                            <div class="col-md-6" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                <p><label>Domicilio de cobro (*)</label>
                                                                <input id="banco" name="banco" class="input-group" style="padding: 2px 10px;border:1px solid #ddd" value="<?php echo $banco;?>"></input></p>
                                                                <label>Cuenta bancaria IBAN (*)</label>
                                                                <table width="auto">
                                                                    <tr>
                                                                        <td style="padding: 0 3px 0 0;"><b>ES</b></td>
                                                                        <td style="padding: 0 10px 0 0;"><input id="cuenta1" type="text" name="cuenta1" maxlength="2" class="input-group" style="width: 45px; padding: 2px 10px;border:1px solid #ddd" value="<?php echo $cuenta1;?>" onkeypress="soloDigitos(event)" /></td>
                                                                        <td style="padding: 0 10px 0 0;"><input id="cuenta2" type="text" name="cuenta2" maxlength="4" class="input-group" style="width: 65px; padding: 2px 10px;border:1px solid #ddd" value="<?php echo $cuenta2;?>" onkeypress="soloDigitos(event)" /></td>
                                                                        <td style="padding: 0 10px 0 0;"><input id="cuenta3" type="text" name="cuenta3" maxlength="4" class="input-group" style="width: 65px; padding: 2px 10px;border:1px solid #ddd" value="<?php echo $cuenta3;?>" onkeypress="soloDigitos(event)" /></td>
                                                                        <td style="padding: 0 10px 0 0;"><input id="cuenta4" type="text" name="cuenta4" maxlength="4" class="input-group" style="width: 65px; padding: 2px 10px;border:1px solid #ddd" value="<?php echo $cuenta4;?>" onkeypress="soloDigitos(event)" /></td>
                                                                        <td style="padding: 0 10px 0 0;"><input id="cuenta5" type="text" name="cuenta5" maxlength="4" class="input-group" style="width: 65px; padding: 2px 10px;border:1px solid #ddd" value="<?php echo $cuenta5;?>" onkeypress="soloDigitos(event)" /></td>
                                                                        <td style="padding: 0 10px 0 0;"><input id="cuenta6" type="text" name="cuenta6" maxlength="4" class="input-group" style="width: 65px; padding: 2px 10px;border:1px solid #ddd" value="<?php echo $cuenta6;?>" onkeypress="soloDigitos(event)" /></td>
                                                                    </tr>
                                                                </table><br />
                                                                <label>Métodos de pago permitidos (*)</label>
                                                                <table style="width: auto;">
                                                                    <tr>
                                                                        <td style="padding: 0 10px 0 5px;"><input type="checkbox" id="metalico" name="metalico" class="input-group" style="padding: 2px 10px;border:1px solid #ddd" value="1" <?php if($metalico==1) echo "checked";?>></input></td>
                                                                        <td>Metálico</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding: 0 10px 0 5px;"><input type="checkbox" id="transferencia" name="transferencia" class="input-group" style="padding: 2px 10px;border:1px solid #ddd" value="1" <?php if($transferencia==1) echo "checked";?>></input></td>
                                                                        <td>Transferencia</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding: 0 10px 0  5px;"><input type="checkbox" id="tarjeta" name="tarjeta" class="input-group" style="padding: 2px 10px;border:1px solid #ddd" value="1" <?php if($tarjeta==1) echo "checked";?>></input></td>
                                                                        <td>Tarjeta</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="padding: 0 10px 0  5px;"><input type="checkbox" id="bizum" name="bizum" class="input-group" style="padding: 2px 10px;border:1px solid #ddd" value="1" <?php if($bizum==1) echo "checked";?>></input></td>
                                                                        <td>Bizum - teléfono: (+34) <input type="text" maxlength="9" name="telefonoBizum" id="telefonoBizum" value="<?php if($bizum==1) echo $telefonoBizum;?>" onkeypress="soloDigitos(event)" style="width: 120px; padding: 2px 10px;border:1px solid #ddd"></td>
                                                                    </tr>
                                                                </table><br />
                                                                <p><label>Nota al final de la factura (opcional)</label>
                                                                <textarea id="observaciones" name="observaciones" class="input-group" style="padding: 2px 10px;border:1px solid #ddd"><?php echo $observaciones;?></textarea></p>
                                                            </div>
                                                            <div class="col-md-6" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                <label>Logo (archivo .jpg, .png) (opcional)</label>
                                                                <div class="card">
                                                                    <div class="preview" id="preview">
                                                                        <span><? echo $img_logo;?></span>
                                                                    </div>
                                                                    <div class="drop">
                                                                        <label class="btn" for="imagen">Seleccionar imagen</label>
                                                                        <input id="imagen" type="file" accept="image/*" />
                                                                        <button class="btn secondary" id="btnUpload" disabled>Subir logotipo</button>
                                                                        <div class="progress-wrap" id="progressWrap">
                                                                            <div class="bar" id="bar"></div>
                                                                        </div>
                                                                        <div class="msg" id="msg"></div>
                                                                        <div class="meta" id="meta"></div>
                                                                    </div>
                                                                    <?php echo $borrarlogo;?> 
                                                                </div>
                                                                <input type="hidden" name="logo" id="logo" value="<?php echo $logo;?>">
                                                                                                                           
                                                            </div>
                                                            

                                                            <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                <p><b>Plantillas para las facturas</b></p>
                                                                <?php 
                                                                $checked1="";
                                                                $border1="";
                                                                if($plantillaFactura=='0' || $plantillaFactura=='1'){ $checked1="checked"; $border1="style='border:1px solid #000'";} ?>
                                                                <div class="col-md-3" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                    <p><label><input type="radio" value="1" id="plantillaFactura1" name="plantillaFactura" <?php echo $checked1;?> onclick="javascript:seleccionaPlantilla(1);">
                                                                        Plantilla 1 (por defecto)</label></p>
                                                                    <img src="/assets/images/plantilla1.jpg" id="fotoPlantillaFactura1" width="200px" <?php echo $border1;?> onclick="javascript:seleccionaPlantilla(1);">
                                                                </div>
                                                                <?php 
                                                                $checked2="";
                                                                $border2="";
                                                                if($plantillaFactura=='2'){ $checked2="checked"; $border2="style='border:1px solid #000'";} ?>
                                                                <div class="col-md-3" style="margin-bottom: 0;padding: 10px;float:left;">
                                                                    <p><label><input type="radio" value="2" id="plantillaFactura2" name="plantillaFactura2" <?php echo $checked2;?> onclick="javascript:seleccionaPlantilla(2);">
                                                                        Plantilla 2</label></p>
                                                                    <img src="/assets/images/plantilla2.jpg" id="fotoPlantillaFactura2" width="200px" <?php echo $border2;?> onclick="javascript:seleccionaPlantilla(2);">
                                                                </div>
                                                                <input type="hidden" name="input_plantillaFactura" id="input_plantillaFactura" value="<? echo $plantillaFactura;?>">
                                                            </div> 
                                                        </div>

                                                    </form>

                                                </div>
                                            </div>
                                        </div>
                                                
                                        </div>
                                        <div class="modal-footer">
                                            <p style="float: left;font-size: 12px;margin: 5px 0;width: 100%;text-align: left;">(*) Campos obligatorios</p>
                                            <button type="button" class="btn btn-success btn-outline btn-guardar-Configuracionfacturas">Guardar</button>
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
        <script src="/assets/pages/scripts/configuracionfacturas.js" type="text/javascript"></script>





    </body>

    <!-- end::Body -->
</html>



