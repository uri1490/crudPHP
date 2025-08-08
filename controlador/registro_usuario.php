<?php
if(!empty($_POST["registrar"])){
$email=$_POST["email"];
$nombre=$_POST["nombre"];
$password=$_POST["password"];

if (!empty($_POST["email"]) and !empty($_POST["nombre"]) and !empty($_POST["password"])) {
    # code...
    if (!empty($_POST["email"])) {
    # code...
    echo "bien" . $email;
$sql=$conexion->query("insert into user(email,nombre,password)values('$email','$nombre','$password')");
}
else{echo "vacio";}
}else{
    echo "hay campos vacios";
}
}

?>
<script>
    history.replaceState(null,null,location.pathname);
</script>