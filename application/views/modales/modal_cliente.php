<div class="modal-content modal-cliente">
    <div class="modal-header" style="border: 0 !important;">
        <i class="m-menu__link-icon fas fa-user" style="margin-right: 10px;font-size: 25px;color:#eee"></i><span style="float:left;color:white;font-size: 16px;">Ficha del cliente</span>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true" ></button>
    </div>
    <div class="modal-body" style="border: 0 !important;padding-top: 5px !important;">

        <div class="portlet box blue" style="border: 0 !important;margin-bottom: 0 !important">

            <?php

                $idCliente = 0;
                $nombre = '';
                $email = '';
                $telefono = '';
                $direccion = '';
                $cif = '';
                $razonSocial = '';
                $idClienteCifrado= '';

                
                if( isset($datosCliente["datosCliente"][0])  && $datosCliente["datosCliente"][0]["id"] != '' ) { 

                    $idCliente = $datosCliente["datosCliente"][0]["id"];
                    $nombre = $datosCliente["datosCliente"][0]["nombre"];
                    $razonSocial = $datosCliente["datosCliente"][0]["razonSocial"];
                    $email = $datosCliente["datosCliente"][0]["email"];
                    $telefono = $datosCliente["datosCliente"][0]["telefono"];
                    $direccion = $datosCliente["datosCliente"][0]["direccion"];
                    $cif = $datosCliente["datosCliente"][0]["cif"];

                    $idClienteCifrado=cifrarAES($idCliente);

                }

            ?>

            
            <div class="portlet-body" style="padding-top: 20px;">
                <div class="contenedor-section" id="table-section">
                    <div class='contenedor-input-text col-md--12' >

                        <form name="formCliente" id="formCliente" role="form" style="">

                            <input type="hidden" name="id" id="idCliente" value="<?php echo $idClienteCifrado;?>">

                            <p>Añade, modifica y elimina tus clientes.</p>

                            <div class='contenedor-input-text col-md-6 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                <h3>DATOS PERSONALES: </h3>
                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                    <label>Nombre y apellidos (*)</label>
                                    <input type="text" id="nombre" name="nombre" class="input-group" value="<?php echo $nombre;?>" style="padding: 5px 10px;border:1px solid #ddd;"></input>
                                </div>
                                
                                <div class="col-md-6" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                    <label>Teléfono (*)</label>
                                    <input type="text" id="telefono" name="telefono" class="input-group" value="<?php echo $telefono;?>" style="padding: 5px 10px;border:1px solid #ddd;" onkeypress="soloDigitos(event)" maxlength="9"></input>
                                </div>

                                <div class="col-md-6" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                    <label>Email (*)</label>
                                    <input type="text" id="email" name="email" class="input-group" value="<?php echo $email;?>" style="padding: 5px 10px;border:1px solid #ddd;text-transform: lowercase;"></input>
                                </div>

                            </div>
                            <div class='contenedor-input-text col-md-6 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                <h3>DATOS FISCALES:</h3>
                                <div class="col-md-6" style="margin-bottom: 0;padding:10px;float:left;padding-bottom: 0">
                                    <label>Razón Social (*)</label>
                                    <input type="text" id="razonSocial" name="razonSocial" class="input-group" value="<?php echo $razonSocial;?>" style="padding: 5px 10px;border:1px solid #ddd;"></input>
                                </div>

                                <div class="col-md-6" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                    <label>CIF / NIF (*)</label>
                                    <input type="text" id="cif" name="cif" class="input-group" value="<?php echo $cif;?>" style="padding: 5px 10px;border:1px solid #ddd;text-transform: uppercase !important" onkeypress="soloDigitosyLetras(event)"  maxlength="10"></input>
                                </div>                                

                                <div class="col-md-12" style="margin-bottom: 0;padding: 10px;float:left;padding-bottom: 0">
                                    <label>Dirección (*)</label>
                                    <input type="text" id="direccion" name="direccion" class="input-group" value="<?php echo $direccion;?>" style="padding: 5px 10px;border:1px solid #ddd;"></input>
                                </div>
                            </div>
                            
                            <?php if($this->session->userdata("usuario")["rol"]=="asesoria" && $numeroDeLicencias>0){ ?>
                                
                                <div class='contenedor-input-text col-md-12 camposNormales' style="width: 100%; margin-top: 20px; float: left;padding: 20px 20px 0; background: #f5f5f5;">
                                    <h3>LICENCIAS DE USO: </h3>
                                    <div class='contenedor-input-text col-md-4 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                    <p> Quiero poder administrar las facturas de este cliente. <p>
                                    <p> * Usará una licencia. (Licencias restantes: <?php echo $numeroDeLicencias?>): </p>
                                    </div>

                                    <div class='contenedor-input-text col-md-1 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                        <input type="checkbox" id="licencia" name="licencia" class="input-group" style="padding: 5px 10px;border:1px solid #ddd;width:30px;height:30px;cursor:pointer">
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
        <button type="button" id="btnGuardarCliente" class="btn btn-success btn-outline btn-guardar-cliente" data-id="<?php echo $idClienteCifrado;?>">Guardar</button>
        <button type="button" id="btnGuardarUsuario" class="btn btn-success btn-outline btn-guardar-usuario" data-id="<?php echo $idClienteCifrado;?>" style="display:none" data-vengo="cliente">Guardar</button>
        <button type="button" id="btnCerrarCliente" class="btn btn-danger btn-outline btnCerrarCliente" data-dismiss="modal" style="font-size:18px;">Cerrar</button>
        <button type="button" id="btnCerrarUsuario" class="btn btn-danger btn-outline btnCerrarUsuario" data-dismiss="modal" style="font-size:18px;display:none" >Cerrar</button>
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