$(document).ready(function ()
{
    if (jQuery().selectpicker)
    {
        $(".selectpicker").selectpicker('refresh');
    }

    $("body").tooltip({selector: '[data-toggle=tooltip]'});


        $(document).on("click","#logout",function(){

			$.ajax({
	            url: "/Welcome/destruirSesion",
				type: "post",

				success:function(response){
                    window.location.href = 'https://gestor.factumarc.es';
	            }
				
			});

            
        });

		
		$(document).on("click","#volverUsuarioOriginal",function(){

			$.ajax({
	            url: "/Usuarios/volverUsuarioOriginal",
				type: "post",

				success:function(response){

					var res = JSON.parse(response);

					if(res["info"]["estado"] == 'OK') {
                        window.location.href = 'https://gestor.factumarc.es/Preferencias';
						
					}
	               
	            }
				
			});

            
        });


});


function hideLoader()
{
    $("#prealoder-general").fadeOut(100);
}

function showLoader()
{
    $("#prealoder-general").fadeIn(100);
}

function copyToClipboard(texto){
    navigator.clipboard.writeText(texto);

    // Alert the copied text
    Notifica("Texto copiado " + texto);
}


function soloDigitos(e) {
  key = e.key;
  numeros = "0123456789";
  if (numeros.indexOf(key) == -1) {
    e.preventDefault(); // Evita que se escriba el caracter
  }
}

function soloDigitosyLetras(e) {
  key = e.key;
  permitidos = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";
  if (permitidos.indexOf(key) === -1) {
    e.preventDefault();
  }
}

function caracteresPrefijo(e) {
  key = e.key.toUpperCase();;
  permitidos = "ABCDEFGHIJKLMNOPQRSTUVWXYZ-_";
  if (permitidos.indexOf(key) === -1) {
    e.preventDefault(); // Evita que se escriba el caracter
  }
}

function generarFactura(idFactura, plantilla){
    nombreVentana = 'Factura generada';
    parametros = 'scrollbars=no,resizable=no,status=no,location=no,toolbar=no,menubar=no';
    url="/archivosAjax/generarFactura.php?plantillaFactura="+plantilla+"&fact="+idFactura;
    window.open(url, nombreVentana);//, parametros);
}
function dameConcepto(concepto){
    if(concepto!=0){
        aux=concepto.split("--");
        titulo=aux[0];
        precio=aux[1];
        cantidad=1;
        $("#concepto").val(titulo);
        $("#cantidad").val(cantidad);
        $("#precio").val(precio);
        total=parseFloat(precio*cantidad).toFixed(2);
        $('#total').val(total);
    }else{
        $("#concepto").val("");
        $("#cantidad").val("");
        $("#precio").val("");
        $('#total').val("");
    }
}

function mostrarLoader(target, boxed)
{

    if (boxed == undefined)
    {

        boxed = true;

    }

    App.blockUI({
        message: "Cargando",
        target: target,
        overlayColor: 'none',
        cenrerY: true,
        boxed: boxed
    });

}

function ocultarLoader(target)
{

    App.unblockUI(target);

}

$(document).on("click", ".filter-submit, .filter-cancel", function ()
{
    showLoader();
});

function lanzaajax(tipo, url, parametros, type)
{
    if (type == undefined || type == '')
        type = false;
    else
        type = true;

    var respuesta = '';

    $.ajax({
        url: url,
        type: tipo,
        data: parametros,
        dataType: "html",
        async: type,
        error: muestraError,
        success: function (html)
        {

            respuesta = html;

        }
    }

    );
    return respuesta;

}

function setDatosAjaxDatatable(data, padre)
{

    if (padre == undefined)
        padre = '';

    $(padre + ' textarea.form-filter,' + padre + ' select.form-filter,' + padre + ' input.form-filter:not([type="radio"],[type="checkbox"])').each(function ()
    {
        data[$(this).attr("name")] = $(this).val();
    });


    $(padre + ' input.form-filter[type="checkbox"]:checked').each(function ()
    {
        data[$(this).attr("name")] = $(this).val();
    });

    $(padre + ' input.form-filter[type="radio"]:checked').each(function ()
    {
        data[$(this).attr("name")] = $(this).val();
    });

    return data;

}

function muestraError(html)
{
    alert(html);
}

