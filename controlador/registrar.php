<?php
if(!empty($_POST["btnregistrar"])){
   //PARA PODER SABER SI EL BOTON ESTA PRESIONADO  
  //  echo "<div class='alert alert-infor'>Boton presionado</div>";

    $imagen=$_FILES["imagen"]["tmp_name"];
    $nombreImagen=$_FILES["imagen"]["name"];
    $tipoImagen=strtolower(pathinfo($nombreImagen,PATHINFO_EXTENSION));
    $sizeImagen=$_FILES["imagen"]["size"];
    $directorio="archivos/";


    //Validando que la imagen sea formato ya sea jpg, png o jpeg
    if ($tipoImagen=="jpg" or $tipoImagen=="jpeg" or $tipoImagen=="png") {
        
        $registro=$conexion->query("INSERT INTO img(foto) values('')");
        $idRegistro=$conexion->insert_id;

        $ruta=$directorio.$idRegistro.".".$tipoImagen;
        $actualizarImagen=$conexion->query("UPDATE img SET foto='$ruta' WHERE id_img=$idRegistro ");

        //ALMACENANDO LA IMAGEN
        if (move_uploaded_file($imagen,$ruta)) {
            echo "<div class='alert alert-info'>Imagen Guardada</div>";
        }else{
            echo "<div class='alert alert-danger'>Error al Guardar</div>";
        }


    } else {
        echo "<div class='alert alert-info'>No se acepta ese formato</div>";
    }?>
    
    <script>
        history.replaceState(null,null,location.pathname)
    </script>
  
<?php }


?>