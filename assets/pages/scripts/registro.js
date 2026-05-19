$(document).ready(function () {
	
    var estadoInicial="";
    var estadoActual="";
    estadoInicial = $("#formRegistro").serialize();

    $(document).on("click",".btn-enviar-registro",function(){
		
		var id = $(this).data("id");
		var periodo =  $("#periodo").val();
		var licencias =  $("#licencias").val();
		var comentario =  $("#comentario").val();
		
		var error=0;
		

		if(licencias == '' || licencias == '0'){
			Error("Debes contratar al menos una licencia de uso");
			error=1;
			return false;
		}

		if(periodo == ''){
			Error("Debes seleccionar alguna opción para el periodo");
			error=1;
			return false;
		}

		if(error==0){
			$.ajax({
				url: "/Registro/enviarRegistro",  
				data: {id:id, periodo:periodo, licencias:licencias, comentario:comentario},
				type: "post",

				beforeSend: function () {
					showLoader();
				},
				success: function (response) {
					var res = JSON.parse(response);
					$("i.fa-refresh-entrada").fadeOut(100);
					
					if( res["info"]["estado"]=='OK' ) {
						$("#comentario").val("");
						$("#periodo").val("");
						Notifica("Renovación enviada correctamente");
						setTimeout(function() {
								location.reload();	
								}, 2000);	
							
					}else{
						if( res["info"]["estado"]=='KO' ) {
							Error("No se ha podido enviar la renovación");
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
