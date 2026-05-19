if (typeof swal == "function")
{

    swal.setDefaults({closeOnClickOutside: false});

}

$(document).on("click", ".modalP", function (e)
{

    var href = $(this).attr("href");
    var target = $(this).data("target");

    e.preventDefault();

    cargaDatosEnModal(href,target);

});


var plugins = function ()
{


    var selectpickers = function ()
    {
        if ($().selectpicker != undefined)
        {

            $(".selectpickerP").each(function (i, elemento)
            {

                var opciones = {

                    size: 5,
                    noneSelectedText: 'Seleccionar',
                    container: "body",
                    actionsBox: false,
                    liveSearch: true,
                    dropupAuto: true,
                    selectedTextFormat: 'count>2'

                };

                if ($(elemento).data("actionsbox") != undefined)
                {

                    opciones.actionsBox = $(elemento).data("actionsBox");

                }

                if ($(elemento).data("livesearch") != undefined)
                {

                    opciones.liveSearch = $(elemento).data("liveSearch");

                }

                if ($(elemento).data("dropupauto") != undefined)
                {

                    opciones.dropupAuto = $(elemento).data("dropupAuto");

                }

                if ($(elemento).data("container") != undefined)
                {

                    opciones.container = $(elemento).data("container");

                }

                $(elemento).selectpicker(opciones);

            });



            $(".selectpicker_modal").each(function (i, elemento) {

                var opciones = {

                    size: 5,
                    noneSelectedText: 'Seleccionar',
                    actionsBox: false,
                    liveSearch: true,
                    dropupAuto: false,
                    selectedTextFormat: 'count>2'       

                };

                if ($(elemento).data("actionsbox") != undefined) {
                   
                        opciones.actionsBox=true;
                   
                    
                }

                if ($(elemento).data("livesearch") != undefined) {

                    opciones.liveSearch = $(elemento).data("liveSearch");

                }

                if ($(elemento).data("dropupauto") != undefined) {

                    opciones.dropupAuto = $(elemento).data("dropupAuto");

                }

                if ($(elemento).data("container") != undefined) {

                    opciones.container = $(elemento).data("container");

                }

                $(elemento).selectpicker(opciones);

            });

        


        }

    }

    var icheckboxes = function ()
    {

        $('.iCheckP').iCheck({
            checkboxClass: 'icheckbox_flat-purple',
            radioClass: 'iradio_flat-purple'
        });


    }

    var datepickers = function ()
    {

        $('.datepickerP').each(function (i, elemento)
        {

            var object = {
                rtl: App.isRTL(),
                autoclose: true,
                container: 'body',
                format: 'dd/mm/yyyy',
                todayBtn: "linked",
                endDate: '',
                orientation: 'bottom left',
                maxViewMode: '',
                minViewMode: '',
                startView: '',
                todayHighlight: true,
                language: 'es'


            };

            if ($(elemento).data("enddate") != undefined)
            {

                object.endDate = $(elemento).data("enddate");
            }

            if ($(elemento).data("format") != undefined)
            {

                object.format = $(elemento).data("format");
            }

            if ($(elemento).data("maxviewmode") != undefined)
            {

                object.maxViewMode = $(elemento).data("maxviewmode");
            }

            if ($(elemento).data("minViewMode") != undefined)
            {

                object.minViewMode = $(elemento).data("minViewMode");
            }

            if ($(elemento).data("startview") != undefined)
            {

                object.startView = $(elemento).data("startview");
            }

            if ($(elemento).data("container") != undefined)
            {

                object.container = $(elemento).data("container");
            }

            if ($(elemento).data("orientation") != undefined)
            {

                object.orientation = $(elemento).data("orientation");
            }



            $(elemento).datepicker(object);

        });

        $('.yearpickerP').each(function (i, elemento)
        {


            $(elemento).datepicker({
                rtl: App.isRTL(),
                autoclose: true,
                format: "yyyy",
                viewMode: "years",
                minViewMode: "years",
                language: 'es'
            });

        });



    }

    var daterangepickers = function ()
    {

        $(".daterangepickerP").each(function (i, elemento)
        {
            $(elemento).daterangepicker({
                autoUpdateInput: false,
                ranges: {
                    'Hoy': [moment(), moment()],
                    'Ayer': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Últimos 7 días': [moment().subtract(6, 'days'), moment()],
                    'Últimos 30 días': [moment().subtract(29, 'days'), moment()],
                    'Este mes': [moment().startOf('month'), moment().endOf('month')],
                    'Último mes': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                },
                format: "DD/MM/YYYY",
                "locale": {
                    "format": "DD/MM/YYYY",
                    "separator": " - ",
                    "applyLabel": "Aceptar",
                    "cancelLabel": "Cancelar",
                    "fromLabel": "DE",
                    "toLabel": "HASTA",
                    "customRangeLabel": "Elegir rango",
                    "daysOfWeek": [
                        "Dom",
                        "Lun",
                        "Mar",
                        "Mie",
                        "Jue",
                        "Vie",
                        "Sáb"
                    ],
                    "monthNames": [
                        "Enero",
                        "Febrero",
                        "Marzo",
                        "Abril",
                        "Mayo",
                        "Junio",
                        "Julio",
                        "Agosto",
                        "Septiembre",
                        "Octubre",
                        "Noviembre",
                        "Diciembre"
                    ],
                    "firstDay": 1
                }

            });

            $(elemento).on('apply.daterangepicker', function (ev, picker)
            {

                $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
            });

            $(elemento).on('cancel.daterangepicker', function (ev, picker)
            {
                $(this).val('');
            });


        });


    };

    var timepickers = function ()
    {

        if ($().timepicker != undefined)
        {

            var object = {

                minuteStep: 1,
                template: false,
                appendWidgetTo: 'body',
                showMeridian: false,
                defaultTime: false

            };

            $(".timepickerP").each(function (i, elemento)
            {

                if ($(this).data("minutestep") != undefined)
                {

                    object.minuteStep = $(this).data("minutestep");

                }

                if ($(this).data("template") != undefined)
                {

                    object.template = $(this).data("template");

                }

                if ($(this).data("appendwidgetto") != undefined)
                {

                    object.appendWidgetTo = $(this).data("appendwidgetto");

                }

                if ($(this).data("showmeridian") != undefined)
                {

                    object.showMeridian = $(this).data("showmeridian");

                }

                if ($(this).data("defaulttime") != undefined)
                {

                    object.defaultTime = $(this).data("defaulttime");

                }
                
                if ($(this).data("showseconds") != undefined)
                {

                    object.showSeconds = $(this).data("showseconds");

                }


                $(elemento).timepicker(object);

            });

        }

    };

    var touchspins = function ()
    {

        $('.touchspin').TouchSpin({
            min: 0,
            max: 9999999999999999,
            step: 1,
        });

    }



    var touchspinsDec = function ()
    {

        if ($().TouchSpin != undefined)
        {

            $(".touchspinDec").each(function (i, elemento)
            {
                var min = 0;
                var max = 9999999999999999;

                if ($(elemento).data("min") != undefined)
                {

                    min = $(elemento).data("min");

                }

                $(elemento).TouchSpin({
                    min: min,
                    max: max,
                    decimals: 2,
                    boostat: 5,
                    maxboostedstep: 10,
                    decimals: 2,
                    step: 0.01,
                });


            });



        }

    }

    var tooltips = function ()
    {

        $(".infoTooltip").tooltipster({
            theme: 'tooltipster-borderless',
            contentAsHTML: true,
            debug: false

        });

        $(".infoTooltip_der").tooltipster({
            theme: 'tooltipster-borderless',
            contentAsHTML: true,
            debug: false,
            side: "right"

        });

    }

    var colorpickers = function ()
    {

        $(".colorpickerP").minicolors({
            control: $(this).attr('data-control') || 'hue',
            defaultValue: $(this).attr('data-defaultValue') || '',
            inline: $(this).attr('data-inline') === 'true',
            letterCase: $(this).attr('data-letterCase') || 'lowercase',
            opacity: $(this).attr('data-opacity'),
            position: $(this).attr('data-position') || 'bottom left',
            change: function (hex, opacity)
            {
                if (!hex)
                    return;
                if (opacity)
                    hex += ', ' + opacity;
                if (typeof console === 'object')
                {
                    console.log(hex);
                }
            },
            theme: 'bootstrap'
        });




    }

    var tagsInput = function ()
    {


        $(".tagsinputP").tagsinput({

            trimValue: true

        });

    }

    var barraProgreso = function ()
    {

        $(".barraRelleno").each(function ()
        {

            var porcentaje = $(this).data("porcentaje");

            var _this = $(this);

            var left = 0;

            if (porcentaje > 100)
            {

                porcentaje = 100;

            }

            setTimeout(function ()
            {

                $(_this).css("width", porcentaje + "%");



                if (porcentaje != "0")
                {

                    left = (porcentaje - 2);

                }
                else
                {

                    left = porcentaje;

                }

                $(_this).parents(".contenedorProgreso").find(".labelProgreso").css("left", left + "%");


            }, 500);



        });

    }

    var fileInputs = function ()
    {


        if ($().fileinput != undefined)
        {


            $(".fileinputP").each(function(i,elemento)
            {

                var options = {

                    language: "es",
                    theme: "explorer-fa",
                    showUpload: false,
                    browseOnZoneClick: true,
                    dropZoneEnabled: true,
                    browseClass: "btn green",
                    previewFileIcon: '<i class="fa fa-file"></i>',
                    preferIconicPreview: true, // this will force thumbnails to display icons for following file extensions
                    previewFileIconSettings: {// configure your icon file extensions
                        'doc': '<i class="fa fa-file-word-o text-primary"></i>',
                        'xls': '<i class="fa fa-file-excel-o text-success"></i>',
                        'ppt': '<i class="fa fa-file-powerpoint-o text-danger"></i>',
                        'pdf': '<i class="fa fa-file-pdf-o text-danger"></i>',
                        'zip': '<i class="fa fa-file-archive-o text-muted"></i>',
                        'htm': '<i class="fa fa-file-code-o text-info"></i>',
                        'txt': '<i class="fa fa-file-text-o text-info"></i>',
                        'mov': '<i class="fa fa-file-movie-o text-warning"></i>',
                        'mp3': '<i class="fa fa-file-audio-o text-warning"></i>',
                        // note for these file types below no extension determination logic 
                        // has been configured (the keys itself will be used as extensions)
                        /*'jpg': '<i class="fa fa-file-photo-o text-danger"></i>',
                         'gif': '<i class="fa fa-file-photo-o text-muted"></i>',
                         'png': '<i class="fa fa-file-photo-o text-primary"></i>'*/
                    },
                    previewFileExtSettings: {// configure the logic for determining icon file extensions
                        'doc': function (ext)
                        {
                            return ext.match(/(doc|docx)$/i);
                        },
                        'png': function (ext)
                        {
                            return ext.match(/(png)$/i);
                        },
                        'jpg': function (ext)
                        {
                            return ext.match(/(jpg)$/i);
                        },
                        'gif': function (ext)
                        {
                            return ext.match(/(gif)$/i);
                        },
                        'xls': function (ext)
                        {
                            return ext.match(/(xls|xlsx)$/i);
                        },
                        'pdf': function (ext)
                        {
                            return ext.match(/(pdf)$/i);
                        },
                        'ppt': function (ext)
                        {
                            return ext.match(/(ppt|pptx)$/i);
                        },
                        'zip': function (ext)
                        {
                            return ext.match(/(zip|rar|tar|gzip|gz|7z)$/i);
                        },
                        'htm': function (ext)
                        {
                            return ext.match(/(htm|html)$/i);
                        },
                        'txt': function (ext)
                        {
                            return ext.match(/(txt|ini|csv|java|php|js|css)$/i);
                        },
                        'mov': function (ext)
                        {
                            return ext.match(/(avi|mpg|mkv|mov|mp4|3gp|webm|wmv)$/i);
                        },
                        'mp3': function (ext)
                        {
                            return ext.match(/(mp3|wav)$/i);
                        }
                    }

                }


                if($(elemento).data("allowedfileextensions") != undefined)
                {

                    var datos = $(elemento).data("allowedfileextensions");

                    options.allowedFileExtensions = datos.split(",");

                }

                if($(elemento).data("dropzonetitleclass") != undefined)
                {

                    var dato = $(elemento).data("dropzonetitleclass");

                    options.dropZoneTitleClass = dato;

                }


                $(elemento).fileinput(options);

            });

            
        }

    }

    var fancybox = function ()
    {

        if ($().fancybox != undefined)
        {


            $(".fancyboxP").fancybox({

                buttons: [
                    "zoom",
                    "slideShow",
                    "fullScreen",
                    "download",
                    "thumbs",
                    "rotate",
                    "close"],
                animationEffect: "zoom"

            });



        }




    }


    var mascaras = function ()
    {


        $(".modalDraggable").draggable();


        $(".float_input").keypress(function (e)
        {

            //if the letter is not digit then display error and don't type anything
            if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57))
            {
                //display error message    
                if (e.which == 46)
                    return true;
                else
                    return false;
            }
        });

        $(".number_input").keypress(function (e)
        {

            //if the letter is not digit then display error and don't type anything
            if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57))
            {
                //display error message    

                return false;
            }
        });


        $(".tiempo").keypress(function (e)
        {

            if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57))
            {
                //display error message    
                if (e.which == 58)
                    return true;
                else
                    return false;
            }
        });



        $(".pattern").unbind("change");

        $(".pattern").on("change", function (e)
        {

            var pattern = new RegExp($(this).attr("pattern"));

            var cadena = $(this).val();


            if (pattern.test(cadena))
            {

                if (cadena.indexOf(":") > 0)
                {

                    var minutos = cadena.substring(cadena.indexOf(":") + 1);

                    if (minutos > 59)
                    {

                        $(this).css("background-color", "#ffd68f");
                        $(this).focus();
                        Alerta("Valor no válido <br>Formato: " + $(this).data("formato"));
                    }
                    else
                    {
                        $(this).css("background-color", "#ffffff");
                    }

                }
                else
                {
                    $(this).css("background-color", "#ffffff");
                }


            }
            else
            {
                $(this).css("background-color", "#ffd68f");
                $(this).focus();
                Alerta("Valor no válido <br>Formato: " + $(this).data("formato"));
            }

        });



    }

    var select2 = function ()
    {


        if ($("body").select2 != undefined)
        {

            $('.select2-multiple').select2(
                    {
                        allowClear: true,
                        placeholder: "Seleccionar"

                    }
            );

            $.fn.select2.defaults.set('language', 'es');
        }
    }

    var tablasP = function ()
    {

        $("table.tableP").each(function (i, elemento)
        {
            var capaFiltro = $('<div class="filtro_tableP" style="display:flex;justify-content:flex-start"></div>');

            var label = $('<label style="font-weight:600">Buscar: </label>');

            var buscador = $('<input type="text" name="buscador_tableP" style="border: 1px solid #e8e8e8;width:250px" class="input-sm"/>');

            buscador.on("keyup", function ()
            {
                var aBuscar = $(this).val().toLowerCase().trim();

                if (aBuscar != "")
                {

                    $(elemento).find("tbody tr").each(function ()
                    {

                        var ocultarFila = true;

                        $(this).find("td").each(function ()
                        {
                            var textoTd = $(this).text().toLowerCase();

                            if (textoTd.indexOf(aBuscar) !== -1)
                            {
                                ocultarFila = false;
                            }


                        });

                        if (ocultarFila)
                        {

                            $(this).hide();

                        }
                        else
                        {
                            $(this).show();

                        }



                    });

                }
                else
                {

                    $(elemento).find("tbody tr").show();

                }


            });

            $(label).append(buscador);

            $(capaFiltro).append(label);

            $(capaFiltro).insertBefore(elemento);


        });


    }


    return{

        init: function ()
        {

            selectpickers();
            icheckboxes();
            datepickers();
            daterangepickers();
            timepickers();
            touchspins();
            touchspinsDec();
            tooltips();
            colorpickers();
            tagsInput();
            barraProgreso();
            fileInputs();
            fancybox();
            mascaras();
            select2();
            tablasP();
        }


    }

}();