function validateDNI_NIE(dni)
{

    var numero, let, letra;
    var expresion_regular_dni = /^[XYZ]?\d{5,8}[A-Z]$/;

    dni = dni.toUpperCase();

    if (expresion_regular_dni.test(dni) === true)
    {
        numero = dni.substr(0, dni.length - 1);
        numero = numero.replace('X', 0);
        numero = numero.replace('Y', 1);
        numero = numero.replace('Z', 2);
        let = dni.substr(dni.length - 1, 1);
        numero = numero % 23;
        letra = 'TRWAGMYFPDXBNJZSQVHLCKET';
        letra = letra.substring(numero, numero + 1);
        if (letra != let)
        {
            Error('Dni erroneo, la letra del NIF no se corresponde');
            return false;
        }
        else
        {
            //alert('Dni correcto');
            return true;
        }
    }
    else
    {
        Error('Dni erroneo, formato no v�lido');
        return false;
    }
}
//Muestra y oculta un div de 'Loading'
function lanzaajaxLoading(tipo, url, parametros, capa, loadingDiv)
{
    if (capa == null)
        capa = "";
    var respuesta = '';
    var loading;

    $('#' + loadingDiv).fadeIn(1);

    $.ajax({
        url: url,
        type: tipo,
        data: parametros,
        dataType: "html",
        async: false,
        success: function (res)
        {

            respuesta = res;
            //return respuesta;
        }
    }

    );


    $('#' + loadingDiv).delay(1000).fadeOut(1);

    return respuesta;

}



/* Carga el formulario con los datos del array */
function cargaForm(padre, array, noform)
{

    //array contiene los nombre y los valores
    //padre es el form desde donde buscar

    var nombre;

    //$(padre)[0].reset();

    if (noform != 1)
    {

        if ($(padre + " input [type=file]"))
        {
            try
            {
                $(padre)[0].reset();
            }
            catch (e)
            {
                $(padre).trigger("reset");
            }
        }
        else
        {
            $(padre).trigger("reset");
        }
    }


    //si no tiene permisos para modificar desactivamos los campos
    if ($(padre).find("input#desactivarForm").val() == "true")
    {
        desactivaForm(padre);
    }


    //caso del input que tiene el name y no tiene el id, se le asigna
    $.each(array, function (index)
    {
        if ($(padre).find('input[name="' + index + '"]').length > 0)
        {
            $(padre).find('input[name="' + index + '"]')[0].id = index;
        }

        if ($(padre).find('select[name="' + index + '"]').length > 0)
        {
            $(padre).find('select[name="' + index + '"]')[0].id = index;
        }
    });



    //recorremos el array de datos
    $.each(array, function (index)
    {

        //para rellanar tablas de datos
        if (index.indexOf("tabla_") >= 0)
        {

            $(padre).find(" table#" + index).html('');
            $(padre).find(" table#" + index).append(atob(array[index]));
        }
        else
        {
            //rellena los input



            if ($(padre).find(' input#' + index).length > 0)
            {

                //if ($(padre).find( + ' input#' + index).attr('type') == 'checkbox') {
                if ($(padre).find(' input#' + index).attr('type') == 'checkbox')
                {

                    //comprobamos si se trata de un tipo de la clase md-check
                    if ($(padre).find(' input#' + index).hasClass('md-check'))
                    {
                        $(padre).find(' input#' + index).prop('checked', true);
                    }
                    else
                    {

                        // si el valor que nos pasan es a 1, entonces est� checked (convenio)
                        if (array[index] == 1)
                        {
                            $(padre).find(' input#' + index).prop('checked', true);
                            // cambiamos la clase de bootstrap para checked
                            $(padre).find(' input#' + index).parent().addClass('checked');
                            $(padre).find(' input#' + index).val(array[index]);
                            $(padre).find(' input#' + index).prop('value', array[index]);
                        }
                        else
                        {
                            $(padre).find(' input#' + index).prop('checked', false);
                            // quitamos la clase de bootstrap para checked
                            $(padre).find(' input#' + index).parent().removeClass('checked');
                            $(padre).find(' input#' + index).val(array[index]);
                            $(padre).find(' input#' + index).prop('value', array[index]);
                        }
                    }

                    //caso especial de imagenes check con varios opciones.
                }
                else if ($(padre).find(' input#' + index).attr('type') == 'image')
                {
                    $(padre).find(' input#' + index).val(array[index] - 1);
                    $(padre).find(' input#' + index).click();

                }
                else if ($(padre).find(' input#' + index).attr('type') == 'radio')
                {

                    $.each($(padre).find(' input#' + index), function (index2)
                    {

                        if ($(this).val() == array[index])
                        {
                            $(this)[0].checked = true;
                            $(this).parent().addClass("checked");
                        }
                        else
                        {
                            $(this).parent().removeClass("checked");
                        }

                    });

                }
                else
                {
                    $(padre).find(' input#' + index).val(array[index]);

                }
                //textarea
            }
            else if ($(padre).find(' textarea#' + index).length > 0)
            {

                if (array[index] != null && array[index] != undefined)
                    $(padre).find(' textarea#' + index).text(array[index]);

            }
            else
            {

                //para rellenar los multiselect / ejemplo en usuarios
                if (index.indexOf('multiselect') >= 0 || $(padre + " select#" + index).hasClass("selectpicker") || $(padre + " select#" + index).hasClass("selectpickerP") || $(padre + " select#" + index).hasClass("selectpicker_modal"))
                {
                    if ($(padre).find(' select#' + index).length > 0)
                    {

                        $(padre).find(' select#' + index + " option").prop("selected", false);

                        var valores = array[index]; // separados por comas los ids.

                        if (valores != null && valores != "")
                        {

                            if (valores.indexOf(',') > 0)
                            {

                                var arr_valores = valores.split(",");

                                $(padre + ' select#' + index).selectpicker('val', arr_valores);
                            }
                            else
                            {
                                $(padre + ' select#' + index).selectpicker('val', valores);
                            }

                            $(padre + " select#" + index).selectpicker('refresh');


                        }


                    }

                }
                else
                {

                    if ($(padre).find(' select#' + index).length > 0)
                    {


                        if (Array.isArray(array[index]) && array[index].length > 1)
                        {

                            for (var i = 0; i < array[index].length; i++)
                            {

                                var valor = array[index][i];

                                $(padre).find(' select#' + index + " option[value='" + valor + "']").prop("selected", true);
                            }

                        }
                        else
                        {

                            $(padre).find(' select#' + index + " option").prop("selected", false);
                            $(padre).find(' select#' + index + " option[value='" + array[index] + "']").prop("selected", true);
                        }
                    }
                    else if ($(padre).find('select[name="' + index + '"]').length > 0)
                    {

                        $(padre).find(' select[name="' + index + '"] option').prop("selected", false);
                        $(padre).find(' select[name="' + index + '"] option[value="' + array[index] + '"]').prop("selected", true);

                    }

                }
            }

        }

        //marcamos los campos no editables
        $.each($(padre + " [lang='noeditable']"), function (index, value)
        {

            $(this).prop('disabled', true);


        });


        //replicamos campos para otras cosas, ejemplo telefonos

        $.each($(padre + " [name='asignacampo']"), function (index, value)
        {


            var id = $(this).attr("lang");

            var valor = $(padre + ' #' + id).val();

            $(this).prop("id", valor);




        });




    })




}

