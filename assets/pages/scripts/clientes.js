var Clientes = function () {


	// Guardamos el estado inicial del formulario

    //carga datapickers
	/*var initPickers = function () {
        //init date pickers
        $('.date-picker').datepicker({
            rtl: App.isRTL(),
            autoclose: true,
            language: 'es'
        });
    }
	*/
	
	
	
    var handle = function () {

		var grid = new Datatable();

		grid.init({
			src: $("#datatable_clientes"),
			onSuccess: function (grid) {
				hideLoader();
			},
			onError: function (grid) {
				hideLoader();
				bootbox.alert("No ha sido posible mostrar los clientes. Vuelve a intentarlo");
			},
			loadingMessage: 'Cargando...',
			dataTable: { // here you can define a typical datatable settings from http://datatables.net/usage/options 

				"serverSide": true,
				"processing": true, 
				"destroy": true,
				"lengthMenu": [
					[10, 20, 50, 100, 150],
					[10, 20, 50, 100, 150] // change per page values here
				],
				"columns": [    
								//{"data": "id", "name": "id"},
								{"data": "nombre", "name": "nombre"},
								{"data": "razonSocial", "name": "razonSocial"},
								{"data": "cif", "name": "cif"},
								{"data": "email", "name": "email"},
								{"data": "telefono", "name": "telefono"},
								{"data": "licencia", "name": "licencia"},
								{"data": "acciones"}
							],
				"ajax": {"url": "/Clientes/listadoPaginado",
					"data": function (d) {
					   
						//d.id = $('#datatable_clientes input[name="id"]').val();
						d.nombre = $('#datatable_clientes input[name="nombre"]').val();
						d.razonSocial = $('#datatable_clientes input[name="razonSocial"]').val();
						d.cif = $('#datatable_clientes input[name="cif"]').val();
						d.email = $('#datatable_clientes input[name="email"]').val();
						d.telefono = $('#datatable_clientes input[name="telefono"]').val();
						d.licencia = $('#datatable_clientes input[name="licencia"]').val();
						

						const params = new URLSearchParams(window.location.search);
						d.de = params.get("de");
						
					}
				},
				"pageLength": 10, // default record count per page
				"order": [
					[0, "asc"]
				] // set first column as a default sort by asc
			}
		});
		$('.filter').keypress(function (e)
		{
			if (e.which == 13)
			{
				$(".filter-submit").click();
			}
		});
        $('.sorting').click(function (e)
        {
            if (e.which == 13)
            {
                $(".filter-submit").click();
            }
        });

		// handle group actionsubmit button click
		grid.getTableWrapper().on('click', '.table-group-action-submit', function (e) {
			e.preventDefault();

			var action = $(".table-group-action-input", grid.getTableWrapper());

			if (action.val() != "" && grid.getSelectedRowsCount() > 0) {
				grid.setAjaxParam("customActionType", "group_action");
				grid.setAjaxParam("customActionName", action.val());
				grid.setAjaxParam("id", grid.getSelectedRows());
				grid.getDataTable().ajax.reload();
				grid.clearAjaxParams();
			} else if (action.val() == "") {
				App.alert({
					type: 'danger',
					icon: 'warning',
					message: 'Please select an action',
					container: grid.getTableWrapper(),
					place: 'prepend'
				});
			} else if (grid.getSelectedRowsCount() === 0) {
				App.alert({
					type: 'danger',
					icon: 'warning',
					message: 'No record selected',
					container: grid.getTableWrapper(),
					place: 'prepend'
				});
			}
		});
 

    }
	

    return {
        //main function to initiate the module
        init: function () {

            handle();
            //initPickers();

        }

    };



}();


