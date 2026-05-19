$(document).ready(function () {
	

    $(document).on("click",".btn-enviar-comentario",function(){
		
		var id = $(this).data("id");
		var nombre =  $("#nombre").val();
		var email =  $("#email").val();
		var telefono =  $("#telefono").val();
		var comentario =  $("#comentario").val();

		var error=0;
		
		if(comentario == ''){
			Error("El 'comentario' no puede estar vacío");
			error=1;
			return false;
		}
		


		if(error==0){
			$.ajax({
				url: "/Soporte/enviarSoporte",  
				data: {id:id, nombre: nombre, email: email, telefono: telefono, comentario: comentario},
				type: "post",

				beforeSend: function () {
					showLoader();
				},
				success: function (response) {
					var res = JSON.parse(response);
					$("i.fa-refresh-entrada").fadeOut(100);
					
					if( res["info"]["estado"]=='OK' ) {
						$("#comentario").val("");
						Notifica("Comentario enviado correctamente");
						setTimeout(function() {
								location.reload();	
								}, 2000);								
					}else{
						if( res["info"]["estado"]=='KO' ) {
							Error("No se ha podido enviar el comentario");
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

	});
