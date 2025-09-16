<?php
 require('conexion.php');
 $RegistrosAMostrar=10;
$estatus="Activo";
$estatusservicio="En Proceso";
 //estos valores los recibo por GET
 if(isset($_GET['pag'])){
  $RegistrosAEmpezar=($_GET['pag']-1)*$RegistrosAMostrar;
  $PagAct=$_GET['pag'];
  //caso contrario los iniciamos
 }else{
  $RegistrosAEmpezar=0;
  $PagAct=1;
 }

 $Resultado=pg_query($connexion,"SELECT * FROM sigestec_requerimiento WHERE  estatus='".$estatus ."' and estatus_servicio='".$estatusservicio ."' ORDER BY idrequerimiento  limit  $RegistrosAMostrar  offset  $RegistrosAEmpezar");
 echo "<table border='1px'>";
 while($MostrarFila=pg_fetch_array($Resultado)){
  $tfechasolicitud=$MostrarFila["fecha"];
  $trequerimiento=$MostrarFila["nrequerimiento"];
  $tunidad=$MostrarFila["unidad"];
  $tpersona=$MostrarFila["persona"];
  $tcaso=$MostrarFila["caso"];
  $tfechaatencion=$MostrarFila["fecha_atencion"];
  $ttecnico=$MostrarFila["tecnico"];
  $tdescripcion=$MostrarFila["descripcion"];
  $tcapa=$MostrarFila["capa"];
  $tjefe=$MostrarFila["jefe"];
  $tsecuencia=$MostrarFila["nsecuencia"];
  $teservicio=$MostrarFila["estatus_servicio"];
  $thora=$MostrarFila["horas"];
  $tnota=$MostrarFila["notatrabajo"];
  $tobservacion=$MostrarFila["observacion"];
  echo "<tr>";
  echo "<td>".$MostrarFila['unidad']."</td>";
  echo "<td>".$MostrarFila['fecha']."</td>";
  echo "<td>".$MostrarFila['fecha_atencion']."</td>";
  echo "<td>".$MostrarFila['tecnico']."</td>";
  echo "<td>".$MostrarFila['nrequerimiento']."</td>";
 // echo "<td><a href='sigestec_reporte_servicio.php?element_1=$tfechasolicitud&&element_2=$trequerimiento&&element_3=$tunidad&&element_4=$ttecnico&&element_5=$tdescripcion&&element_6=$tpersona&&element_7=$tcaso&&element_8=$tfechaatencion&&element_9=$tcapa&&element_10=$tjefe&&element_11=$tsecuencia&&element_12=$tnota&&element_13=$tobservacion'>Imprimir</td>";
   echo "<td><a href='sigestec_reporte_manual.php?element_1=$tfechasolicitud&&element_2=$trequerimiento&&element_3=$tunidad&&element_4=$ttecnico&&element_5=$tdescripcion&&element_6=$tpersona&&element_7=$tcaso&&element_8=$tfechaatencion&&element_9=$tcapa&&element_10=$tjefe&&element_11=$tsecuencia&&element_12=$tnota&&element_13=$tobservacion'>POM</td>";
    echo "<td><a href='sigestec_editar_servicio.php?element_1=$tsecuencia&&element_2=$trequerimiento&&element_5=$tnota&&element_6=$tobservacion'>Editar</td>";
  echo "</tr>";
 }
 echo "</table>";

 //******--------determinar las páginas---------******//
 $NroRegistros=pg_num_rows(pg_query($connexion,"SELECT * FROM sigestec_requerimiento WHERE  estatus='".$estatus ."' and estatus_servicio='".$estatusservicio ."'"));
 $PagAnt=$PagAct-1;
 $PagSig=$PagAct+1;
 $PagUlt=$NroRegistros/$RegistrosAMostrar;

 //verificamos residuo para ver si llevará decimales
 $Res=$NroRegistros%$RegistrosAMostrar;
 // si hay residuo usamos funcion floor para que me
 // devuelva la parte entera, SIN REDONDEAR, y le sumamos
 // una unidad para obtener la ultima pagina
 if($Res>0) $PagUlt=floor($PagUlt)+1;
 
 //desplazamiento
 echo "<a onclick=Pagina('1')>Primero  </a>";
if($PagAct>1) echo '<a onclick=Pagina('.$PagAnt.')>/Anterior</a> ';
echo "<strong>Pagina ".$PagAct."/".$PagUlt."</strong>";
if($PagAct<$PagUlt) echo ' <a onclick=Pagina('.$PagSig.')>Siguiente  </a> ';
echo '<a onclick=Pagina('.$PagUlt.')>/Ultimo</a>'; 
?>