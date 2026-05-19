$(document).ready(function () {
	
    var estadoInicial="";
    var estadoActual="";
    estadoInicial = $("#formCertificado").serialize();
	  var btnUpload2 = document.getElementById('btnUpload2');



    $(document).on("click",".btn-guardar-certificado",function(){
		var id = $(this).data("id");
    var error=0;
    var sistemaV=$("#sistemaV").is(':checked') ? 1 : 0;
    var sistemaNV=$("#sistemaNV").is(':checked') ? 1 : 0;
    var pass_cert =  $("#pass_cert").val();
    var certificadoValue=$("#certificado").val();
        
    if(sistemaV==0 && sistemaNV==0){
        Error("Debe escoger entre el sistema VERIFACTU y el NO VERIFACTU");
        error=1;
        return false;
    }

		if(sistemaV==1){
    		sistema=1;

    		if(certificadoValue == ''){
    			Error("El 'certificado' no puede estar vacío");
    			error=1;
    			return false;
    		}
    		
    		if(pass_cert == ''){
    			Error("La 'contraseña' del certificado no puede estar vacía");
    			error=1;
    			return false;
    		}


    		if(error==0){
    			$.ajax({
    				url: "/Usuarios/guardarCertificado",  
    				data: {id:id, certificado:certificadoValue, pass_cert:pass_cert, sistema: sistema},
    				type: "post",

    				beforeSend: function () {
    					showLoader();
    				},
    				success: function (response) {
    					var res = JSON.parse(response);
    					$("i.fa-refresh-entrada").fadeOut(100);
    					
    					if( res["info"]["estado"]=='OK' ) {
    						
    						Notifica("Guardado el sistema VERIFACTU");

                if(activo==1){
                  setTimeout(function() {
                    location.reload();  
                    }, 2000); 
                }else{
                  alert("PASO 3 COMPLETADO! USUARIO ACTIVADO!");
                  setTimeout(function() {
                    location.href="preferencias";  
                    }, 2000); 
                }

    					}else{
    						if( res["info"]["estado"]=='KO_CERT' && res["info"]["error"]!='' ) {
    								$("#certificadoInput").val("");
    								btnUpload2.disabled = true;
    								Error(res["info"]["error"]);
    						}else{
    							if( res["info"]["estado"]=='KO' ) {
    								Error("No se ha podido guardar el certificado");
    							}
    						}
    					}
    					
    					
    				},

    				error: function (response) {
    					Error("Ha ocurrido un error");
    					hideLoader();
    				}

    			});
    		}
    }else{

      if(error==0){
          sistema=2;
          $.ajax({
            url: "/Usuarios/guardarCertificado",  
            data: {id:id, certificado:certificadoValue, pass_cert:pass_cert, sistema: sistema },
            type: "post",

            beforeSend: function () {
              showLoader();
            },
            success: function (response) {
              var res = JSON.parse(response);
              $("i.fa-refresh-entrada").fadeOut(100);
              
              if( res["info"]["estado"]=='OK' ) {
                
                Notifica("Guardado el sistema NO VERIFACTU");

                if(activo==1){
                  setTimeout(function() {
                    location.reload();  
                    }, 2000); 
                }else{
                  alert("PASO 3 COMPLETADO! USUARIO ACTIVADO!");
                  setTimeout(function() {
                    location.href="preferencias";  
                    }, 2000); 
                }

              }else{
                if( res["info"]["estado"]=='KO_CERT' && res["info"]["error"]!='' ) {
                    $("#certificadoInput").val("");
                    btnUpload2.disabled = true;
                    Error(res["info"]["error"]);
                }else{
                  if( res["info"]["estado"]=='KO' ) {
                    $("#sistemaV").prop('checked', true);
                    $("#sistemaNV").prop('checked', false);
                    Error(res["info"]["error"]);
                  }
                }
              }
              
              
            },

            error: function (response) {
              Error("Ha ocurrido un error");
              hideLoader();
            }

          });
        }


    }

	});


// SUBIR CERTIFICADO

    const input2 = document.getElementById('archivo');
    const preview2 = document.getElementById('preview2');
    //const btnUpload2 = document.getElementById('btnUpload2');
    const msg2 = document.getElementById('msg2');
    const meta2 = document.getElementById('meta2');
    const progressWrap2 = document.getElementById('progressWrap2');
    const bar2 = document.getElementById('bar2');
    var certificado=document.getElementById('certificado');

    let selectedFile2 = null;

    input2.addEventListener('change', (e) => {

      msg2.textContent = '';
      msg2.className = 'msg2';
      meta2.style.display = 'none';
      meta2.innerHTML = '';
      bar2.style.width = '0%';
      progressWrap2.style.display = 'none';
      document.getElementById('sistemaV').checked=true;

      selectedFile2 = e.target.files && e.target.files[0] ? e.target.files[0] : null;

      if (!selectedFile2) {
        preview2.innerHTML = '<span>Vista previa</span>';
        btnUpload2.disabled = true;
        return;
      }


      btnUpload2.disabled = false;
    });

    btnUpload2.addEventListener('click', () => {

      if (!selectedFile2) return;

      btnUpload2.disabled = true;
      msg2.textContent = 'Subiendo...';
      msg2.className = 'msg2';
      meta2.style.display = 'none';
      meta2.innerHTML = '';

      const formData = new FormData();
      formData.append('archivo', selectedFile2);

      const xhr = new XMLHttpRequest();
      xhr.open('POST', '/usuario/subirDocumento', true);

      progressWrap2.style.display = 'block';
      bar2.style.width = '0%';

      xhr.upload.onprogress = (event) => {
        if (event.lengthComputable) {
          const percent = Math.round((event.loaded / event.total) * 100);
          bar2.style.width = percent + '%';
        }
      };

      xhr.onload = () => {
        btnUpload2.disabled = false;

        let res = null;
        try { res = JSON.parse(xhr.responseText); } catch (e) {}

        if (!res || res.ok !== true) {
          msg2.textContent = (res && res.message) ? res.message : 'Error inesperado al subir.';
          msg2.className = 'msg2 err';
          certificado.value='';
          btnUpload2.disabled = true;
          return;
        }

        msg2.textContent = res.message;
        msg2.className = 'msg2 ok';

        // Mostrar info + link
        const f = res.file;
        meta2.style.display = 'block';
        meta2.innerHTML = ``;
        certificado.value=f.file_name;
        preview2.innerHTML = '';
        btnUpload2.disabled = true;
      };

      xhr.onerror = () => {
        btnUpload2.disabled = false;
        msg2.textContent = 'Error de red (no se pudo conectar).';
        msg2.className = 'msg2 err';
      };
        

      xhr.send(formData);
    });		
		

	

	document.querySelectorAll('.m-menu__link').forEach(enlace => {
    enlace.addEventListener('click', function(e) {
        let destino = this.getAttribute('href');

        estadoActual=$("#formCertificado").serialize();
        if (estadoActual !== estadoInicial) {
            if(confirm("Los datos han sido modificados. ¿Deseas guardar el certificado antes de cerrar?")){
				$('.btn-guardar-certificado').click();
				window.location.hash = destino;	
            }
        }
	    });
	});


});


const togglePassword = document.querySelector('#togglePassword');
const password = document.querySelector('#pass_cert');

togglePassword.addEventListener('click', function () {
    // Cambiar el tipo de input
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    
    // Cambiar el icono (ojo abierto / ojo con barra)
    this.classList.toggle('fa-eye-slash');
});

