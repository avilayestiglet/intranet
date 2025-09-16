<?php 
	//header
	include_once('../header/header.php');
    if(empty($_SESSION['usuario'])){    
        header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
    }
	include_once('../config/conexionMySql.php');
	include_once("../lib/validacionEntrada.php"); 
?>
<script language=javascript>

</script> 
 
<style type="text/css">

@import url("css/table-utils2.css");
@import url("css/main2.css");

</style>

<?php 
	$classconec= new conexion();
    $fecha_actual=date("Y-m-d");
    $hora_actual=date("H:i:s");	
   	if($_SESSION['nivel'] == 1 or $_SESSION['usuario'] == "administrador"){
		$queryrp2="select cedula, nombre, apellido from usuario order by cedula"; 
	}else{
		$queryrp2="select cedula, nombre, apellido from usuario where estatus = 'A' order by cedula"; 
	}

?>

<link href="main2.css" rel="stylesheet" type="text/css">

<body> 

<div style="margin:auto; width:100%; text-align:center;">
<div id="contenido">


 <!-- ***************PRIMER PANEL*******************************************--> 
    <div class="TabbedPanelsContent" style="display: block">
   <form id="form1" name="form1" method="post" action="reportes_centinela_dos.php" target="contenido_buscar">

 <thead>
<tr class="tablaformulario">
<th colspan="6"><div align="center" class="titulodivision Estilo1 Estilo1">FUNCIONARIOS</div></th> 
</tr> 
        <tr class="tablaformulario"> 
            <th colspan="9"> 
                <div align="center" class="titulo_planilla">BUSQUEDA</div></th> 
        </tr> 
<form id="form1" name="form1" method="post" action="">
  <table width="86%" height="147" border="0" align="center" cellpadding="2" cellspacing="2">     
   <tr class="tablaformulario"> 
        <th colspan="6"></th>
      </tr> 
 <tr class="tablaformulario">
   <th><div align="left">NOMBRE:</div></th>
   <td width="78%"><input name="textfield2" type="text" size="30" maxlength="8"></td>
 </tr>
    <tr class="tablaformulario">
      <th><div align="left">APELLIDO:</div></th>
      <td><input name="textfield3" type="text" size="30" maxlength="8"></td>
    </tr> 
 
    <tr class="tablaformulario"> 
      <th width="18%"><div align="left">UNIDAD: </div></th>
      <td colspan="4"> 
        <select name="elemento3" id="elemento3">
          <option value="T">TODAS</option> 
          <?php
	/* $queryconsultabienes2="select id_unidad from centinela_bien";
 	$Resultado2=$classconec->consul_listafiltrada($queryconsultabienes2);
	$MostrarFila3=pg_fetch_array($Resultado2);
	$id_unidad=$MostrarFila3['0'];

	$queryconsultaunidad2="select nombre from unidad where id='".$id_unidad."'";
	$consulta2=$classconec->consul_listafiltrada($queryconsultaunidad2);
	$MostrarFila3=pg_fetch_array($consulta2); */
	$queryconsultaunidad2="select distinct(nombre),  from  a, unidad b 
where ingreso_equipo = 'N' and a.id_unidad=b.id 
union 
select distinct(a.id_unidad), b.nombre from centinela_bien a, unidad b, centinela_historico c 
where a.id_unidad=b.id and a.id_historico=c.id";
	 $consulta2=$classconec->consul_listafiltrada($queryconsultaunidad2);
											
	while ($com_clas_querydoc=pg_fetch_array($consulta2))
		{	
	 print '<option value="'.$com_clas_querydoc['0'].'">'.$com_clas_querydoc['1'].'</option>';		     
		}
		?>      
          </select></td>     
    </tr> 
      </tr>    
   
    <tr class="tablaformulario"> 
        <th colspan="6"><div align="center">         
          <input type="submit" name="Buscar1" id="Buscar1" value="Buscar">
        </div></th>
    </tr>
    </table>
  <div align="center"></div>
  <table width="79%" border="0" align="center" cellpadding="2" cellspacing="2" id="">  
    <tr class="tablaformulario"> 
        
    </tr> 
    </table>
</form>   
    
    
      <table width='100%' border="1" cellpadding='2' cellspacing='2' class='list'>
        <thead>
          <tr class="tablaformulario">
            <th colspan="8">       

        <div align="center" class="titulo_planilla">REPORTE </div>
        <tr class="titulodivision">
          <td width="3%" align="center" class='titulodivision Estilo37'><h1 class="Estilo37">N&ordm;</h1></td>
          <td width="22%" align="center" class='titulodivision Estilo37'><h1 class="Estilo37"> NOMBRE Y APELLIDO</h1></td>
          <td width="16%" align="center" class='titulodivision Estilo37'><h1 class="Estilo37">FECHA / HORA </h1>
          <td width="13%" align="center" class='titulodivision Estilo37'><h1 class="Estilo37">VISITANTE</h1></td>
          <td width="30%" align="center" class='titulodivision Estilo37'><h1 class="Estilo37">UNIDAD DESTINO</h1></td>
         
         
        </tr>

  </tr>
 <?php /* if (isset($_POST['Buscar'])) {

$classconec= new conexion();
$textfield2=$_POST['textfield2'];
$textfield3=$_POST['textfield3'];


$queryconsultavis2="select cedula,nombre,apellido from centinela_visitante"; 
$classlistavis=$classconec->consulta_lista($queryconsultavis);
$MostrarFila=pg_fetch_array($classlistavis);
$cedula=$MostrarFila[0];
$nombre=$MostrarFila[1];
$apellido=$MostrarFila[2];

echo $queryconsultacargo="select * from centinela_historico where nombre LIKE '".trim(strtoupper($_POST['textfield2']))."%' and cedula='".$cedula."' AND apellido LIKE '".trim(strtoupper($_POST['textfield3']))."%'";
$classlista=$classconec->consulta_lista($queryconsultacargo);
$classlista2=$classconec->consulta_lista($queryconsultacargo);
} */
?>  
  <?php //} ?>
      </table>
<br/>
</div> 
</div>  
 </div> 
</div>  
</form>

<script type="text/javascript">
<!--
var TabbedPanels1 = new Spry.Widget.TabbedPanels("TabbedPanels1");
//-->
</script>
<div id="content">       
<div class="box">
   <iframe src="" name="contenido_buscar" width="100%" height="400px"  id="contenido_buscar" style="" scrolling=yes ></iframe>
    </div>
 </div>
</body> 

