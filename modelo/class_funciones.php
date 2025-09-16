<script> 
function cerrar_ventana(){ 
window.close() 
} 
</script>
<?php
//require("class_mensajes.php");

class conexion

{
 
 private $conexion;
 
	function __construct(){
	
		$this->connexion=pg_connect("host=localhost port=5432 password=AdminPGSQL2016._ user=postgres dbname=db_intranet")
 		or die("No pudo conectarse");


}

// validar sessiones

function esusuario ( $usuario, $password ) {
	
	// verifica que esten los dos campos completos.
	if ($usuario=='' || $password=='') return false;
	
	// busqueda de los datos de usuarios para loguear.

	$query = "SELECT  usuario, clave, cedula, nombre, apellido, nivel FROM usuario WHERE upper(usuario) like '%".$usuario."%' or usuario='".$usuario."' and upper(clave) like '%".$password."%' or clave='".$password."' and estatus='A'";
	
	$resultado=pg_query($this->connexion, $query);
	$row = pg_fetch_array ($resultado);
	$password_from_db = $row ['clave'];
	unset($query);
			
	// verifica que el pass enviado sea igual al pass de la db.
	if ( $password_from_db == $password ) {
		return $row;
	} else return false;
	
	
}
//------------------------------------------------------------------------
///
function consulta_lista($queryconsullista){
		$cosultalista=pg_query($this->connexion, $queryconsullista);
		$resultalista=pg_fetch_all($cosultalista);	
			if (!$resultalista){
				$this->Error = pg_last_error();
		}
	
	return $cosultalista;
	
}
///

	function envia_registroweb($queryregistroweb){
		$result=@pg_query($this->connexion, $queryregistroweb);
		if (!$result)
	   return false;
     else
       return true;
		 		//$io_msg= new class_mensajes();
	  			//$io_msg->message3("El registro fue enviado con exito");
		
}
/////
function message1($ls_message)
	{
		print "<script language=javascript>";
		print " alert (\"$ls_message\");";
		print "location.href='javascript:cerrar_ventana()'"; 
		//print "location.href='javascript:history.back()'"; 
		print "</script>";
	} // end function
//-----------------------------------------------------------------------------
function perfil($perfil){
switch ($perfil) {
    case S:
        $opcion='SI';
        break;
	case N:
        $opcion='NO';
        break;	
   		default:
		$opcion='';
}
return ($opcion);  
}
//-----------------------------------------------------------------------------
function suma_fechas($fecha,$ndias)
            
{
            
      if (preg_match("/[0-9]{1,2}\/[0-9]{1,2}\/([0-9][0-9]){1,2}/",$fecha))
            
              list($dia,$mes,$año)=split("/", $fecha);
            
      if (preg_match("/[0-9]{1,2}-[0-9]{1,2}-([0-9][0-9]){1,2}/",$fecha))
            
              list($dia,$mes,$año)=split("-",$fecha);
        $nueva = mktime(0,0,0, $mes,$dia,$año) + $ndias * 24 * 60 * 60;
        $nuevafecha=date("d/m/Y",$nueva);
            
      return ($nuevafecha);  
            
}
//-----------------------------------------------------------------------------	


	/* function __destruct(){
		
		pg_close($this->connexion);
	} */

}
?>