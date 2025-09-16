<?php
session_start(); 
include("config/class_privilegio.php");
//Llamada a los archivos de clase
require("../../../config/class_funciones.php");
$classconec= new conexion();
//Operacion de envio
if ($_REQUEST['editar']=="Editar"){
			$queryeditreq="update sigestec_requerimiento set estatus_servicio= '".$element_3."',horas= '".$element_4."',fecha_culminacion= '".$element_7."',notatrabajo= '".strtoupper($element_5)."',observacion= '".strtoupper($element_6)."'  where nrequerimiento= '".$element_2."'";
			$classeditreq=$classconec->edita_requerimiento($queryeditreq);}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Formato de Ejecución de Servicios</title>
<link rel="stylesheet" type="text/css" href="css_editar/view.css" media="all">
<script type="text/javascript" src="css_editar/view.js"></script>


	<link rel="stylesheet" media="screen" href="styles/vlaCal-v2.1.css" type="text/css" />
	<link rel="stylesheet" media="screen" href="styles/vlaCal-v2.1-adobe_cs3.css" type="text/css" />
	<link rel="stylesheet" media="screen" href="styles/vlaCal-v2.1-apple_widget.css" type="text/css" />
	
	<script type="text/javascript" src="jslib/mootools-1.2-core-compressed.js"></script>
	<script type="text/javascript" src="jslib/vlaCal-v2.1-compressed.js"></script>

<SCRIPT language="JavaScript">
function Validar()
{

if (document.form_155485.element_1.value=="" )
  {
  alert ( "El campo Nº. de Secuencia no puede estar vacio..." );
  document.form_155485.element_1.focus ();
  return  false;
  }else{
  
  if ( document.form_155485.element_2.value=="" )
  {
  alert ( "El campo Nº. de Requerimiento no puede estar vacio..." );
  document.form_155485.element_2.focus ();
  return false;
   }else{
  
  if ( document.form_155485.element_3.value==0 )
  {
  alert ( "Debes selecionar el Estatus del Servicio..." );
  document.form_155485.element_3.focus ();
  return false;
     }else{
  
  if ( document.form_155485.element_4.value==0 )
  {
  alert ( "Debes selecionar las Horas de Trabajo..." );
  document.form_155485.element_4.focus ();
  return false;
       }else{
  
  if ( document.form_155485.element_5.value=="" )
  {
  alert ( "El campo Trabajos Realizados no puede estar vacio..." );
  document.form_155485.element_5.focus ();
  return false;
         }else{
  
  if ( document.form_155485.element_6.value=="" )
  {
  alert ( "El campo Observacion no puede estar vacio..." );
  document.form_155485.element_6.focus ();
  return false;
  		}
		}
  		}
  		}
		}
     }return true;
}
</SCRIPT>

		<script type="text/javascript">
		window.addEvent('domready', function() { 
			new vlaDatePicker('element_7');
			new vlaDatePicker('exampleII', { separator: '-', leadingZero: false, twoDigitYear: true, offset: { y: 3 }, alignX: 'center', alignY: 'bottom' });
			new vlaDatePicker('exampleIII', { openWith: 'togglePicker', offset: { y: -2, x: 2 }, separateInput: { day: 'day', month: 'month', year: 'year' } });
			new vlaDatePicker('exampleIV-A', { style: 'adobe_cs3', offset: { y: 1 }, format: 'm/d/y', ieTransitionColor: '' }); 
			new vlaDatePicker('exampleIV-B', { style: 'apple_widget', offset: { x: 3, y: 1 } });
			new vlaCalendar('exampleV', { startMonday: true });
			new vlaDatePicker('exampleVI', { defaultView: 'year' });
			new vlaDatePicker('exampleVII', { prefillDate: { day: 12, month: 12, year: 2012 } });			
		});	
	</script>

<script>
contenido_textarea = ""
num_caracteres_permitidos = 255

function valida_longitud(){
   num_caracteres = document.forms[0].element_5.value.length

   if (num_caracteres > num_caracteres_permitidos){
      document.forms[0].element_5.value = contenido_textarea
   }else{
      contenido_textarea = document.forms[0].element_5.value
   }

   if (num_caracteres >= num_caracteres_permitidos){
      document.forms[0].tcaracteres.style.color="#ff0000";
   }else{
      document.forms[0].tcaracteres.style.color="#000000";
   }

   cuenta()
}
function cuenta(){
   document.forms[0].tcaracteres.value=document.forms[0].element_5.value.length
}
</script> 

<script>
contenido_textarea_uno = ""
num_caracteres_permitidos_uno = 255

function valida_longitud1(){
   num_caracteres_uno = document.forms[0].element_6.value.length

   if (num_caracteres_uno > num_caracteres_permitidos_uno){
      document.forms[0].element_6.value = contenido_textarea_uno
   }else{
      contenido_textarea_uno = document.forms[0].element_6.value
   }

   if (num_caracteres_uno >= num_caracteres_permitidos_uno){
      document.forms[0].ocaracteres.style.color="#ff0000";
   }else{
      document.forms[0].ocaracteres.style.color="#000000";
   }

   cuenta_uno()
}
function cuenta_uno(){
   document.forms[0].ocaracteres.value=document.forms[0].element_6.value.length
}
</script> 

