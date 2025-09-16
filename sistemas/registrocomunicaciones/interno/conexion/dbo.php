
<?php 
   //require("dbms.php");
   class conect{
     public $con;
	 //constructor de la clase para inicializar la connexion
function __construct(){
  $this->con=odbc_connect("DBORACLE7","sima_user","sima_user");
  if(!$this->con){
	//echo "error de coneccion";
	odbc_error($this->con);
	}else{
	
	//echo "se conecto ";
	  }
	
	}
	
	function devolver($query){
	//ejecutar querys para consultas
  
    echo " este es el query: ".$query;
	 $mo=odbc_exec($this->con,$query)or die(exit("Error en odbc_exec"));
    
	
   print  odbc_result_all($mo,"border=1");
	
	//}

     }	 
   
   function retornar_conexion(){
   //retornar coneccion
    return $this->con;
   
   }
   
        function devol($query){
	//ejecutar querys para consultas de actualizaciones
  
    
	 $mo=odbc_exec($this->con,$query);
       return $mo;

     }	 
   
   
   }
   $r=new conect();
 
?>

