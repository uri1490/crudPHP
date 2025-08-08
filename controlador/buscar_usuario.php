<?php
exit(print_r($_POST));

    
if(isset($_POST["buscar"]) &&
    !empty($_POST["buscar"])){
    $id = $_POST["buscar"];
    $query = "SELECT * FROM user WHERE 
              id LIKE '%$id%' ";
    $sql = $conexion->query($query);

        while($datos=$sql->fetch_object()){
            echo $datos->nombre;

        }
    
    }


?>
<script>
    history.replaceState(null,null,location.pathname);
</script>