<!DOCTYPE html>

<html lang="en">

	<head>
        <?php echo $cabecera; ?>

        <link href="/assets/pages/css/dashboard.css" rel="stylesheet" type="text/css" />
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
		                                            DASHBOARD
		                                        </h3>
		                                    </div>
		                                </div>
		                            </div>
		                            <div class="m-portlet__body">
		                            	<p>Tu facturación, siempre en regla con la nueva normativa Veri*factu.</p>
										<p>Bienvenido a <b>FactuMarc</b>, la solución definitiva diseñada para que empresas y autónomos cumplan sin esfuerzo con el nuevo Reglamento de Facturación (Real Decreto 1007/2023).</p>
										<p>Nuestra plataforma no solo gestiona tu negocio, sino que garantiza que cada factura emitida sea verificable y segura. Olvídate de complicaciones técnicas: nosotros nos encargamos de la integridad, trazabilidad e inalterabilidad de tus registros y de la comunicación con la AEAT. Con <b>FactuMarc</b>, emite facturas con código QR y la marca 'Veri*factu' de forma automatizada, asegurando la máxima transparencia y tranquilidad ante cualquier inspección.</p>
		                            </div>
									<?php
									if($this->session->userdata("usuario")["rol"]!="administrador"){
                                    $sql = "SELECT * from usuarios WHERE id='".$this->session->userdata("usuario")["id"]."'";
							        $resultado = $this->db->query($sql)->result_array();

							        $numSerie1 = $resultado[0]["numSerie1"];
                    				$numSerie2 = $resultado[0]["numSerie2"];
                    				$cuenta="ES".$resultado[0]['cuenta1']." ".$resultado[0]['cuenta2']." ".$resultado[0]['cuenta3']." ".$resultado[0]['cuenta4']." ".$resultado[0]['cuenta5']." ".$resultado[0]['cuenta6'];
                    				$serieFactura = $numSerie1.str_pad($numSerie2+1, 5, '0', STR_PAD_LEFT);
							        ?>
		                            <div class="m-portlet__body">
		                            	<div class='celdas col-12' >
		                            		<p><h2>CONFIGURACIÓN</h2></p>
			                            	<div class='celdas_SB col-6' >
			                            		<p><h3>DATOS PERSONALES</h3></p>
			                            		<p><b>Nombre:</b> <?php echo $resultado[0]['nombre'];?></p>
			                            		<p><b>Teléfono:</b> <?php echo $resultado[0]['telefono'];?></p>
			                            		<p><b>Email:</b> <?php echo $resultado[0]['email'];?></p>
			                            		<p>&nbsp;</p>
			                            		<p><h3>DATOS FISCALES</h3></p>
			                            		<p><b>Razón Social:</b> <?php echo $resultado[0]['razonSocial'];?></p>
			                            		<p><b>CIF/NIF:</b> <?php echo $resultado[0]['cif'];?></p>
			                            		<p><b>Dirección:</b> <?php echo $resultado[0]['direccion'];?><br /></p>
			                            	</div>
			                            	<div class='celdas_SB col-5' >
			                            		<p><h3>CONFIGURACIÓN DE LAS FACTURAS:</h3></p>
			                            		<p><b>Número de serie de la próxima factura:</b> <?php echo $serieFactura;?></p>
			                            		<p><b>IVA:</b> <?php echo $resultado[0]['iva'];?> %</p>
			                            		<p><b>Retenciones:</b> <?php echo $resultado[0]['retenciones'];?> %</p>
			                            		<p><b>Domicilio de cobro:</b> <?php echo $resultado[0]['banco'];?></p>
			                            		<p><b>Cuenta bancaria IBAN:</b> <?php echo $cuenta;?></p>
			                            		<p><b>Métodos de pago permitidos:</b> 
				                            		<?php if($resultado[0]['metalico']==1) echo "<br/> - Metálico";?>
				                            		<?php if($resultado[0]['transferencia']==1) echo "<br/> - Transferencia";?>
									                <?php if($resultado[0]['tarjeta']==1) echo "<br/> - Tarjeta";?>
									                <?php if($resultado[0]['bizum']==1) echo "<br/> - Bizum (teléfono ".$resultado[0]['telefonoBizum'].")";?></p>
			                            	</div>
			                            	<div class='celdas_SB col-6' >
			                            		<p><h3>LOGO</h3></p>
			                            		<?php if($resultado[0]["logo"]!="") { ?>
			                            			<p><img src="/uploads/logotipos/<?php echo $resultado[0]["logo"];?>" width="50%"></p>
			                            		<?php }else{ ?>
			                            			<p>Sin logo</p>
			                            		<?php } ?>
			                            	</div>
											<div class='celdas_SB col-12' >
			                            		<a href="/usuarios">Ver mis preferencias</a>
			                            	</div>
			                            	

			                            </div>

		                            	<div class='celdas col-12' >
		                            		<p><h2>ÚLTIMAS FACTURAS AÑADIDAS</h2></p>
			                            	<table class="table table-striped- table-bordered table-hover table-checkable" id="datatable_escritorio">
			                                    <thead> 
			                                        <tr role="row" class="heading" style="background: #04569bb3; color:#FFF">
			                                            <th>REFERENCIA</th>
			                                            <th>FECHA</th>
			                                            <th>IMPORTE</th>
			                                            <th>CLIENTE</th>
			                                        </tr>
			                                        <?php
			                                        $sql = "SELECT * from facturas WHERE idUsuario='".$this->session->userdata("usuario")["id"]."' order by referencia desc limit 5";
											        $resultado = $this->db->query($sql);
											        if ($resultado->num_rows() > 0) {
											            foreach ($resultado->result_array() as $key => $valor) {

											            	$sql2 = "SELECT * from clientes WHERE id = '" . $valor['idCliente'] . "'";
		        											$resultado2 = $this->db->query($sql2)->result_array();
		        									?>
			                                        	<tr role="row">
				                                            <th><?php echo $valor['referencia'];?></th>
				                                            <th><?php echo cambiaf_a_normal($valor['fechaFactura']);?></th>
				                                            <th><?php echo $valor['importe'];?> €</th>
				                                            <th><?php echo $resultado2[0]['nombre'];?></th>
				                                        </tr>
			                                    <?php }
			                                    } ?>
			                                    </thead>
			                                </table>
			                                <p><a href="/facturas">Ver todas las facturas</a></p>
		                            	</div>

		                            	<div class='celdas col-12'>
		                            		<p><h2>ÚLTIMOS CLIENTES AÑADIDOS</h2></p>
			                            	<table class="table table-striped- table-bordered table-hover table-checkable" id="datatable_facturas">
			                                    <thead> 
			                                        <tr role="row" class="heading" style="background: #04569bb3; color:#FFF">
			                                            <th>NOMBRE</th>
			                                            <th>RAZÓN SOCIAL</th>
			                                            <th>CIF/NIF</th>
			                                            <th>EMAIL</th>
			                                            <th>TELÉFONO</th>
			                                        </tr>
			                                        <?php
			                                        $sql = "SELECT * from clientes WHERE idUsuario='".$this->session->userdata("usuario")["id"]."' order by id desc limit 5";
											        $resultado = $this->db->query($sql);
											        if ($resultado->num_rows() > 0) {
											            foreach ($resultado->result_array() as $key => $valor) {
		        									?>
			                                        <tr role="row">
			                                            <th><?php echo $valor['nombre'];?></th>
			                                            <th><?php echo $valor['razonSocial'];?></th>
			                                            <th><?php echo $valor['cif'];?></th>
			                                            <th><?php echo $valor['email'];?></th>
			                                            <th><?php echo $valor['telefono'];?></th>
			                                        </tr>
			                                    <?php }
			                                    } ?>
			                                    </thead>
			                                </table>
			                                <p><a href="/clientes">Ver todos los clientes</a></p>
		                            	</div>            

		                        </div>
		                        <? } ?>  
		                    </div>
		                </div>


			</div>
		</div>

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

		<!--begin::Global Theme Bundle -->
		<script src="assets/vendors/base/vendors.bundle.js" type="text/javascript"></script>
		<script src="assets/demo/base/scripts.bundle.js" type="text/javascript"></script>

		<!--end::Global Theme Bundle -->

		<!--begin::Page Vendors -->
		<script src="assets/vendors/custom/fullcalendar/fullcalendar.bundle.js" type="text/javascript"></script>

		<!--end::Page Vendors -->

		<!--begin::Page Scripts -->
		<script src="assets/app/js/dashboard.js" type="text/javascript"></script>

		<!--end::Page Scripts -->
	</body>

	<!-- end::Body -->
</html>