//activa todos lso campos del form
function activaForm(padre)
{
    $.each($(padre).find("[lang!='noeditable']"), function (index, value)
    {
        $(this).prop('disabled', false);

    });

    $.each($(padre).find(" button[lang!='noeditable']"), function (index, value)
    {
        $(this).prop('disabled', false);

    });


}
//desactiva todos los campos del form
function desactivaForm(padre)
{
    //marcamos los campos no editables
    $.each($(padre).find("input"), function (index, value)
    {

        $(this).prop('disabled', true);

    });

    $.each($(padre).find("select"), function (index, value)
    {

        $(this).prop('disabled', true);

    });

    $.each($(padre).find("checkbox"), function (index, value)
    {

        $(this).prop('disabled', true);

    });

    $.each($(padre).find("button[lang!='noeditable']"), function (index, value)
    {
        $(this).prop('disabled', true);

    });


}


function resetForm(padre)
{
    //marcamos los campos no editables
    $.each($(padre).find("input"), function (index, value)
    {

        $(this).val('');

    });

    $.each($(padre).find("select"), function (index, value)
    {

        $(this).val('');

    });

    $.each($(padre).find("checkbox"), function (index, value)
    {

        $(this).prop('disabled', true);

    });

    $.each($(padre).find("textarea"), function (index, value)
    {

        $(this).html('');

    });




}


//Devuelve un json asociativo pasandole los parametros serializados
function DevuelveParametrosJSON(param)
{


    var json = new Array();


    if (param.length > 0)
    {

        var arr = param.split('&');
        var myArray = new Object(); // creamos un objeto

        $.each(arr, function (index, value)
        {

            var aux = value.split("=");

            if (aux[1] != "" && aux[1] != undefined)
                myArray[aux[0]] = aux[1];
            if (aux[0] != "" && aux[1] == "" && aux[1] != undefined)
                myArray[aux[0]] = aux[1];

        });

        var otroArray = jQuery.makeArray(myArray);

        var arr = JSON.stringify(otroArray);

    }



    return arr;
}


function Info(mensaje)
{
    toastr.info(mensaje);
}

function Notifica(mensaje)
{
    toastr.success(mensaje);

}

