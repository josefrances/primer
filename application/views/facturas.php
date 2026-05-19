<!DOCTYPE html>

<html lang="en">

    <head>
        <?php echo $cabecera; ?>
        
        <link href="/assets/pages/css/facturas.css" rel="stylesheet" type="text/css" />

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
                                        <h3 class="m-portlet__head-text">
                                            LISTADO DE FACTURAS
                                        </h3>
                                    </div>
                                </div>
                                <div class="m-portlet__head-tools">
                                    <ul class="m-portlet__nav">
                                        <li class="m-portlet__nav-item">
                                        	<button type="button" class="btn btn-success btn-view-factura" id="btnNuevaFactura" style="font-size: 18px;" value="0" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#modal_factura">
                                        		<span class="fa fa-file-text-o"></span>AÑADIR FACTURA
                                        	</button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="m-portlet__body">
                                <p>En esta sección podrás insertar, modificar y anular facturas. Todo cambio en tu facturación será remitido a la AEAT para la verificación de tus facturas a través del sistema VERIFACTU.</p>
                                <table class="table table-striped- table-bordered table-hover table-checkable" id="datatable_facturas">

                                    <thead> 
                                        <tr role="row" class="heading" style="background: #fafafa">
                                            <th>REFERENCIA</th>
                                            <th>PDF</th>
                                            <th>FECHA</th>
                                            <th>IMPORTE</th>
                                            <th>CLIENTE</th>
                                            <th></th>
                                        </tr>
                                        <tr class="filter">
                                            <td>
                                                <input class="form-control form-filter input-sm busquedaInstantanea" name="referencia"> </input>
                                            </td>
                                            <td></td>
                                            <td>
                                                <input type="date" class="form-control form-filter input-sm" name="fechaDesde"></input>
                                                <input type="date" class="form-control form-filter input-sm" name="fechaHasta"></input>
                                            </td>
                                            <td>
                                                <input class="form-control form-filter input-sm busquedaInstantanea" name="importe" style="text-transform: uppercase;"> </input>
                                            </td>
                                            <td>
                                                <select id="idCliente" name="idCliente" class="form-control form-filter select-sm busquedaInstantanea" style="padding: 8px;height: 35px;border: 1px solid #ddd;border-radius: 0;">
                                                        <option value="">Selecciona cliente</option>
                                                <?php
                                                    for($i=0;$i<count($datosClientes);$i++){ 
                                                        if( $datosClientes[$i]['nombre']!='' ) { ?>
                                                            <option value="<?php echo $datosClientes[$i]['id'];?>"><?php echo $datosClientes[$i]['nombre'];?></option>
                                                    <?php } } ?>
                                                ?> 
                                            </td>
                                            <td style="padding-top: 15px;">
                                                <button id="buscar" class="btn btn-sm btn-success filter-submit"><i class="fa fa-search"></i> Buscar</button><button class="btn btn-sm btn-default filter-cancel" style="margin-top: 0;"><i class="fa fa-times"></i> Resetear</button>
                                            </td>
                                        </tr>
                                    </thead>
                                    
                                </table>

                            </div>
                        </div>
                        <!-- END EXAMPLE TABLE PORTLET-->
                    </div>

                    <button type="button" class="btn btn-info btn-sm btn-view-factura" id="btnOcultoFactura" style="margin-right:10px;display: none" value="" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#modal_factura"><i class="fas fa-pencil-alt"></i><span>-</span></button>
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
        <script src="/assets/pages/scripts/facturas.js" type="text/javascript"></script>
        <script src="/assets/pages/scripts/facturasEmails.js" type="text/javascript"></script>

        <div class="modal fade" id="modal_factura" style="">
		  <div class="modal-dialog"> </div>
		</div>
        <div class="modal fade" id="modal_facturaEmails" style="">
          <div class="modal-dialog"> </div>
        </div>

    </body>

    <!-- end::Body -->
</html>






