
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
    height: auto;
    border-radius: 12px;
    overflow:hidden;
    /*display:flex;*/
    align-items:center;
    justify-content:center;
    background:#f2f2f2;
    margin-bottom: 12px;
}

.preview img{ max-width:100%; max-height:100%; /*display:block;*/ }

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

</style>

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

                            <p>Añade, modifica y elimina tus clientes.</p>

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
                                

                               <div class='contenedor-input-text col-md-6 camposNormales' style="width: 100%; margin-bottom:20px; float: left;padding: 20px 20px 30px; background: #f5f5f5;">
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
                                
                                <?php if($this->session->userdata("usuario")["rol"]=="asesoria" && $numeroDeLicencias>0){ ?>
                                
                                <div class='contenedor-input-text col-md-12 camposNormales' style="width: 100%; float: left;padding: 20px 20px 0; background: #f5f5f5;">
                                    <h3>LICENCIAS DE USO: </h3>
                                    <div class='contenedor-input-text col-md-4 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                    <p> Quiero poder administrar las facturas de este cliente. <p>
                                    <p> * Usará una licencia. (Licencias restantes: <?php echo $numeroDeLicencias?>): </p>
                                    </div>

                                    <div class='contenedor-input-text col-md-1 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                        <input type="checkbox" id="licencia" name="licencia" class="input-group" style="padding: 5px 10px;border:1px solid #ddd;width:30px;height:30px;cursor:pointer" checked>
                                    </div>
                                </div>
                                
                                <?php } ?>

                                
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <p style="float: left;font-size: 12px;margin: 5px 0;width: 100%;text-align: left;">(*) Campos obligatorios</p>
        <button type="button" id="btnGuardarCliente" class="btn btn-success btn-outline btn-guardar-cliente" data-id="<?php echo $idUsuarioCifrado;?>" style="display:none" data-vengo="usuario">Guardar</button>
        <button type="button" id="btnGuardarUsuario" class="btn btn-success btn-outline btn-guardar-usuario" data-id="<?php echo $idUsuarioCifrado;?>"  >Guardar</button>
        <button type="button" id="btnCerrarCliente" class="btn btn-danger btn-outline btnCerrarCliente" data-dismiss="modal" style="font-size:18px;display:none" >Cerrar</button>
        <button type="button" id="btnCerrarUsuario" class="btn btn-danger btn-outline btnCerrarUsuario" data-dismiss="modal" style="font-size:18px;" >Cerrar</button>
        <input type="hidden" id="serialize">
    </div>
</div>

<script>
$(document).on("click","#licencia",function(){
    
    const licencia = document.getElementById("licencia");

     if (licencia.checked) { // Es usuario
        $('#btnGuardarCliente').hide();
        $('#btnGuardarUsuario').show();
        $('#btnCerrarCliente').hide();
        $('#btnCerrarUsuario').show();
    } else {
        $('#btnGuardarCliente').show();
        $('#btnGuardarUsuario').hide();
        $('#btnCerrarCliente').show();
        $('#btnCerrarUsuario').hide();
    }

});
</script>