<?php session_start(); 
 $area=$_SESSION['area'];
?> 
<script language=javascript>
	function  VentanaSecundaria22 (URL){
   window.open(URL,"ventana1","width=800,height=600,top=70,left=150,scrollbars=yes,titlebar=no,menubar=no,toolbar=no,directories=yes,location=yes,status=no,resizable=no")
}
</script>  
<style type="text/css">
<!--
@import url("../css/table-utils.css");
@import url("../css/main.css");
-->
</style>
<?php 
if (isset($_GET['idunidad'])){
 $idunidad=$_GET['idunidad']; }
  if (isset($_GET['dos'])){
 $dos=$_GET['dos']; }
require("../config/class_funciones.php");
$classconec= new conexion();

/* $queryconsultatitulo="select id from st_req_sop where estatus='R'";
$classlistatit=$classconec->consul_listafiltrada($queryconsultatitulo);
$nunrowtit= pg_num_rows($classlistatit); */
?>
<body> 
<thead> 
    <tr class="tablaformulario"> 
            <th colspan="9"> 
              <div align="center" class="titulodivision">REGISTRO DE REQUERIMIENTOS CULMINADOS</div></th> 
  </tr> 
        <tr class="tablaformulario"> 
            <th colspan="9"> 
                <div align="center" class="titulo_planilla">BUSQUEDA</div></th> 
        </tr> 
</thead> 
 <!-- <p align="left"><span class="bienvenido"><strong><img src="../images/icons/admin_logout16.gif" width="16" height="16">  CANTIDAD DE REQUERIMIENTOS CULMINADOS( <?php echo $nunrowtit ?> )</strong></span><!-- <a href="pre_distribucion.php">Ver Titulos...<img src="../images/icons/newviews16.gif" width="16" height="16"></a></p>-->
  <p align="left">&nbsp;</p>

<form id="form1" name="form1" method="post" action="req_con_sub_dos.php" target="contenido_buscar">
  <table id="" border="0" cellpadding="2" cellspacing="2" width="100%">     
   <tr class="tablaformulario"> 
        <th colspan="6"></th>
      </tr>  
      <tr class="tablaformulario"> 
        <th width="20%"><div align="left">CASO: </div></th>
    <td colspan="4">
          <select name="elemento1" id="elemento1">
            <option value="C">Todas</option> 
            <?php	
if ($area == 0) {
$queryconsulta="select distinct(a.caso),b.nombre,b.area from st_req_sop a, st_caso b where a.caso=b.id and a.estatus='R' order by b.nombre";
} else if ($area == 1) {
$queryconsulta="select distinct(a.caso),b.nombre from st_req_sop a, st_caso b where b.area='SOPORTE TECNICO' and a.caso=b.id  and a.estatus='R' order by b.nombre";
} else if ($area == 2) {
$queryconsulta="select distinct(a.caso),b.nombre from st_req_sop a, st_caso b where b.area='DESARROLLO DE SISTEMAS' and a.caso=b.id  and a.estatus='R' order by b.nombre";
} else {
$queryconsulta="select distinct(a.caso),b.nombre from st_req_sop a, st_caso b where b.area='ORGANIZACION Y METODOS' and a.caso=b.id  and a.estatus='R' order by b.nombre";
}			
			
