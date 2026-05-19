

<div class="modal-content modal-factura">
    <div class="modal-header" style="border: 0 !important;background:#444 !important">
        <i class="m-menu__link-icon fas fa-newspaper" style="margin-right: 10px;font-size: 25px;color:#eee"></i><span style="float:left;color:white;font-size: 16px;">Información de la factura</span>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true" id="btnCerrarModalFactura"></button>
    </div>
    <div class="modal-body" style="border: 0 !important;padding-top: 5px !important;background: whitesmoke">

        <div class="portlet box blue" style="border: 0 !important;margin-bottom: 0 !important">

            <?php

                $idFactura = '';
                $fechaFactura = '';
                $referencia = '';
                $idCliente = '';
                $iva = '';
                $retenciones = '';
                $estado = '';
                $periodo = date('m')."-".date('Y');
                $neto = '';
                $total_iva = '';
                $total_retenciones = '';
                $importe = '';
                $idFacturaCifrada='';
                $emailFactura='';
                $clienteFactura='';

                // BORRO ORDENESFACTURA INSERTADOS ANTERIORMENTE Y NO GUARDADOS EN NIGUNA FACTURA
                if($idFactura==0){
                    $sql_delete = "DELETE from ordenesFactura WHERE idFactura='0' and idUsuario='".$this->session->userdata("usuario")["id"]."'";
                    $resultado_delete = $this->db->query($sql_delete);
                }

                if( isset($datosFactura) && count($datosFactura)>0 ) { 

                    $idFactura = $datosFactura["idFactura"];
                    $fechaFactura = $datosFactura["fechaFactura"];
                    $referencia = $datosFactura["referencia"];
                    $idCliente = $datosFactura["idCliente"];
                    $iva = $datosFactura["iva"];
                    $retenciones = $datosFactura["retenciones"];
                    $periodo = $datosFactura["periodo"];
                    $estado = $datosFactura["estado"];
                    $neto = $datosFactura["neto"];
                    $total_iva = $datosFactura["total_iva"];
                    $total_retenciones = $datosFactura["total_retenciones"];
                    $importe = $datosFactura["importe"];

                    $idFacturaCifrada=cifrarAES($idFactura."-".$this->session->userdata("usuario")["id"]);

                }else{
                    $sql2 = "SELECT * from usuarios WHERE id = '" . $this->session->userdata("usuario")["id"] . "'";
                    $resultado2 = $this->db->query($sql2)->result_array();
                    $numSerie1=$resultado2[0]["numSerie1"];
                    $numSerie2=$resultado2[0]["numSerie2"]+1;
                    $referencia=$numSerie1.str_pad($numSerie2, 5, '0', STR_PAD_LEFT);
                    $iva=$resultado2[0]["iva"];
                    $retenciones=$resultado2[0]["retenciones"];

                }

                $sql2 = "SELECT * from usuarios WHERE id = '" . $this->session->userdata("usuario")["id"] . "'";
                $resultado2 = $this->db->query($sql2)->result_array();
                $plantillaFactura=$resultado2[0]["plantillaFactura"];

            ?>

            
            <div class="portlet-body" style="padding-top: 20px;">
                <div class="contenedor-section" id="table-section">
                    <div class='contenedor-input-text col-md--12' >

                        <form name="formFactura" id="formFactura" role="form">

                        <input type="hidden" name="id" id="idFactura" value="<?php echo $idFacturaCifrada;?>">
                        

                        <div class='contenedor-input-text col-md--12' style="margin-bottom:0;width: 100%;float: left;">
                            
                            <div class="col-md-3" style="margin-bottom: 10px;padding: 10px;float:left;min-height: 80px;background: #d4ecff;border: 1px solid #ddd;">

                                <p style="font-size: 16px;font-weight: bold;">Referencia Factura</p>
                                <input type="text" id="referencia" name="referencia" readonly class="input-group" value="<?php echo $referencia;?>" style="padding: 6px 10px;border:1px solid #ddd;font-weight:bold;"></input>

                            </div>
                            <div class="col-md-3" style="margin-bottom: 10px;padding: 10px;float:left;min-height: 80px;background: #d4ecff;border: 1px solid #ddd;">

                                <p style="font-size: 16px;font-weight: bold;">Fecha Factura</p>
                                <input type="date" id="fechaFactura" name="fechaFactura" class="input-group" value="<?php echo $fechaFactura;?>" style="padding: 5px 10px;border:1px solid #ddd;font-weight:bold;"></input>
                                
                            </div>
                            <div class="col-md-6" style="margin-bottom: 10px;padding: 10px;float:left;min-height: 80px;background: #d4ecff;border: 1px solid #ddd;">

                                <p style="font-size: 16px;font-weight: bold;">Cliente Factura</p>
                                <select id="idClienteModal" name="idClienteModal" class="form-control" style="padding: 8px;height: 38px;border: 1px solid #ddd;border-radius: 0;">
                                    
                                <?php if( $this->session->userdata("usuario")["trabajarComo"] == '' ){ ?>
                                    <option value="0" <?php if($idCliente==0){ echo "selected"; } ?> >SELECCIONA CLIENTE</option>
                                    <?php }
                                    for($i=0;$i<count($datosClientes);$i++){ 
                                        if( $datosClientes[$i]['nombre']!='' ) { ?>
                                        <option value="<?php echo $datosClientes[$i]['id'];?>" 
                                            <?php if($datosClientes[$i]['id']==$idCliente){ echo "selected";} ?>><?php echo $datosClientes[$i]['nombre'];?>
                                        </option>
                                    <?php 
                                            if($datosClientes[$i]['id']==$idCliente){ 
                                                $emailFactura=$datosClientes[$i]['email'];
                                                $clienteFactura=$datosClientes[$i]['nombre'];
                                            }
                                        }
                                    } ?>
                                ?> 
                                </select>
                            </div>

                            <div class="col-md-12" id="bloqueOrdenesFactura" style="margin-bottom: 0;padding: 10px;float:left;min-height: 90px;background: white;border: 1px solid #ddd;margin-bottom:20px;">

                                     <p style="font-size:18px;text-align:center;font-weight: bold;background: #ddd;"> AÑADIR CONCEPTOS DE FACTURA </p>

                                    <div class="col-md-6" style="margin-bottom: 0;padding: 10px;float:left;min-height: 90px;">
                                        <label style="font-size: 14px !important;font-weight: bold;">Concepto</label>
                                        <p>
                                            <select id="conceptoGeneral" class="input-group" style="width: 20%; padding: 5px 10px;border:1px solid #ddd; float: left;" onchange="dameConcepto(this.value)">
                                                <option value="0">Nuevo</option>

                                            <?php
                                            $sql2 = "SELECT * from conceptosgenerales WHERE idUsuario = '" . $this->session->userdata("usuario")["id"] . "'";
                                            $resultadoConceptos = $this->db->query($sql2)->result_array();
                                            
                                            for($i=0;$i<count($resultadoConceptos);$i++){ 
                                                if( $resultadoConceptos[$i]['titulo']!='' ) { ?>
                                                <option value="<?php echo $resultadoConceptos[$i]['titulo']."--".$resultadoConceptos[$i]['precio'];?>"> <?php echo $resultadoConceptos[$i]['titulo']." - ".number_format($resultadoConceptos[$i]['precio'],"2",",",".")." €";?></option>
                                            <?php } } ?>
                                            </select>
                                            <input type="text" id="concepto" class="input-group" style="width: 80%; padding: 5px 10px;border:1px solid #ddd; float: left;"></input>
                                        </p>
                                    </div>

                                    <div class="col-md-3" style="margin-bottom: 0;padding: 10px;float:left;min-height: 90px;max-width:110px;">
                                        <label style="font-size: 14px !important;font-weight: bold;">Cantidad</label>
                                        <input type="number" id="cantidad" class="input-group cantidad_concepto" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                    </div>

                                    <div class="col-md-3" style="margin-bottom: 0;padding: 10px;float:left;min-height: 90px;max-width:160px;">
                                        <label style="font-size: 14px !important;font-weight: bold;">Precio</label>
                                        <input type="number" id="precio" class="input-group precio_concepto" style="padding: 5px 10px;border:1px solid #ddd"></input>
                                    </div>
                                        
                                    <div class="col-md-3" style="margin-bottom: 0;padding: 10px;float:left;min-height: 90px;max-width:160px;">
                                        <label style="font-size: 14px !important;font-weight: bold;">Total</label>
                                        <input type="number" id="total" class="input-group" style="padding: 5px 10px;border:1px solid #ddd" readonly></input>
                                    </div>

                                    <div class="col-md-2" style="margin-bottom: 0;padding: 10px;float:left;min-height: 90px;float:right">
                                        <button type="button" class="btn btn-success btn-outline" id="btnAnadirOrdenFactura" style="margin-top: 22px;width: 90%;font-size: 16px;float: left;margin-right:5%;margin-left:5%;padding:10px 0" data-id="0">AÑADIR</button>
                                    </div>

                                    <div class='contenedor-input-text col-md--12' style="margin-bottom:0;width: 100%;float: left;margin-top:20px;">
                                        <p style="text-align:center;font-size: 20px;text-decoration: underline;margin: 0 0 10px 0;background: #eee;">LISTADO DE CONCEPTOS DE FACTURA</p>
                                        <table class="table table-striped- table-bordered table-hover table-checkable" id="datatable_ordenes_factura" style="margin-top:0 !important;margin-bottom:50px !important">

                                            <thead> 
                                                <tr role="row" class="heading" style="background: #fafafa">
                                                    <th style="width:350px;">CONCEPTO</th>
                                                    <th style="width:120px;">PRECIO</th>
                                                    <th style="width:120px;">CANTIDAD</th>
                                                    <th style="width:120px;">TOTAL</th>
                                                    <th style="width: 200px;"></th>
                                                </tr>
                                                <tr class="filter" style="height: 10px;">
                                                    <td colspan="5">
                                                        <div style="display: none;">
                                                            <button id="buscar" class="btn btn-sm btn-success filter-submit" style="font-size:16px;">
                                                            <i class="fa fa-search"></i> Buscar</button>
                                                            <button class="btn btn-sm btn-default filter-cancel" style="margin-top: 0;font-size:16px;">
                                                            <i class="fa fa-times"></i> Resetear</button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </thead>
                                            
                                        </table> 
                                    </div>

                                </div> <!-- bloque ordenes facturas -->

                            <div class="col-md-2" style="margin-bottom: 10px;padding: 10px;float:left;min-height: 80px;background: #d4ecff;border: 1px solid #ddd;">
                                <p style="font-size: 16px;font-weight: bold;">Importe neto</p>
                                <input type="number" id="neto" name="neto" class="input-group precio_neto" value="<?php echo $neto;?>" style="padding: 6px 10px;border:1px solid #ddd;font-weight:bold;"></input>
                            </div>
                            
                            <div class="col-md-1" style="margin-bottom: 10px;padding: 10px;float:left;min-height: 80px;"></div>
                            
                            <div class="col-md-1" style="margin-bottom: 10px;padding: 10px;float:left;min-height: 80px;background: #d4ecff;border: 1px solid #ddd;">
                            <p style="font-size: 16px;font-weight: bold;">IVA</p>
                                <input type="number" id="iva" name="iva" class="input-group" value="<?php echo $iva;?>" style="padding: 6px 10px;border:1px solid #ddd;font-weight:bold;" readonly></input>
                            </div>
                            <div class="col-md-2" style="margin-bottom: 10px;padding: 10px;float:left;min-height: 80px;background: #d4ecff;border: 1px solid #ddd;">
                                <p style="font-size: 16px;font-weight: bold;">Total IVA</p>
                                <input type="number" id="total_iva" name="total_iva" class="input-group" value="<?php echo $total_iva;?>" style="padding: 6px 10px;border:1px solid #ddd;font-weight:bold;" readonly></input>
                            </div>
                            
                            <div class="col-md-1" style="margin-bottom: 10px;padding: 10px;float:left;min-height: 80px;"></div>

                            <div class="col-md-1" style="margin-bottom: 10px;padding: 10px;float:left;min-height: 80px;background: #d4ecff;border: 1px solid #ddd;">
                                <p style="font-size: 16px;font-weight: bold;">Retenciones</p>
                                <input type="number" id="retenciones" name="retenciones" class="input-group" value="<?php echo $retenciones;?>" style="padding: 6px 10px;border:1px solid #ddd;font-weight:bold;" readonly></input>
                            </div>                           
                            <div class="col-md-2" style="margin-bottom: 10px;padding: 10px;float:left;min-height: 80px;background: #d4ecff;border: 1px solid #ddd;">
                                <p style="font-size: 16px;font-weight: bold;">Total retenciones</p>
                                <input type="number" id="total_retenciones" name="total_retenciones" class="input-group" value="<?php echo $total_retenciones;?>" style="padding: 6px 10px;border:1px solid #ddd;font-weight:bold;" readonly></input>
                            </div>

                            <div class="col-md-1" style="margin-bottom: 10px;padding: 10px;float:left;min-height: 80px;"></div>

                            <div class="col-md-2" style="margin-bottom: 10px;padding: 10px;float:left;min-height: 80px;background: #d4ecff;border: 1px solid #ddd;">
                                <p style="font-size: 16px;font-weight: bold;">Total</p>
                                <input type="number" id="importe" name="importe" class="input-group" value="<?php echo $importe;?>" style="padding: 6px 10px;border:1px solid #ddd;font-weight:bold;" readonly></input>
                            </div>

                            <?php if($emailFactura!="") $displayEnviarFactura="block"; else $displayEnviarFactura="none"; ?>

                            <div class="col-md-12" id="bloqueEnviarFactura" style="margin-bottom: 0;padding: 10px;float:left; margin-bottom:20px; display: <?php echo $displayEnviarFactura;?>">
                                <input type="checkbox" name="enviarEmail" id="enviarEmail" value="1"> Enviar la factura por email a <span id="spanEmailFactura"><?php echo $clienteFactura." (".$emailFactura.")";?></span>
                            </div>

                        </form>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>

    </div>
    <div class="modal-footer">
        <p style="float: left;font-size: 12px;margin: 5px 0;width: 100%;text-align: left;">(*) Campos obligatorios</p>
        <?php if($estado<3) { ?>
            <?php if($idFactura>0) { ?>
                <button type="button" onclick="javascript:generarFactura('<?php echo $idFacturaCifrada;?>','<?php echo $plantillaFactura;?>')" id="btnGenerarFactura" class="btn btn-success btn-outline" target="_blank" style="color: #fff;display: block;float: left;padding: 10px;width: 255px;background: orange !important;border: 1px solid #ea9719;border-radius: 5px;">Generar Factura en PDF</button>
            <?php } ?>
            <button type="button" class="btn btn-success btn-outline btn-guardar-factura" data-id="<?php echo $idFacturaCifrada;?>">Guardar</button>
            <button type="button" class="btn btn-danger btn-outline btnCerrarFactura" data-dismiss="modal">Cerrar</button>
        <?php } else { ?>
            <button type="button" class="btn btn-danger btn-outline btnCerrarFactura" data-dismiss="modal">Cerrar</button>
        <?php } ?>
    </div>
</div>
