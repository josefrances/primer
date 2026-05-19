var Conceptosgenerales = function () {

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
			src: $("#datatable_conceptosgenerales"),
			onSuccess: function (grid) {
				hideLoader();
			},
			onError: function (grid) {
				hideLoader();
				bootbox.alert("No ha sido posible mostrar los conceptos. Vuelve a intentarlo");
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
								{"data": "titulo", "name": "titulo"},
								{"data": "precio", "name": "precio"},
								{"data": "acciones"}
							],
				"ajax": {"url": "/Conceptosgenerales/listadoPaginado",
					"data": function (d) {
					   
						d.id = $('#datatable_conceptosgenerales input[name="id"]').val();
						d.titulo = $('#datatable_conceptosgenerales input[name="titulo"]').val();
						d.precio = $('#datatable_conceptosgenerales input[name="precio"]').val();
						//d.idUsuario = $('#datatable_conceptosgenerales input[name="idUsuario"]').val();
						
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
	
	Conceptosgenerales.init();

    var estadoInicial="";
    var estadoActual="";
	
	$(document).on("click",".btn-view-conceptogeneral", function(){
		
        var idConceptogeneral  = $(this).val();
		
		$.ajax({
            url: "/Conceptosgenerales/modalConceptogeneral",
			data: {idConceptogeneral : idConceptogeneral  },
			type: "post",
			
			success:function(data){
				
                $("#modal_conceptogeneral .modal-dialog").html(data);
                estadoInicial = $("#formConcepto").serialize();
				
            }
			
		});
		
    });
	
	
	$(document).on("click",".btn-guardar-conceptogeneral",function(){
		
		var id = $(this).data("id");
		var titulo =  $("#titulo").val();
		var precio =  $("#precio").val().replace(',', '.');
		var idUsuario =  $("#idUsuario").val();
		
		var error=0;
		
		
		if(titulo == ''){
			Error("El 'Titulo del concepto' no puede estar vacío");
			error=1;
			return false;
		}
		if(precio <= 0){
			Error("El 'Precio del concepto' no puede estar vacío y debe ser mayor a 0");
			error=1;
			return false;
		}
		
		
		if(error==0){
			$.ajax({
				url: "/Conceptosgenerales/guardarConceptogeneral",
				data: {id: id, titulo: titulo, precio: precio, idUsuario: idUsuario},
				type: "post",

				beforeSend: function () {
					showLoader();
				},
				success: function (response) {
					
					var res = JSON.parse(response);
					$("i.fa-refresh-entrada").fadeOut(100);
					
					if( res["info"]["estado"]=='OK' ) {
						
						if(res["info"]["idDeConceptoInsertado"]>0){ //Inserción
							Notifica("Concepto insertado correctamente");
						}else{ //Actualización
							Notifica("Concepto actualizado correctamente");
						}
						
						estadoActual=$("#formConcepto").serialize();
						estadoInicial=estadoActual;
						
						$('#datatable_conceptosgenerales .filter-cancel').click();
						$('.btnCerrarConcepto').click();
						
					}
					else{
						Error("No se ha podido guardar el concepto");
					}
					
				},

				error: function (response) {
					Error("Ha ocurrido un error");
					hideLoader();
				}

			});
		}
		
	});
	
	
	$(document).on("click",".btn-borrar-conceptogeneral",function(){
		
		var id = $(this).val();
		
		bootbox.confirm("¿Seguro que quieres eliminar este concepto?", function (result) {
			if (result) {
				
				$.ajax({
					url: "/Conceptosgenerales/borrarConceptogeneral",
					data: {idConceptogeneral: id},
					type: "post",

					success: function (response) {
						
						var res = JSON.parse(response);

						if(res["info"]["estado"] == 'OK') {
						
							Notifica("Concepto borrado correctamente");
							$('#datatable_conceptosgenerales .filter-cancel').click();
							
						}

					},

					error: function (response) {
						Error("Ha ocurrido un error");
					}

				});
			}
		});
	});
	
	$(document).on("keyup","#datatable_conceptosgenerales .busquedaInstantanea",function(){
		
		$('#datatable_conceptosgenerales .filter-submit').click();
		
	});

	document.addEventListener('keydown', function(event) {
	    if (event.key === 'Escape') {
			$('.btnCerrarConcepto').click();
	    }
	});	

	$(document).on("click",".close",function(){
		$('.btnCerrarConcepto').click();
	});
	
	$(document).on("click",".btnCerrarConcepto",function(){
		estadoActual=$("#formConcepto").serialize();
        if (estadoActual !== estadoInicial) {
            if(confirm("Los datos han sido modificados. ¿Deseas guardar antes de cerrar?")){
				$('.btn-guardar-conceptogeneral').click();
            }
        }
	    $('#modal-concepto').modal('hide');
	});
});