/* $queryconsulta="select distinct(a.caso),b.nombre from st_req_sop a, st_caso b
where a.estatus='R' and a.caso=b.id"; */
$clas_tit_dis=$classconec->consul_listafiltrada($queryconsulta); 							
		while ($com_clas_querydoc=pg_fetch_array($clas_tit_dis))
		{						  
    // print '<option value="'.$com_clas_querydoc['0'].'">'.$com_clas_querydoc['1'].'</option>';
	if ($area == 0) {					  
     	print '<option value="'.$com_clas_querydoc['0'].'">'.$com_clas_querydoc['1'].'  ... AREA: ('.$com_clas_querydoc['2'].')</option>';
		} else {						  
     print '<option value="'.$com_clas_querydoc['0'].'">'.$com_clas_querydoc['1'].' </option>';
	 }
		}
		?>
         </select>      
        <input type="hidden" name="elemento2" id="elemento2" value="<?php echo $idunidad ?>"></td> 
        <td width="47%">&nbsp;</td>
    </tr>  
    <?php if ($area == 0) { ?> 
    <tr class="tablaformulario"> 
      <th width="20%"><div align="left">AREA: </div></th>
       <td colspan="4">
          <select name="elemento2" id="elemento2">
           <option value="A">Todas</option>
           <option value="SOPORTE TECNICO">SOPORTE TECNICO</option> 
           <option value="DESARROLLO DE SISTEMAS">DESARROLLO DE SISTEMAS</option> 
           <option value="ORGANIZACION Y METODOS">ORGANIZACION Y METODOS</option>  
          </select>
       </td>
       <td width="47%">&nbsp;</td>
    </tr> 
    <?php } ?>
  <tr class="tablaformulario"> 
        <th width="20%"><div align="left">TRIMESTRE: </div></th>
  <td colspan="3">
          <select name="elemento3" id="elemento3">
            <option value="31">1ER TRIMESTRE</option>
            <option value="32">2DO TRIMESTRE</option>
            <option value="33">3ER TRIMESTRE</option>
            <option value="34">4TO TRIMESTRE</option> 
            </select>
      </span></td>
       <th width="9%"><div align="left">A&Ntilde;O</div></th>
       <td width="53%"><select name="ano" id="ano">
         <option value="2023">2023</option>       
         <option value="2022">2022</option>       
         <option value="2021">2021</option>
         <option value="2020">2020</option>
         <option value="2019">2019</option>
         <option value="2018">2018</option>
         <option value="2017">2017</option>
	     <option value="2016">2016</option>
         <option value="2015">2015</option>
         <option value="2014">2014</option>
         <option value="2013">2013</option>
       </select></td>
    </tr>
    <!--<tr class="tablaformulario"> 
        <th width="23%"><div align="right">DEPENDENCIA: </div></th>
       <td colspan="4">
          <select name="elemento3" id="elemento3">
            <option value="2">Todas</option> 
            <?php								
		/* while ($com_clas_queryunid=pg_fetch_array($clas_queryunid))
		{						  
     print '<option value="'.$com_clas_queryunid['0'].'">'.$com_clas_queryunid['0'].'</option>';
		} */
		?>
        </select>
      </span></td>
       <td width="47%">&nbsp;</td>
    </tr> -->
    <tr class="tablaformulario"> 
        <th colspan="6"><div align="center"></div></th>
    </tr> 
    <tr class="tablaformulario"> 
        <th colspan="6"><div align="center">
          <input type="submit" name="Buscar1" id="Buscar1" value="Buscar">
        </div></th>
    </tr> 
</table>  
</form>
 <thead> 
    <tr class="tablaformulario"> 
    <th colspan="9"><div align="center" class="titulo_planilla">REQUERIMIENTOS CONSOLIDADO</div></th> 
    </tr> 
    </thead> 