function Error(mensaje)
{
    if (mensaje != undefined)
    {
        if (mensaje.length > 3)
        {

            if (mensaje.indexOf('Google Charts') >= 0)
            {

            }
            else
            {

                toastr.error(mensaje);
            }
        }
    }

}

function Alerta(mensaje)
{

    toastr.warning(mensaje);


}

//Validar password
function validatePassword(password)
{
    var error = "";
    var sigue = true;

    if (password.length < 4)
    {
        error = "Tu contrase�a debe tener minimo 4 caracteres";
        sigue = false;
    }
    if (password.search(/[a-z]/i) < 0 && sigue)
    {
        error = "Tu contrase�a debe contener al menos una letra";
        sigue = false;
    }
    if (password.search(/[0-9]/) < 0 && sigue)
    {
        error = "Tu contrase�a debe contener al menos un numero";
        sigue = false;
    }
    if (error.length > 0)
    {
        return error;
    }

    return true;
}



function validateEmail(email)
{


    var pattern = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,8})+$/;

    if (email.match(pattern))
    {

        return true;
    }
    else
    {
        return false;
    }


}

function validateTelefono(telefono)
{


    return true;


}


function validateDNI(dni)
{

    var letras = ['T', 'R', 'W', 'A', 'G', 'M', 'Y', 'F', 'P', 'D', 'X', 'B', 'N', 'J', 'Z', 'S', 'Q', 'V', 'H', 'L', 'C', 'K', 'E', 'T'];
    retorno = true;

    if (!(/^\d{8}[A-Z]$/.test(dni)))
    {
        retorno = false;
    }

    if (dni.length < 8)
    {
        retorno = false;
    }
    else
    {
        if (dni.charAt(8) != letras[(dni.substring(0, 8)) % 23])
        {
            retorno = false;
        }
    }
    return retorno;

}


function isNormalInteger(str)
{
    return /^\+?(0|[1-9]\d*)$/.test(str);
}



//funcion objeto input image check 3 opciones

function Check(obj)
{

    switch (obj.value)
    {

        case 0:
        case "0":
            obj.value = 1;
            obj.src = "/assets/global/img/check1.png";
            break;

        case 1:
        case "1":
            obj.value = 2;
            obj.src = "/assets/global/img/check2.png";
            break;

        case 2:
        case "2":
            obj.value = 0;
            obj.src = "/assets/global/img/check0.png";
            break;


    }

}


/**
 * Number.prototype.format(n, x, s, c)
 *
 * @param integer n: length of decimal
 * @param integer x: length of whole part
 * @param mixed   s: sections delimiter
 * @param mixed   c: decimal delimiter
 */
NumberFormat = function (num, n, x, s, c)
{
    var re = '\\d(?=(\\d{' + (x || 3) + '})+' + (n > 0 ? '\\D' : '$') + ')',
            num = num.toFixed(Math.max(0, ~~n));

    return (c ? num.replace('.', c) : num).replace(new RegExp(re, 'g'), '$&' + (s || ','));
}