</head>
<body id="main_body" >
	
	<img id="top" src="css_editar/top.png" alt="">
	<div id="form_container">
	
		<h1><a>Formato de Ejecución de Servicios</a></h1>
		<form id="form_155485"  name="form_155485" class="appnitro"  method="post" action="">
					<div class="form_description">
			<h2>Formato de Ejecución de Servicios</h2>
			<p>Formato de Pre - Cierre del Servicio</p>
			<p><a href="sigestec_formato_servicios.php"><img src="img/volver.png" width="32" height="32" border="0" /></a> <strong>Inicio</strong></p>
					</div>						
			<ul >
			
					<li id="li_1" >
		<label class="description" for="element_1">Nº. de Secuencia: </label>
		<div>
			<input id="element_1" name="element_1" class="element text medium" type="text" maxlength="50" value="<?php echo $element_1; ?>"/> 
		</div> 
		</li>		<li id="li_2" >
		<label class="description" for="element_2">Nº. de Requerimiento: </label>
		<div>
		  <input id="element_2" name="element_2" class="element text medium" type="text" maxlength="50" value="<?php echo $element_2; ?>"/>
		</div> 
		</li>		
		<li id="li_3" >
          <label class="description" for="element_3">Estatus del Servicio: </label>
          <div>
            <select class="element select medium" id="element_3" name="element_3">
              <option value="0" selected="selected">Seleccione</option>
              <option value="En Proceso">En Proceso</option>
              <option value="Culminado">Culminado</option>
            </select>
          </div>
		  </li>
		<li id="li_4" >
          <label class="description" for="element_4">Horas de Trabajo: </label><div>
            <select class="element select medium" id="element_4" name="element_4">
              <option value="0" selected="selected">Seleccione</option>
              <option value="1">1</option>
              <option value="2">2</option>
              <option value="3">3</option>
              <option value="4">4</option>
              <option value="5">5</option>
              <option value="6">6</option>
              <option value="7">7</option>
              <option value="8">8</option>
              <option value="9">9</option>
              <option value="10">10</option>
              <option value="11">11</option>
              <option value="12">12</option>
              <option value="13">13</option>
              <option value="14">14</option>
              <option value="15">15</option>
              <option value="16">16</option>
              <option value="17">17</option>
              <option value="18">18</option>
              <option value="19">19</option>
              <option value="20">20</option>
              <option value="21">21</option>
              <option value="22">22</option>
              <option value="23">23</option>
              <option value="24">24</option>
              <option value="25">25</option>
              <option value="26">26</option>
              <option value="27">27</option>
              <option value="28">28</option>
              <option value="29">29</option>
              <option value="30">30</option>
   			  <option value="31">31</option>
              <option value="32">32</option>
              <option value="33">33</option>
              <option value="34">34</option>
              <option value="35">35</option>
              <option value="36">36</option>
              <option value="37">37</option>
              <option value="38">38</option>
              <option value="39">39</option>
              <option value="40">40</option>
			  <option value="41">41</option>
              <option value="42">42</option>
              <option value="43">43</option>
              <option value="44">44</option>
              <option value="45">45</option>
              <option value="46">46</option>
              <option value="47">47</option>
              <option value="48">48</option>
      </select>
          </div>
		  </li>
		<li id="li_7" >
          <label class="description" for="element_7">Fecha de Culminación: </label>
          <div>
            <input id="element_7" name="element_7" class="element text medium" type="text" maxlength="50"/>
          </div>
		  </li>
		<li id="li_5" >
		<label class="description" for="element_5">Trabajos Realizados: NumCaracteres 
		<input type="text" name="tcaracteres" size="4"  disabled="disabled"/>
</label>
		<div>
			<textarea id="element_5" name="element_5" class="element textarea medium" onKeyDown="valida_longitud()" onKeyUp="valida_longitud()"><?php echo $element_5; ?></textarea> 
		</div> 
		</li>		<li id="li_6" >
		<label class="description" for="element_6">Observaciones:  NumCaracteres 
		<input type="text" name="ocaracteres" size="4"  disabled="disabled"/>
</label>
		<div>
			<textarea id="element_6" name="element_6" class="element textarea medium" onKeyDown="valida_longitud1()" onKeyUp="valida_longitud1()"><?php echo $element_6; ?></textarea> 
		</div> 
		</li>
			
					<li class="buttons">
					  <input id="saveForm" class="button_text" type="submit" name="editar" value="Editar" onclick="return Validar();"/>
		</li>
			</ul>
		</form>	
		<div id="footer"></div>
	</div>
	<img id="bottom" src="css_editar/bottom.png" alt="">
	</body>
</html>