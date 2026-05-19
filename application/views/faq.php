<!DOCTYPE html>

<html lang="en">

	<head>
        <?php echo $cabecera; ?>

		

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
                                            PREGUNTAS FRECUENTES
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <div class="m-portlet__body">
                                <p>En esta sección contestaremos brevemente y de manera sencilla las <b>preguntas frecuentes</b> sobre el uso del gestor de facturas vericables con la AEAT: <b>FactuMarc</b>.</p>

                                <p>&nbsp;</p>
                        		<p><h4>¿Cómo debo rellenar los campos PREFIJO y NUMERACIÓN para la configuración del NÚMERO DE SERIE de las facturas?</h4></p>
                            	<p>El PREFIJO de una factura consiste en una cadena (de letras, guión y guión bajo) que da nombre a parte de las facturas que realicemos. Por ejemplo, se podría utilizar la abreviatura de factura (FACT) y concatenarla con las iniciales de la empresa (FactuMarc): FACT_FM.</p>
                            	<p>Por otro lado, la numeración de las facturas es esencial para poder conservar una numeración correlativa de todas las facturas que realicemos. Si deseas continuar con la numeración de las facturas realizadas anteriormente, puedes insertar el último número de factura que hayas realizado (ej. 92). Si por el contrario quieres empezar una nueva numeración, tendrás que poner el 0. El programa automáticamente sumará 1 para la nueva factura y le añadirá tantos ceros como sean necesarios a la izquierda para tener una cadena de 5 dígitos (ej. FACT_FM00093 ó FACT_FM00001). </p>
                            	<p>&nbsp;</p>
                        		<p><h4>¿Qué son las licencias de uso y para que sirven?</h4></p>
                            	<p>Una licencia de uso es un contrato temporal entre el usuario y Factumarc para poder utilizar el software para la creación de clientes, usuarios, conceptos generales y facturas.</p>
                            	<p>Licencia tipo "autonomo": un usuario autónomo solamente podrá comprar una licencia para administrar su propia facturación.</p>
                            	<p>Licencia tipo "asesoria": una asesoría podrá comprar, aparte de una licencia para administrar su propia facturación, las licencias que le fuesen necesarias para administras las facturas de sus clientes.</p>
                        	</div>
	                    </div>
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
		<script src="assets/app/js/faq.js" type="text/javascript"></script>

		<!--end::Page Scripts -->
	</body>

	<!-- end::Body -->
</html>