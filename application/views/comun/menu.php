<button class="m-aside-left-close  m-aside-left-close--skin-dark " id="m_aside_left_close_btn"><i class="la la-close"></i></button>
<div id="m_aside_left" class="m-grid__item	m-aside-left  m-aside-left--skin-dark ">

	<!-- BEGIN: Aside Menu -->

	
	<div id="m_ver_menu" class="m-aside-menu  m-aside-menu--skin-dark m-aside-menu--submenu-skin-dark " m-menu-vertical="1" m-menu-scrollable="1" m-menu-dropdown-timeout="500" style="position: relative;">
		
		<ul class="m-menu__nav  m-menu__nav--dropdown-submenu-arrow ">
			
			<?php if (trim($this->session->userdata('usuario')['activo'])== 1){ ?>
				<li class="m-menu__item  m-menu__item--active" aria-haspopup="true">
					<a href="/Dashboard" class="m-menu__link ">
						<i class="m-menu__link-icon fas fa-solid fa-chart-line" style="color:#e8b80d !important"></i>
						<span class="m-menu__link-title">
							<span class="m-menu__link-wrap">
								<span class="m-menu__link-text" style="color:#e8b80d !important;font-weight:bold">DASHBOARD</span>
							</span>
						</span>
					</a>
				</li>
				
				<?php
				if (trim($this->session->userdata('usuario')['rol'])== "administrador"){ ?>
				<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" m-menu-submenu-toggle="hover">
					<span  style="width: 100%; display: block; color:#FFFFFF; padding: 9px 30px;">
						<i class="m-menu__link-icon fas fa-solid fa-users" style="color:#e8b80d !important"></i>
						<span class="m-menu__link-text" style="font-weight:bold;margin-left:5px;color:#e8b80d">USUARIOS</span>
					</span>
					<div class="m-menu__submenu ">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav">
							<li class="m-menu__item " aria-haspopup="true">
								<a href="/UsuariosAdmin" class="m-menu__link "><i class="m-menu__link-icon fas fa-arrow-right"></i>
								<span class="m-menu__link-text" style="font-weight:bold;margin-left:5px;color:#e8b80d">Listado</span></a>
							</li>
						</ul>
					</div>
				</li>
				<? } ?>
				<?php
				if (trim($this->session->userdata('usuario')['rol'])!= "administrador"){ ?>
				<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" m-menu-submenu-toggle="hover">
					<span style="padding: 9px 30px;width: 100%; display: block; color:#FFFFFF;">
						<i class="m-menu__link-icon fas fa-solid fa-user-plus" style="color:#e8b80d !important"></i>
						<span class="m-menu__link-text" style="font-weight:bold;margin-left:5px;color:#e8b80d">CLIENTES</span>
					</span>
					<div class="m-menu__submenu ">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav">
							<li class="m-menu__item " aria-haspopup="true">
								<a href="/Clientes" class="m-menu__link "><i class="m-menu__link-icon fas fa-arrow-right"></i>
								<span class="m-menu__link-text">Listado</span></a>
							</li>

							<?php /*
							if (isset($this->session->userdata('usuario')['trabajarComo']) && trim($this->session->userdata('usuario')['trabajarComo']) != "") { //Si tiene variables de cliente ?>
							<li class="m-menu__item " aria-haspopup="true">
								<a href="/Clientes?de=<?php echo $this->session->userdata('usuario')['trabajarComo'];?>" class="m-menu__link ">
									<i class="m-menu__link-bullet m-menu__link-bullet--dot"></i>
									<span class="m-menu__link-text">Clientes de:<br /><?php echo $this->session->userdata('usuario')['trabajarComoNombre'];?></span></a>
							</li>
							<?php }*/ ?>

							<!-- CON 3 NIVELES
							<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" m-menu-submenu-toggle="hover"><a href="javascript:;" class="m-menu__link m-menu__toggle"><i class="m-menu__link-bullet m-menu__link-bullet--dot"><span></span></i><span
									class="m-menu__link-text">Tabs</span><i class="m-menu__ver-arrow la la-angle-right"></i></a>
								<div class="m-menu__submenu "><span class="m-menu__arrow"></span>
									<ul class="m-menu__subnav">
										<li class="m-menu__item " aria-haspopup="true"><a href="components/base/tabs/bootstrap.html" class="m-menu__link "><i class="m-menu__link-bullet m-menu__link-bullet--dot"><span></span></i><span class="m-menu__link-text">Bootstrap Tabs</span></a></li>
										<li class="m-menu__item " aria-haspopup="true"><a href="components/base/tabs/line.html" class="m-menu__link "><i class="m-menu__link-bullet m-menu__link-bullet--dot"><span></span></i><span class="m-menu__link-text">Line Tabs</span></a></li>
									</ul>
								</div>
							</li>
							-->
						</ul>
					</div>
				</li>
				<?php } ?>

				
				<?php
				if (trim($this->session->userdata('usuario')['rol'])!= "administrador"){ ?>
					<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" m-menu-submenu-toggle="hover">
					<span style="padding: 9px 30px;width: 100%; display: block; color:#FFFFFF;">
						<i class="m-menu__link-icon fas fa-newspaper" style="color:#e8b80d !important"></i>
						<span class="m-menu__link-text" style="font-weight:bold;margin-left:5px;color:#e8b80d">FACTURAS</span>
					</span>
					<div class="m-menu__submenu ">
						<span class="m-menu__arrow"></span>
						<ul class="m-menu__subnav">
							<li class="m-menu__item " aria-haspopup="true">
								<a href="/facturas" class="m-menu__link "><i class="m-menu__link-icon fas fa-arrow-right"><span></span></i>
								<span class="m-menu__link-text">Listado</span></a>
							</li>
							<li class="m-menu__item " aria-haspopup="true">
								<a href="/conceptosgenerales" class="m-menu__link "><i class="m-menu__link-icon fas fa-arrow-right"><span></span></i>
								<span class="m-menu__link-text">Conceptos Generales</span></a>
							</li>
							<li class="m-menu__item " aria-haspopup="true">
								<a href="/consultas" class="m-menu__link "><i class="m-menu__link-icon fas fa-arrow-right"><span></span></i>
								<span class="m-menu__link-text">
									<?PHP 
									if (trim($this->session->userdata('usuario')['sistema'])== "1"){ ?>
										Registros AEAT
									<?PHP 
									}
									if (trim($this->session->userdata('usuario')['sistema'])== "2"){ ?>
										Registros eventos
									<?PHP } ?>
									</span></a>
							</li>
						</ul>
					</div>
				</li>
				<?php } ?>
			<?php } ?>

			<?php if (trim($this->session->userdata('usuario')['rol'])!= "administrador"){ ?>

				<?php if (trim($this->session->userdata('usuario')['activo'])== 1){ ?>
				<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" >
				<span style="padding: 9px 30px;width: 100%; display: block; color:#FFFFFF;">
					<i class="m-menu__link-icon fas fa-user" style="color:#e8b80d !important"></i>
					<span class="m-menu__link-text" style="font-weight:bold;margin-left:5px;color:#e8b80d">CONFIGURACIÓN</span>
				</span>
				<div class="m-menu__submenu ">
					<span class="m-menu__arrow"></span>
					<ul class="m-menu__subnav">
						<li class="m-menu__item " aria-haspopup="true">
							<a href="/preferencias" class="m-menu__link "><i class="m-menu__link-icon fas fa-arrow-right"><span></span></i>
							<span class="m-menu__link-text">Preferencias</span></a>
						</li>
						<li class="m-menu__item " aria-haspopup="true">
							<a href="/configuracionfacturas" class="m-menu__link "><i class="m-menu__link-icon fas fa-arrow-right"><span></span></i>
							<span class="m-menu__link-text">Configuración de facturas</span></a>
						</li>						
						<li class="m-menu__item " aria-haspopup="true">
							<a href="/certificado" class="m-menu__link "><i class="m-menu__link-icon fas fa-arrow-right"><span></span></i>
							<span class="m-menu__link-text">Certificado</span></a>
						</li>
						
						<?php if (	$this->session->userdata('usuario')['activo']== 1 && ($this->session->userdata('usuario')['rol']=="asesoria" || $this->session->userdata('usuario')['rol']=="autonomo")){ ?>						
							<li class="m-menu__item " aria-haspopup="true">
								<a href="/registro" class="m-menu__link "><i class="m-menu__link-icon fas fa-arrow-right"><span></span></i>
								<span class="m-menu__link-text">Registro</span></a>
							</li>
						<?php } ?>
						<!-- CON 3 NIVELES
						<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" m-menu-submenu-toggle="hover"><a href="javascript:;" class="m-menu__link m-menu__toggle"><i class="m-menu__link-bullet m-menu__link-bullet--dot"><span></span></i><span
								 class="m-menu__link-text">Tabs</span><i class="m-menu__ver-arrow la la-angle-right"></i></a>
							<div class="m-menu__submenu "><span class="m-menu__arrow"></span>
								<ul class="m-menu__subnav">
									<li class="m-menu__item " aria-haspopup="true"><a href="components/base/tabs/bootstrap.html" class="m-menu__link "><i class="m-menu__link-bullet m-menu__link-bullet--dot"><span></span></i><span class="m-menu__link-text">Bootstrap Tabs</span></a></li>
									<li class="m-menu__item " aria-haspopup="true"><a href="components/base/tabs/line.html" class="m-menu__link "><i class="m-menu__link-bullet m-menu__link-bullet--dot"><span></span></i><span class="m-menu__link-text">Line Tabs</span></a></li>
								</ul>
							</div>
						</li>
						-->
					</ul>
				</div>
				</li>
				
				<?php }else{?>
				<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" >
				<span style="padding: 9px 30px;width: 100%; display: block; color:#FFFFFF;">
					<a href="/preferencias" class="m-menu__link "><i class="m-menu__link-icon fas fa-user" style="color:#e8b80d !important"></i>
					<span class="m-menu__link-text" style="font-weight:bold;margin-left:5px;color:#e8b80d">CONFIGURACIÓN</span></a>
				</span>
				</li>
				<?php }?>
			<?php } ?>
			
			<?php if (trim($this->session->userdata('usuario')['rol'])!= "administrador"){ ?>
				<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" >
				<span style="padding: 9px 30px;width: 100%; display: block; color:#FFFFFF;">
					<i class="m-menu__link-icon fas fa-question" style="color:#e8b80d !important"></i>
					<span class="m-menu__link-text" style="font-weight:bold;margin-left:5px;color:#e8b80d">AYUDA</span>
				</span>
				<div class="m-menu__submenu ">
					<span class="m-menu__arrow"></span>
					<ul class="m-menu__subnav">
						<li class="m-menu__item " aria-haspopup="true">
							<a href="/faq" class="m-menu__link "><i class="m-menu__link-icon fas fa-arrow-right"><span></span></i>
							<span class="m-menu__link-text">Preguntas Frecuentes</span></a>
						</li>
						<li class="m-menu__item " aria-haspopup="true">
							<a href="/soporte" class="m-menu__link "><i class="m-menu__link-icon fas fa-arrow-right"><span></span></i>
							<span class="m-menu__link-text">Soporte</span></a>
						</li>

					</ul>
				</div>
			</li>
			<?php } ?>
			


			

	<li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true" >
				<span class="m-menu__link">
					<i class="m-menu__link-icon fas fa-solid fa-door-open" style="color: #f4516c !important"></i>
					<span class="m-menu__link-text" id="logout" style="color: #f4516c !important">SALIR</span>
				</span>
				
			</li>
		</ul>
	</div>
	<!-- END: Aside Menu -->
</div>