<?php
$base_url="";
require_once("func.php");
$l=db_connect();
$id_page=3;
echo_body($id_page);
require($base_url."inc/top1.inc.php");
//==
?>
<?php
	if ($_GET['cat_id']) {
		$_GET['cat_id'] = mysql_real_escape_string($_GET['cat_id']);
		$_GET['cat_id'] = (int)$_GET['cat_id'];
		$PublicModule->index(array('section_include'=>array($_GET['cat_id'])));
	} elseif ($_GET['public_id']) {
		$_GET['public_id'] = mysql_real_escape_string($_GET['public_id']);
		$_GET['public_id'] = (int)$_GET['public_id'];
		$PublicModule->view(array('id'=>$_GET['public_id'], 'template' => 'public_not_template.tpl'));
	}
	else{
		$PublicModule->index(array('template' => 'public_block.tpl', 'section_include'=>array(16)));
	}
?>
<?php
//==
require($base_url."inc/bottom1.inc.php");?>