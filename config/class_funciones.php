<?php
class Conexion
{
    private $Connexion;

    public function __construct()
    {
        $this->connexion = pg_connect("host=localhost port=5432 password=29622374 user=postgres dbname=db_intranet")
            or die("No pudo conectarse");
    }

    // validar sessiones
    function esusuario ( $usuario, $password ) {
        // verifica que esten los dos campos completos.
        if ($usuario=='' || $password=='') return false;
        // busqueda de los datos de usuarios para loguear.
        $query = "SELECT  usuario, clave, cedula, nombre, apellido, nivel FROM usuario WHERE upper(usuario) like '%".$usuario."%' or usuario='".$usuario."' and upper(clave) like '%".$password."%' or clave='".$password."'";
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

    function consulta_lista($queryconsullista){
        $cosultalista=pg_query($this->connexion, $queryconsullista);
        $resultalista=pg_fetch_all($cosultalista);    
        if (!$resultalista){
            $this->Error = pg_last_error();
        }
        return $cosultalista;
    }

    function envia_registroweb($queryregistroweb){
        $result=pg_query($this->connexion, $queryregistroweb);
        if (!$result)
            return false;
        else
            return true;
    }
    
    function message1($ls_message)
    {
        print "<script language=javascript>";
        print " alert (\"$ls_message\");";
        print "location.href='javascript:cerrar_ventana()'";
        print "</script>";
    }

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

    /* function __destruct(){
        pg_close($this->connexion);
    } */

    public function validarTipoUsuario($cedula){
        $cadenaSql="select * from usuario_sistemas where cedula = '".$cedula."'"; 
        $queryBd = $this->consulta_lista($cadenaSql);
        $row = pg_fetch_assoc($queryBd);
        $_SESSION['sigebip']    = $row['sigebip'];
        $_SESSION['sigestec']   = $row['sigestec'];
        $_SESSION['sigeseg']    = $row['sigeseg'];
        $_SESSION['sigecop']    = $row['sigecop'];
        $_SESSION['sigi']       = $row['sigi'];
        $_SESSION['centinela']  = $row['centinela'];
        $_SESSION['oac']        = $row['oac'];
        $_SESSION['recibo']     = $row['recibo'];

        $cadenaSql="select estatus from biometrico where cedula = '".$cedula."'"; 
        $queryBd= $this->consulta_lista($cadenaSql);
        $biometrico =pg_fetch_row($queryBd);
        if(is_array($biometrico)){
            $biometrico = true;            
        }
        $_SESSION['biometrico']= $biometrico;
    }

    public function validarUsuario($usuario, $clave){
        if ( !empty($usuario) ){
            if ( !empty($clave) ){

                // verificamos que los datos ingresados corresopndan a un usuario
                if ( $arrUsuario = $this->esusuario($usuario, $clave) ) {
                    if (session_status() == PHP_SESSION_NONE) {
                        session_start();
                    }
                    // definimos las sesiones
                    $_SESSION['usuario']       = $arrUsuario['usuario'];
                    $_SESSION['cedula']        = $arrUsuario['cedula'];
                    $_SESSION['nombre']        = $arrUsuario['nombre'];
                    $_SESSION['apellido']      = $arrUsuario['apellido'];
                    $_SESSION['nivel']         = $arrUsuario['nivel'];
                    $_SESSION['password']      = $clave;
                    $_SESSION['nivel']         = $arrUsuario['nivel'];
                    $_SESSION['notaEmergente'] = 1;
                    $codigo=(date("Ymd")).(date("His"));
                    $classregistroweb = $this->envia_registroweb("insert into segbitaco (cedula,fecha,hora,item,codigo)
                    values('".$_SESSION['cedula']."','".date("Y-m-d")."','".date("H:i:s")."','INTRANET','".$codigo."')");           
                    $error['error']   = "";
                    $error['usuario'] = TRUE;

                    // ---------------------------
                    // Diferenciar tipo de usuario
                    if ($arrUsuario['nivel'] == 'A') {
                        $_SESSION['tipo_usuario'] = 'administrativo';
                    } else if ($arrUsuario['nivel'] == 'N') {
                        $_SESSION['tipo_usuario'] = 'personal';
                    } else {
                        $_SESSION['tipo_usuario'] = 'desconocido';
                    }
                    // ---------------------------

                }else{
                    $error['error'] = "El usuario o clave es incorrecta";
                    $error['usuario'] = FALSE;
                }
            }else{
                $error['error'] = "El valor para clave se encuentra vacio";
                $error['usuario'] = FALSE;
            }
        }else{
            $error['error'] = "el valor para el usuario se encuentra vacio";
            $error['usuario'] = FALSE;
        }
        return $error;
    }
}
?>