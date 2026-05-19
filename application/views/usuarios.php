<!DOCTYPE html>

<html lang="en">

    <head>
        <?php echo $cabecera; ?>
        <style type="text/css">

            table.dataTable thead .sorting:before, table.dataTable thead .sorting:after, 
            table.dataTable thead .sorting_asc:before,table.dataTable thead .sorting_asc:after,
            table.dataTable thead .sorting_desc:before,table.dataTable thead .sorting_desc:after{margin-top: -48px !important;}
            /*table.table-bordered.dataTable td:last-child, table.table-bordered.dataTable td:last-child{padding-top: 2px !important}
            /*
            table tr td .form-filter{display: none !important}
		    #buscar{display:none !important;}
		    .filter-cancel{display: none !important;}
            */
		    table tbody tr td button i{margin-right: 7px;}
		    .pagination{margin-top: 20px !important}

		    table.dataTable thead .sorting:before, table.dataTable thead .sorting_asc:before, table.dataTable thead .sorting_desc:before, table.dataTable thead .sorting_asc_disabled:before, table.dataTable thead .sorting_desc_disabled:before{top:20px !important;color: #333;opacity: 1px !important}
		    table.dataTable thead .sorting:after, table.dataTable thead .sorting_asc:after, table.dataTable thead .sorting_desc:after, table.dataTable thead .sorting_asc_disabled:after, table.dataTable thead .sorting_desc_disabled:after{top:20px !important;color: #333;opacity: 1px !important}
		    table .filter{background: #f9f9f9;}

		    table tbody tr td i{font-size: 14px !important;}
		    .fa-pen-square{color:#222 !important;}
		    .fa-pen-square:hover{color:#d3771b !important;}
		    .fa-trash{color:#222 !important;}
		    .fa-trash:hover{color:red !important;}

		    .pagination li a{font-size: 14px;padding: 5px 10px;border: 1px solid #fff;background: #ffffffff;color: white;}
		    .pagination li a:hover{background: #e7b80d;}
		    .pagination .active a{background: #777}

            #datatable_usuarios th:before, #datatable_usuarios th:after{display: none !important} /*oculta las flechas de ordenación*/
            #datatable_usuarios th, #datatable_usuarios td{text-align: center;font-size: 16px;}

		</style>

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
                                        <?php
                                        if (isset($this->session->userdata('usuario')['rol']) && trim($this->session->userdata('usuario')['rol'])== "administrador")
                                            echo "USUARIOS DEL SOFTWARE FACTUMARC";
                                        else 
                                            echo "LISTADO DE USUARIOS QUE PUEDES ADMINISTRAR";
                                        ?>                                            
                                        </h3>
                                    </div>
                                </div>
                                <div class="m-portlet__head-tools">
                                    <ul class="m-portlet__nav">
                                        <li class="m-portlet__nav-item">
                                        <?php
                                        if (isset($this->session->userdata('usuario')['rol']) && trim($this->session->userdata('usuario')['rol'])== "administrador"){ ?>
                                        	<button type="button" class="btn btn-success btn-view-usuario" style="font-size:18px;" value="0" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#modal_usuario">
                                        		<span class="fa fa-file-text-o"></span>AÑADIR USUARIO
                                        	</button>
                                        <?php } ?>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="m-portlet__body">
                                <p>En esta sección podrás modificar los datos básicos de los usuarios que puedes administrar o trabajar como si fueras cada uno de ellos.</p>
                                <table class="table table-striped- table-bordered table-hover table-checkable" id="datatable_usuarios">

                                    <thead> 
                                        <tr role="row" class="heading" style="background: #fafafa">
                                            <th>NOMBRE</th>                                            
                                            <th>RAZÓN SOCIAL</th>
                                            <th>CIF/NIF</th>
                                            <th>EMAIL</th>
                                            <th>TELÉFONO</th>
                                            <th>USUARIO DE</th>
                                            <th></th>
                                        </tr>
                                        <tr class="filter">
                                            <td><input type="text" class="form-control form-filter input-sm busquedaInstantanea" name="nombre"> </td>
                                            <td><input type="text" class="form-control form-filter input-sm busquedaInstantanea" name="razonSocial"> </td>
                                            <td><input type="text" class="form-control form-filter input-sm busquedaInstantanea" name="cif"> </td>
                                            <td><input type="text" class="form-control form-filter input-sm busquedaInstantanea" name="email"> </td>
                                            <td><input type="text" class="form-control form-filter input-sm busquedaInstantanea" name="telefono"> </td>
                                            <td><input type="text" class="form-control form-filter input-sm busquedaInstantanea" name="usuarioDe"> </td>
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
        <script src="/assets/pages/scripts/usuarios.js" type="text/javascript"></script>
        <script src="/assets/pages/scripts/clientes.js" type="text/javascript"></script>


        <div class="modal fade" id="modal_usuario">
		  <div class="modal-dialog"> </div>
		</div>


    </body>

    <!-- end::Body -->
</html>






