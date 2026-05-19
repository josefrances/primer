<!DOCTYPE html>

<html lang="en">

    <head>
        <?php echo $cabecera; ?>
        
         <link href="/assets/pages/css/consultas.css" rel="stylesheet" type="text/css" />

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
                                            <?PHP if ($this->session->userdata("usuario")["sistema"]=='1'){ ?>
                                                LISTADO DE REGISTROS DE LA AEAT - SISTEMA VERIFACTU
                                            <?PHP }?>
                                            <?PHP if ($this->session->userdata("usuario")["sistema"]=='2'){ ?>
                                                LISTADO DE REGISTROS ALMACENADOS - SISTEMA NO VERIFACTU
                                            <?PHP }?>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet__body">
                                <?PHP if ($this->session->userdata("usuario")["sistema"]=='1'){ ?>
                                    <p>En esta sección podrás consultar los registros de las operaciones realizadas en el sistema VERIFACTU de la AEAT o los eventos almacenados en nuestro sistema Factumarc.</p>
                                <?PHP }?>
                                <?PHP if ($this->session->userdata("usuario")["sistema"]=='2'){ ?>
                                    <p>En esta sección podrás consultar los registros de las operaciones realizadas y almacenadas en nuestro sistema Factumarc.</p>
                                <?PHP }?>
                                
                                <table>
                                    <tr>
                                        <td>
                                            <strong>Periodo: </strong> 
                                        </td>
                                        <td>
                                            <select name="select_periodo" class="form-control form-filter select-sm busquedaInstantanea" id="select_periodo" style="width: auto;">
                                                <option value="">Selecciona periodo</option>
                                                <?
                                                $sql = "SELECT distinct periodo from facturas order by idFactura desc";
                                                $resultado = $this->db->query($sql);
                                                foreach ($resultado->result_array() as $key => $valor) { 
                                                    $cadenavalor=str_replace("-", "/", $valor['periodo'])?>
                                                    <option value="<? echo $valor['periodo'];?>"><? echo $cadenavalor;?></option>
                                                <? } ?>
                                            </select>
                                        </td>
                                    </tr>
                                </table>
                                
                                <table class="table table-striped- table-bordered table-hover table-checkable" id="datatable_consultas">
                                     <thead>
                                        <tr style="display: none;">
                                            <td colspan="8">
                                                <input type="text" name="selectperiodo" class="form-control form-filter input-sm busquedaInstantanea" id="inputperiodo" style="display: none;">
                                                <button id="buscar" class="btn btn-sm btn-success filter-submit">
                                                    <i class="fa fa-search"></i> Buscar</button>
                                                <button class="btn btn-sm btn-default filter-cancel" style="margin-top: 0; ">
                                                    <i class="fa fa-times"></i> Resetear</button>
                                                <input> </input>
                                            </td>
                                        </tr>
                                        <tr role="row" class="heading" style="background: #fafafa">
                                            <th>REFERENCIA</th>
                                            <th>FECHA</th>
                                            <th>TIPO</th>
                                            <th>EMISOR</th>
                                            <th>IMPORTE</th>
                                            <th>HUELLA</th>
                                            <th>HUELLA ANTERIOR</th>
                                            <th>ESTADO</th>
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
        <script src="/assets/pages/scripts/consultas.js" type="text/javascript"></script>

        <div class="modal fade" id="modal_consulta" style="">
          <div class="modal-dialog"> </div>
        </div>

    </body>

    <!-- end::Body -->
</html>






