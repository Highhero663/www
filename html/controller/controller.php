<?php
require_once("CCodigoDeVerificacion.php");
$move=isset($_GET["move"])?$_GET["move"]:null;
$mail=isset($_GET["mail"])?$_GET["mail"]:null;
$action=isset($_GET["action"])?$_GET["action"]:null;
$controller=null;
switch($move){
    case "proyects":
      require_once(__DIR__."/../view/VProyectos.html");
      break;
    case "contact":
      require_once(__DIR__."/../view/VContacto.html");
      break;
    default:
	require_once(__DIR__."/../view/VIndex.html");
}
switch($mail){
    case "send":
      $controller=new CCodigoDeVerificacion();
        break;
}
switch($action){
    case "create":
      $controller->create($_POST);
	break;
}
?>
