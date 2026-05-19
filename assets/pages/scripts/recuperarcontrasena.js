$(document).ready(function () {
	

    $(document).on("click",".btn-recuperarContrasena",function(){
		
		var pass =  $("#pass").val();
		var pass1 =  $("#pass1").val();
		var user =  $("#user").val();


		var error=0;
		
		if(user == ''){
			$("#mensajeRecuperar").css("display", "block");
			$("#mensajeRecuperar").html("Usuario incorrecto.");
			$("#mensajeRecuperar").attr("class", "resultadoKO");			
			error=1;
			return false;
		}

		if(pass == '' || pass1 == '' || pass != pass1 || !validaContrasena(pass)){
			$("#mensajeRecuperar").css("display", "block");
			$("#mensajeRecuperar").html("La 'Contraseña' no puede estar vacía, debe de tener un mínimo de 8 caracteres (mínimo una letra minúscula, una letra mayúscula y un número) y debes escribirla 2 veces.");
			$("#mensajeRecuperar").attr("class", "resultadoKO");
			error=1;
			return false;
		}

		if(error==0){
			$.ajax({
				url: "/RecuperarContrasena/guardarRecuperarContrasena",  
				data: {user: user, pass: pass},
				type: "post",

				beforeSend: function () {
					showLoader();
				},
				success: function (response) {
					var res = JSON.parse(response);
					$("i.fa-refresh-entrada").fadeOut(100);
					
					if( res["info"]["estado"]=='OK' ) {
						$("#mensajeRecuperar").css("display", "block");
						$("#mensajeRecuperar").html("¡Contraseña restablecida correctamente! PINCHA AQUÍ.");
						$("#mensajeRecuperar").attr("class", "resultadoOK");
					}else{
						$("#mensajeRecuperar").css("display", "block");
						$("#mensajeRecuperar").html("No se ha podido guardar la contraseña. Inténtalo de nuevo más tarde.");
						$("#mensajeRecuperar").attr("class", "resultadoKO");
					}
					$("#pass").val("");
					$("#pass1").val("");
					
				},
				error: function (response) {
					$("#mensajeRecuperar").css("display", "block");
					$("#mensajeRecuperar").html("Ha ocurrido un error.");
					$("#mensajeRecuperar").attr("class", "resultadoKO");
					hideLoader();
				}

			});
		}
		
	});



	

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

});

function tapaResultado(){
	$("#mensajeRecuperar").css("display", "none");
}

function validaContrasena(cadena) {
    const tieneMinimo8 = cadena.length >= 8;
    const tieneMayuscula = /[A-Z]/.test(cadena);
    const tieneMinuscula = /[a-z]/.test(cadena);
    const tieneNumero = /\d/.test(cadena);

    return tieneMinimo8 && tieneMayuscula && tieneMinuscula && tieneNumero;
}