<?php 
  class Connexion{
    	private $con;
	   function __construct(){
	      $this->con=mysql_connect("localhost","root","Desarrollo2011");
             if($this->con==0) {
				echo "error en la conexion";
				$error=mysql_error($this->con);
			    die("error");
			 }else{
			 
			    //echo "la conexion ha sido sactifactoria";
			     $db=mysql_select_db('intranet', $this->con );
				//if(!db) {
					//die("error");
				//}
			 }		  
	  }

//agregar orden
     public function agregar($query) {
		
			$insertar=mysql_query($query, $this->con);
			  return $insertar;
     }
	 
	 public function agregar2($query) {
		
			$insertar=mysql_query($query, $this->con);
			 if($insertar==1){
			  	
			  	$masg="<script language='javascript'>alert('El Detalle fue agregado　 '); document.form1.des.focus(); </script>";
			  	return $masg;
			  }else{
			    	$masg="<script language='javascript'>alert('No se Pudo insertar el registro, Puede que este exista ');</script>";
			  
			  	return $masg;
			  }
     }
	 
			
			// metodo para eliminar
			
			
			 public function eliminar($query2) {
		
			$eliminar=mysql_query($query2, $this->con);
			  if($eliminar==1){
			  	$masg="<script language='javascript'>alert('El Registro fue Eliminado con exito　 ');</script>";
			  	return $masg;
			  }else{
			    $masg="<script language='javascript'>alert('El Registro no se pudo Eliminar　 ');</script>";
			  
			  	return $masg;
			  }
			
		
	 }	
  
                     public function select($query) {
		
			$insertar=mysql_query($query, $this->con);
			 
			
				return $insertar;
			   
			   
     }
                        
                  public function modificar($query2) {
		
			$mo=mysql_query($query2, $this->con);
			  return $mo;
			  /*if($mo==1){
			  	$masg="<script language='javascript'>alert('El Registro fue modificado con exito　 ');</script>";
			  	return $masg;
			  }else{
			    $masg="<script language='javascript'>alert('El Registro no se pudo modificar　 ');</script>";
			  
			  	return $masg;
			  }*/
			
		
	 }	
  
  function conexiondb(){
    return $this->con;
  }
      
    		 
		function __destruct()
		 {
			//aqui se desconecta
			mysql_close($this->con);
		}
  }
		 ?>