$(document).ready(function () {
	
    var estadoInicial="";
    var estadoActual="";
    estadoInicial = $("#formConfiguracionfacturas").serialize();

    $(document).on("click",".btn-guardar-Configuracionfacturas",function(){
		
		var id = $(this).data("id");
		var numSerie1 =  $("#numSerie1").val();
		var numSerie2 =  $("#numSerie2").val();
		var iva =  parseFloat($("#iva").val());
		var retenciones =  parseFloat($("#retenciones").val());
		var observaciones =  $("#observaciones").val();
		var plantillaFactura =  $("#input_plantillaFactura").val();
		var metalico =  $("#metalico").is(':checked') ? 1 : 0;
		var transferencia =  $("#transferencia").is(':checked') ? 1 : 0;
		var tarjeta =  $("#tarjeta").is(':checked') ? 1 : 0;
		var bizum =  $("#bizum").is(':checked') ? 1 : 0;
		var telefonoBizum =  $("#telefonoBizum").val();
		var cuenta1 =  $("#cuenta1").val();
		var cuenta2 =  $("#cuenta2").val();
		var cuenta3 =  $("#cuenta3").val();
		var cuenta4 =  $("#cuenta4").val();
		var cuenta5 =  $("#cuenta5").val();
		var cuenta6 =  $("#cuenta6").val();
		var banco =  $("#banco").val();
		var logo =  $("#logo").val();
		
		const btnUpload = document.getElementById('btnUpload');

		var error=0;
		
		
		if(numSerie1 == ''){
			Error("El 'Prefijo' de la factura no puede estar vacío");
			error=1;
			return false;
		}
		if(numSerie2 == ''){
			Error("La 'Numeración' no puede estar vacía");
			error=1;
			return false;
		}
		if(iva == '' || (iva!=21 && iva!=10 && iva!=4)){
			Error("El 'IVA' no puede estar vacío y debe ser 21, 10 o 4");
			error=1;
			return false;
		}
		if(retenciones!=0 && retenciones!=19 && retenciones!=15 && retenciones!=7 && retenciones!=2){
			Error("Las 'Retenciones' no pueden estar vacías y deben ser 0 (sin retenciones), 19, 15, 7 o 2");
			error=1;
			return false;
		}
		if(iva<retenciones){
			Error("El 'IVA' no puede ser menor que las 'Retenciones'. Por favor, cambie los valores insertados ("+iva+", "+retenciones+")");
			error=1;
			return false;			
		}
		if(banco==''){
			Error("El 'Banco' no puede estar vacío.");
			error=1;
			return false;			
		}
		if(cuenta1=='' || cuenta1.length<2){
			Error("El primer bloque de la 'Cuenta Bancaria' debe tener 2 caracteres.");
			error=1;
			return false;			
		}
		if(cuenta2=='' || cuenta2.length<4){
			Error("El segundo bloque de la 'Cuenta Bancaria' debe tener 4 caracteres.");
			error=1;
			return false;			
		}
		if(cuenta3=='' || cuenta3.length<4){
			Error("El tercer bloque de la 'Cuenta Bancaria' debe tener 4 caracteres.");
			error=1;
			return false;			
		}
		if(cuenta4=='' || cuenta4.length<4){
			Error("El cuarto bloque de la 'Cuenta Bancaria' debe tener 4 caracteres.");
			error=1;
			return false;			
		}
		if(cuenta5=='' || cuenta5.length<4){
			Error("El quinto bloque de la 'Cuenta Bancaria' debe tener 4 caracteres.");
			error=1;
			return false;			
		}
		if(cuenta6=='' || cuenta6.length<4){
			Error("El sexto bloque de la 'Cuenta Bancaria' debe tener 4 caracteres.");
			error=1;
			return false;			
		}
		if(transferencia=='0' && tarjeta=='0' && bizum=='0' && metalico=='0'){
			Error("Debe seleccionar mínimo una forma de pago.");
			error=1;
			return false;			
		}
		if(telefonoBizum=='' && bizum=='1'){
			Error("El 'Teléfono Bizum' no puede estar vacío si ha seleccionado el pago por Bizum.");
			error=1;
			return false;			
		}

		if(error==0){
			$.ajax({
				url: "/Usuarios/guardarConfiguracionfacturas",  
				data: {id:id, logo: logo, telefonoBizum: telefonoBizum, metalico: metalico, transferencia: transferencia, tarjeta: tarjeta, bizum: bizum, banco:banco, cuenta1:cuenta1, cuenta2:cuenta2, cuenta3:cuenta3, cuenta4:cuenta4, cuenta5:cuenta5, cuenta6: cuenta6, plantillaFactura: plantillaFactura, observaciones: observaciones, iva: iva, retenciones: retenciones, numSerie1: numSerie1, numSerie2: numSerie2},
				type: "post",

				beforeSend: function () {
					showLoader();
				},
				success: function (response) {
					var res = JSON.parse(response);
					$("i.fa-refresh-entrada").fadeOut(100);
					
					if( res["info"]["estado"]=='OK' ) {
						
						Notifica("Configuración de facturas actualizada correctamente");
						
						if(activo==1){
							setTimeout(function() {
								location.reload();	
								}, 2000);	
						}else{
							alert("PASO 2 COMPLETADO!");
							setTimeout(function() {
								location.href="certificado";	
								}, 2000);	
						}	

					}else{
						if( res["info"]["estado"]=='KO' ) {
							Error("No se ha podido guardar la configuracion de las facturas");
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

	// SUBIR LOGOTIPO
    const input = document.getElementById('imagen');
    const preview = document.getElementById('preview');
    const btnUpload = document.getElementById('btnUpload');
    const btnDelete = document.getElementById('btnDelete');
    const msg = document.getElementById('msg');
    const meta = document.getElementById('meta');
    const progressWrap = document.getElementById('progressWrap');
    const bar = document.getElementById('bar');
    const logo = document.getElementById('logo');

    let selectedFile = null;

    input.addEventListener('change', (e) => {
      msg.textContent = '';
      msg.className = 'msg';
      meta.style.display = 'none';
      meta.innerHTML = '';
      bar.style.width = '0%';
      progressWrap.style.display = 'none';

      selectedFile = e.target.files && e.target.files[0] ? e.target.files[0] : null;

      if (!selectedFile) {
        preview.innerHTML = '<span>Vista previa</span>';
        btnUpload.disabled = true;
        return;
      }

      // Preview
      const url = URL.createObjectURL(selectedFile);
      preview.innerHTML = '';
      const img = document.createElement('img');
      img.src = url;
      preview.appendChild(img);

      btnUpload.disabled = false;
    });

    btnUpload.addEventListener('click', () => {
      if (!selectedFile) return;
      btnUpload.disabled = true;
      msg.textContent = 'Subiendo...';
      msg.className = 'msg';
      meta.style.display = 'none';
      meta.innerHTML = '';

      const formData = new FormData();
      formData.append('imagen', selectedFile);

      const xhr = new XMLHttpRequest();
      xhr.open('POST', '/usuario/subirLogo', true);


      progressWrap.style.display = 'block';
      bar.style.width = '0%';

      xhr.upload.onprogress = (event) => {

        if (event.lengthComputable) {
          const percent = Math.round((event.loaded / event.total) * 100);
          bar.style.width = percent + '%';
        }
      };

      xhr.onload = () => {
        btnUpload.disabled = false;

        let res = null;
        try { res = JSON.parse(xhr.responseText); } catch (e) {}

        if (!res || res.ok !== true) {
          msg.textContent = (res && res.message) ? res.message : 'Error inesperado al subir.';
          msg.className = 'msg err';
          return;
        }

        msg.textContent = res.message;
        msg.className = 'msg ok';

        // Mostrar info + link
        const f = res.file;
        meta.style.display = 'block';
        
        meta.innerHTML = ``;
        

        // Cambiar preview a la imagen ya subida (por si el blob se revoca)
        preview.innerHTML = '';
        const img = document.createElement('img');
        img.src = f.url + '?t=' + Date.now();
        preview.appendChild(img);
        
        partesURL = f.url.split('/').filter(Boolean);
        const nombreFoto = partesURL[partesURL.length - 1];
        logo.value=nombreFoto;
      };

      xhr.onerror = () => {
        btnUpload.disabled = false;
        msg.textContent = 'Error de red (no se pudo conectar).';
        msg.className = 'msg err';
      };

      xhr.send(formData);
    });

    //BORRAR LOGOTIPO
    if(btnDelete){
	    btnDelete.addEventListener('click', () => {

	        if(confirm("¿Seguro que deseas borrar el logotipo?")){
	            const xhr3 = new XMLHttpRequest();
	            xhr3.open('POST', 'usuario/borrarLogotipo', true);
	            xhr3.onload = () => {

	                // Cambiar preview a la imagen ya subida (por si el blob se revoca)
	                preview.innerHTML = 'Vista previa';
	                btnDelete.innerHTML = '';
	                logo.value="";
	                Notifica("Logo eliminado correctamente");
	            }
	            xhr3.send("");
	        }
	    });
	  }

	document.querySelectorAll('.m-menu__link').forEach(enlace => {
    enlace.addEventListener('click', function(e) {
        let destino = this.getAttribute('href');

        estadoActual=$("#formConfiguracionfacturas").serialize();
        if (estadoActual !== estadoInicial) {
            if(confirm("Los datos han sido modificados. ¿Deseas guardar la configuración de las facturas antes de cerrar?")){
				$('.btn-guardar-Configuracionfacturas').click();
				window.location.hash = destino;	
            }
        }
	    });
	});


});