function beep()
{
    var snd = new Audio("data:audio/wav;base64,//uQRAAAAWMSLwUIYAAsYkXgoQwAEaYLWfkWgAI0wWs/ItAAAGDgYtAgAyN+QWaAAihwMWm4G8QQRDiMcCBcH3Cc+CDv/7xA4Tvh9Rz/y8QADBwMWgQAZG/ILNAARQ4GLTcDeIIIhxGOBAuD7hOfBB3/94gcJ3w+o5/5eIAIAAAVwWgQAVQ2ORaIQwEMAJiDg95G4nQL7mQVWI6GwRcfsZAcsKkJvxgxEjzFUgfHoSQ9Qq7KNwqHwuB13MA4a1q/DmBrHgPcmjiGoh//EwC5nGPEmS4RcfkVKOhJf+WOgoxJclFz3kgn//dBA+ya1GhurNn8zb//9NNutNuhz31f////9vt///z+IdAEAAAK4LQIAKobHItEIYCGAExBwe8jcToF9zIKrEdDYIuP2MgOWFSE34wYiR5iqQPj0JIeoVdlG4VD4XA67mAcNa1fhzA1jwHuTRxDUQ//iYBczjHiTJcIuPyKlHQkv/LHQUYkuSi57yQT//uggfZNajQ3Vmz+Zt//+mm3Wm3Q576v////+32///5/EOgAAADVghQAAAAA//uQZAUAB1WI0PZugAAAAAoQwAAAEk3nRd2qAAAAACiDgAAAAAAABCqEEQRLCgwpBGMlJkIz8jKhGvj4k6jzRnqasNKIeoh5gI7BJaC1A1AoNBjJgbyApVS4IDlZgDU5WUAxEKDNmmALHzZp0Fkz1FMTmGFl1FMEyodIavcCAUHDWrKAIA4aa2oCgILEBupZgHvAhEBcZ6joQBxS76AgccrFlczBvKLC0QI2cBoCFvfTDAo7eoOQInqDPBtvrDEZBNYN5xwNwxQRfw8ZQ5wQVLvO8OYU+mHvFLlDh05Mdg7BT6YrRPpCBznMB2r//xKJjyyOh+cImr2/4doscwD6neZjuZR4AgAABYAAAABy1xcdQtxYBYYZdifkUDgzzXaXn98Z0oi9ILU5mBjFANmRwlVJ3/6jYDAmxaiDG3/6xjQQCCKkRb/6kg/wW+kSJ5//rLobkLSiKmqP/0ikJuDaSaSf/6JiLYLEYnW/+kXg1WRVJL/9EmQ1YZIsv/6Qzwy5qk7/+tEU0nkls3/zIUMPKNX/6yZLf+kFgAfgGyLFAUwY//uQZAUABcd5UiNPVXAAAApAAAAAE0VZQKw9ISAAACgAAAAAVQIygIElVrFkBS+Jhi+EAuu+lKAkYUEIsmEAEoMeDmCETMvfSHTGkF5RWH7kz/ESHWPAq/kcCRhqBtMdokPdM7vil7RG98A2sc7zO6ZvTdM7pmOUAZTnJW+NXxqmd41dqJ6mLTXxrPpnV8avaIf5SvL7pndPvPpndJR9Kuu8fePvuiuhorgWjp7Mf/PRjxcFCPDkW31srioCExivv9lcwKEaHsf/7ow2Fl1T/9RkXgEhYElAoCLFtMArxwivDJJ+bR1HTKJdlEoTELCIqgEwVGSQ+hIm0NbK8WXcTEI0UPoa2NbG4y2K00JEWbZavJXkYaqo9CRHS55FcZTjKEk3NKoCYUnSQ0rWxrZbFKbKIhOKPZe1cJKzZSaQrIyULHDZmV5K4xySsDRKWOruanGtjLJXFEmwaIbDLX0hIPBUQPVFVkQkDoUNfSoDgQGKPekoxeGzA4DUvnn4bxzcZrtJyipKfPNy5w+9lnXwgqsiyHNeSVpemw4bWb9psYeq//uQZBoABQt4yMVxYAIAAAkQoAAAHvYpL5m6AAgAACXDAAAAD59jblTirQe9upFsmZbpMudy7Lz1X1DYsxOOSWpfPqNX2WqktK0DMvuGwlbNj44TleLPQ+Gsfb+GOWOKJoIrWb3cIMeeON6lz2umTqMXV8Mj30yWPpjoSa9ujK8SyeJP5y5mOW1D6hvLepeveEAEDo0mgCRClOEgANv3B9a6fikgUSu/DmAMATrGx7nng5p5iimPNZsfQLYB2sDLIkzRKZOHGAaUyDcpFBSLG9MCQALgAIgQs2YunOszLSAyQYPVC2YdGGeHD2dTdJk1pAHGAWDjnkcLKFymS3RQZTInzySoBwMG0QueC3gMsCEYxUqlrcxK6k1LQQcsmyYeQPdC2YfuGPASCBkcVMQQqpVJshui1tkXQJQV0OXGAZMXSOEEBRirXbVRQW7ugq7IM7rPWSZyDlM3IuNEkxzCOJ0ny2ThNkyRai1b6ev//3dzNGzNb//4uAvHT5sURcZCFcuKLhOFs8mLAAEAt4UWAAIABAAAAAB4qbHo0tIjVkUU//uQZAwABfSFz3ZqQAAAAAngwAAAE1HjMp2qAAAAACZDgAAAD5UkTE1UgZEUExqYynN1qZvqIOREEFmBcJQkwdxiFtw0qEOkGYfRDifBui9MQg4QAHAqWtAWHoCxu1Yf4VfWLPIM2mHDFsbQEVGwyqQoQcwnfHeIkNt9YnkiaS1oizycqJrx4KOQjahZxWbcZgztj2c49nKmkId44S71j0c8eV9yDK6uPRzx5X18eDvjvQ6yKo9ZSS6l//8elePK/Lf//IInrOF/FvDoADYAGBMGb7FtErm5MXMlmPAJQVgWta7Zx2go+8xJ0UiCb8LHHdftWyLJE0QIAIsI+UbXu67dZMjmgDGCGl1H+vpF4NSDckSIkk7Vd+sxEhBQMRU8j/12UIRhzSaUdQ+rQU5kGeFxm+hb1oh6pWWmv3uvmReDl0UnvtapVaIzo1jZbf/pD6ElLqSX+rUmOQNpJFa/r+sa4e/pBlAABoAAAAA3CUgShLdGIxsY7AUABPRrgCABdDuQ5GC7DqPQCgbbJUAoRSUj+NIEig0YfyWUho1VBBBA//uQZB4ABZx5zfMakeAAAAmwAAAAF5F3P0w9GtAAACfAAAAAwLhMDmAYWMgVEG1U0FIGCBgXBXAtfMH10000EEEEEECUBYln03TTTdNBDZopopYvrTTdNa325mImNg3TTPV9q3pmY0xoO6bv3r00y+IDGid/9aaaZTGMuj9mpu9Mpio1dXrr5HERTZSmqU36A3CumzN/9Robv/Xx4v9ijkSRSNLQhAWumap82WRSBUqXStV/YcS+XVLnSS+WLDroqArFkMEsAS+eWmrUzrO0oEmE40RlMZ5+ODIkAyKAGUwZ3mVKmcamcJnMW26MRPgUw6j+LkhyHGVGYjSUUKNpuJUQoOIAyDvEyG8S5yfK6dhZc0Tx1KI/gviKL6qvvFs1+bWtaz58uUNnryq6kt5RzOCkPWlVqVX2a/EEBUdU1KrXLf40GoiiFXK///qpoiDXrOgqDR38JB0bw7SoL+ZB9o1RCkQjQ2CBYZKd/+VJxZRRZlqSkKiws0WFxUyCwsKiMy7hUVFhIaCrNQsKkTIsLivwKKigsj8XYlwt/WKi2N4d//uQRCSAAjURNIHpMZBGYiaQPSYyAAABLAAAAAAAACWAAAAApUF/Mg+0aohSIRobBAsMlO//Kk4soosy1JSFRYWaLC4qZBYWFRGZdwqKiwkNBVmoWFSJkWFxX4FFRQWR+LsS4W/rFRb/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////VEFHAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAU291bmRib3kuZGUAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAMjAwNGh0dHA6Ly93d3cuc291bmRib3kuZGUAAAAAAAAAACU=");
    snd.play();
}



