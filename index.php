<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
</head>
<body>
    <h1 class="text-center">Hola mundo!</h1>
    <div class="container-fluid row">
       
        <form class="col-4 p-3"  method="post">
             <?php
                include "modelo/conexion.php";
                include "controlador/registro_usuario.php";
            ?>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email address</label>
                    <input type="text" class="form-control" name="email" id="email" aria-describedby="emailHelp">
                    
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">nombre</label>
                    <input type="text" class="form-control" name="nombre" id="nombre" aria-describedby="nombreHelp">
                    
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">pasword</label>
                    <input type="text" class="form-control" name="password" id="password" aria-describedby="passwordHelp">
                    
                </div>
                
                <button type="submit" class="btn btn-primary" name="registrar" value="ok">Submit</button>
        </form>
    </div>
    <table class="table table-dark table-striped">
   <thead><tr>
    <th>id</th>
    <th>email</th>
    <th>nombre</th>
    <th>password</th>
    </tr>
</thead>
<tbody>
<?php
    include "modelo/conexion.php";
    
    $sql=$conexion->query("select * from user");
    while ($datos=$sql->fetch_object()) {?>    
<tr>
     
      <td><?=
        $datos->id    
            ?></td>
      <td><?=
        $datos->email   
            ?></td>
      <td><?=
        $datos->nombre    
            ?></td>
      <td><?=
        $datos->password    
            ?></td>
    </tr>
    <?php
        }
    ?>
</tbody>

</table>
    <div class="container-fluid row">
       
        <form class="col-4 p-3"  method="post">
             <?php
                include "modelo/conexion.php";
                include "controlador/buscar_usuario.php";
            ?>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">buscar</label>
                    <input type="text" class="form-control" name="buscar" id="buscar" aria-describedby="emailHelp">
                    
                </div>
                
                
                <button type="submit" class="btn btn-primary" name="btnbuscar" value="ok">Submit</button>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>