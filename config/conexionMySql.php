<?php 
include_once('../config/conexionMySql.php');

class Conectar {
    private $con;
    public $error; // <-- Agrega esta línea

    function __construct() {
        $this->con = new mysqli("localhost", "root", "", "intranet");

        if ($this->con->connect_error) {
            die("Error en la conexión: " . $this->con->connect_error);
        }
    }

//agregar orden
     public function agregar($sql){
    if ($this->con->query($sql) === TRUE) {
        return true;
    } else {
        $this->error = $this->con->error;
        return false;
    }
}
	 
	 public function agregar2($query) {
        $insertar = $this->con->query($query);
        if ($insertar) {
            $masg = "<script language='javascript'>alert('El Detalle fue agregado¡¡ '); document.form1.des.focus(); </script>";
            return $masg;
        } else {
            $masg = "<script language='javascript'>alert('No se Pudo insertar el registro, Puede que este exista " . $this->con->error . "');</script>";
            return $masg;
        }
     }
	 
	// método para eliminar
     public function eliminar($query2) {
        $eliminar = $this->con->query($query2);
        if ($eliminar) {
            $masg = "<script language='javascript'>alert('El Registro fue Eliminado con exito¡¡ ');</script>";
            return $masg;
        } else {
            $masg = "<script language='javascript'>alert('El Registro no se pudo Eliminar¡¡ ');</script>";
            return $masg;
        }
     }	
  
     public function select($query) {
        $resultado = $this->con->query($query);
        return $resultado;
     }
                        
     public function modificar($query2) {
        $mo = $this->con->query($query2);
        return $mo;
     }
  
     function conexiondb() {
        return $this->con;
        
     }
      
     function __destruct() {
        $this->con->close();
     }
}
?>

<?php if(isset($mensaje) && $mensaje != ""): ?>
    <div class="alert alert-danger">
        <?php echo $mensaje; ?>
    </div>
<?php endif; ?>
