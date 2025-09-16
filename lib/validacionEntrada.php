<?php
/*Funciones que permiten ser usadas para validar las entradas del cliente
  Autor: Joseph Sánchez
*/

/*
  Permite pasar un arreglo numerico/escalar $array[0..9]
  para eliminar espacios en blanco
  Ej: $array[0]= "casa";
  		$array[1]= 2;
  		$array[2]= "joseph";
  
  retorna el arreglo sin espacios en blanco
  entre el principio y el final del valor  */
function eliminarEspacios($array) {
	for($i=0; $i<count($array); $i++) {
		 $valor = $array[$i];     
   	 $array[$i] = trim($valor);	
   }
   return $array;
}


/*
  Permite pasar un arreglo numerico/escalar $array[0..9]
  para eliminar espacios en blanco
  Ej: $array[0]= "casa";
  		$array[1]= 2;
  		$array[2]= "joseph";

  Permite verificar que los valores del arreglo no se encuentren
  vacios  
  
  Nota: solo se desea saber el valor booleano devuelto
  		  
  		  Si es verdadero, se le pasan los parametros a las sentencias sql
  		  Si es Falso, Se le envia un mensaje por pantalla al usuario que relleno los valores*/
function comprabarValores($array){
	for($i=0; $i<count($array); $i++) {
		 if(!empty($array[$i])){
		 	return true;
		 }else {
			return false;		 
		 }
	}
}


//PARA APLICAR DIRECATAMENTE SOBRE EL ARREGLO ASOSIATIVO $_POST
function eliminarEspaciosPOST(){
  foreach($_POST as $arrayAssoc){
    $_POST = trim($arrayAssoc);
  }
  return $_POST;
} 

function comprobarValoresPOST($arrayAssoc){
  $cant =0;
  $total = 0;
  foreach($arrayAssoc as $a){
    $limpio = trim($a);
      if(!empty($limpio)){

        //AL ENTRAR, SIGNIFICA QUE EL CAMPO NO SE ENCUENTRA VACIO
        $cant++;
      }else{
        //AL ENTRAR, NO ACUMULA
      }

    //CONTABILISA CUANTOS CAMPOS POSEE EL ARREGLO
    $total++;
    }

    //SI LA CANTIDAD ES IGUAL A LA CANTIDAD DE CAMPOS DE ENTRADA
    //SIGNIFICA QUE TODOS POSEEN VALORES
    //DE LO CONTRARIO, EN ALGUNO DE LOS CAMPOS DE ENTRADA SE ENCUENTRA VACIO
    //PARA QUE DEVUELVA TRUE TIENE QUE SER
    //Ej:
    //4 = 4
    if ($cant == $total) {
          return true;
    }else{
          return false;
    }
  }


?>