$(document).ready(function () {
	
    Clientes.init();
    var estadoInicial="";
    var estadoActual="";

	
    $(document).on("click",".btn-view-cliente", function(){
		
        var idCliente = $(this).val();
        var tipo = $(this).data("tipo");
		
		if(tipo=='Cliente'){
			$.ajax({
				url: "/Clientes/modalCliente",
				data: {idCliente: idCliente },
				type: "post",
				
				success:function(data){
					
					$("#modal_cliente .modal-dialog").html(data);
					estadoInicial = $("#formCliente").serialize();
					$("#serialize").val(  $("#formCliente").serialize() );
					
				}
				
			});
		}
		else{
			$.ajax({
				url: "/Usuarios/modalUsuario",
				data: {idUsuario: idCliente },
				type: "post",
				
				success:function(data){
					
					$("#modal_cliente .modal-dialog").html(data);
					estadoInicial = $("#formUsuario").serialize();
					$("#serialize").val(  $("#formUsuario").serialize() );
					
				}
				
			});
		}

		
    });
	
    

	$(document).on("click",".btn-guardar-cliente",function(){
		
		var id = $(this).data("id");

		if ($(this).data("vengo")){
			var vengo = $(this).data("vengo");
		}
		else{
			var vengo = "";
		}
		var nombre =  $("#nombre").val();
		var razonSocial =  $("#razonSocial").val();
		var email =  $("#email").val();
		var telefono=  $("#telefono").val();
		var direccion =  $("#direccion").val();
		var cif =  $("#cif").val();
		var licencia =  $('#licencia').is(':checked');
		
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
			Error("La 'Razon social' no puede estar vacía");
			error=1;
			return false;
		}
		
		if(cif == ''){
			Error("El 'CIF' no puede estar vacío");
			error=1;
			return false;
		}
		
		if(direccion == ''){
			Error("La 'Direccion' no puede estar vacía");
			error=1;
			return false;
		}

		const params = new URLSearchParams(window.location.search);
		
		if(error==0){
			$.ajax({
				url: "/Clientes/guardarCliente",
				data: {id: id, nombre: nombre, email:email, telefono:telefono, direccion:direccion, cif:cif, razonSocial:razonSocial, licencia:licencia, vengo:vengo},
				type: "post",

				beforeSend: function () {
					showLoader();
				},
				success: function (response) {
					
					var res = JSON.parse(response);
					$("i.fa-refresh-entrada").fadeOut(100);
					
					if( res["info"]["estado"]=='OK' ) {
						
						if(res["info"]["idDeClienteInsertado"]>0){ //Inserción
							$($('.btn-guardar-cliente')[0]).data("id",res["info"]["idDeClienteInsertado"]);
							$('#idCliente').val(res["info"]["idDeClienteInsertado"]);
							
							Notifica("Cliente insertado correctamente");
						}else{ //Actualización
							Notifica("Cliente actualizado correctamente");
						}
						
						estadoActual=$("#formCliente").serialize();
						estadoInicial=estadoActual;
						$('#datatable_clientes .filter-cancel').click();
						$('.btnCerrarCliente').click();
						$('.btnCerrarUsuario').click();
						
						
					}
					else{
						if (res["info"]["mensaje"] != null) {
							Error(res["info"]["mensaje"]);
						}
						else{
							Error("No se ha podido guardar el cliente");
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
	
	
	$(document).on("click",".btn-borrar-cliente",function(){
		
		var id = $(this).val();
		
		bootbox.confirm("¿Seguro que quieres eliminar esta cliente?", function (result) {
			if (result) {
				
				$.ajax({
					url: "/Clientes/borrarCliente",
					data: {idCliente: id},
					type: "post",

					success: function (response) {
						
						var res = JSON.parse(response);

						if(res["info"]["estado"] == 'OK') {
						
							Notifica("Cliente borrado correctamente");
							$('#datatable_clientes .filter-cancel').click();
							
						}

					},

					error: function (response) {
						Error("Ha ocurrido un error");
					}

				});
			}
		});
	});

	
	
	
	
	$(document).on("keyup","#datatable_clientes .busquedaInstantanea",function(){
		
		$('#datatable_clientes .filter-submit').click();
		
	});
	
	document.addEventListener('keydown', function(event) {
	    if (event.key === 'Escape') {
			$('.btnCerrarCliente').click();
	    }
	});	

	$(document).on("click",".close",function(){
		$('.btnCerrarCliente').click();
	});
	
	$(document).on("click",".btnCerrarCliente",function(){

		estadoInicial=$("#serialize").val();
		estadoActual=$("#formCliente").serialize();

		/*
        if (estadoActual !== estadoInicial) {
            if(confirm("Los datos han sido modificados. ¿Deseas guardar antes de cerrar?")){
				$('.btn-guardar-cliente').click();
            }
        }
			*/
	    $('#modal-cliente').modal('hide');
	});

});


function pollDOM(){
	$('#btnOcultoCliente').click();
}

function poll_2_DOM(){
	$('#btnNuevoCliente').click();
}



$(document).on("click",".btn-trabajarcomo-usuario",function(){
		
	var id = $(this).val();
	
	$.ajax({
		url: "/Usuarios/trabajarcomoUsuario",
		data: {idUsuario: id},
		type: "post",

		success: function (response) {
			
			var res = JSON.parse(response);

			if(res["info"]["estado"] == 'OK') {
				window.location.href = 'Preferencias';

/*				var activado="<?php echo $this->session->userdata('usuario')['activo'];?>";
            	if(activado==1){
            		window.location.href = 'Preferencias';
            	}else{
					var p1="<?php echo $this->session->userdata('usuario')['p1'];?>";
					var p2="<?php echo $this->session->userdata('usuario')['p2'];?>";
					var p3="<?php echo $this->session->userdata('usuario')['p3'];?>";
					alert(p1+""+p2+""+p3);
	            	if(p1==0){
						window.location.href = 'Preferencias';
	            	}
					if(p1==1 && p2==0){
						window.location.href = 'configuracionfacturas';
					}
					if(p1==1 && p2==1 && p3==0){
						window.location.href = 'Certificado';
					}
				}*/
			}

		},

		error: function (response) {
			Error("Ha ocurrido un error");
		}

	});
		
});