function mostrarModal(object)
{
    var C_maestro = new Maestro(object);
}



//pasar los datos de un formulario a un objeto JSON --> $("form").serializeFormJSON();
(function ($)
{
    $.fn.serializeFormJSON = function ()
    {

        var o = {};
        var a = this.serializeArray();
        $.each(a, function ()
        {
            if (o[this.name])
            {
                if (!o[this.name].push)
                {
                    o[this.name] = [o[this.name]];
                }
                o[this.name].push(this.value || '');
            }
            else
            {
                o[this.name] = this.value || '';
            }
        });
        return o;
    };
})(jQuery);


//devuelve un numero aleatorio asegurandose que no hayan duplicados
function getRandomNum(length, table, column)
{
    var numero = "";
    $.ajax({
        url: "/Fichar/getRandomNum/" + length + "/" + table + "/" + column,
        type: "post",
        async: false,
        success: function (response)
        {
            var res = JSON.parse(response);
            numero = res.clave;
        },

        error: function (response)
        {

        }
    });

    return numero;
}

//funciones para las fechas

//conviernte la fecha de formato de base de datos (YYYY-MM-DD) a (DD/MM/YYYY)
function convertirFechaFromDB(fecha)
{
    return moment(fecha).format("DD/MM/YYYY");
}

//conviernte la fecha de formato de base de datos (YYYY-MM-DD) a (DD/MM/YYYY)
function convertirFechaToDB(fecha)
{
    return moment(fecha).format("YYYY-MM-DD");
}

//devuelve el nombre del dia de la semana. 1 = lunes, 7 = domingo -- date("N")
function dayName(day)
{

    if (day < 1 || day > 7)
        return "undefined";

    var days = ["lunes", "martes", "miercoles", "jueves", "viernes", "s�bado", "domingo"];

    return days[day - 1];
}


//devuelve el nombre del mes. 1 = enero, 12 = diciembre -- date("m");
function monthName(month)
{

    if (month < 1 || month > 12)
        return "undefined";

    var months = ["enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"];
    return months[month - 1];
}

