<?php
$move=isset($_GET["move"])?$_GET["move"]:null;
$controller=null;
switch($move){
    default:
        require_once(__DIR__."/../view/VIndex.html");
}
?>
