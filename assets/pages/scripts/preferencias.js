$(document).ready(function () {
	
    var estadoInicial="";
    var estadoActual="";
    estadoInicial = $("#formPreferencias").serialize();

    $(document).on("click",".btn-guardar-preferencias",function(){
		
		var id = $(this).data("id");
		var nombre =  $("#nombre").val();
		var email =  $("#email").val();
		var telefono=  $("#telefono").val();

		var razonSocial =  $("#razonSocial").val();
		var direccion =  $("#direccion").val();
		var cif =  $("#cif").val();

		var user="";
		var pass="";

		var error=0;
		
		if(nombre == ''){
			Error("El 'Nombre' no puede estar vacío");
			error=1;
			return false;
		}
		if(telefono == ''){
			Error("El 'Telefono' no puede estar vacío");
			error=1;
			return false;
		}
		if(email == '' || !validateEmail(email)){
			Error("El 'Email' no puede estar vacío y debe de tener una estructura correcta");
			error=1;
			return false;
		}
		if(razonSocial == ''){
			Error("La 'Razón Social' no puede estar vacía");
			error=1;
			return false;
		}
		if(cif == ''){
			Error("El 'CIF/NIF' no puede estar vacío");
			error=1;
			return false;
		}
		if(direccion == ''){
			Error("La 'Direccion' no puede estar vacía");
			error=1;
			return false;
		}
		if(document.getElementById("user")){
			var user=  $("#user").val();
			var pass =  $("#pass").val();
			var pass1 =  $("#pass1").val();
			if(user == ''){
				Error("El 'Usuario' no puede estar vacío");
				error=1;
				return false;
			}
			if(pass == '' || pass1 == '' || pass != pass1 || !validaContrasena(pass)){
				Error("La 'Contraseña' no puede estar vacía, debe de tener un mínimo de 8 caracteres (mínimo una letra minúscula, una letra mayúscula y un número) y debes escribirla 2 veces");
				error=1;
				return false;
			}				
		}
		if(error==0){
			$.ajax({
				url: "/Usuarios/guardarPreferencias",  
				data: {id:id, nombre:nombre, email:email, telefono:telefono, cif:cif, razonSocial:razonSocial, direccion:direccion, user:user, pass:pass},
				type: "post",

				beforeSend: function () {
					showLoader();
				},
				success: function (response) {
					var res = JSON.parse(response);
					$("i.fa-refresh-entrada").fadeOut(100);
					
					if( res["info"]["estado"]=='OK' ) {
						
						Notifica("Preferencias actualizadas correctamente");
						
						if(activo=="1"){
							setTimeout(function() {
								location.reload();	
								}, 2000);	
						}else{
							alert("PASO 1 COMPLETADO!");
							setTimeout(function() {
								location.href="Configuracionfacturas";	
								}, 2000);	
						}
					/*}else{
						if( res["info"]["estado"]=='KO_CERT' && res["info"]["error"]!='' ) {
								$("#certificado").val("");
								btnUpload2.disabled = true;
								Error(res["info"]["error"]);*/
					}else{
						if( res["info"]["estado"]=='KO' ) {
							Error("No se han podido guardar las preferencias");
						}
					}
					
					
					
				},

				error: function (response) {
					Error("Ha ocurrido un error");
					hideLoader();
				}

			});
		}
		
	});

	

	document.querySelectorAll('.m-menu__link').forEach(enlace => {
    enlace.addEventListener('click', function(e) {
        let destino = this.getAttribute('href');

        estadoActual=$("#formPreferencias").serialize();
        if (estadoActual !== estadoInicial) {
            if(confirm("Los datos han sido modificados. ¿Deseas guardar las preferencias antes de cerrar?")){
				$('.btn-guardar-preferencias').click();
				window.location.hash = destino;	
            }
        }
	    });
	});


});

if(document.getElementById("pass")){
	const togglePassword = document.querySelector('#togglePassword');
	const password = document.querySelector('#pass');

	togglePassword.addEventListener('click', function () {
	    // Cambiar el tipo de input
	    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
	    password.setAttribute('type', type);
	    
	    // Cambiar el icono (ojo abierto / ojo con barra)
	    this.classList.toggle('fa-eye-slash');
	});

	const togglePassword1 = document.querySelector('#togglePassword1');
	const password1 = document.querySelector('#pass1');

	togglePassword1.addEventListener('click', function () {
	    // Cambiar el tipo de input
	    const type = password1.getAttribute('type') === 'password' ? 'text' : 'password';
	    password1.setAttribute('type', type);
	    
	    // Cambiar el icono (ojo abierto / ojo con barra)
	    this.classList.toggle('fa-eye-slash');
	});
}


function validaContrasena(cadena) {
    const tieneMinimo8 = cadena.length >= 8;
    const tieneMayuscula = /[A-Z]/.test(cadena);
    const tieneMinuscula = /[a-z]/.test(cadena);
    const tieneNumero = /\d/.test(cadena);

    return tieneMinimo8 && tieneMayuscula && tieneMinuscula && tieneNumero;
}