<?php 
if (isset($_POST['Buscar1'])){
$elemento1=$_POST['elemento1'];
$elemento2=$_POST['elemento2']; 
$elemento3=$_POST['elemento3'];
//$elemento33=$_POST['elemento33'];
//$elemento4=$_POST['elemento4'];
//$elemento44=$_POST['elemento44'];
?>
<div style="margin:auto; width:100%; text-align:center;">
	<div id="contenido">
	
    <thead> 
    <tr class="tablaformulario"> 
    <th colspan="9"><div align="center" class="titulo_planilla">REQUERIMIENTOS CONSOLIDADO</div></th> 
    </tr> 
    </thead> 
    
<?php 
require("../lib/convertfecha.php");
switch ($elemento3) {
   /*  case 3:
if (($elemento1 == 1) && ($elemento2 == 2)) {
$queryconsultacargo="SELECT a.id,a.tk,a.fec_sol,a.unidad,a.caso,a.tecnico,b.nombre,sub_caso,tra_rea FROM st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id ORDER BY a.id desc ";
} elseif (($elemento1 == 1) && ($elemento2 != 2)) {
$queryconsultacargo="SELECT a.id,a.tk,a.fec_sol,a.unidad,a.caso,a.tecnico,b.nombre,sub_caso,tra_rea FROM st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and tecnico = '".$elemento2."' ORDER BY a.id desc ";
} elseif (($elemento1 != 1) && ($elemento2 == 2)) {
$queryconsultacargo="SELECT a.id,a.tk,a.fec_sol,a.unidad,a.caso,a.tecnico,b.nombre,sub_caso,tra_rea FROM st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and caso = '".$elemento1."' ORDER BY a.id desc ";
} else {
$queryconsultacargo="SELECT a.id,a.tk,a.fec_sol,a.unidad,a.caso,a.tecnico,b.nombre,sub_caso,tra_rea FROM st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and caso = '".$elemento1."' and tecnico = '".$elemento2."' ORDER BY a.id desc ";
}
        break; */
    case 31:
if (($elemento1 == 'C') && ($elemento2 == 'A')) {
$queryconsultacargo="SELECT distinct(a.caso),b.nombre from st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and a.fec_cul BETWEEN '2013-01-01' and '2013-03-31' ORDER BY a.caso";
 } elseif (($elemento1 == 'C') && ($elemento2 != 'A')) {
$queryconsultacargo="SELECT distinct(a.caso),b.nombre from st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and a.fec_cul BETWEEN '2013-01-01' and '2013-03-31' and b.area='".$elemento2."' ORDER BY a.caso";
} elseif (($elemento1 != 'C') && ($elemento2 == 'A')) {
 $queryconsultacargo="SELECT distinct(a.caso),b.nombre from st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and a.fec_cul BETWEEN '2013-01-01' and '2013-03-31' and a.caso='".$elemento1."' ORDER BY a.caso"; 
} else {
$queryconsultacargo="SELECT distinct(a.caso),b.nombre from st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and a.caso = '".$elemento1."' and a.fec_cul BETWEEN '2013-01-01' and '2013-03-31' and b.area='".$elemento2."'";
}
        break;
    case 32:
/* if (($elemento1 == 1) && ($elemento2 == 2)) {
$queryconsultacargo="SELECT a.id,a.tk,a.fec_sol,a.unidad,a.caso,a.tecnico,b.nombre,sub_caso,tra_rea FROM st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and a.fec_cul BETWEEN '2013-04-01' and '2013-06-30' ORDER BY a.id desc ";
} elseif (($elemento1 == 1) && ($elemento2 != 2)) {
$queryconsultacargo="SELECT a.id,a.tk,a.fec_sol,a.unidad,a.caso,a.tecnico,b.nombre,sub_caso,tra_rea FROM st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and tecnico = '".$elemento2."' and a.fec_cul BETWEEN '2013-04-01' and '2013-06-30' ORDER BY a.id desc ";
} elseif (($elemento1 != 1) && ($elemento2 == 2)) {
$queryconsultacargo="SELECT a.id,a.tk,a.fec_sol,a.unidad,a.caso,a.tecnico,b.nombre,sub_caso,tra_rea FROM st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and caso = '".$elemento1."' and a.fec_cul BETWEEN '2013-04-01' and '2013-06-30' ORDER BY a.id desc ";
} else {
$queryconsultacargo="SELECT a.id,a.tk,a.fec_sol,a.unidad,a.caso,a.tecnico,b.nombre,sub_caso,tra_rea FROM st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and caso = '".$elemento1."' and tecnico = '".$elemento2."' and a.fec_cul BETWEEN '2013-04-01' and '2013-06-30' ORDER BY a.id desc ";
} */
if (($elemento1 == 'C') && ($elemento2 == 'A')) {
$queryconsultacargo="SELECT distinct(a.caso),b.nombre from st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and a.fec_cul BETWEEN '2013-04-01' and '2013-06-30' ORDER BY a.caso";
} elseif (($elemento1 == 'C') && ($elemento2 != 'A')) {
$queryconsultacargo="SELECT distinct(a.caso),b.nombre from st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and a.fec_cul BETWEEN '2013-04-01' and '2013-06-30'  and b.area='".$elemento2."' ORDER BY a.caso";
} elseif (($elemento1 != 'C') && ($elemento2 == 'A')) {
$queryconsultacargo="SELECT distinct(a.caso),b.nombre from st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and a.fec_cul BETWEEN '2013-04-01' and '2013-06-30' and a.caso='".$elemento1."' ORDER BY a.caso";
} else {
$queryconsultacargo="SELECT distinct(a.caso),b.nombre from st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and a.caso = '".$elemento1."' and a.fec_cul BETWEEN '2013-04-01' and '2013-06-30'  and b.area='".$elemento2."'";
}
        break;
	 case 33:
if ($elemento1 == 'C') {
$queryconsultacargo="SELECT distinct(a.caso),b.nombre from st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and a.fec_cul BETWEEN '2013-07-01' and '2013-09-30' ";
} else {
$queryconsultacargo="SELECT distinct(a.caso),b.nombre from st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and caso = '".$elemento1."' and a.fec_cul BETWEEN '2013-07-01' and '2013-09-30'";
}
        break;	
	 default:
if ($elemento1 == 'C') {
$queryconsultacargo="SELECT distinct(a.caso),b.nombre from st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and a.fec_cul BETWEEN '2013-10-01' and '2013-12-31' ";
} else {
$queryconsultacargo="SELECT distinct(a.caso),b.nombre from st_req_sop a, st_caso b where a.estatus='R' and a.caso=b.id and caso = '".$elemento1."' and a.fec_cul BETWEEN '2013-10-01' and '2013-12-31'";
}
}
 
 $Resultadocaso=$classconec->consul_listafiltrada($queryconsultacargo);
  while($MostrarFilacaso=pg_fetch_array($Resultadocaso)){
 ?>
 <table width='100%' border="1" cellpadding='1' cellspacing='2' class='list'> 
  	<thead> 
    <tr class="titulodivision"> 
        <td align="center" class='header'><div align="left">CASO : <?php echo $MostrarFilacaso[1] ?></div></td> 
        <?php // if ($dos > 2) { ?>
        <?php //} ?>
    </tr> 
  	</thead>   
	</table>
    <?php 
	/* echo "<table cellpadding='1' cellspacing='1' class='notaFormulario' width='100%'>";
  	echo "<tr>";
	echo "<td align='center'><div align='left'>".$MostrarFilacaso[1]."</div></td>";
	echo "</tr>";
 	echo "</table>"; */
	?>
<table width='100%' border="1" cellpadding='1' cellspacing='2' class='list'> 
  	<thead> 
    <tr class="titulodivision"> 
        <td width="5%" align="center" class='header'>MES</td> 
        <td width="9%" align="center" class='header'>AREA ADM.</td> 
        <td width="9%" align="center" class='header'>BPC</td>
        <td width="9%" align="center" class='header'>ALTOS MIR.</td>
        <td width="9%" align="center" class='header'>METROP.</td>
        <td width="9%" align="center" class='header'>PLAZA ZAM.</td>
        <td width="9%" align="center" class='header'>BARL I</td>
        <td width="10%" align="center" class='header'>BARL II</td>
        <td width="10%" align="center" class='header'>BAR III</td>
        <td width="10%" align="center" class='header'>VALLES T.</td>
        <td width="11%" align="center" class='header'>TOTAL</td>
    </tr> 
  	</thead>   
	</table>
 <?php
 if ($elemento3 == '31') {
 $a='0';  $b='1'; $c=0;
 $mes = array("2013-01-01","2013-01-31","2013-02-01","2013-02-28","2013-03-01","2013-03-31");
 $nommes = array("Ene","Feb","Mar"); } elseif ($elemento3 == '32') {
 $a='0';  $b='1'; $c=0;
 $mes = array("2013-04-01","2013-04-30","2013-05-01","2013-05-31","2013-06-01","2013-06-30");
 $nommes = array("Abr","May","Jun"); } elseif ($elemento3 == '33') {
 $a='0';  $b='1'; $c=0;
 $mes = array("2013-07-01","2013-07-31","2013-08-01","2013-08-31","2013-09-01","2013-09-30");
 $nommes = array("Jul","Ago","Sep"); } else {
 $a='0';  $b='1'; $c=0;
 $mes = array("2013-10-01","2013-10-31","2013-11-01","2013-11-30","2013-11-01","2013-11-31");
 $nommes = array("Oct","Nov","Dic"); }
 for ( $i = 1 ; $i <= 3 ; $i ++) {  
$cero=0;
  echo "<table cellpadding='1' cellspacing='1' class='notaFormulario' width='100%'>";
  echo "<tr>";
  echo "<td width='5%' align='center'>".$nommes[$c]."</td>";
$queryad="SELECT sum(a.cant) FROM st_req_sop a, unidad b
where a.estatus='R' and a.caso='".$MostrarFilacaso[0]."' and a.unidad=b.nombre and b.idzona='1' and dependencia='UNIDAD ADMINISTRATIVA' and a.fec_cul BETWEEN '".$mes[$a]."' and '".$mes[$b]."' ";  
$Resuladm=$classconec->consul_listafiltrada($queryad);
$Mostraradm=pg_fetch_array($Resuladm);
$adm=0;   $adm=$adm+$Mostraradm[0];
  echo "<td width='9%' align='center'>".$adm."</td>"; 
$querybpc="SELECT sum(a.cant) FROM st_req_sop a, unidad b
where a.estatus='R' and a.caso='".$MostrarFilacaso[0]."' and a.unidad=b.nombre and b.idzona='8' and a.fec_cul BETWEEN '".$mes[$a]."' and '".$mes[$b]."' ";  
$Resulbpc=$classconec->consul_listafiltrada($querybpc);
$Mostrarbpc=pg_fetch_array($Resulbpc);
$bpc=0;   $bpc=$bpc+$Mostrarbpc[0];  
  echo "<td width='9%' align='center'>".$bpc."</td>";
$queryam="SELECT sum(a.cant) FROM st_req_sop a, unidad b
where a.estatus='R' and a.caso='".$MostrarFilacaso[0]."' and a.unidad=b.nombre and b.idzona='1' and dependencia='BIBLIOTECA' and a.fec_cul BETWEEN '".$mes[$a]."' and '".$mes[$b]."' ";  
$Resulam=$classconec->consul_listafiltrada($queryam);
$Mostraram=pg_fetch_array($Resulam);
$am=0;   $am=$am+$Mostraram[0];    
  echo "<td width='9%' align='center'>".$am."</td>";
$querym="SELECT sum(a.cant) FROM st_req_sop a, unidad b
where a.estatus='R' and a.caso='".$MostrarFilacaso[0]."' and a.unidad=b.nombre and b.idzona='2' and a.fec_cul BETWEEN '".$mes[$a]."' and '".$mes[$b]."' ";  
$Resulm=$classconec->consul_listafiltrada($querym);
$Mostrarm=pg_fetch_array($Resulm);
$m=0;   $m=$m+$Mostrarm[0];  
  echo "<td width='9%' align='center'>".$m."</td>";
$querypz="SELECT sum(a.cant) FROM st_req_sop a, unidad b
where a.estatus='R' and a.caso='".$MostrarFilacaso[0]."' and a.unidad=b.nombre and b.idzona='3' and a.fec_cul BETWEEN '".$mes[$a]."' and '".$mes[$b]."' ";  
$Resulpz=$classconec->consul_listafiltrada($querypz);
$Mostrarpz=pg_fetch_array($Resulpz);
$pz=0;   $pz=$pz+$Mostrarpz[0];   
  echo "<td width='9%' align='center'>".$pz."</td>";
$querybi="SELECT sum(a.cant) FROM st_req_sop a, unidad b
where a.estatus='R' and a.caso='".$MostrarFilacaso[0]."' and a.unidad=b.nombre and b.idzona='5' and a.fec_cul BETWEEN '".$mes[$a]."' and '".$mes[$b]."' ";  
$Resulbi=$classconec->consul_listafiltrada($querybi);
$Mostrarbi=pg_fetch_array($Resulbi);
$bi=0;   $bi=$bi+$Mostrarbi[0];    
  echo "<td width='10%' align='center'>".$bi."</td>";
$querybii="SELECT sum(a.cant) FROM st_req_sop a, unidad b
where a.estatus='R' and a.caso='".$MostrarFilacaso[0]."' and a.unidad=b.nombre and b.idzona='6' and a.fec_cul BETWEEN '".$mes[$a]."' and '".$mes[$b]."' ";  
$Resulbii=$classconec->consul_listafiltrada($querybii);
$Mostrarbii=pg_fetch_array($Resulbii);
$bii=0;   $bii=$bii+$Mostrarbii[0];   
  echo "<td width='10%' align='center'>".$bii."</td>";
$querybiii="SELECT sum(a.cant) FROM st_req_sop a, unidad b
where a.estatus='R' and a.caso='".$MostrarFilacaso[0]."' and a.unidad=b.nombre and b.idzona='7' and a.fec_cul BETWEEN '".$mes[$a]."' and '".$mes[$b]."' ";  
$Resulbiii=$classconec->consul_listafiltrada($querybiii);
$Mostrarbiii=pg_fetch_array($Resulbiii);
$biii=0;   $biii=$biii+$Mostrarbiii[0];    
  echo "<td width='10%' align='center'>".$biii."</td>";
$queryvt="SELECT sum(a.cant) FROM st_req_sop a, unidad b
where a.estatus='R' and a.caso='".$MostrarFilacaso[0]."' and a.unidad=b.nombre and b.idzona='4' and a.fec_cul BETWEEN '".$mes[$a]."' and '".$mes[$b]."' ";  
$Resulvt=$classconec->consul_listafiltrada($queryvt);
$Mostrarvt=pg_fetch_array($Resulvt);
$vt=0;   $vt=$vt+$Mostrarvt[0];   
  echo "<td width='11%' align='center'>".$vt."</td>";
  $total=$Mostraradm[0]+$Mostrarbpc[0]+$Mostraram[0]+$Mostrarm[0]+$Mostrarpz[0]+$Mostrarbi[0]+$Mostrarbii[0]+$Mostrarbiii[0]+$Mostrarvt[0]+$cero;
  echo "<td width='7%' align='center'>".$total."</td>";
  echo "</tr>";
  echo "</table>";
  $a=$a + 2;  $b=$b + 2; $c++;
  		}
  	} 
}
?> 
<!--<table id="" border="0" cellpadding="2" cellspacing="2" width="100%"> 
<tr><th>&nbsp;</th></tr>   
<tr><th class="titulo_planilla">&nbsp;</th></tr> 
</table> -->
<div class="admin_notification_activator" id="content">
<div id="admin_notification_message">
  <iframe src="" name="contenido_buscar" width="100%" height="300px"  id="contenido_buscar" style=""></iframe>
  <!-- inicio TABS -->
  <!-- fin TABS -->
</div>
</div>
</div>
</div>
</body> 

