$(document).ready(function() {

	$.ctrl = function(key, callback, args) {
	    var isCtrl = false;
	    $(document).keydown(function(e) {
	        if(!args) args=[]; // IE barks when args is null
	        
	        if(e.ctrlKey) isCtrl = true;
	        if(e.keyCode == key.charCodeAt(0) && isCtrl) {
	            callback.apply(this, args);
	            return false;
	        }
	    }).keyup(function(e) {
	        if(e.ctrlKey) isCtrl = false;
	    });        
	};

	//Bloquear ctrl+u para ver source:view

	$.ctrl('U', function() {
		return false;
	});

	//Bloquear ctrl+s para guardar el html
	$.ctrl('S', function() {
		return false;
	});

	//Bloquear ctrl+n para evitar otra ventana
	$.ctrl('N', function() {
		return false;
	});

	//Bloquear ctrl+o para evitar abrir con otra aplicacion
	$.ctrl('O', function() {
		return false;
	});

	//Bloquear ctrl+p para no imprimir
	$.ctrl('P', function() {
		return false;
	});

	//Bloquear ctrl+t para no abrir nueva pestaña
	$.ctrl('T', function() {
		return false;
	});
/* para bloquear cualquier tecla dentro del html
	Reviso cual es el numero con keycode
	si es la que quiero
	le retorno false y estara bloqueada  */
/*
	$("html").keypress(function( e ) {
		if(e.keyCode == 97){
			return false;
		}
//		alert(e.keyCode);
	});
*/

	$('#boton-busqueda').addClass('hide').removeClass('show');
	$("#modificarEmpresa").addClass('hide').removeClass('show');			
	$("#modificarContacto").addClass('hide').removeClass('show');			

	$("#cargoBuscar").attr('disabled', true);			
	$("#organBuscar").attr('disabled', true);			

	$(".mensaje").fadeOut( 6100 );
	/*
	 * Date Format 1.2.3
	 * (c) 2007-2009 Steven Levithan <stevenlevithan.com>
	 * MIT license
	 *
	 * Includes enhancements by Scott Trenda <scott.trenda.net>
	 * and Kris Kowal <cixar.com/~kris.kowal/>
	 *
	 * Accepts a date, a mask, or a date and a mask.
	 * Returns a formatted version of the given date.
	 * The date defaults to the current date/time.
	 * The mask defaults to dateFormat.masks.default.
	 */
	var dateFormat = function () {
	    var token = /d{1,4}|m{1,4}|yy(?:yy)?|([HhMsTt])\1?|[LloSZ]|"[^"]*"|'[^']*'/g,
	        timezone = /\b(?:[PMCEA][SDP]T|(?:Pacific|Mountain|Central|Eastern|Atlantic) (?:Standard|Daylight|Prevailing) Time|(?:GMT|UTC)(?:[-+]\d{4})?)\b/g,
	        timezoneClip = /[^-+\dA-Z]/g,
	        pad = function (val, len) {
	            val = String(val);
	            len = len || 2;
	            while (val.length < len) val = "0" + val;
	            return val;
	        };

	    // Regexes and supporting functions are cached through closure
	    return function (date, mask, utc) {
	        var dF = dateFormat;

	        // You can't provide utc if you skip other args (use the "UTC:" mask prefix)
	        if (arguments.length == 1 && Object.prototype.toString.call(date) == "[object String]" && !/\d/.test(date)) {
	            mask = date;
	            date = undefined;
	        }

	        // Passing date through Date applies Date.parse, if necessary
	        date = date ? new Date(date) : new Date;
	        if (isNaN(date)) throw SyntaxError("invalid date");

	        mask = String(dF.masks[mask] || mask || dF.masks["default"]);

	        // Allow setting the utc argument via the mask
	        if (mask.slice(0, 4) == "UTC:") {
	            mask = mask.slice(4);
	            utc = true;
	        }

	        var _ = utc ? "getUTC" : "get",
	            d = date[_ + "Date"](),
	            D = date[_ + "Day"](),
	            m = date[_ + "Month"](),
	            y = date[_ + "FullYear"](),
	            H = date[_ + "Hours"](),
	            M = date[_ + "Minutes"](),
	            s = date[_ + "Seconds"](),
	            L = date[_ + "Milliseconds"](),
	            o = utc ? 0 : date.getTimezoneOffset(),
	            flags = {
	                d:    d,
	                dd:   pad(d),
	                ddd:  dF.i18n.dayNames[D],
	                dddd: dF.i18n.dayNames[D + 7],
	                m:    m + 1,
	                mm:   pad(m + 1),
	                mmm:  dF.i18n.monthNames[m],
	                mmmm: dF.i18n.monthNames[m + 12],
	                yy:   String(y).slice(2),
	                yyyy: y,
	                h:    H % 12 || 12,
	                hh:   pad(H % 12 || 12),
	                H:    H,
	                HH:   pad(H),
	                M:    M,
	                MM:   pad(M),
	                s:    s,
	                ss:   pad(s),
	                l:    pad(L, 3),
	                L:    pad(L > 99 ? Math.round(L / 10) : L),
	                t:    H < 12 ? "a"  : "p",
	                tt:   H < 12 ? "am" : "pm",
	                T:    H < 12 ? "A"  : "P",
	                TT:   H < 12 ? "AM" : "PM",
	                Z:    utc ? "UTC" : (String(date).match(timezone) || [""]).pop().replace(timezoneClip, ""),
	                o:    (o > 0 ? "-" : "+") + pad(Math.floor(Math.abs(o) / 60) * 100 + Math.abs(o) % 60, 4),
	                S:    ["th", "st", "nd", "rd"][d % 10 > 3 ? 0 : (d % 100 - d % 10 != 10) * d % 10]
	            };

	        return mask.replace(token, function ($0) {
	            return $0 in flags ? flags[$0] : $0.slice(1, $0.length - 1);
	        });
	    };
	}();

	// Some common format strings
	dateFormat.masks = {
	    "default":      "ddd mmm dd yyyy HH:MM:ss",
	    shortDate:      "m/d/yy",
	    mediumDate:     "mmm d, yyyy",
	    longDate:       "mmmm d, yyyy",
	    fullDate:       "dddd, mmmm d, yyyy",
	    shortTime:      "h:MM TT",
	    mediumTime:     "h:MM:ss TT",
	    longTime:       "h:MM:ss TT Z",
	    isoDate:        "yyyy-mm-dd",
	    isoTime:        "HH:MM:ss",
	    isoDateTime:    "yyyy-mm-dd'T'HH:MM:ss",
	    isoUtcDateTime: "UTC:yyyy-mm-dd'T'HH:MM:ss'Z'"
	};

	// Internationalization strings
	dateFormat.i18n = {
	    dayNames: [
	        "Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat",
	        "Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"
	    ],
	    monthNames: [
	        "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec",
	        "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"
	    ]
	};

	// For convenience...
	Date.prototype.format = function (mask, utc) {
	    return dateFormat(this, mask, utc);
	};

	$('#tabla_general').dataTable({
		"lengthMenu": [ 5, 9 ],
		"language": {
			"search": "Buscar:",
			"lengthMenu": "Filas _MENU_ por pagina",
			"zeroRecords": "<p class='text-danger'><strong>Ningun elemento de la busqueda encontrado - Intente con otros datos</strong></p>",
			"info": "Mostrando Pag. _PAGE_ de _PAGES_",
			"infoEmpty": "Documentos no encontrados",
			"infoFiltered": "(Filtrado de un total de _MAX_ Total de documentos)"
		}
	} );

	$('#tabla_galeria').dataTable({
		"lengthMenu": [ 2 ],
		"language": {
			"search": "Buscar:",
			"lengthMenu": "Filas _MENU_ por pagina",
			"zeroRecords": "<p class='text-danger'><strong>Ningun elemento de la busqueda encontrado - Intente con otros datos</strong></p>",
			"info": "Mostrando Pag. _PAGE_ de _PAGES_",
			"infoEmpty": "Documentos no encontrados",
			"infoFiltered": "(Filtrado de un total de _MAX_ Total de documentos)"
		}
	} );


	$("table[name='tabla_documentos']").dataTable( {
		"autoWidth": false,
		"lengthMenu": [ 3, 5 ],

		"language": {
			"search": "Buscar:",
			"lengthMenu": "Filas _MENU_ por pagina",
			"zeroRecords": "<p class='text-danger'><strong>Ningun elemento de la busqueda encontrado - Intente con otros datos</strong></p>",
			"info": "Mostrando Pag. _PAGE_ de _PAGES_",
			"infoEmpty": "Documentos no encontrados",
			"infoFiltered": "(Filtrado de un total de _MAX_ Total de documentos)"
		}
	} );

	var fecha = new Date();
	$(function() {
    	$('#fechaInc').daterangepicker({
			onChange: function() { alert("hello"); },
		    "locale": 
		    { 
		      "format": "DD-MM-YYYY", "separator": "   /   ", "applyLabel": "Seleccionar", "cancelLabel": "Cancelar", "fromLabel": "Desde", "toLabel": "Hasta", "customRangeLabel": "Custom",
		      "daysOfWeek": ["Sa", "Do", "Lu", "Ma", "Mi", "Ju", "Vi" ],
			  "monthNames": ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
		    },
		    "singleDatePicker": true,
		    "startDate": fecha.format("dd-m-yyyy"),
		    "endDate": fecha.format("dd-m-yyyy"),
    		"opens": "rigth",
			"maxDate:": fecha.getFullYear()-(fecha.getMonth() +1)-fecha.getDate(),
		    "dateLimit": { "days": 30 },
		    "showDropdowns": true,
		    "applyClass":  "btn btn-other",
			"linkedCalendars": true,
    	});
	});

	$(function() {
    	$('#fecha_actividad').daterangepicker({
		    "locale": 
		    { 
		      "format": "YYYY-MM-DD", "separator": "   /   ", "applyLabel": "Seleccionar", "cancelLabel": "Cancelar", "fromLabel": "Desde", "toLabel": "Hasta", "customRangeLabel": "Custom",
		      "daysOfWeek": ["Sa", "Do", "Lu", "Ma", "Mi", "Ju", "Vi" ],
			  "monthNames": ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
		    },
		    "singleDatePicker": true,
		    "startDate": fecha.format("yyyy-m-dd"),
		    "endDate": fecha.format("yyyy-m-dd")
		});
	});

	$('#fechaInc').change(function() {
		var fechaSeleccionada = document.getElementById("fechaInc").value;
		var splitDate = fechaSeleccionada.split("   /   ");
		var fechaActual = fecha.format("yyyy-m-dd");
		var mensaje = "";

		var subFecha = fechaActual.split("-");
		$('.fecha_mensaje').remove();
		if( (Date.parse(splitDate[1])) > (Date.parse(fechaActual)) ){
			$('button[name=boton-fecha]').attr('disabled',true);
			mensaje += '<div data-toggle="tooltip" data-placement="bottom" title="No puede buscar fechas superiores a la actual Ej. ('+fechaActual+' y querer consultar '+(parseInt(subFecha[0])+1)+'-'+(parseInt(subFecha[1])+1)+'-'+subFecha[2]+')" class="alert alert-danger fecha_mensaje" role="alert">';
				mensaje += '<strong>Error: </strong>La fecha es mayor a la fecha actual<br>Mas info. pasar por <strong>AQUI</strong>';
			mensaje += '</div>';
		}else if( (Date.parse(splitDate[0])) < (Date.parse("2011-06-15")) ){
			$('button[name=boton-fecha]').attr('disabled',true);
			mensaje += '<div data-toggle="tooltip" data-placement="bottom" title="No puede buscar fechas inferiores al de la creacion de la intranet Ej. (2011-06-01 y querer consultar 2011-03-01)" class="alert alert-danger fecha_mensaje" role="alert">';
				mensaje += '<strong>Error: </strong>La fecha es menor a la del comienzo de la intranet<br>Mas info. pasar por <strong>AQUI</strong>';
			mensaje += '</div>';
		}else{
			$('button[name=boton-fecha]').attr('disabled', false);
			mensaje += '<div data-toggle="tooltip" data-placement="bottom" title="Puede Consultar primero y ultimo del mismo mes o parcial Ej. (Ultima quincena octubre, Primera quincena noviembre => [2015-10-15 hasta 2015-11-15]  )" class="alert alert-info fecha_mensaje" role="alert">';
				mensaje += '<strong>Info : </strong>Coloque un rango de fecha entre 15 o 30 dias para buscar<br>Mas info. pasar por <strong>AQUI</strong>';
			mensaje += '</div>';
		}
		$('#mensajeError').append(mensaje);
	});

	$("body").tooltip({ selector: '[data-toggle="tooltip"]' });

	$('#tipoSueldo').change(function() {
        $('#boton-busqueda').addClass('show').removeClass('hide');
		var tipoSueldo = document.getElementById("tipoSueldo").value;
		if(tipoSueldo == "SB"){
			$("#constanciaTrabajoF").attr("action", "../lib/MPDF57/examples/constancia.php");
	        $('#boton-busqueda').addClass('show').removeClass('hide');
		}else if(tipoSueldo == "SI"){
			$("#constanciaTrabajoF").attr("action", "../lib/MPDF57/examples/constancia_integral.php");
	        $('#boton-busqueda').addClass('show').removeClass('hide');
		}else{
	        $('#boton-busqueda').addClass('hide').removeClass('show');			
		}
	});

	$("button[name='boton-fecha']").click(function() {	
		var value = $(this).val();		
		if(value == "BuscarRecibo"){
	        $('#boton-busqueda').addClass('hide').removeClass('show');				
		}
		var widthBar = $('.progress-bar').css('width');
		if(widthBar != '0px'){
			$('.progress-bar').animate({
				width: "0%"
			}, 2500 );
			$('.progress-bar').animate({
				width: "100%"
			}, 7700 );			
		}else{
			$('.progress-bar').animate({
				width: "100%"
			}, 7600 );			
		}
	});

	$("button[name='boton-fecha']").click(function(){
		var html = "";
		$('.html').remove();
		html += '<iframe name="doc" id="doc" width="100%" height="325px" align="justify" scrolling=yes class="error_list html"></iframe>';
		$('#verDoc').append(html);		
	});



	$("#empresaId").change(function(){
		if($(this).val() != ""){
			$("#botonContacto").attr("value","empresaMostrar");
			document.getElementById("busquedaForm").submit();
		}
	});

	$("#contactoId").change(function(){
		if($(this).val() != ""){
			$("#botonContacto").attr("value","contactoMostrar");
			document.getElementById("busquedaForm").submit();
		}
	});

	$("#modificarUniDepend, #agregarUniDepend").click(function(){
		document.getElementById("formUniDep").submit();
	});

	$("#cancelar").click(function(){
		document.getElementById("cancel").submit();
	});

	$("#cedulaUsuario").change(function(){
		$("#mostrarForm :input").each(function(){
			$(this).val('');
		});
		$("#cedula").val($(this).val());
		if($(this).val() != ""){
			$("#mostrarForm").addClass('show').removeClass('hide');			
		}else{
			$("#mostrarForm").addClass('hide').removeClass('show');			
		}
	});

	$("#funcionario").change(function(){
		if($(this).val() != ""){
			$("#accionA").addClass('show').removeClass('hide');			
		}else{
			$("#accionA").addClass('hide').removeClass('show');			
		}
	});

	$("#agregarUniDepe").click(function(){
		$(this).removeClass("show").addClass("hidden");
		$("#disabledInputs").removeClass("show").addClass("hidden");		
		$("#agregarUniDepend").removeClass("hidden").addClass("show");
		$("#formularioUniDep").attr("disabled",false);
		$("#cancelar").removeClass("hidden").addClass("show");
		$('#formUniDep :input').val('');
		$("#zona").selectpicker('refresh');
		$("#dependencia").selectpicker('refresh');
		$("#accion").val("agregarUnidadDependencia");
		$("#panelFuncionarios").removeClass("show").addClass("hidden");		
	});

	$("#disabledInputs").click(function(){
		$(this).removeClass("show").addClass("hidden");
		$("#agregarUniDepe").removeClass("show").addClass("hidden");
		$("#modificarUniDepend").removeClass("hidden").addClass("show");		
		$("#agregarUniDepend").removeClass("show").addClass("hidden");		
		$("#cancelar").removeClass("hidden").addClass("show");
		$("#formularioUniDep").attr("disabled",false);
		$("#accion").val("modificarUnidadDependencia");
	});

	$("#desactivarFieldEmpresa").click(function(){
		$("#fieldEmpresa").attr("disabled",false);
		$("#desactivarFieldEmpresa").addClass('hide').removeClass('show');			
		$("#modificarEmpresa").addClass('show').removeClass('hide');			
		$("#agregarContacto").addClass('hide').removeClass('show');			
	});

	$("#desactivarFieldContacto").click(function(){
		$("#fieldContacto").attr("disabled",false);
		$("#desactivarFieldContacto").addClass('hide').removeClass('show');			
		$("#modificarContacto").addClass('show').removeClass('hide');			
		$("#agregarContacto").addClass('hide').removeClass('show');			
	});

	$("#telefono_1").mask("99999999999",{completed:function(){  }});
	$("#telefono_2").mask("99999999999",{completed:function(){  }});
	$("#telefono_3").mask("99999999999",{completed:function(){  }});
	$("#fax").mask("99999999999",{completed:function(){  }});


    $("#claveUsuario").focus(function(){
		$("#eye").removeClass('fa-eye-slash').addClass('fa-eye');		
		$("#eye").addClass('text-success').removeClass('text-danger');

		$("#key").addClass('text-success').removeClass('text-danger');
		$("#key").addClass('fa-unlock').removeClass('fa-lock');
        this.type = "text";
    }).blur(function(){
		$("#eye").removeClass('fa-eye').addClass('fa-eye-slash');
		$("#eye").addClass('text-danger').removeClass('text-success');

		$("#key").addClass('fa-lock').removeClass('fa-unlock');
		$("#key").addClass('text-danger').removeClass('text-success');
        this.type = "password";
    })   

	$("#guardarModificacion").click(function(){
		document.getElementById("formGuardar").submit();
	});

	$('input[name="opcionBusqueda"]').change(function(){
		 $('#cedulaDesde').selectpicker('setStyle', 'btn-success','remove');
		 $('#cedulaHasta').selectpicker('setStyle', 'btn-success','remove');
		 $('#cargo').selectpicker('setStyle', 'btn-success','remove');
		 $('#nivelOrg').selectpicker('setStyle', 'btn-success','remove');

		 $('#cedulaDesde').selectpicker('setStyle', 'btn-danger','remove');
		 $('#cedulaHasta').selectpicker('setStyle', 'btn-danger','remove');
		 $('#cargo').selectpicker('setStyle', 'btn-danger','remove');
		 $('#nivelOrg').selectpicker('setStyle', 'btn-danger','remove');

		if (this.value == 'cedula') {
			 $("#cargoBuscar").attr('disabled', true);			
			 $("#organBuscar").attr('disabled', true);			
			 $('fieldset[name="cedulaBuscar"]').attr('disabled', false);			

			 $('#cedulaDesde').selectpicker('setStyle', 'btn-success','add');
			 $('#cedulaHasta').selectpicker('setStyle', 'btn-success','add');
			 $('#cargo').selectpicker('setStyle', 'btn-danger','add');
			 $('#nivelOrg').selectpicker('setStyle', 'btn-danger','add');
        }else if (this.value == 'cargo') {
			 $("#cargoBuscar").attr('disabled', false);			
			 $("#organBuscar").attr('disabled', true);			
			 $('fieldset[name="cedulaBuscar"]').attr('disabled', true);			

			 $('#cedulaDesde').selectpicker('setStyle', 'btn-danger','add');
			 $('#cedulaHasta').selectpicker('setStyle', 'btn-danger','add');
			 $('#cargo').selectpicker('setStyle', 'btn-success','add');
			 $('#nivelOrg').selectpicker('setStyle', 'btn-danger','add');
        }else if(this.value == 'organ') {
			 $("#cargoBuscar").attr('disabled', true);			
			 $("#organBuscar").attr('disabled', false);			
			 $('fieldset[name="cedulaBuscar"]').attr('disabled', true);			

			 $('#cedulaDesde').selectpicker('setStyle', 'btn-danger','add');
			 $('#cedulaHasta').selectpicker('setStyle', 'btn-danger','add');
			 $('#cargo').selectpicker('setStyle', 'btn-danger','add');
			 $('#nivelOrg').selectpicker('setStyle', 'btn-success','add');
        }
	});

	$(".fa-cogs").click(function(){
		$(this).removeClass("text-danger").addClass("text-success");
		$(".fa-desktop").removeClass("text-success").addClass("text-danger");
		$(".fa-sticky-note").removeClass("text-success").addClass("text-danger");		
		$(".fa-file").removeClass("text-success").addClass("text-danger");
		$(".fa-files-o").removeClass("text-success").addClass("text-danger");

		$("#recordAsistencia").removeClass("hidden").addClass("show");
		$("#sistemasInternos").removeClass("show").addClass("hidden");
		$("#docInternos").removeClass("show").addClass("hidden");
		$("#formInstitucionales").removeClass("show").addClass("hidden");
		$("#archivosVarios").removeClass("show").addClass("hidden");
	});

	$(".fa-desktop").click(function(){
		$(this).removeClass("text-danger").addClass("text-success");
		$(".fa-cogs").removeClass("text-success").addClass("text-danger");
		$(".fa-sticky-note").removeClass("text-success").addClass("text-danger");		
		$(".fa-file").removeClass("text-success").addClass("text-danger");
		$(".fa-files-o").removeClass("text-success").addClass("text-danger");

		$("#sistemasInternos").removeClass("hidden").addClass("show");
		$("#recordAsistencia").removeClass("show").addClass("hidden");
		$("#docInternos").removeClass("show").addClass("hidden");
		$("#formInstitucionales").removeClass("show").addClass("hidden");
		$("#archivosVarios").removeClass("show").addClass("hidden");
	});

	$(".fa-sticky-note").click(function(){
		$(this).removeClass("text-danger").addClass("text-success");
		$(".fa-cogs").removeClass("text-success").addClass("text-danger");
		$(".fa-desktop").removeClass("text-success").addClass("text-danger");		
		$(".fa-file").removeClass("text-success").addClass("text-danger");
		$(".fa-files-o").removeClass("text-success").addClass("text-danger");

		$("#docInternos").removeClass("hidden").addClass("show");
		$("#recordAsistencia").removeClass("show").addClass("hidden");
		$("#sistemasInternos").removeClass("show").addClass("hidden");
		$("#formInstitucionales").removeClass("show").addClass("hidden");
		$("#archivosVarios").removeClass("show").addClass("hidden");
	});

	$(".fa-file").click(function(){
		$(this).removeClass("text-danger").addClass("text-success");
		$(".fa-cogs").removeClass("text-success").addClass("text-danger");
		$(".fa-desktop").removeClass("text-success").addClass("text-danger");		
		$(".fa-sticky-note").removeClass("text-success").addClass("text-danger");
		$(".fa-files-o").removeClass("text-success").addClass("text-danger");

		$("#formInstitucionales").removeClass("hidden").addClass("show");
		$("#recordAsistencia").removeClass("show").addClass("hidden");
		$("#sistemasInternos").removeClass("show").addClass("hidden");
		$("#docInternos").removeClass("show").addClass("hidden");
		$("#archivosVarios").removeClass("show").addClass("hidden");
	});

	$(".fa-files-o").click(function(){
		$(this).removeClass("text-danger").addClass("text-success");
		$(".fa-cogs").removeClass("text-success").addClass("text-danger");
		$(".fa-desktop").removeClass("text-success").addClass("text-danger");		
		$(".fa-sticky-note").removeClass("text-success").addClass("text-danger");
		$(".fa-file").removeClass("text-success").addClass("text-danger");

		$("#archivosVarios").removeClass("hidden").addClass("show");
		$("#docInternos").removeClass("show").addClass("hidden");
		$("#recordAsistencia").removeClass("show").addClass("hidden");
		$("#sistemasInternos").removeClass("show").addClass("hidden");
		$("#formInstitucionales").removeClass("show").addClass("hidden");
	});

	$('#pestañasOpcionesRecord')
    .wizard()
    .on('finished.fu.wizard', function(e) {
		document.getElementById("modificarRecordAsistencia").submit();
    });


	$('#pestañasOpcionesSistema')
    .wizard()
    .on('finished.fu.wizard', function(e) {
		document.getElementById("modificarSistemasInternos").submit();
    });

	$('#listaUniDepend').change(function() {
		document.getElementById("listarUnidadesDependencias").submit();
	});

	$(".activarJefe").click(function(){
		var cedulaNuevoJefe = $(this).closest('tr').children('td:first').text();
		$("#cedulaNuevoJefe").val(cedulaNuevoJefe);
		document.getElementById("formEstatus").submit();
	});

	$(document.body).on("click",".borrarFuncionario", function(){
		var cedulaFuncionario = $(this).closest('tr').children('td:first').text();
		$("#cedulaFuncionario").val(cedulaFuncionario);		
		document.getElementById("formDesAsignar").submit();
	});

	$('ul.nav.navbar.dropdown-toggle').hover(function() {
	  $(this).find('ul.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
	}, function() {
	  $(this).find('ul.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
	});

	$('body').on('click', '.activated-image', function(){
		$("#id_image_gallery").attr('value',$(this).attr('value'));
		$("#status_image_gallery").attr('value',$(this).attr('attr-status'));
		$("#change_form_status").submit();
	});

});//FIN DEL DOCUMENT ONLOAD()
   //OKAY NOJODA













