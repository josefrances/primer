<div class="modal-content modal-concepto">
    <div class="modal-header" style="border: 0 !important;background:#444 !important">
        <i class="m-menu__link-icon fas fa-newspaper" style="margin-right: 10px;font-size: 25px;color:#eee"></i><span style="float:left;color:white;font-size: 16px;">Información del concepto general</span>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true" id="btnCerrarModalConceptogeneral"></button>
    </div>
    <div class="modal-body" style="border: 0 !important;padding-top: 5px !important;">

        <div class="portlet box blue" style="border: 0 !important;margin-bottom: 0 !important">

            <?php

                $idConcepto = '';
                $titulo = '';
                $precio = '';
                $idUsuario = $this->session->userdata("usuario")["id"];
                $idConceptoCifrado='';

                if( isset($datosConceptogeneral) && count($datosConceptogeneral)>0 ) { 

                    $idConcepto = $datosConceptogeneral["datosConceptogeneral"][0]["id"];
                    $titulo = $datosConceptogeneral["datosConceptogeneral"][0]["titulo"];
                    $precio = $datosConceptogeneral["datosConceptogeneral"][0]["precio"];
                    //$idUsuario = $this->session->userdata("usuario")["id"]; //$datosConceptogeneral["datosConceptogeneral"][0]["idUsuario"];

                    $idConceptoCifrado=cifrarAES($idConcepto);

                }
                if ( $this->session->userdata("usuario")["rol"] != "administrador" ){ // Si no es admistrador se filtran por clientes del usuario 
                    if (isset($this->session->userdata("usuario")["trabajarComo"]) && trim($this->session->userdata("usuario")["trabajarComo"]) != "") { //Si tiene variables de cliente de cliente

                        $idUsuario = $this->session->userdata("usuario")["trabajarComo"];
                    }
                    else{
                        $idUsuario = $this->session->userdata("usuario")["id"];
                    }
                }                
            ?>

            
            <div class="portlet-body" style="padding-top: 20px;">
                <div class="contenedor-section" id="table-section">
                    <div class='contenedor-input-text col-md--12' >

                        <form name="formConcepto" id="formConcepto" role="form">

                            <input type="hidden" name="id" id="idConcepto" value="<?php echo $idConceptoCifrado;?>">


                            <p>Añade, modifica y elimina los conceptos que más utilices para luego seleccionarlos fácilmente cuando insertes o modifiques facturas.</p>
                            
                            <div class='contenedor-input-text col-md--12 camposNormales' style="margin-bottom:20px;width: 100%;float: left;padding: 20px 20px 30px;background: #f5f5f5;">
                                <h3>CONCEPTO GENERAL</h3>
                                <div class="col-md-9" style="margin-bottom: 0;padding: 10px;float:left;min-height: 90px;">
                                    <label>Título del concepto (*)<span style="color:#000;font-size: 12px;"></span></label>
                                    <input type="text" id="titulo" name="titulo" class="input-group" value="<?php echo $titulo;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                </div>
                                <div class="col-md-3" style="margin-bottom: 0;padding: 10px;float:left;min-height: 90px;">
                                    <label>Precio (*)<span style="color:#000;font-size: 12px;"></span></label>
                                    <input type="text" id="precio" name="precio" class="input-group" value="<?php echo $precio;?>" style="padding: 5px 10px;border:1px solid #ddd"></input>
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
        <button type="button" class="btn btn-success btn-outline btn-guardar-conceptogeneral" data-id="<?php echo $idConceptoCifrado;?>">Guardar</button>
        <button type="button" class="btn btn-danger btn-outline btnCerrarConcepto" data-dismiss="modal">Cerrar</button>
    </div>
</div>