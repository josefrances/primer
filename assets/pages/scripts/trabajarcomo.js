var Trabajarcomo = function () {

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
			src: $("#datatable_trabajarcomo"),
			onSuccess: function (grid) {
				hideLoader();
			},
			onError: function (grid) {
				hideLoader();
				bootbox.alert("No ha sido posible mostrar los usuarios. Vuelve a intentarlo");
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
								{"data": "nombre", "name": "nombre"},
								{"data": "razonSocial", "name": "razonSocial"},
								{"data": "cif", "name": "cif"},
								{"data": "email", "name": "email"},
								{"data": "telefono", "name": "telefono"},
								{"data": "acciones"}
							],
				"ajax": {"url": "/Usuarios/listadoPaginado",
					"data": function (d) {
					   
						d.trabajarcomo = 1;
						d.idUsuario = $('#idUsuario').val();
						d.nombre = $('#datatable_trabajarcomo input[name="nombre"]').val();
						d.razonSocial = $('#datatable_trabajarcomo input[name="razonSocial"]').val();
						d.cif = $('#datatable_trabajarcomo input[name="cif"]').val();
						d.email = $('#datatable_trabajarcomo input[name="email"]').val();
						d.telefono = $('#datatable_trabajarcomo input[name="telefono"]').val();
						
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



			
$(document).ready(function()
{
	
	Trabajarcomo.init();
	var estadoInicial="";
    var estadoActual="";
	
	$(document).on("click",".btn-view-usuario", function(){
		
        var idUsuario = $(this).val();
		
		$.ajax({
            url: "/Usuarios/modalUsuario",
			data: {idUsuario: idUsuario },
			type: "post",
			
			success:function(data){
				
                $("#modal_usuario .modal-dialog").html(data);
                estadoInicial = $("#formUsuario").serialize();
				
            }
			
		});
		
    });
	
	
	
	$(document).on("click",".btn-guardar-usuario",function(){
		
		var id = $(this).data("id");
		var nombre =  $("#nombre").val();
		var razonSocial =  $("#razonSocial").val();
		var direccion =  $("#direccion").val();
		var email =  $("#email").val();
		var telefono=  $("#telefono").val();
		var cif =  $("#cif").val();
		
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
		if(error==0){
			$.ajax({
				url: "/Usuarios/guardarUsuario",  
				data: {id:id, nombre:nombre, cif:cif, razonSocial:razonSocial, direccion:direccion, email:email, telefono:telefono},
				type: "post",

				beforeSend: function () {
					showLoader();
				},
				success: function (response) {
					
					var res = JSON.parse(response);
					$("i.fa-refresh-entrada").fadeOut(100);
					
					if( res["info"]["estado"]=='OK' ) {
						
						if(res["info"]["idDeUsuarioInsertado"]>0){ //Inserción
							Notifica("Usuario insertado correctamente");
						}else{ //Actualización
							Notifica("Usuario actualizado correctamente");
						}
						
						estadoActual=$("#formUsuario").serialize();
						estadoInicial=estadoActual;
						$('#btnCerrar').click();
						$('.btnCerrarUsuario').click();
						$('#datatable_usuarios .filter-cancel').click();
						
					}
					else{
						Error("No se ha podido guardar el usuario");
					}
					
				},

				error: function (response) {
					Error("Ha ocurrido un error");
					hideLoader();
				}

			});
		}
		
	});

	
	$(document).on("click",".btn-borrar-usuario",function(){
		
		var id = $(this).val();
		
		bootbox.confirm("¿Seguro que quieres eliminar este usuario?", function (result) {
			if (result) {
				
				$.ajax({
					url: "/Usuarios/borrarUsuario",
					data: {idUsuario: id},
					type: "post",

					success: function (response) {
						
						var res = JSON.parse(response);

						if(res["info"]["estado"] == 'OK') {
							Notifica("Usuario borrado correctamente");
							$('#datatable_usuarios .filter-cancel').click();
							
						}

					},

					error: function (response) {
						Error("Ha ocurrido un error");
					}

				});
			}
		});
	});
	
	$(document).on("keyup","#datatable_usuarios .busquedaInstantanea",function(){
		
		$('#datatable_usuarios .filter-submit').click();
		
	});

	$(document).on("keyup","#datatable_clientes .busquedaInstantanea",function(){
		
		$('#datatable_clientes .filter-submit').click();
		
	});
	
	document.addEventListener('keydown', function(event) {
	    if (event.key === 'Escape') {
			$('.btnCerrarUsuario').click();
	    }
	});	

	$(document).on("click",".close",function(){
		$('.btnCerrarUsuario').click();
	});
	
	$(document).on("click",".btnCerrarUsuario",function(){
		estadoActual=$("#formUsuario").serialize();
        if (estadoActual !== estadoInicial) {
            if(confirm("Los datos han sido modificados. ¿Deseas guardar los datos del usuario antes de cerrar?")){
				$('.btn-guardar-usuario').click();
            }
        }
		
		$('#modal-usuario').modal('hide');
		
	});


});

function generarPassword() {
    const mayusculas = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    const minusculas = "abcdefghijklmnopqrstuvwxyz";
    const numeros = "0123456789";
    const todos = mayusculas + minusculas + numeros;

    let password = "";

    // 1. Asegurar al menos uno de cada tipo requerido
    password += mayusculas.charAt(Math.floor(Math.random() * mayusculas.length));
    password += minusculas.charAt(Math.floor(Math.random() * minusculas.length));
    password += numeros.charAt(Math.floor(Math.random() * numeros.length));

    // 2. Rellenar los 5 caracteres restantes (para llegar a 8) de forma aleatoria
    for (let i = 0; i < 5; i++) {
        password += todos.charAt(Math.floor(Math.random() * todos.length));
    }

    passFinal=password.split('').sort(() => Math.random() - 0.5).join('');

    // 3. Barajar (mezclar) la cadena para que no siempre empiece por Mayúscula-Minúscula-Número
    $('#pass').val(password.split('').sort(() => Math.random() - 0.5).join(''));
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
				
					window.location.href = 'http://gestor.factumarc.es/Preferencias';

					
				}

			},

			error: function (response) {
				Error("Ha ocurrido un error");
			}

		});
			
	});



/*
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
*/