var Consultas = function () {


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
			src: $("#datatable_consultas"),
			onSuccess: function (grid) {
				hideLoader();
			},
			onError: function (grid) {
				hideLoader();
				bootbox.alert("No ha sido posible mostrar las consultas. Vuelve a intentarlo");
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
								{"data": "fechaFactura", "name": "fechaFactura"},
								{"data": "tipo", "name": "tipo"},
								{"data": "emisor", "name": "emisor"},
								{"data": "importe", "name": "importe"},
								{"data": "huella", "name": "huella"},
								{"data": "huellaAnterior", "name": "huellaAnterior"},
								{"data": "EstadoRegistro", "name": "EstadoRegistro"}
							],
				"ajax": {"url": "/Consultas/listadoPaginado",
					"data": function (d) {
					   
						//d.referencia = $('#datatable_consultas input[name="referencia"]').val();
						d.selectperiodo = $('#datatable_consultas input[name="selectperiodo"]').val();
						//d.fechaDesde = $('#datatable_consultas input[name="fechaDesde"]').val();
						//d.fechaHasta = $('#datatable_consultas input[name="fechaHasta"]').val();
						//d.emisor = $('#datatable_consultas input[name="emisor"]').val();
						//d.huella = $('#datatable_consultas input[name="huella"]').val();
						//d.huellaAnterior = $('#datatable_consultas input[name="huellaAnterior"]').val();
						//d.EstadoRegistro = $('#datatable_consultas input[name="EstadoRegistro"]').val();
						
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

		const selectElement = document.querySelector(".select-sm");
		selectElement.addEventListener("change", (event) => {
			document.getElementById('inputperiodo').value=document.getElementById('select_periodo').value;
			$(".filter-submit").click();			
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
	
    Consultas.init();
	
    $(document).on("click",".btn-view-consulta", function(){
		
        var idConsulta = $(this).val();
		
		$.ajax({
			url: "/Consultas/modalConsulta",
			data: {idConsulta: idConsulta },
			type: "post",
			
			success:function(data){

				$("#modal_consulta .modal-dialog").html(data);

			}
			
		});
			
    });
	
	
	document.addEventListener('keydown', function(event) {
	    if (event.key === 'Escape') {
			$('.btnCerrarCliente').click();
	    }
	});

});