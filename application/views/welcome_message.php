<!DOCTYPE html>

<html lang="en">

	<!-- begin::Head -->
	<head>
		<meta charset="utf-8" />
		<title>FACTUMARC - GESTOR DE FACTURAS VERIFICABLES CON VERIFACTU</title>
		<meta name=”robots” content="noindex, nofollow">
		<meta name="description" content="Webfact - Panel de admnistración">
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">

		<!--begin::Web font -->
		<script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.16/webfont.js"></script>
		<script>
			WebFont.load({
            google: {"families":["Poppins:300,400,500,600,700","Roboto:300,400,500,600,700"]},
            active: function() {
                sessionStorage.fonts = true;
            }
          });
        </script>

		<!--end::Web font -->

		<style>
			.password-container i {
			    position: absolute;
			    right: 20px;
			    top: 53%;
			    transform: translateY(-50%);
			    cursor: pointer;
			    color: #666;
			}
			.password-container{
				position: relative;
			}
		</style>
		<!--begin:: Global Mandatory Vendors -->
		<link href="/vendors/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" type="text/css" />

		<!--end:: Global Mandatory Vendors -->

		<!--begin:: Global Optional Vendors -->
		<link href="/vendors/tether/dist/css/tether.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/bootstrap-datepicker/dist/css/bootstrap-datepicker3.min.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/bootstrap-datetime-picker/css/bootstrap-datetimepicker.min.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/bootstrap-switch/dist/css/bootstrap3/bootstrap-switch.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/bootstrap-select/dist/css/bootstrap-select.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/select2/dist/css/select2.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/nouislider/distribute/nouislider.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/owl.carousel/dist/assets/owl.carousel.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/owl.carousel/dist/assets/owl.theme.default.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/ion-rangeslider/css/ion.rangeSlider.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/ion-rangeslider/css/ion.rangeSlider.skinFlat.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/dropzone/dist/dropzone.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/summernote/dist/summernote.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/bootstrap-markdown/css/bootstrap-markdown.min.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/animate.css/animate.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/toastr/build/toastr.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/jstree/dist/themes/default/style.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/morris.js/morris.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/chartist/dist/chartist.min.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/socicon/css/socicon.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/vendors/line-awesome/css/line-awesome.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/vendors/flaticon/css/flaticon.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/vendors/metronic/css/styles.css" rel="stylesheet" type="text/css" />
		<link href="/vendors/vendors/fontawesome5/css/all.min.css" rel="stylesheet" type="text/css" />

		<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css" />
        <link href="https://avanzadi.gestiontime.es/assets/global/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
        <link href="https://avanzadi.gestiontime.es/assets/global/plugins/simple-line-icons/simple-line-icons.min.css" rel="stylesheet" type="text/css" />
        <link href="https://avanzadi.gestiontime.es/assets/global/plugins/jquery-ui/jquery-ui.min.css" rel="stylesheet" type="text/css"/>
        <link href="https://avanzadi.gestiontime.es/assets/global/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="https://avanzadi.gestiontime.es/assets/global/plugins/bootstrap-switch/css/bootstrap-switch.min.css" rel="stylesheet" type="text/css" />
		<link href="https://avanzadi.gestiontime.es/assets/pages/css/login.min.css" rel="stylesheet" type="text/css" />
        <link href="https://avanzadi.gestiontime.es/assets/pages/css/style.css?version=3.3.7" rel="stylesheet" type="text/css"/>
		<!--end:: Global Optional Vendors -->

		<!--begin::Global Theme Styles -->
		<link href="/assets/demo/base/style.bundle.css" rel="stylesheet" type="text/css" />

		<!--RTL version:<link href="/assets/demo/base/style.bundle.rtl.css" rel="stylesheet" type="text/css" />-->

		<!--end::Global Theme Styles -->
		<link rel="shortcut icon" href="<?php echo RAIZ_WEB;?>/assets/images/favicon.png" type="image/png"/>


		<style type="text/css">
			#accionEntrada{background: #73c073;color: white;}
			#accionEntrada:hover{background: #1b831b;cursor:pointer;}
			#accionSalida{background: #6d8dbc;color: white;}
			#accionSalida:hover{background: #1d5bb8;cursor:pointer;}
			#ir_a_login, #ir_a_fichar{background: #ffebbf}
			#ir_a_login:hover, #ir_a_fichar:hover{background: #ffbb40;cursor:pointer;}
		</style>
	</head>

	<!-- end::Head -->

	<!-- begin::Body -->
	<body class="m--skin- m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default" onLoad="document.getElementById('User').focus()">

		<!-- begin:: Page -->
		<div class="m-grid m-grid--hor m-grid--root m-page">
			<div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-grid--tablet-and-mobile m-grid--hor-tablet-and-mobile m-login m-login--1 m-login--signin" id="m_login">
				<div class="m-grid__item m-grid__item--order-tablet-and-mobile-2 m-login__aside">
					<div class="m-stack m-stack--hor m-stack--desktop">
						<div class="m-stack__item m-stack__item--fluid">
							<div class="m-login__wrapper" id="capaLogin" style="padding-top: 10px !important">
								<div class="m-login__logo">
									<a href="#">
										<img src="/assets/images/FactuMarc-logo.png" style="width: 100%;max-width: 250px;margin: 50px 0 30px 0">
									</a>
								</div>
								<div class="m-login__signin">
									<div class="m-login__head">
										<h3 class="m-login__title">GESTOR DE FACTURAS VERIFICABLES CON VERIFACTU</h3>
									</div>
									<form class="m-login__form m-form" action="">
										<div class="form-group m-form__group">
											<input class="form-control m-input" type="text" placeholder="Usuario" name="user" id="User" style="height: 50px;padding:10px;background: #f7f7f7">
										</div>
										<div class="form-group m-form__group password-container">
											<input class="form-control m-input m-login__form-input--last" type="password" placeholder="Contraseña" name="pass" id="Pass" style="height: 50px;padding:10px;background: #f7f7f7"><i class="fas fa-solid fa-eye" id="togglePassword"></i>
										</div>
										<div class="row m-login__form-sub">
											<div class="col m--align-left">
												<label class="m-checkbox m-checkbox--focus">
													<input type="checkbox" name="remember"> Recordarme
													<span></span>
												</label>
											</div>
											<div class="col m--align-right">
												<a href="javascript:;" id="m_login_forget_password" class="m-link-olvidada">¿Contraseña olvidada?</a>
											</div>
										</div>
										<div class="m-login__form-action">
											<button id="m_login_signin_submit" class="btn btn-focus m-btn m-btn--pill m-btn--custom m-btn--air" style="box-shadow: none !important">ENTRAR</button>
										</div>

									</form>
								</div>
								<div class="m-login__signup">
									<div class="m-login__head">
										<h3 class="m-login__title">INTRODUCE TU CÓDIGO</h3>
									</div>
									<form class="m-login__form m-form" action="">
										<div class="form-group m-form__group">
											<input class="form-control m-input" type="text" placeholder="Usuario" name="usuario">
										</div>
										<div class="form-group m-form__group">
											<input class="form-control m-input" type="text" placeholder="Email" name="email" autocomplete="off">
										</div>
										<div class="form-group m-form__group">
											<input class="form-control m-input" type="password" placeholder="Contraseña" name="pass">
										</div>
										<div class="form-group m-form__group">
											<input class="form-control m-input m-login__form-input--last" type="password" placeholder="Confirma contraseña" name="repass">
										</div>
										<div class="row form-group m-form__group m-login__form-sub">
											<div class="col m--align-left">
												<label class="m-checkbox m-checkbox--focus">
													<input type="checkbox" name="agree"> Acepto <a href="#" class="m-link m-link--focus">términos y condiciones</a>.
													<span></span>
												</label>
												<span class="m-form__help"></span>
											</div>
										</div>
										<div class="m-login__form-action">
											<button id="m_login_signup_submit" class="btn btn-focus m-btn m-btn--pill m-btn--custom m-btn--air" style="box-shadow: none !important">Aceptar</button>
											<button id="m_login_signup_cancel" class="btn btn-outline-focus  m-btn m-btn--pill m-btn--custom" style="box-shadow: none !important">Cancelar</button>
										</div>
									</form>
								</div>
								<div class="m-login__forget-password">
									<div class="m-login__head">
										<h3 class="m-login__title">¿Contraseña olvidada?</h3>
										<div class="m-login__desc">Introduce tu email para resetear tu contraseña:</div>
									</div>
									<form class="m-login__form m-form" action="">
										<div class="form-group m-form__group">
											<input class="form-control m-input" type="text" placeholder="Email" name="email" id="m_email" autocomplete="off">
										</div>
										<div class="m-login__form-action">
											<button id="m_login_forget_password_submit" class="btn btn-focus m-btn m-btn--pill m-btn--custom m-btn--air" style="box-shadow: none !important">Resetear</button>
											<button id="m_login_forget_password_cancel" class="btn btn-outline-focus m-btn m-btn--pill m-btn--custom" style="box-shadow: none !important">Cancelar</button>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="sec2Login m-grid__item m-grid__item--fluid m-grid m-grid--center m-grid--hor m-grid__item--order-tablet-and-mobile-1	m-login__content m-grid-item--center" style="position:relative;">
					<div style="width: 100%;position: absolute;background:url('/assets/images/fondo_factumarc.png');height: 100%;"> </div>
					<div class="m-grid__item" style="z-index: 99999999;text-align: center !important;">
						<h3 class="m-login__welcome"></h3>
					</div>
				</div>
			</div>
		</div>

		<!-- end:: Page -->

		<!--begin:: Global Mandatory Vendors -->
		<script src="/vendors/jquery/dist/jquery.js" type="text/javascript"></script>
		<script src="/vendors/popper.js/dist/umd/popper.js" type="text/javascript"></script>
		<script src="/vendors/bootstrap/dist/js/bootstrap.min.js" type="text/javascript"></script>
		<script src="/vendors/js-cookie/src/js.cookie.js" type="text/javascript"></script>
		<script src="/vendors/moment/min/moment.min.js" type="text/javascript"></script>
		<script src="/vendors/tooltip.js/dist/umd/tooltip.min.js" type="text/javascript"></script>
		<script src="/vendors/perfect-scrollbar/dist/perfect-scrollbar.js" type="text/javascript"></script>
		<script src="/vendors/wnumb/wNumb.js" type="text/javascript"></script>

		<!--end:: Global Mandatory Vendors -->

		<!--begin:: Global Optional Vendors -->
		<script src="/vendors/jquery.repeater/src/lib.js" type="text/javascript"></script>
		<script src="/vendors/jquery.repeater/src/jquery.input.js" type="text/javascript"></script>
		<script src="/vendors/jquery.repeater/src/repeater.js" type="text/javascript"></script>
		<script src="/vendors/jquery-form/dist/jquery.form.min.js" type="text/javascript"></script>
		<script src="/vendors/block-ui/jquery.blockUI.js" type="text/javascript"></script>
		<script src="/vendors/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js" type="text/javascript"></script>
		<script src="/vendors/js/framework/components/plugins/forms/bootstrap-datepicker.init.js" type="text/javascript"></script>
		<script src="/vendors/bootstrap-datetime-picker/js/bootstrap-datetimepicker.min.js" type="text/javascript"></script>
		<script src="/vendors/bootstrap-timepicker/js/bootstrap-timepicker.min.js" type="text/javascript"></script>
		<script src="/vendors/js/framework/components/plugins/forms/bootstrap-timepicker.init.js" type="text/javascript"></script>
		<script src="/vendors/bootstrap-daterangepicker/daterangepicker.js" type="text/javascript"></script>
		<script src="/vendors/js/framework/components/plugins/forms/bootstrap-daterangepicker.init.js" type="text/javascript"></script>
		<script src="/vendors/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.js" type="text/javascript"></script>
		<script src="/vendors/bootstrap-maxlength/src/bootstrap-maxlength.js" type="text/javascript"></script>
		<script src="/vendors/bootstrap-switch/dist/js/bootstrap-switch.js" type="text/javascript"></script>
		<script src="/vendors/js/framework/components/plugins/forms/bootstrap-switch.init.js" type="text/javascript"></script>
		<script src="/vendors/vendors/bootstrap-multiselectsplitter/bootstrap-multiselectsplitter.min.js" type="text/javascript"></script>
		<script src="/vendors/bootstrap-select/dist/js/bootstrap-select.js" type="text/javascript"></script>
		<script src="/vendors/select2/dist/js/select2.full.js" type="text/javascript"></script>
		<script src="/vendors/typeahead.js/dist/typeahead.bundle.js" type="text/javascript"></script>
		<script src="/vendors/handlebars/dist/handlebars.js" type="text/javascript"></script>
		<script src="/vendors/inputmask/dist/jquery.inputmask.bundle.js" type="text/javascript"></script>
		<script src="/vendors/inputmask/dist/inputmask/inputmask.date.extensions.js" type="text/javascript"></script>
		<script src="/vendors/inputmask/dist/inputmask/inputmask.numeric.extensions.js" type="text/javascript"></script>
		<script src="/vendors/inputmask/dist/inputmask/inputmask.phone.extensions.js" type="text/javascript"></script>
		<script src="/vendors/nouislider/distribute/nouislider.js" type="text/javascript"></script>
		<script src="/vendors/owl.carousel/dist/owl.carousel.js" type="text/javascript"></script>
		<script src="/vendors/autosize/dist/autosize.js" type="text/javascript"></script>
		<script src="/vendors/clipboard/dist/clipboard.min.js" type="text/javascript"></script>
		<script src="/vendors/ion-rangeslider/js/ion.rangeSlider.js" type="text/javascript"></script>
		<script src="/vendors/dropzone/dist/dropzone.js" type="text/javascript"></script>
		<script src="/vendors/summernote/dist/summernote.js" type="text/javascript"></script>
		<script src="/vendors/markdown/lib/markdown.js" type="text/javascript"></script>
		<script src="/vendors/bootstrap-markdown/js/bootstrap-markdown.js" type="text/javascript"></script>
		<script src="/vendors/js/framework/components/plugins/forms/bootstrap-markdown.init.js" type="text/javascript"></script>
		<script src="/vendors/jquery-validation/dist/jquery.validate.js" type="text/javascript"></script>
		<script src="/vendors/jquery-validation/dist/additional-methods.js" type="text/javascript"></script>
		<script src="/vendors/js/framework/components/plugins/forms/jquery-validation.init.js" type="text/javascript"></script>
		<script src="/vendors/bootstrap-notify/bootstrap-notify.min.js" type="text/javascript"></script>
		<script src="/vendors/js/framework/components/plugins/base/bootstrap-notify.init.js" type="text/javascript"></script>
		<script src="/vendors/toastr/build/toastr.min.js" type="text/javascript"></script>
		<script src="/vendors/jstree/dist/jstree.js" type="text/javascript"></script>
		<script src="/vendors/raphael/raphael.js" type="text/javascript"></script>
		<script src="/vendors/morris.js/morris.js" type="text/javascript"></script>
		<script src="/vendors/chartist/dist/chartist.js" type="text/javascript"></script>
		<script src="/vendors/chart.js/dist/Chart.bundle.js" type="text/javascript"></script>
		<script src="/vendors/js/framework/components/plugins/charts/chart.init.js" type="text/javascript"></script>
		<script src="/vendors/vendors/bootstrap-session-timeout/dist/bootstrap-session-timeout.min.js" type="text/javascript"></script>
		<script src="/vendors/vendors/jquery-idletimer/idle-timer.min.js" type="text/javascript"></script>
		<script src="/vendors/waypoints/lib/jquery.waypoints.js" type="text/javascript"></script>
		<script src="/vendors/counterup/jquery.counterup.js" type="text/javascript"></script>
		<script src="/vendors/es6-promise-polyfill/promise.min.js" type="text/javascript"></script>
		<script src="/vendors/sweetalert2/dist/sweetalert2.min.js" type="text/javascript"></script>
		<script src="/vendors/js/framework/components/plugins/base/sweetalert2.init.js" type="text/javascript"></script>

		<!--end:: Global Optional Vendors -->

		<!--begin::Global Theme Bundle -->
		<script src="/assets/demo/base/scripts.bundle.js" type="text/javascript"></script>

		<!--end::Global Theme Bundle -->

		<!--begin::Page Scripts -->
		<script src="/assets/snippets/custom/pages/user/login.js" type="text/javascript"></script>

		<!-- Desarrollo -->


		<!--end::Page Scripts -->
	</body>

	<!-- end::Body -->
</html>

<script type="text/javascript">
	const togglePassword = document.querySelector('#togglePassword');
	const password = document.querySelector('#Pass');

	togglePassword.addEventListener('click', function () {
    // Cambiar el tipo de input
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    
    // Cambiar el icono (ojo abierto / ojo con barra)
    this.classList.toggle('fa-eye-slash');
});

</script>