function dameColorLegible(hex, colorNegro, colorBlanco)
{ //Recibe de parametro un array con R-G-B ej: [122,122,133]


    if (colorNegro == undefined)
    {

        colorNegro = "#000";

    }

    if (colorBlanco == undefined)
    {

        colorBlanco = "white";

    }

    var colorFondo = hexToRgb(hex);

    var colorFondoRed = colorFondo[0].replace(" ", "");
    var colorFondoGreen = colorFondo[1].replace(" ", "");
    var colorFondoBlue = colorFondo[2].replace(" ", "");

    var colorFondoFinal = 0;


    var a = 1 - (0.299 * parseInt(colorFondoRed) + 0.587 * parseInt(colorFondoGreen) + 0.114 * parseInt(colorFondoBlue)) / 255;

    if (a < 0.48)
    {
        colorFondoFinal = colorNegro;
    }
    else
    {
        colorFondoFinal = colorBlanco;
    }
    return colorFondoFinal;

}

function hexToRgb(hex)
{
    var arrayRGB = new Array();
    if (hex.substr(0, 1) == "#")
    {

        hex = hex.substr(1);
    }

    var bigint = parseInt(hex, 16);
    var r = (bigint >> 16) & 255;
    var g = (bigint >> 8) & 255;
    var b = bigint & 255;
    arrayRGB.push(r + "");
    arrayRGB.push(g + "");
    arrayRGB.push(b + "");
    return arrayRGB;
}

function gira_fecha(fecha, hora)
{


    var devolver = "";

    var error = false;

    if (fecha != null && fecha != undefined)
    {

        var arrayFecha = new Array();
        var arrayFechaHora = new Array();

        if (hora != undefined && hora)
        {



            if (fecha.indexOf(" ") != "-1")
            {

                arrayFechaHora = fecha.split(" ");

                fecha = arrayFechaHora[0];

            }

        }

        if (fecha.indexOf("/") != "-1")
        {

            arrayFecha = fecha.split("/");

        }
        else if (fecha.indexOf("-") != "-1")
        {

            arrayFecha = fecha.split("-");

        }
        else
        {

            error = true;

        }

        if (!error)
        {

            var parteHora = "";

            if (arrayFechaHora[1] != undefined)
            {

                parteHora = " " + arrayFechaHora[1];

            }
            devolver = arrayFecha[2] + "/" + arrayFecha[1] + "/" + arrayFecha[0] + parteHora;


        }
    }

    return devolver;
}

function validaEmail(email)
{

    var regExpEmail = /^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/;


    return regExpEmail.test(email)

}

function formatoLetraToSeconds(formato)
{

    var tiempo = 0;

    if (formato != 0)
    {

        formato = formato.replace("d", "");
        formato = formato.replace("h", "");
        formato = formato.replace("h", "");

        var arrayFormato = formato.split(" ");

        tiempo = (parseInt(arrayFormato[0]) * 86400) + (parseInt(arrayFormato[1]) * 3600) + (parseInt(arrayFormato[2]) * 60);

    }


    return tiempo;


}

function secondsToFormatoLetra(segundos)
{

    var cadena = 0;

    var negativo = false;

    if (!isNaN(segundos))
    {

        if (segundos < 0)
        {

            segundos = (-1) * segundos;
            negativo = true;
        }

        var d = Math.floor(segundos / 86400);
        var h = Math.floor(segundos % 86400 / 3600);
        var m = Math.floor(segundos % 86400 % 3600 / 60);
        //$s = floor($segundos % 86400 % 3600 % 60);

        if (!negativo)
        {

            cadena = d + "d ";
        }
        else
        {

            cadena = "-" + d + "d ";
        }


        cadena += h + "h " + m + "'";

    }
    return cadena;


}

function resetFormularios(idForm, noResetHiddens)
{

    $(idForm)[0].reset();

    if (noResetHiddens !== true)
    {

        $(idForm + " input[type=hidden]").val('');

    }

    $(idForm + " .selectpickerP").selectpicker("refresh");
    $(idForm + " textarea").text("");
    $(idForm + " .tagsinputP").tagsinput("removeAll");
    $(idForm + " .iCheckP").prop("checked", true);
    $(idForm + " .iCheckP").iCheck("toggle");


}


function recargaVariablesInv()
{

    $.ajax({
        type: "POST",
        url: "/variables/devuelveVariablesInv",
        processData: false,
        contentType: false,
        beforeSend: function ()
        {

            showLoader();

        },
        success: function (data)
        {
            hideLoader();
            var json = JSON.parse(data);

            $("#atributosFamilia").empty();

            if (json.length > 0)
            {

                for (var i in json)
                {

                    var option = $("<option value='" + json[i].id + "'>" + json[i].nombre + "</option>");

                    option.appendTo($("#atributosFamilia"));

                }

            }

            $("#atributosFamilia").selectpicker("refresh");
            $("#atributosFamilia").change();


        }, error: function ()
        {
            Error("Se ha producido un error interno");
            hideLoader();
        }
    });



}

