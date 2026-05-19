

<div class="modal-content">
    <div class="modal-header" style="border: 0 !important;">
        <i class="m-menu__link-icon fas fa-user" style="margin-right: 10px;font-size: 25px;color:#eee"></i><span style="float:left;color:white;font-size: 16px;">Ficha del cliente</span>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true" id="btnCerrarModalUsuario"></button>
    </div>
    <div class="modal-body" style="border: 0 !important;padding-top: 5px !important;">

        <div class="portlet box blue" style="border: 0 !important;margin-bottom: 0 !important">

            <?php

                $idUsuario = '0';
                $nombre = '';
                $email = '';
                $telefono = '';
                $cif = '';
                $razonSocial='';
                $direccion='';
                $idUsuarioCifrado='';
                $fechaAlta='';
                $cuota='';
                $activo='';
                $user = '';
                $pass = '';
                $activoChecked="";
                $inactivoChecked="checked";
                $licenciasContratadas="";
                $usuarioDe="";
                $periodoContratado="";
                $rol="";
                $nombreBDD="";
                $userBDD="";
                $passBDD="";
                $desactivado="";

                if( isset($datosUsuario) && count($datosUsuario)>0 ) { 

                    $idUsuario = $datosUsuario["datosUsuario"][0]["id"];
                    $nombre = $datosUsuario["datosUsuario"][0]["nombre"];
                    $email = $datosUsuario["datosUsuario"][0]["email"];
                    $telefono = $datosUsuario["datosUsuario"][0]["telefono"];
                    $cif = $datosUsuario["datosUsuario"][0]["cif"];
                    $razonSocial = $datosUsuario["datosUsuario"][0]["razonSocial"];
                    $direccion = $datosUsuario["datosUsuario"][0]["direccion"];
                    $rol = $datosUsuario["datosUsuario"][0]["rol"];
                    

                    $fechaAlta = $datosUsuario["datosUsuario"][0]["fechaAlta"];
                    $periodoContratado = $datosUsuario["datosUsuario"][0]["periodoContratado"];
                    $cuota = $datosUsuario["datosUsuario"][0]["cuota"];
                    $activo = $datosUsuario["datosUsuario"][0]["activo"];
                    $licenciasContratadas = $datosUsuario["datosUsuario"][0]["licenciasContratadas"];

                    $usuarioDe = $datosUsuario["datosUsuario"][0]["usuarioDe"];

                    $cadena=$idUsuario;
                    $idUsuarioCifrado=cifrarAES($cadena);
                    
                    $user = $datosUsuario["datosUsuario"][0]["user"];
                    $pass=descifrarAES($datosUsuario["datosUsuario"][0]["pass"]);

                    if($datosUsuario["datosUsuario"][0]["activo"]==0){ $inactivoChecked="checked"; $activoChecked="";}
                    if($datosUsuario["datosUsuario"][0]["activo"]==1){ $activoChecked="checked"; $inactivoChecked="";}

                    if( $this->session->userdata('usuario')['rol'] == "administrador"){
                        $nombreBDD = $datosUsuario["datosUsuario"][0]["nombreBDD"];
                        $userBDD = $datosUsuario["datosUsuario"][0]["userBDD"];
                        if($datosUsuario["datosUsuario"][0]["passBDD"]!="")
                            $passBDD = descifrarAES($datosUsuario["datosUsuario"][0]["passBDD"]);
                        else
                            $passBDD = $datosUsuario["datosUsuario"][0]["passBDD"];
                    }

                    if($this->session->userdata("usuario")["rol"]!="administrador") $desactivado="readonly";
                }
            ?>

            
            <div class="portlet-body" style="padding-top: 20px;">
                <div class="contenedor-section" id="table-section">
                    <div class='contenedor-input-text col-md--12' >

                        <form name="formUsuario" id="formUsuario" role="form">

                            <input type="hidden" name="id" id="idUsuario" value="<?php echo $idUsuarioCifrado;?>">

                            <p>ADMINISTRADOR: Modifica los datos privados del usuario.</p>

                                <div class='contenedor-input-text col-md-6 camposNormales' style="width: 100%;float: left;padding: 20px 20px 30px; background: #f5f5f5;">

                                    <h3>DATOS PERSONALES: </h3>

                                    <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                        <label>Nombre y apellidos (*)</label>
                                        <input type="text" id="nombre"  name="nombre" class="input-group" value="<?php echo $nombre;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                    </div>

                                    <div class="col-md-6" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                        <label>Teléfono  (*)</label>
                                        <input type="text" id="telefono" name="telefono" class="input-group" value="<?php echo $telefono;?>" style="padding: 5px 10px;border:1px solid #ddd" onkeypress="soloDigitos(event)" maxlength="9"></input>
                                    </div>

                                    <div class="col-md-6" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                        <label>Email  (*)</label>
                                        <input type="text" id="email" <?php echo $desactivado;?> name="email" class="input-group" value="<?php echo $email;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                    </div>
                                </div>
                                

                               <div class='contenedor-input-text col-md-6 camposNormales' style="width: 100%;float: left;padding: 20px 20px 30px; background: #f5f5f5;">
                                    <h3>DATOS DE FACTURACIÓN:</h3>

                                    <div class="col-md-6" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                        <label>Razón social  (*)</label>
                                        <input type="text" id="razonSocial" name="razonSocial" class="input-group" value="<?php echo $razonSocial;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                    </div>

                                    <div class="col-md-6" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                        <label>CIF / NIF (*)</label>
                                        <input type="text" id="cif" name="cif" class="input-group" value="<?php echo $cif;?>" style="padding: 5px 10px;border:1px solid #ddd; text-transform: uppercase !important" onkeypress="soloDigitosyLetras(event)"  maxlength="10"></input>
                                    </div>

                                    <div class="col-md-12" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                        <label>Dirección fiscal (*)</label>
                                        <input type="text" id="direccion" name="direccion" class="input-group" value="<?php echo $direccion;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                    </div>
                                </div>

                                    <div class='contenedor-input-text col-md-12 camposNormales' style="margin-bottom:0;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                        <p><h3>DATOS DE CONFIGURACIÓN DEL USUARIO:</h3></p>

                                            <div class='contenedor-input-text col-md-6 camposNormales' style="margin-bottom:0;width: 100%;float: left;padding: 20px 20px 0;background: #f5f5f5;">

                                                <h3>DATOS PRIVADOS DE ACCESO:</h3>
                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                    <label>Usuario (*)</label>
                                                    <input type="text" id="user" name="user" <?php echo $desactivado;?> class="input-group" value="<?php echo $user;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                </div>
                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                    <label>Contraseña (*)</label>
                                                    <input type="text" id="pass" name="pass" class="input-group" value="<?php echo $pass;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                </div>
                                                <div  class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                    <p>* La contraseña debe de tener un mínimo de 8 caracteres (mínimo una letra minúscula, una letra mayúscula y un número).</p><p><a href="javascript:generarPassword()">GENERAR CONTRASEÑA ALEATORIA</a></p>
                                                </div>
                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                    <label>Rol del usuario (*)</label>
                                                    <select id="rol" name="rol" class="input-group"style="padding: 5px 10px;border:1px solid #ddd">
                                                        <option value="" <?php if($rol=="") echo "selected";?>>Selecciona rol</option>
                                                        <option value="autonomo" <?php if($rol=="autonomo") echo "selected";?>>Autónomo</option>
                                                        <option value="asesoria" <?php if($rol=="asesoria") echo "selected";?>>Asesoría</option>
                                                        <option value="administrador" <?php if($rol=="administrador") echo "selected";?>>Administrador</option>
                                                    </select>
                                                </div>
                                                <div class='col-md-12' style="margin-bottom: 0;padding: 10px;">
                                                <p><input type="checkbox" id="enviarEmail" name="enviarEmail" class="input-group" value="0"  style="padding: 5px 10px;border:1px solid #ddd;  width: auto;float: left; margin-right: 10px;"></input> Enviar email de notificación al usuario con sus datos de acceso.</p>
                                                </div>
                                            </div>

                                            <div class='contenedor-input-text col-md-6 camposNormales' style="margin-bottom:60px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;min-height:316px">
                                                <h3>OTROS DATOS:</h3>
                                                <div class="col-md-6" style="margin-bottom: 0;padding: 10px; float: left;">
                                                    <label>Fecha Alta (*)</label>
                                                    <input type="text" id="fechaAlta" name="fechaAlta" class="input-group" value="<?php echo $fechaAlta;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                    <br />
                                                    <label>Periodo Contratado (meses) (*)</label>
                                                    <input type="text" id="periodoContratado" name="periodoContratado" class="input-group" value="<?php echo $periodoContratado;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                     <br />
                                                    <label>Cuota mensual (*)</label>
                                                    <input type="text" id="cuota" name="cuota" class="input-group" value="<?php echo $cuota;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                     <br />
                                                    <label>Licencias contratadas (*)</label>
                                                    <input type="text" id="licenciasContratadas" name="licenciasContratadas" class="input-group" value="<?php echo $licenciasContratadas;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                </div>
                                                <div class="col-md-6" style="margin-bottom: 0;padding: 10px; float: left;">
                                                    <label>Estado</label>
                                                    <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                        <p><input type="radio" id="activo" name="activo" class="input-group" value="1" <?php echo $inactivoChecked;?> style="padding: 5px 10px;border:1px solid #ddd; width: auto;float: left; margin-right: 10px;"></input> Inactivo</p>
                                                    
                                                        <p><input type="radio" id="activo" name="activo" class="input-group" value="0" <?php echo $activoChecked;?> style="padding: 5px 10px;border:1px solid #ddd;  width: auto;float: left; margin-right: 10px;"></input> Activo </p>
                                                    </div>
                                                    <?php 
                                                    if($idUsuario!="0"){
                                                    $sql = "SELECT * from usuarios WHERE usuarioDe = '" . $idUsuario . "'";
                                                    $resultado = $this->db->query($sql);
                                                    if ($resultado->num_rows() > 0) { ?>
                                                        <div class='col-md-12' style="margin-bottom:0;padding: 10px;">
                                                        <p>Usuarios que administra: 
                                                        <?php echo $resultado->num_rows()."/".$licenciasContratadas."<br />";
                                                        
                                                            foreach ($resultado->result_array() as $key => $valor) {
                                                                echo " - ".$valor['nombre']."<br />";
                                                            } ?>

                                                            </p>
                                                        </div>
                                                    <?php } } ?>
                                                </div>
                                            </div>

                                            

                                            <div class='contenedor-input-text col-md-6 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;min-height:316px">

                                                <h3>BASE DE DATOS:</h3>
                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                    <label>Nombre de la BDD (*)</label>
                                                    <input type="text" id="nombreBDD" name="nombreBDD" class="input-group" value="<?php echo $nombreBDD;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                </div>
                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                    <label>User de la BDD (*)</label>
                                                    <input type="text" id="userBDD" name="userBDD" class="input-group" value="<?php echo $userBDD;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                </div>
                                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;">
                                                    <label>Pass de la BDD (*)</label>
                                                    <input type="text" id="passBDD" name="passBDD" class="input-group" value="<?php echo $passBDD;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                                </div>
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
        <button type="button" id="btnGuardarUsuario" class="btn btn-success btn-outline btn-guardar-usuario" data-id="<?php echo $idUsuarioCifrado;?>"  >Guardar</button>
        <button type="button" id="btnCerrarUsuario" class="btn btn-danger btn-outline btnCerrarUsuario" data-dismiss="modal" style="font-size:18px;" >Cerrar</button>
        <input type="hidden" id="serialize">
    </div>
</div>

