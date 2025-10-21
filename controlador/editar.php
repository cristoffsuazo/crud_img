<?php

if (!empty($_POST["btneditar"])) {
   // echo "Boton presionado";

   $id=$_POST["id"];
   $nombre=$_POST["nombre"];

   //Datos de la imagen
   $imagen=$_FILES["imagen"]["tmp_name"];
   $nombreImagen=$_FILES["imagen"]["name"];
   $tipoImagen=strtolower(pathinfo($nombreImagen,PATHINFO_EXTENSION));
   $directorio="archivos/";

   //Validando si se subio o no la imagen
   if (is_file($imagen)) {
        
    if ($tipoImagen=="jpg" or $tipoImagen=="jpeg" or $tipoImagen=="png") {

        //Eliminar imagen anterior
        try {
            unlink($nombre);
        } catch (\Throwable $th) {
            //throw $th;
        }

        //Guardando la nueva imagen
        $ruta = $directorio.$id.".".$tipoImagen;
        if (move_uploaded_file($imagen, $ruta)) {
            
            $editar=$conexion->query("UPDATE img SET foto='$ruta' WHERE id_img=$id");

            if ($editar==1) {
                echo "<div class='alert alert-success'>Imagen subida con Exito</div>";
            } else {
                echo "<div class='alert alert-danger'>Error al Editar la Imagen</div>";
            }
            
            
        } else {
            echo "<div class='alert alert-info'>Error al Subir la Imagen</div>";
        }
        
        
    } else {
        echo "<div class='alert alert-info'>El formato debe de ser jpg/jpeg/png</div>";
    }
    
   }else{
    echo "<div class='alert alert-info'>Debe de seleccionar una Imagen</div>";
   }?>
   
   <script>
     history.replaceState(null,null,location.pathname)
   </script>

<?php }



?>