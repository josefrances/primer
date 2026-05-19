

<header id="m_header" class="m-grid__item    m-header " m-minimize-offset="200" m-minimize-mobile-offset="200">
	<div class="m-container m-container--fluid m-container--full-height">
		<div class="m-stack m-stack--ver m-stack--desktop">

			<!-- BEGIN: Brand -->
			<div class="m-stack__item m-brand  m-brand--skin-light ">
				<div class="m-stack m-stack--ver m-stack--general">
					<div class="m-stack__item m-stack__item--middle m-brand__logo">
						<a href="#" class="m-brand__logo-wrapper">
							<img alt="logo" src="/assets/images/FactuMarc-logo-white.png" style="width:150px" alt="FACTUMARC - GESTOR DE FACTURAS VERIFICABLES CON VERIFACTU" title="FACTUMARC - GESTOR DE FACTURAS VERIFICABLES CON VERIFACTU" />
						</a>
					</div>
					<div class="m-stack__item m-stack__item--middle m-brand__tools">

						<!-- BEGIN: Left Aside Minimize Toggle -->
						<a href="javascript:;" id="m_aside_left_minimize_toggle" class="m-brand__icon m-brand__toggler m-brand__toggler--left m--visible-desktop-inline-block  ">
							<span></span>
						</a>

						<!-- END -->

						<!-- BEGIN: Responsive Aside Left Menu Toggler -->
						<a href="javascript:;" id="m_aside_left_offcanvas_toggle" class="m-brand__icon m-brand__toggler m-brand__toggler--left m--visible-tablet-and-mobile-inline-block">
							<span></span>
						</a>

						<!-- END -->

						<!-- BEGIN: Responsive Header Menu Toggler -->
						<a id="m_aside_header_menu_mobile_toggle" href="javascript:;" class="m-brand__icon m-brand__toggler m--visible-tablet-and-mobile-inline-block">
							<span></span>
						</a>

						<!-- END -->

						<!-- BEGIN: Topbar Toggler -->
						<a id="m_aside_header_topbar_mobile_toggle" href="javascript:;" class="m-brand__icon m--visible-tablet-and-mobile-inline-block">
							<i class="flaticon-more"></i>
						</a>

						<!-- BEGIN: Topbar Toggler -->
					</div>
				</div>
			</div>

			<!-- END: Brand -->
				<div class="m-stack__item m-stack__item--fluid m-header-head <?php if ($this->session->userdata('usuario')['rol'] == 'administrador' ) { echo 'cabeceraAdministrador'; } else { if (  $this->session->userdata('usuario')['activo'] == 1 ) { echo 'cabeceraActiva'; } else {  echo 'cabeceraInactiva'; } }?>" id="m_header_nav" >
					<?php
                            caducidadLicencia();
                    ?>
				<!-- BEGIN: Horizontal Menu -->
				<button class="m-aside-header-menu-mobile-close  m-aside-header-menu-mobile-close--skin-dark " id="m_aside_header_menu_mobile_close_btn"><i class="la la-close"></i></button>

				<!-- BEGIN: Topbar -->
				<div id="m_header_topbar" class="m-topbar  m-stack m-stack--ver m-stack--general m-stack--fluid">
					<div class="m-stack__item m-topbar__nav-wrapper">
						<ul class="m-topbar__nav m-nav m-nav--inline">
							<li class="m-nav__item m-topbar__user-profile m-topbar__user-profile--img  m-dropdown m-dropdown--medium m-dropdown--arrow m-dropdown--header-bg-fill m-dropdown--align-right m-dropdown--mobile-full-width m-dropdown--skin-light"
							m-dropdown-toggle="click">
							<?php if ( $this->session->userdata('usuario')['rol'] != "") { ?>
								<p style="color: white;font-size: 16px;font-weight: bold;margin-top: 20px; margin-bottom: 15px; float: left;">Bienvenid@, <?php echo $this->session->userdata('usuario')['nombre']; ?> </p>
							<?php } 
							if ( isset($this->session->userdata("usuario")["idUsuarioOriginal"]) && $this->session->userdata("usuario")["idUsuarioOriginal"]!='') { ?>
								<p style="color: white;font-size: 16px;font-weight: bold;margin-top: 15px;float: left;">Trabajando como: <?php echo $this->session->userdata("usuario")["nombre"];?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
									<button class="btn btn-success" style="padding: 5px;" id="volverUsuarioOriginal">Volver a mi usuario</button></p>
							<?php } ?>
							</li>
							<!--<li class="m-nav__item m-topbar__user-profile m-topbar__user-profile--img  m-dropdown m-dropdown--medium m-dropdown--arrow m-dropdown--header-bg-fill m-dropdown--align-right m-dropdown--mobile-full-width m-dropdown--skin-light"
							m-dropdown-toggle="click">
								<a href="#" class="m-nav__link m-dropdown__toggle">
									<span class="m-topbar__userpic">
										<img src="/assets/images/ico-salir.png" class="m--img-rounded m--marginless" id="logout" alt="SALIR" title="SALIR"/>
									</span>
									<span class="m-topbar__username m--hide">Nick</span>
								</a>
							</li>-->
						</ul>
					</div>
				</div>
			</div>
			
		</div>				


				<!-- END: Horizontal Menu -->

				<!-- END: Topbar -->


	</div>
	
</header>