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




    $(document).on("click",".btn-enviar-facturaEmails",function(){
		
        var idFactura = $(this).data("id");

				

				$.ajax({
					url: "/Facturas/facturaEmail",
					data: {idFactura: idFactura},
					type: "post",

					beforeSend: function () {
						showLoader();
					},

					success: function (response) {
						
						var res = JSON.parse(response);

						if(res["info"]["estado"] == 'OK') {
						
							Notifica("Factura enviada correctamente");
							$('.btnCerrarFacturaEmails').click();
							
						}

					},

					error: function (response) {
						Error("Ha ocurrido un error");
					}

				});
		});
	
	
	

	

	document.addEventListener('keydown', function(event) {
	    if (event.key === 'Escape') {
			$('.btnCerrarFacturaEmails').click();
	    }
	});	

	$(document).on("click",".close",function(){
		$('.btnCerrarFacturaEmails').click();
	});
	
	$(document).on("click",".btnCerrarFacturaEmails",function(){
	    $('#modal-facturaEmails').modal('hide');
	});



	
	
});