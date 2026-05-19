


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

                }

                $sql2 = "SELECT * from usuarios WHERE id = '" . $this->session->userdata("usuario")["id"] . "'";
                $resultado2 = $this->db->query($sql2)->result_array();
                $plantillaFactura=$resultado2[0]["plantillaFactura"];

                $sql2 = "SELECT * from clientes WHERE id = '" . $idCliente . "'";
                $resultado2 = $this->db->query($sql2)->result_array();
                $clienteFactura=$resultado2[0]["razonSocial"];
                $emailFactura=$resultado2[0]["email"];
            ?>

            
  <div class="modal-content modal-facturaEmails">
    <div class="modal-header" style="border: 0 !important;background:#444 !important">
        <i class="m-menu__link-icon fas fa-solid fa-envelope" style="margin-right: 10px;font-size: 25px;color:#eee"></i><span style="float:left;color:white;font-size: 16px;">Enviar la factura <?php echo $referencia;?> por email</span>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true" id="btnCerrarModalFactura"></button>
    </div>
    <div class="modal-body" style="border: 0 !important;padding-top: 5px !important;background: whitesmoke">

        <div class="portlet box blue" style="border: 0 !important;margin-bottom: 0 !important">

          <div class="portlet-body" style="padding-top: 20px;">
                <div class="contenedor-section" id="table-section">
                    <div class='contenedor-input-text col-md--12' >

                        <form name="formFacturaEmails" id="formFacturaEmails" role="form">

                            <input type="hidden" name="id" id="idFactura" value="<?php echo $idFacturaCifrada;?>">

                            <div class='contenedor-input-text col-md--12' style="margin-bottom:0;width: 100%;float: left;">
                                
                                <div class="col-md-12" id="bloqueEnviarFactura" style="margin-bottom: 0;padding: 10px;float:left; margin-bottom:20px;">
                                    <p>¿Seguro que desea enviar la factura <?php echo $referencia;?> por email a <?php echo $clienteFactura." (".$emailFactura.")";?>?</p>
                                    
                                    <?php
                                        $sql2 = "SELECT * from registrosEmails WHERE idUsuario = '" . $this->session->userdata("usuario")["id"] . "' and idFactura='".$idFactura."'";
                                        $resultadoRegistros = $this->db->query($sql2)->result_array();
                                        $numResultados=count($resultadoRegistros);
                                        if($numResultados>0){?>
                                            <p>Emails enviados anteriormente (<?php echo $numResultados;?>):</p>
                                            <table class="table table-striped- table-bordered table-hover table-checkable" id="datatable_escritorio">
                                                <thead> 
                                                    <tr role="row" class="heading" style="background: #04569bb3; color:#FFF">
                                                        <th>REFERENCIA FACTURA</th>
                                                        <th>FECHA Y HORA</th>
                                                        <th>NOMBRE DESTINATARIO</th>
                                                        <th>EMAIL</th>
                                                    </tr>
                                                
                                            <?php
                                            for($i=0;$i<$numResultados;$i++){ 
                                                echo " <tr role='row'> 
                                                        <td>".$referencia."</td>
                                                        <td>".darVueltaFecha_TimeStamp($resultadoRegistros[$i]['time_stamp'])."</td>
                                                        <td>".$resultadoRegistros[$i]['razonSocialCliente']."</td>
                                                        <td>".$resultadoRegistros[$i]['emailCliente']."</td>
                                                    </tr>";
                                            }
                                            ?>
                                                </thead>
                                            </table>

                                        <?php }
                                    ?>
                                </div>

                            </div>

                        </form>
                        
                    </div>
                </div>


            </div>
            
        </div>

    </div>
    <div class="modal-footer">
            <button type="button" class="btn btn-success btn-outline btn-enviar-facturaEmails" data-id="<?php echo $idFacturaCifrada;?>">Enviar</button>
            <button type="button" class="btn btn-danger btn-outline btnCerrarFacturaEmails" data-dismiss="modal">Cerrar</button>
    </div>
</div>
