var Facturas = function () {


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
			src: $("#datatable_facturas"),
			onSuccess: function (grid) {
				hideLoader();
			},
			onError: function (grid) {
				hideLoader();
				bootbox.alert("No ha sido posible mostrar las facturas. Vuelve a intentarlo");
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
								{"data": "referencia", "name": "referencia"},
								{"data": "pdf", "name": "pdf"},
								{"data": "fechaFactura", "name": "fechaFactura"},
								{"data": "importe", "name": "importe"},
								{"data": "idCliente", "name": "idCliente"},
								{"data": "acciones"}
							],
				"ajax": {"url": "/Facturas/listadoPaginado",
					"data": function (d) {
					   
						d.referencia = $('#datatable_facturas input[name="referencia"]').val();
						d.pdf = "<img src='/assets/images/pdf.png' width='32px'>";
						d.fechaDesde = $('#datatable_facturas input[name="fechaDesde"]').val();
						d.fechaHasta = $('#datatable_facturas input[name="fechaHasta"]').val();
						d.importe = $('#datatable_facturas input[name="importe"]').val();
						d.idCliente = $('#datatable_facturas select[name="idCliente"]').val();
						
					}
				},
				"pageLength": 10, // default record count per page
				"order": [
					[0, "desc"]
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
	
    Facturas.init();

    var estadoInicial="";
    var estadoActual="";
	
    $(document).on("click",".btn-view-factura", function(){
		
        var idFactura = $(this).val();
		
		if( idFactura!='' ){
			
			$('#btnGenerarFactura').show();
		
			$.ajax({
				url: "/Facturas/modalFactura",
				data: {idFactura: idFactura },
				type: "post",
				
				success:function(data){

					$("#modal_factura .modal-dialog").html(data);

					estadoInicial = $("#formFactura").serialize();	
		

						var grid2 = new Datatable();

						

						grid2.init({
							src: $("#datatable_ordenes_factura"),
							onSuccess: function (grid2) {
								hideLoader();
							},
							onError: function (grid2) {
								hideLoader();
								bootbox.alert("No ha sido posible mostrar las ordenes de la factura. Vuelve a intentarlo");
							},
							loadingMessage: 'Cargando...',
							dataTable: { // here you can define a typical datatable settings from http://datatables.net/usage/options 

								"serverSide": true,
								"paging": false,    // <--- ESTO DESACTIVA EL PAGINADO
    							"info": false,      // Opcional: Quita el texto "Mostrando 1 de X"
								"processing": true, 
								"destroy": true,
								"lengthMenu": [
									[10, 20, 50, 100, 150],
									[10, 20, 50, 100, 150] // change per page values here
								],
								"columns": [    
												//{"data": "idOrdenFactura", "name": "idOrdenFactura"},
												{"data": "concepto", "name": "concepto"},
												{"data": "precio", "name": "precio"},
												{"data": "cantidad", "name": "cantidad"},
												{"data": "total", "name": "total"},
												{"data": "acciones"}
											],
								"ajax": {"url": "/Facturas/listadoOrdenesFacturaPaginado",
									"data": function (d) {
									   
										d.idFacturaPasada = $('#modal_factura #idFactura').val();
										d.idOrdenFactura = $('#datatable_ordenes_factura input[name="idordenFactura"]').val();
										d.concepto = $('#datatable_ordenes_factura input[name="concepto"]').val();
										d.precio = $('#datatable_ordenes_factura input[name="precio"]').val();
										d.cantidad = $('#datatable_ordenes_factura input[name="cantidad"]').val();
										d.total = $('#datatable_ordenes_factura input[name="total"]').val();
										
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
						grid2.getTableWrapper().on('click', '.table-group-action-submit', function (e) {
							e.preventDefault();

							var action = $(".table-group-action-input", grid2.getTableWrapper());


							if (action.val() != "" && grid2.getSelectedRowsCount() > 0) {
								grid2.setAjaxParam("customActionType", "group_action");
								grid2.setAjaxParam("customActionName", action.val());
								grid2.setAjaxParam("id", grid2.getSelectedRows());
								grid2.getDataTable().ajax.reload();
								grid2.clearAjaxParams();
							} else if (action.val() == "") {
								App.alert({
									type: 'danger',
									icon: 'warning',
									message: 'Please select an action',
									container: grid2.getTableWrapper(),
									place: 'prepend'
								});
							} else if (grid2.getSelectedRowsCount() === 0) {
								App.alert({
									type: 'danger',
									icon: 'warning',
									message: 'No record selected',
									container: grid2.getTableWrapper(),
									place: 'prepend'
								});
							}
						});

				}
				
			});
			
		}
		
    });


    $(document).on("click",".btn-view-facturaEmails", function(){
		
        var idFactura = $(this).val();
		
		if( idFactura!='' ){
			
			$.ajax({
				url: "/Facturas/modalFacturaEmails",
				data: {idFactura: idFactura },
				type: "post",
				
				success:function(data){

					$("#modal_facturaEmails .modal-dialog").html(data);

				}
				
			});
			
		}
		
    });


	$(document).on('change', '#idCliente', function() {
		$(".filter-submit").click();
	});
	
	$(document).on('change', '#idClienteModal', function() {
		var idCliente = $(this).val();
		
		$.ajax({
			url: "/Clientes/dameEmailCliente",
				data: {idCliente: idCliente},
				type: "post",

				success: function (response) {
					
					var res = JSON.parse(response);

					if(res['info']["estado"]=="OK") {
						document.getElementById('bloqueEnviarFactura').style.display="block";
						document.getElementById('spanEmailFactura').innerHTML = res['info']["nombre"]+" ("+res['info']["email"]+")";
					}else{
						document.getElementById('bloqueEnviarFactura').style.display="none";
					}
				},

				error: function (response) {
					Error("Ha ocurrido un error");
				}

			});
	});

	$(document).on("click",".btn-guardar-factura",function(){
		
		var idFactura = $("#idFactura").val();
		var referencia =  $("#referencia").val();
		var fechaFactura =  $("#fechaFactura").val();
		var iva =  $("#iva").val();
		var idCliente =  $("#idClienteModal").val();
		var retenciones =  $("#retenciones").val();
		var importe =  $("#importe").val();
		var neto =  $("#neto").val();
		var total_iva =  $("#total_iva").val();
		var total_retenciones =  $("#total_retenciones").val();

		var enviarEmail =  $("#enviarEmail").is(':checked') ? 1 : 0;
		

		//Recogemos las ordenes de factura
		
		var error=0;
		
		if(referencia == ''){
			Error("La campo 'Referencia' no puede estar vacío");
			error=1;
			return false;
		}
		if(fechaFactura == ''){
			Error("La campo 'Fecha' no puede estar vacío");
			error=1;
			return false;
		}	
		if(idCliente == '0'){
			Error("El campo 'Cliente' no puede estar vacío");
			error=1;
			return false;
		}
		if(importe == '' || importe <=0){
			Error("El campo 'IMPORTE' no puede estar vacío. Debe añadir algún concepto con precio mayor a 0€");
			error=1;
			return false;
		}
		if(iva == '' || iva <=0){
			Error("El campo 'IVA' no puede estar vacío y tiene que ser mayor a 0");
			error=1;
			return false;
		}

		if(retenciones == ''){
			Error("El campo 'retenciones' no puede estar vacío");
			error=1;
			return false;
		}
		
		if(error==0){
			$.ajax({
				url: "/Facturas/guardarFactura",
				data: {idFactura: idFactura, referencia: referencia, fechaFactura: fechaFactura, iva: iva, idCliente: idCliente, retenciones: retenciones, importe: importe, total_iva: total_iva, total_retenciones: total_retenciones, neto: neto, enviarEmail: enviarEmail},
				type: "post",

				beforeSend: function () {
					showLoader();
				},
				success: function (response) {
					
					var res = JSON.parse(response);
					$("i.fa-refresh-entrada").fadeOut(100);
					
					if( res["info"]["estado"]=='OK' ) {
						
						if(res["info"]["idDeFacturaInsertada"]>0){ //Inserción
							$('#idFactura').val(res["info"]["idDeFacturaInsertada"]);
							Notifica("Factura insertada correctamente");
							Notifica("Alta notificada correctamente a la AEAT");
						}else{ //Actualización
							Notifica("Factura actualizada correctamente");
							Notifica("Rectificación notificada correctamente a la AEAT");
						}
						if(res["info"]["enviar"]=="emailEnviado"){ //Enviar factura por email
							Notifica("Factura enviada por email correctamente");
						}
						
						
						estadoActual=$("#formFactura").serialize();
						estadoInicial=estadoActual;

						$('#datatable_facturas .filter-cancel').click();
						$('.btnCerrarFactura').click();
						
					}
					else{
						Error("No se ha podido guardar la factura");
					}
					
				},

				error: function (response) {
					Error("Ha ocurrido un error");
					hideLoader();
				}

			});
		}
		
	});
	
	$(document).on("click",".btn-borrar-factura",function(){
		
		var id = $(this).val();
		
		bootbox.confirm("¿Seguro que quieres eliminar esta factura?", function (result) {
			if (result) {
				
				$.ajax({
					url: "/Facturas/borrarFactura",
					data: {idFactura: id},
					type: "post",

					success: function (response) {
						
						var res = JSON.parse(response);

						if(res["info"]["estado"] == 'OK') {
						
							Notifica("Factura borrada correctamente");
							$('#datatable_facturas .filter-cancel').click();
							
						}

					},

					error: function (response) {
						Error("Ha ocurrido un error");
					}

				});
			}
		});
	});

	

	
	$(document).on("keyup","#datatable_facturas_wrapper .busquedaInstantanea",function(){
		
		$('#datatable_facturas_wrapper .filter-submit').click();
		
	});
	

	
	$(document).on("click","#btnAnadirOrdenFactura",function(){
		
		var concepto = "";
		var precio = 0;
		var total = 0;
		var neto = 0;

		
		idFactura = $('#idFactura').val();
		idOrdenFactura = $(this).data("id");
		concepto = $('#concepto').val();
		precio = $('#precio').val();
		idUsuario = $('#idUsuario').val();
		cantidad = $('#cantidad').val();
		totalAUX = parseFloat($('#total').val());
		netoAUX = parseFloat($('#neto').val());
		if(totalAUX>0)
			total = totalAUX;
		if(netoAUX>0)
			neto = netoAUX;

		nuevo_neto =  parseFloat(neto + total).toFixed(2);
		$('#neto').val(nuevo_neto);

		var error = 0;

		if(concepto==''){
			Error("Debes de introducir un concepto");
			error=1;
			return false;
		}
		if(precio=='0' || precio==''){
			Error("Debes de introducir un precio");
			error=1;
			return false;
		}
		if(cantidad=='0' || cantidad==''){
			Error("Debes de introducir una cantidad");
			error=1;
			return false;
		}

		if( error==0 ){

			$.ajax({
				url: "/Facturas/anadirOrdenFactura",
				data: {idOrdenFactura: idOrdenFactura, concepto: concepto, precio: precio, idFactura:idFactura, cantidad: cantidad, total: total, idUsuario: idUsuario},
				type: "post",

				success: function (response) {
					
					var res = JSON.parse(response);

					if(res["info"]["estado"] == 'OK') {

						//Notifica("Orden de factura agregada correctamente");
						$('#datatable_ordenes_factura .filter-cancel').click();

						actualiza_importetotal();
						$('#concepto').val('');
						$('#precio').val('');
						$('#cantidad').val('');
						$('#conceptoGeneral').val('0');
						$('#total').val('');

					}

				},

				error: function (response) {
					Error("Ha ocurrido un error");
				}

			});

		}
		return false;
		
	});


	$(document).on("click",".btn-borrar-orden-factura",function(){
		
		idOrdenFactura = $(this).data("id");
		precio = parseFloat($(this).data("precio"));
		nombre = $(this).data("concepto");
	    
	    if(confirm("¿Seguro que deseas borrar el siguiente concepto:\n - Nombre: "+nombre+"\n - Precio: "+precio+"\n?")){

			$.ajax({
				url: "/Facturas/borrarOrdenFactura",
				data: {idOrdenFactura: idOrdenFactura},
				type: "post",

				success: function (response) {
					
					var res = JSON.parse(response);

					if(res["info"]["estado"] == 'OK') {
					
						Notifica("Orden de factura borrada correctamente");
						$('#datatable_ordenes_factura .filter-cancel').click();

						nuevo_neto =  ($('#neto').val() - precio).toFixed(2);
						$('#neto').val(nuevo_neto);
						actualiza_importetotal();

					}

				},

				error: function (response) {
					Error("Ha ocurrido un error");
				}

			});
		}

	});

	
	//////////// Para los 2 decimales automáticos  /////
	function format_2_dec() {
	    var curr_val = parseFloat($(this).val()/100);
	    $(this).val(curr_val.toFixed(2));
	}

	
	//FUNCIÓN QUE ACTUALIZA LOS TOTALES DE IVA, RETENCIONES Y TOTAL FINAL DE LA FACTURA
	function actualiza_importetotal(){
		neto = parseFloat($('#neto').val());
		iva = $('#iva').val();
		retenciones = $('#retenciones').val();

		total_iva=parseFloat(neto*(iva/100));
		$('#total_iva').val( total_iva.toFixed(2) );
		total_retenciones=parseFloat(neto*(retenciones/100));
		$('#total_retenciones').val( total_retenciones.toFixed(2) );
		importe=parseFloat(neto+total_iva-total_retenciones);
		$('#importe').val( importe.toFixed(2) );
	}

	$(document).on("change",".my_class_selector",function(){
	    // potential code wanted after a change

	    // now reformat it to two decimal places
	    $(this).each(format_2_dec);

	});	
		
	//Para los puntos
	$(document).on("keyup",".conPuntosEnMillares",function(event){
		
	    $(event.target).val(function(index, value) {
		  return value.replace(/\D/g, "")
			.replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ".");
		});

	});

	$(document).on("keyup","#datatable_facturas .busquedaInstantanea",function(){
		
		$('#datatable_facturas .filter-submit').click();
		
	});

	document.addEventListener('keydown', function(event) {
	    if (event.key === 'Escape') {
			$('.btnCerrarFactura').click();
	    }
	});	

	$(document).on("click",".close",function(){
		$('.btnCerrarFactura').click();
	});
	
	$(document).on("click",".btnCerrarFactura",function(){
		estadoActual=$("#formFactura").serialize();
        if (estadoActual !== estadoInicial) {
            if(confirm("Los datos han sido modificados. ¿Deseas guardar antes de cerrar?")){
				$('.btn-guardar-factura').click();
            }
        }
	    $('#modal-factura').modal('hide');
	});


	//ACTUALIZA EL TOTAL DEL CONCEPTO SEGÚN PRECIO Y CANTIDAD
	$(document).on("keyup",".precio_concepto",function(event){
		precio = $('#precio').val();
		cantidad = $('#cantidad').val();
		total=parseFloat(precio*cantidad).toFixed(2);
		$('#total').val(total);
	});	

	$(document).on("keyup",".cantidad_concepto",function(event){
		precio = $('#precio').val();
		cantidad = $('#cantidad').val();
		total=parseFloat(precio*cantidad).toFixed(2);
		$('#total').val(total);
	});	




	$(document).on("click",".btn-alta-factura",function(){
		
		var id = $(this).val();
		
		bootbox.confirm("¿Seguro que quieres dar de alta esta factura?", function (result) {
			if (result) {
				
				$.ajax({
					url: "/Facturas/altaFactura",
					data: {idFactura: id},
					type: "post",

					success: function (response) {
						
						var res = JSON.parse(response);

						if( res["info"]["estado"] == 'OK') {
						
							//Notifica("Factura dada de alta correctamente");
							alert("Registro dado de alta correctamente en la AEAT");
							$('#datatable_facturas .filter-cancel').click();
							$('#datatable_facturas_wrapper .filter-cancel').click();
							
						}

					},

					error: function (response) {
						Error("Ha ocurrido un error");
					}

				});
			}
		});
	});

	$(document).on("click",".btn-modificar-factura",function(){
		
		var id = $(this).val();
		
		bootbox.confirm("¿Seguro que quieres modificar esta factura?", function (result) {
			if (result) {
				
				$.ajax({
					url: "/Facturas/modificarFactura",
					data: {idFactura: id},
					type: "post",

					success: function (response) {
						
						var res = JSON.parse(response);

						if( res["info"]["estado"] == 'OK') {
						
							//Notifica("Factura dada de alta correctamente");
							alert("Registro modificado correctamente en la AEAT");
							$('#datatable_facturas .filter-cancel').click();
							$('#datatable_facturas_wrapper .filter-cancel').click();

							
						}

					},

					error: function (response) {
						Error("Ha ocurrido un error");
					}

				});
			}
		});
	});

	$(document).on("click",".btn-anular-factura",function(){
		
		var id = $(this).val();
		
		bootbox.confirm("¿Seguro que quieres anular esta factura?", function (result) {
			if (result) {
				
				$.ajax({
					url: "/Facturas/anularFactura",
					data: {idFactura: id},
					type: "post",

					success: function (response) {
						
						var res = JSON.parse(response);

						if( res["info"]["estado"] == 'OK') {
						
							//Notifica("Factura dada de alta correctamente");
							//alert("Registro anulado correctamente en la AEAT");
							Notifica("Anulación notificada correctamente a la AEAT");

							$('#datatable_facturas .filter-cancel').click();
							$('#datatable_facturas_wrapper .filter-cancel').click();
							
						}

					},

					error: function (response) {
						Error("Ha ocurrido un error");
					}

				});
			}
		});
	});

	
	
});