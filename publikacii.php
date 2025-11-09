<?php
$base_url="";
require_once("func.php");
$l=db_connect();
$id_page=5;
echo_body($id_page);
require($base_url."inc/top1.inc.php");
//==
?>

<?php
//==
require($base_url."inc/bottom1.inc.php");?>