function dameStyleDesdeDireccion(direccion)
{

    var fromStyle = "";
    var toStyle = "";

    var slideFromTop = {"background-position": "50% 0%", "background-size": "100% 0%"};
    var slideFromBottom = {"background-position": "50% 100%", "background-size": "100% 0%"};
    var slideFromLeft = {"background-position": "100% 50%", "background-size": "0% 100%"};
    var slideFromRight = {"background-position": "0% 50%", "background-size": "0% 100%"};
    var slideTop = {"background-size": "100%"};
    var slideLeft = {"background-size": "100%"};

    switch (direccion)
    {
        case 0:
            // from top
            fromStyle = slideFromTop
            toStyle = slideTop;
            break;
        case 1:
            // from right
            fromStyle = slideFromLeft;
            toStyle = slideLeft;
            break;
        case 2:
            // from bottom
            fromStyle = slideFromBottom;
            toStyle = slideTop;
            break;
        case 3:
            // from left
            fromStyle = slideFromRight;
            toStyle = slideLeft;
            break;
    }


    return {from: fromStyle, to: toStyle};


}


function getCurrentRotation(elemento)
{
    var tr = $(elemento).css("-webkit-transform") ||
            $(elemento).css("-moz-transform") ||
            $(elemento).css("-ms-transform") ||
            $(elemento).css("-o-transform") ||
            $(elemento).css("transform");

    if (tr !== "none")
    {
        console.log('Matrix: ' + tr);

        var values = tr.split('(')[1];
        values = values.split(')')[0];
        values = values.split(',');
        var a = values[0];
        var b = values[1];
        var c = values[2];
        var d = values[3];

        var scale = Math.sqrt(a * a + b * b);

        // First option, don't check for negative result
        // Second, check for the negative result
        /** /
         var radians = Math.atan2(b, a);
         var angle = Math.round( radians * (180/Math.PI));
         /*/
        var radians = Math.atan2(b, a);
        if (radians < 0)
        {
            radians += (2 * Math.PI);
        }
        var angle = Math.round(radians * (180 / Math.PI));
        /**/

    }
    else
    {
        var angle = 0;
    }

    return angle;

}

/* para seleccionar todas las opciones en un select del tipo select2, project */
function selTodosSelect2(obj)
{

    var select = $(obj).parent().find("select");

    if ($(obj).is(':checked'))
    {
        var options = $(select).find("option");

        $.each(options, function ()
        {

            if ($(this).val() > 0)
                $(this).prop("selected", "selected");
        });

        $(select).trigger("change");
    }
    else
    {

        $(select).val(null).trigger("change");
    }

}

function esJSON(str)
{
    try
    {
        var json = JSON.parse(str);
        return (typeof json === 'object');
    }
    catch (e)
    {
        return false;
    }
}

function cargaDatosEnModal(href, target)
{

    $.ajax({
        type: "POST",
        url: href,
        beforeSend: function ()
        {

            showLoader();

        },
        success: function (response)
        {

            $(target + " .modal-content").html(response);

            $(target).trigger("loaded.modalP");

            $(target).modal();

            hideLoader();




        }, error: function ()
        {
            Error("Se ha producido un error");
            hideLoader();
        }
    });


}

function getUrlParameter(sParam) {
    var sPageURL = window.location.search.substring(1),
        sURLVariables = sPageURL.split('&'),
        sParameterName,
        i;

    for (i = 0; i < sURLVariables.length; i++) {
        sParameterName = sURLVariables[i].split('=');

        if (sParameterName[0] === sParam) {
            return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
        }
    }
};

// Expresion regular que solo permite letras y n�meros
function ValidarNumerosLetrasExpReg(valor) {
	
	
	re = new RegExp("^[A-Za-z0-9\d.@_\-]+$");

	if ( valor.match(re) )
		return true;  
	else 
		return false;
}

$(document).on("click", ".modalP", function (e)
{

    var href = $(this).attr("href");
    var target = $(this).data("target");

    e.preventDefault();

    cargaDatosEnModal(href,target);

});

function seleccionaPlantilla(valor){
    $("#input_plantillaFactura").val(valor);

    for(i=1;i<3;i++){
        valorAux_foto="fotoPlantillaFactura"+i;
        valorAux_plantilla="plantillaFactura"+i;
        document.getElementById(valorAux_foto).style="border: none";
        document.getElementById(valorAux_plantilla).checked = false;
    }
    plantillaSeleccionada="plantillaFactura"+valor;
    fotoPlantillaFactura="fotoPlantillaFactura"+valor;
    document.getElementById(fotoPlantillaFactura).style="border: 1px solid #000";
    document.getElementById(plantillaSeleccionada).checked = true;
}
