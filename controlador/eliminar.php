<?php

if (!empty($_GET["id"]) and !empty($_GET["nombre"])) {
    $id=$_GET["id"];
    $nombre=$_GET["nombre"];

    //Eliminando la imagen del servidor
    try {
        unlink("$nombre");
    } catch (\Throwable $th) {
        //throw $th;
    }

    //Eliminando la imagen del a BD
    $eliminar=$conexion->query("DELETE FROM img WHERE id_img=$id");

    if ($eliminar == 1) {
        echo "<div class='alert alert-success'>Imagen Eliminada</div>";
    } else {
        echo "<div class='alert alert-danger'>Error al Eliminar la Imagen</div>";
    } ?>

    <script>
     history.replaceState(null,null,location.pathname)
   </script>
    
<?php }

?>