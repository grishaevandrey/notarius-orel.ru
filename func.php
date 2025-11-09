<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once("config.inc.php");
require_once('libs/Smarty.class.php');
$smarty = new Smarty;
$smarty->cache_dir = "template/cache";
$smarty->template_dir = "template";
$smarty->compile_dir = "template/templates_c";

setlocale(LC_ALL, "ru_RU.UTF-8");

function db_connect() {
    global $mysql_host, $mysql_user, $mysql_pass,$mysql_dbName;
    $l=MYSQL_CONNECT($mysql_host, $mysql_user, $mysql_pass) OR DIE ("Не могу создать соединение ");
    mysql_query("SET NAMES utf8");

    mysql_select_db($mysql_dbName) or die("Не могу выбрать базу данных ");
    return $l;
}
function db_connect_strana() {
    global $mysql_host_strana, $mysql_user_strana, $mysql_pass_strana,$mysql_dbName_strana;
    $l2=MYSQL_PCONNECT($mysql_host_strana, $mysql_user_strana, $mysql_pass_strana) OR DIE ("Не могу создать соединение ");

    mysql_select_db($mysql_dbName_strana) or die("Не могу выбрать базу данных ");
    return $l2;
}
function sql($a)
{
    return mysql_query($a);
}
function sqlget($a)
{
    return @mysql_fetch_array($a);
}

function sqlval($a)
{
    return sqlget(sql($a));
}

function fetchAll( $query ) {
	$entry = array();
	$result = mysql_query( $query );
    if ($result) {
        while ( $row = mysql_fetch_assoc( $result ) ) {
            foreach ( $row as $key => $value ) {
                $temp[$key] = $value;
            }
            $entry[] = $temp;
        }
        return $entry;
    } else {
        return error();
    }
	
}

function error() {
    print(htmlspecialchars(mysql_error()));
}

function getIp()
{
    global $REMOTE_ADDR;
    global $HTTP_X_FORWARDED_FOR, $HTTP_X_FORWARDED, $HTTP_FORWARDED_FOR, $HTTP_FORWARDED;
    global $HTTP_VIA, $HTTP_X_COMING_FROM, $HTTP_COMING_FROM;
    global $HTTP_SERVER_VARS, $HTTP_ENV_VARS;

    // Get some server/environment variables values
    if (empty($REMOTE_ADDR)) {
        if (!empty($_SERVER) && isset($_SERVER['REMOTE_ADDR'])) {
            $REMOTE_ADDR = $_SERVER['REMOTE_ADDR'];
        }
        else if (!empty($_ENV) && isset($_ENV['REMOTE_ADDR'])) {
            $REMOTE_ADDR = $_ENV['REMOTE_ADDR'];
        }
        else if (!empty($HTTP_SERVER_VARS) && isset($HTTP_SERVER_VARS['REMOTE_ADDR'])) {
            $REMOTE_ADDR = $HTTP_SERVER_VARS['REMOTE_ADDR'];
        }
        else if (!empty($HTTP_ENV_VARS) && isset($HTTP_ENV_VARS['REMOTE_ADDR'])) {
            $REMOTE_ADDR = $HTTP_ENV_VARS['REMOTE_ADDR'];
        }
        else if (@getenv('REMOTE_ADDR')) {
            $REMOTE_ADDR = getenv('REMOTE_ADDR');
        }
    } // end if
    if (empty($HTTP_X_FORWARDED_FOR)) {
        if (!empty($_SERVER) && isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $HTTP_X_FORWARDED_FOR = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }
        else if (!empty($_ENV) && isset($_ENV['HTTP_X_FORWARDED_FOR'])) {
            $HTTP_X_FORWARDED_FOR = $_ENV['HTTP_X_FORWARDED_FOR'];
        }
        else if (!empty($HTTP_SERVER_VARS) && isset($HTTP_SERVER_VARS['HTTP_X_FORWARDED_FOR'])) {
            $HTTP_X_FORWARDED_FOR = $HTTP_SERVER_VARS['HTTP_X_FORWARDED_FOR'];
        }
        else if (!empty($HTTP_ENV_VARS) && isset($HTTP_ENV_VARS['HTTP_X_FORWARDED_FOR'])) {
            $HTTP_X_FORWARDED_FOR = $HTTP_ENV_VARS['HTTP_X_FORWARDED_FOR'];
        }
        else if (@getenv('HTTP_X_FORWARDED_FOR')) {
            $HTTP_X_FORWARDED_FOR = getenv('HTTP_X_FORWARDED_FOR');
        }
    } // end if
    if (empty($HTTP_X_FORWARDED)) {
        if (!empty($_SERVER) && isset($_SERVER['HTTP_X_FORWARDED'])) {
            $HTTP_X_FORWARDED = $_SERVER['HTTP_X_FORWARDED'];
        }
        else if (!empty($_ENV) && isset($_ENV['HTTP_X_FORWARDED'])) {
            $HTTP_X_FORWARDED = $_ENV['HTTP_X_FORWARDED'];
        }
        else if (!empty($HTTP_SERVER_VARS) && isset($HTTP_SERVER_VARS['HTTP_X_FORWARDED'])) {
            $HTTP_X_FORWARDED = $HTTP_SERVER_VARS['HTTP_X_FORWARDED'];
        }
        else if (!empty($HTTP_ENV_VARS) && isset($HTTP_ENV_VARS['HTTP_X_FORWARDED'])) {
            $HTTP_X_FORWARDED = $HTTP_ENV_VARS['HTTP_X_FORWARDED'];
        }
        else if (@getenv('HTTP_X_FORWARDED')) {
            $HTTP_X_FORWARDED = getenv('HTTP_X_FORWARDED');
        }
    } // end if
    if (empty($HTTP_FORWARDED_FOR)) {
        if (!empty($_SERVER) && isset($_SERVER['HTTP_FORWARDED_FOR'])) {
            $HTTP_FORWARDED_FOR = $_SERVER['HTTP_FORWARDED_FOR'];
        }
        else if (!empty($_ENV) && isset($_ENV['HTTP_FORWARDED_FOR'])) {
            $HTTP_FORWARDED_FOR = $_ENV['HTTP_FORWARDED_FOR'];
        }
        else if (!empty($HTTP_SERVER_VARS) && isset($HTTP_SERVER_VARS['HTTP_FORWARDED_FOR'])) {
            $HTTP_FORWARDED_FOR = $HTTP_SERVER_VARS['HTTP_FORWARDED_FOR'];
        }
        else if (!empty($HTTP_ENV_VARS) && isset($HTTP_ENV_VARS['HTTP_FORWARDED_FOR'])) {
            $HTTP_FORWARDED_FOR = $HTTP_ENV_VARS['HTTP_FORWARDED_FOR'];
        }
        else if (@getenv('HTTP_FORWARDED_FOR')) {
            $HTTP_FORWARDED_FOR = getenv('HTTP_FORWARDED_FOR');
        }
    } // end if
    if (empty($HTTP_FORWARDED)) {
        if (!empty($_SERVER) && isset($_SERVER['HTTP_FORWARDED'])) {
            $HTTP_FORWARDED = $_SERVER['HTTP_FORWARDED'];
        }
        else if (!empty($_ENV) && isset($_ENV['HTTP_FORWARDED'])) {
            $HTTP_FORWARDED = $_ENV['HTTP_FORWARDED'];
        }
        else if (!empty($HTTP_SERVER_VARS) && isset($HTTP_SERVER_VARS['HTTP_FORWARDED'])) {
            $HTTP_FORWARDED = $HTTP_SERVER_VARS['HTTP_FORWARDED'];
        }
        else if (!empty($HTTP_ENV_VARS) && isset($HTTP_ENV_VARS['HTTP_FORWARDED'])) {
            $HTTP_FORWARDED = $HTTP_ENV_VARS['HTTP_FORWARDED'];
        }
        else if (@getenv('HTTP_FORWARDED')) {
            $HTTP_FORWARDED = getenv('HTTP_FORWARDED');
        }
    } // end if
    if (empty($HTTP_VIA)) {
        if (!empty($_SERVER) && isset($_SERVER['HTTP_VIA'])) {
            $HTTP_VIA = $_SERVER['HTTP_VIA'];
        }
        else if (!empty($_ENV) && isset($_ENV['HTTP_VIA'])) {
            $HTTP_VIA = $_ENV['HTTP_VIA'];
        }
        else if (!empty($HTTP_SERVER_VARS) && isset($HTTP_SERVER_VARS['HTTP_VIA'])) {
            $HTTP_VIA = $HTTP_SERVER_VARS['HTTP_VIA'];
        }
        else if (!empty($HTTP_ENV_VARS) && isset($HTTP_ENV_VARS['HTTP_VIA'])) {
            $HTTP_VIA = $HTTP_ENV_VARS['HTTP_VIA'];
        }
        else if (@getenv('HTTP_VIA')) {
            $HTTP_VIA = getenv('HTTP_VIA');
        }
    } // end if
    if (empty($HTTP_X_COMING_FROM)) {
        if (!empty($_SERVER) && isset($_SERVER['HTTP_X_COMING_FROM'])) {
            $HTTP_X_COMING_FROM = $_SERVER['HTTP_X_COMING_FROM'];
        }
        else if (!empty($_ENV) && isset($_ENV['HTTP_X_COMING_FROM'])) {
            $HTTP_X_COMING_FROM = $_ENV['HTTP_X_COMING_FROM'];
        }
        else if (!empty($HTTP_SERVER_VARS) && isset($HTTP_SERVER_VARS['HTTP_X_COMING_FROM'])) {
            $HTTP_X_COMING_FROM = $HTTP_SERVER_VARS['HTTP_X_COMING_FROM'];
        }
        else if (!empty($HTTP_ENV_VARS) && isset($HTTP_ENV_VARS['HTTP_X_COMING_FROM'])) {
            $HTTP_X_COMING_FROM = $HTTP_ENV_VARS['HTTP_X_COMING_FROM'];
        }
        else if (@getenv('HTTP_X_COMING_FROM')) {
            $HTTP_X_COMING_FROM = getenv('HTTP_X_COMING_FROM');
        }
    } // end if
    if (empty($HTTP_COMING_FROM)) {
        if (!empty($_SERVER) && isset($_SERVER['HTTP_COMING_FROM'])) {
            $HTTP_COMING_FROM = $_SERVER['HTTP_COMING_FROM'];
        }
        else if (!empty($_ENV) && isset($_ENV['HTTP_COMING_FROM'])) {
            $HTTP_COMING_FROM = $_ENV['HTTP_COMING_FROM'];
        }
        else if (!empty($HTTP_COMING_FROM) && isset($HTTP_SERVER_VARS['HTTP_COMING_FROM'])) {
            $HTTP_COMING_FROM = $HTTP_SERVER_VARS['HTTP_COMING_FROM'];
        }
        else if (!empty($HTTP_ENV_VARS) && isset($HTTP_ENV_VARS['HTTP_COMING_FROM'])) {
            $HTTP_COMING_FROM = $HTTP_ENV_VARS['HTTP_COMING_FROM'];
        }
        else if (@getenv('HTTP_COMING_FROM')) {
            $HTTP_COMING_FROM = getenv('HTTP_COMING_FROM');
        }
    } // end if

    // Gets the default ip sent by the user
    if (!empty($REMOTE_ADDR)) {
        $direct_ip = $REMOTE_ADDR;
    }

    // Gets the proxy ip sent by the user
    $proxy_ip = '';
    if (!empty($HTTP_X_FORWARDED_FOR)) {
        $proxy_ip = $HTTP_X_FORWARDED_FOR;
    } else if (!empty($HTTP_X_FORWARDED)) {
        $proxy_ip = $HTTP_X_FORWARDED;
    } else if (!empty($HTTP_FORWARDED_FOR)) {
        $proxy_ip = $HTTP_FORWARDED_FOR;
    } else if (!empty($HTTP_FORWARDED)) {
        $proxy_ip = $HTTP_FORWARDED;
    } else if (!empty($HTTP_VIA)) {
        $proxy_ip = $HTTP_VIA;
    } else if (!empty($HTTP_X_COMING_FROM)) {
        $proxy_ip = $HTTP_X_COMING_FROM;
    } else if (!empty($HTTP_COMING_FROM)) {
        $proxy_ip = $HTTP_COMING_FROM;
    } // end if... else if...

    // Returns the true IP if it has been found, else FALSE
    if (empty($proxy_ip)) {
        // True IP without proxy
        return $direct_ip;
    } else {
        $is_ip = ereg('^([0-9]{1,3}\.){3,3}[0-9]{1,3}', $proxy_ip, $regs);
        if ($is_ip && (count($regs) > 0)) {
            // True IP behind a proxy
            return $regs[0];
        } else {
            // Can't define IP: there is a proxy but we don't have
            // information about the true IP
            return FALSE;
        }
    }
}
/////////////////////// постраничный вывод
function list_all($total,$link,$kol_page,$page,$perpage,$name_ofs, $end_list = 0) {
    $min=$page-$kol_page;
    $max=$page+$kol_page;
    if ($ofs == "") $ofs=0;
    if ($min < 1) $min=1;
    if ($max >= ceil($total/$perpage)) $max = ceil($total/$perpage);
    //echo $max;
    if (($min) > 1) {
        if ($end_list == 1) {
            echo "&nbsp;<a href='".$link."&$name_ofs=0&page=1' title='Первая'><font class='page_unsel'>1</font></a>&nbsp;";
        }
        $min=$min-1;
        if ($min < 1) $min=1;
        $ofs=($min-1)*$perpage;
        echo "&nbsp;<a href='".$link."&$name_ofs=".$ofs."&page=".$min."' title='Предыдущая'><font class='page'>...</font></a>&nbsp;";
        $min=$min+1;
    }
    for  ($i=$min; $i<=$max; $i++) {
        $ofs=($i - 1)*$perpage;
        if ($i <> $page) echo "&nbsp;<a href='".$link."&$name_ofs=".$ofs."&page=".$i."'><font class='page_unsel'>$i</font></a>&nbsp;";
        else echo "<b>&nbsp;<font class='page_sel'>&nbsp;$i&nbsp;</font>&nbsp;</b>";

    }
    if ($max < ceil($total/$perpage)) {
        $ofs=$max*$perpage;
        $max=$max+1;
        echo "&nbsp;<a href='".$link."&$name_ofs=".$ofs."&page=".$max."' title='Следующая'><font class='page'>...</font></a>&nbsp;";
    }
    if ($end_list == 1) {
        if ($max < ceil($total/$perpage)) {
            $ofs=(ceil($total/$perpage) - 1)*$perpage;

            echo "&nbsp;<a href='".$link."&$name_ofs=".$ofs."&page=".ceil($total/$perpage)."' title='Последняя'><font class='page_unsel'>".ceil($total/$perpage)."</font></a>&nbsp;";
        }
    }
}
////////////////////// проверка пользователя

/////////////////// закачка фотографий
function upload_foto($foto, $wnew = 250, $width_new=600, $sm = 1, $long = 1, $katalog_foto = "user_foto", $orig = 0) {
         global $login, $base_url, $name_foto_sm, $data_source, $abs_url, $sub_domen_cfg;
         if ($long == 0) $sm =1;
         if ($sm == 0) $long  =1;
         if (trim($foto)<>'none') {
         $size=getimagesize($foto);
         $type="";
         if ( $size[2]==1) $type="gif";
         if ( $size[2]==2) $type="jpeg";
         if ( $size[2]==3) $type="png";
         //if ( $size[2]==6) $type="bmp";
         if ($type == "") {
             echo "<script>alert('Внимание! Вы пытаетесь добавить фотку не поддерживаемого формата. Формат фото должен быть gif, jpg, png! -".$size[2]."')</script>";
             return "";
             }
        // if ( $size[2]==6) $type="bmp";
         //if ( $size[2]==7) $type="tif";
         if ($type=="") $type=substr($foto_name,strrpos($foto_name,".")+1,4);
         if (!$file=fopen($foto, "rb")) echo "Невозможно открыть файл";
         else {

         $blob_foto=fread($file, filesize($foto)); // чтение
         preg_match_all("/[0-9]{4}\:[0-9]{2}\:[0-9]{2} [0-9]{2}\:[0-9]{2}\:[0-9]{2}/",$blob_foto,$data_source1);
         $cnt=count($data_source1);
         $data_source=$data_source1[0][$cnt];
         $name_foto=md5(microtime());
         if ($orig == 1) {  // оригинальное фото
            $b_orig=move_uploaded_file($foto, $katalog_foto."/".$name_foto."_orig.".$type);
            if (!$b_orig) echo "Оригинальное фото не сохранено";
         }
         if ( $size[2]==1) $name_foto_gif=$name_foto;
         if ( $size[2]==6) $name_foto_bmp=$name_foto;
         $name_foto_sm=$name_foto."_sm.".$type;    // маленькое имя
         $name_foto_sm2=$name_foto."_sm2.".$type;

         $name_foto.=".".$type;
         $imgfile=fopen($katalog_foto."/".$name_foto,"wb");
         if (!$imgfile) echo "Файл не создан";

         fwrite($imgfile,$blob_foto);   //записать большой
         fclose($imgfile);
         $width=$size[0];
         $height=$size[1];
             ///////////////////

///////////////////////////////////
             if ($type == "jpeg") {
                 $im_in = ImageCreateFromJpeg($katalog_foto."/".$name_foto);
                 ////////////////большую
                 if (($width > $width_new) && ($long == 1)) {
                     $prop2=$size[0]/$width_new;
                     $h_new2=round($size[1]/$prop2);
                     if ($h_new2 > $width_new) {
                         $h_new2=$width_new;
                         $prop=$size[1]/$h_new2;
                         $width_new=round($size[0]/$prop);
                     }
                     $im_out = @imagecreatetruecolor($width_new,$h_new2);
                    // imageantialias ($im_out, true);
                     imageCopyResampled($im_out, $im_in, 0, 0, 0, 0, $width_new,$h_new2, $size[0], $size[1]);
                    // $im_logo = ImageCreateFromPng($abs_url."/image/foto_logo.png");
                    // imageCopy($im_in, $im_logo, $width - 51, $height - 36, 0, 0, 51, 36);
                     $black=imagecolorallocate($im_in,30,30,30);
                     imagestring($im_in, 3, 5,5,"(c) ".$sub_domen_cfg,$black);
                     unlink($katalog_foto."/".$name_foto);
                     imageJpeg($im_out,$katalog_foto."/".$name_foto, 100);
                     ImageDestroy($im_out);
                 }
                 //////////////// маленькую
                 if ($sm == 1) {
                     $prop=$size[0]/$wnew;
                     $h_new=round($size[1]/$prop);
                     if ($h_new > $wnew) {
                         $h_new=$wnew;
                         $prop=$size[1]/$h_new;
                         $wnew=round($size[0]/$prop);
                     }
                     $im_out = @imagecreatetruecolor($wnew,$h_new);
                    // imageantialias ($im_out, true);
                     imageCopyResampled($im_out, $im_in, 0, 0, 0, 0, $wnew,$h_new, $size[0], $size[1]);
                     imageJpeg($im_out,$katalog_foto."/".$name_foto_sm, 100);
                     ImageDestroy($im_out);
                     
                     $wnew = 120;
                     $prop=$size[0]/$wnew;
                     $h_new=round($size[1]/$prop);
                     if ($h_new > $wnew) {
                         $h_new=$wnew;
                         $prop=$size[1]/$h_new;
                         $wnew=round($size[0]/$prop);
                     }
                     $im_out = @imagecreatetruecolor($wnew,$h_new);
                    // imageantialias ($im_out, true);
                     imageCopyResampled($im_out, $im_in, 0, 0, 0, 0, $wnew,$h_new, $size[0], $size[1]);
                     imageJpeg($im_out,$katalog_foto."/".$name_foto_sm2, 100);
                     ImageDestroy($im_out);
                 }
                 ImageDestroy($im_in);
                 if ($long == 0) {
                     unlink($katalog_foto."/".$name_foto);
                     $name_foto="";
                     }
             }
             if ($type == "gif") {
                 $im_in = @ImageCreateFromGif($katalog_foto."/".$name_foto);
                 ////////////////большую
                 if (($width > $width_new) && ($long == 1)) {
                     $prop2=$size[0]/$width_new;
                     $h_new2=round($size[1]/$prop2);
                     if ($h_new2 > $width_new) {
                         $h_new2=$width_new;
                         $prop=$size[1]/$h_new2;
                         $width_new=round($size[0]/$prop);
                     }
                     $im_out = @imagecreatetruecolor($width_new,$h_new2);
                    // imageantialias ($im_out, true);
                     imageCopyResampled($im_out, $im_in, 0, 0, 0, 0, $width_new,$h_new2, $size[0], $size[1]);
                     //$im_logo = ImageCreateFromPng($abs_url."/image/foto_logo.png");
                     //imageCopy($im_out, $im_logo, $width - 51, $height - 36, 0, 0, 51, 36);
                     $black=imagecolorallocate($im_in,30,30,30);
                     imagestring($im_in, 3, 5,5,"(c) InfoOrel.ru",$black);
                     unlink($katalog_foto."/".$name_foto);
                     imagegif($im_out,$katalog_foto."/".$name_foto_gif.".gif");
                     ImageDestroy($im_out);
                     $name_foto=$name_foto_gif.".gif";
                 }
                 //////////////// маленькую
                 if ($sm == 1) {
                     $prop=$size[0]/$wnew;
                     $h_new=round($size[1]/$prop);
                     if ($h_new > $wnew) {
                         $h_new=$wnew;
                         $prop=$size[1]/$h_new;
                         $wnew=round($size[0]/$prop);
                     }
                     $im_out = @imagecreatetruecolor($wnew,$h_new);
                    // imageantialias ($im_out, true);
                     imageCopyResampled($im_out, $im_in, 0, 0, 0, 0, $wnew,$h_new, $size[0], $size[1]);
                     imagegif($im_out,$katalog_foto."/".$name_foto_gif."_sm.gif");
                     ImageDestroy($im_out);
                 }
                 ImageDestroy($im_in);
                 if ($long == 0) {
                     unlink($katalog_foto."/".$name_foto);
                     $name_foto="";
                     $name_foto_sm=$name_foto_gif."_sm.gif";
                     }

             }
///////////////////////////////////////////

///////////////////////////////////////////
             if ($type == "png") {
                $im_in = ImageCreateFromPng($katalog_foto."/".$name_foto);
                 ////////////////большую
                 if (($width > $width_new) && ($long == 1))  {
                     $prop2=$size[0]/$width_new;
                     $h_new2=round($size[1]/$prop2);
                     if ($h_new2 > $width_new) {
                         $h_new2=$width_new;
                         $prop=$size[1]/$h_new2;
                         $width_new=round($size[0]/$prop);
                     }
                     $im_out = @imagecreatetruecolor($width_new,$h_new2);
                     //imageantialias ($im_out, true);
					 imageAlphaBlending($im_out, false);
					 imageSaveAlpha($im_out, true);
                     imageCopyResampled($im_out, $im_in, 0, 0, 0, 0, $width_new,$h_new2, $size[0], $size[1]);
                     //$im_logo = ImageCreateFromPng($abs_url."/image/foto_logo.png");
                     //imageCopy($im_out, $im_logo, $width - 51, $height - 36, 0, 0, 51, 36);
                     $black=imagecolorallocate($im_in,30,30,30);
                     imagestring($im_in, 3, 5,5,"(c) InfoOrel.ru",$black);
                     unlink($katalog_foto."/".$name_foto);
                     imagePng($im_out,$katalog_foto."/".$name_foto);
                     ImageDestroy($im_out);
                 }
                 //////////////// маленькую
                 if ($sm==1) {
                     $prop=$size[0]/$wnew;
                     $h_new=round($size[1]/$prop);
                     if ($h_new > $wnew) {
                         $h_new=$wnew;
                         $prop=$size[1]/$h_new;
                         $wnew=round($size[0]/$prop);
                     }
                     $im_out = @imagecreatetruecolor($wnew,$h_new);
                     //imageantialias ($im_out, true);
					 imageAlphaBlending($im_out, false);
					 imageSaveAlpha($im_out, true);
                     imageCopyResampled($im_out, $im_in, 0, 0, 0, 0, $wnew,$h_new, $size[0], $size[1]);
                     imagePng($im_out,$katalog_foto."/".$name_foto_sm);
                     ImageDestroy($im_out);

                 }
                 ImageDestroy($im_in);
                 if ($long == 0) {
                     unlink($katalog_foto."/".$name_foto);
                     $name_foto="";
                     }
             }

      //  }  //////////////////////////////////////
         fclose($file);
         }

       return $name_foto;
      }

}
function upload_photo($foto, $wnew = 250, $width_new=600, $sm = 1, $long = 1, $katalog_foto = "user_foto") {
    global $login, $base_url, $name_foto_sm;
    if ($long == 0) $sm =1;
    if ($sm == 0) $long  =1;
    if (trim($foto)<>'none') {
        $size=getimagesize($foto);
        $type="";
        if ( $size[2]==1) $type="gif";
        if ( $size[2]==2) $type="jpeg";
        if ( $size[2]==3) $type="png";
        
        if ($type == "") {
            echo "<script>alert('Внимание! Вы пытаетесь добавить фотку не поддерживаемого формата. Формат фото должен быть gif, jpg, png!')</script>";
            return "";
        }
        // if ( $size[2]==6) $type="bmp";
        //if ( $size[2]==7) $type="tif";
        if ($type=="") $type=substr($foto_name,strrpos($foto_name,".")+1,4);
        if (!$file=fopen($foto, "rb")) echo "Невозможно открыть файл";
        else {

            $blob_foto=fread($file, filesize($foto)); // чтение
            $name_foto=md5(microtime());
            if ( $size[2]==1) $name_foto_gif=$name_foto;
            if ( $size[2]==6) $name_foto_bmp=$name_foto;
            $name_foto_sm=$name_foto."_sm.".$type;    // маленькое имя

            $name_foto.=".".$type;
            $imgfile=fopen($katalog_foto."/".$name_foto,"wb");
            if (!$imgfile) echo "Файл не создан";

            fwrite($imgfile,$blob_foto);   //записать большой
            fclose($imgfile);
            $width=$size[0];
            $height=$size[1];
            ///////////////////

            ///////////////////////////////////
            if ($type == "jpeg") {
                $im_in = ImageCreateFromJpeg($katalog_foto."/".$name_foto);
                ////////////////большую
                if (($width > $width_new) && ($long == 1)) {
                    $prop2=$size[0]/$width_new;
                    $h_new2=round($size[1]/$prop2);
                    $im_out = @imagecreatetruecolor($width_new,$h_new2);
                    // imageantialias ($im_out, true);
                    imageCopyResampled($im_out, $im_in, 0, 0, 0, 0, $width_new,$h_new2, $size[0], $size[1]);
                    unlink($katalog_foto."/".$name_foto);
                    imageJpeg($im_out,$katalog_foto."/".$name_foto, 80);
                    ImageDestroy($im_out);
                }
                //////////////// маленькую
                if ($sm == 1) {
                    $prop=$size[0]/$wnew;
                    $h_new=round($size[1]/$prop);
                    $im_out = @imagecreatetruecolor($wnew,$h_new);
                    // imageantialias ($im_out, true);
                    imageCopyResampled($im_out, $im_in, 0, 0, 0, 0, $wnew,$h_new, $size[0], $size[1]);
                    imageJpeg($im_out,$katalog_foto."/".$name_foto_sm, 80);
                    ImageDestroy($im_out);
                }
                ImageDestroy($im_in);
                if ($long == 0) {
                    unlink($katalog_foto."/".$name_foto);
                    $name_foto="";
                }
            }
            if ($type == "gif") {
                $im_in = @ImageCreateFromGif($katalog_foto."/".$name_foto);
                ////////////////большую
                if (($width > $width_new) && ($long == 1)) {
                    $prop2=$size[0]/$width_new;
                    $h_new2=round($size[1]/$prop2);
                    $im_out = @imagecreatetruecolor($width_new,$h_new2);
                    // imageantialias ($im_out, true);
                    imageCopyResampled($im_out, $im_in, 0, 0, 0, 0, $width_new,$h_new2, $size[0], $size[1]);
                    unlink($katalog_foto."/".$name_foto);
                    imageGif($im_out,$katalog_foto."/".$name_foto_gif.".gif");
                    ImageDestroy($im_out);
                    $name_foto=$name_foto_gif.".jpeg";
                }
                //////////////// маленькую
                if ($sm == 1) {
                    $prop=$size[0]/$wnew;
                    $h_new=round($size[1]/$prop);
                    $im_out = @imagecreatetruecolor($wnew,$h_new);
                    // imageantialias ($im_out, true);
                    imageCopyResampled($im_out, $im_in, 0, 0, 0, 0, $wnew,$h_new, $size[0], $size[1]);
                    imageGif($im_out,$katalog_foto."/".$name_foto_gif."_sm.gif");
                    ImageDestroy($im_out);
                }
                ImageDestroy($im_in);
                if ($long == 0) {
                    unlink($katalog_foto."/".$name_foto);
                    $name_foto="";
                    $name_foto_sm=$name_foto_gif."_sm.png";
                }

            }
            ///////////////////////////////////////////

            ///////////////////////////////////////////
            if ($type == "png") {
                $im_in = ImageCreateFromPng($katalog_foto."/".$name_foto);
                ////////////////большую
                if (($width > $width_new) && ($long == 1))  {
                    $prop2=$size[0]/$width_new;
                    $h_new2=round($size[1]/$prop2);
                    $im_out = @imagecreatetruecolor($width_new,$h_new2);
                    //imageantialias ($im_out, true);
					 imageAlphaBlending($im_out, false);
					 imageSaveAlpha($im_out, true);
                    imageCopyResampled($im_out, $im_in, 0, 0, 0, 0, $width_new,$h_new2, $size[0], $size[1]);

                    unlink($katalog_foto."/".$name_foto);
                    imagePng($im_out,$katalog_foto."/".$name_foto);
                    ImageDestroy($im_out);
                }
                //////////////// маленькую
                if ($sm==1) {
                    $prop=$size[0]/$wnew;
                    $h_new=round($size[1]/$prop);
                    $im_out = @imagecreatetruecolor($wnew,$h_new);
                    //imageantialias ($im_out, true);
					 imageAlphaBlending($im_out, false);
					 imageSaveAlpha($im_out, true);
                    imageCopyResampled($im_out, $im_in, 0, 0, 0, 0, $wnew,$h_new, $size[0], $size[1]);
                    imagePng($im_out,$katalog_foto."/".$name_foto_sm);
                    ImageDestroy($im_out);

                }
                ImageDestroy($im_in);
                if ($long == 0) {
                    unlink($katalog_foto."/".$name_foto);
                    $name_foto="";
                }
            }

            //  }  //////////////////////////////////////
            fclose($file);
        }

        return $name_foto;
    }

}

function pregtrim($str) {
    return preg_replace("/[^\x20-\xFF]/","",@strval($str));
}

//=================================================================================
function echo_body($id_page) {    // вывод страницы
    global $page_name, $title, $description,$keywords, $style, $ip, $id_user_sess, $_SESSION, $user_right, $PHPSESSID, $id_lang, $name_page;
    if (!isset($l)) $l=db_connect();
    $rpage=sqlval("select title,meta, keywords, top_name, bottom_name, style, status_id, file_name, language_id, katalog.name as name from katalog, template where template_id=template.id and katalog.id='".$id_page."'");
    $page_name = $rpage['name'];
    if (!$rpage) error();
    $title=$rpage['title'];
	
	if ($_REQUEST['public_item_id'] > 0) {
    	$r_title=sqlval("select title from public where url='".mysql_real_escape_string($_REQUEST['public_item_id'])."'");
        $title=$r_title['title'];
    }
	if ($_REQUEST['public_cat_id'] > 0) {
    	$r_title=sqlval("select name from public_razdel where url='".mysql_real_escape_string($_REQUEST['public_cat_id'])."'");
        $title=$r_title['name'];
    }
	
    if ($_REQUEST['id_news'] > 0) {
    	$r_title=sqlval("select news_header from news where id='".intval($_REQUEST['id_news'])."'");
        $title=$r_title['news_header'];
    }
	if ($_REQUEST['id_razdel'] > 0) {
		$r_title=sqlval("select * from news_razdel where id='".intval($_REQUEST['id_razdel'])."'");
        $title=$r_title['name'];
    }
    if ($_REQUEST['public_id'] > 0) {
    	$r_title=sqlval("select header from public where id='".intval($_REQUEST['public_id'])."'");
        $title=$r_title['header'];
    }
	if ($_REQUEST['gal_id'] > 0) {
    	$r_title=sqlval("select name from foto_razdel where id='".intval($_REQUEST['gal_id'])."'");
        $title=$r_title['name'];
    }/*
	if ( $_GET['cat_id'] != '' ) {
		$row=sqlval("select * from price_katalog where id='{$_GET['cat_id']}'");
		$selected[] = $row['name'];
		
		while ( $row['id_parent'] != 0 ) {
			$row=sqlval("select * from price_katalog where id='{$row['id_parent']}'");
			$selected[] = $row['name'];
		}
		if (count($selected) > 1) {
			$title = implode(" | ", $selected );
		} else {
			$title = $selected[0];
		}
    }*/
	
	if ($_REQUEST['cat_id'] > 0) {
		$r_title=sqlval("select * from public_razdel where id='".intval($_REQUEST['cat_id'])."'");
        $title=$r_title['name'];
    }
    if ( $_GET['id_tovar'] != '' ) {
	 	 $row=sqlval("select * from price where id='{$_GET['id_tovar']}'");
		 $selected[] = $row['name'];
		
		$row=sqlval("select * from price_katalog where id='{$row['id_katalog']}'");
		$selected[] = $row['name'];
		
		while ( $row['id_parent'] != 0 ) {
			$row=sqlval("select * from price_katalog where id='{$row['id_parent']}'");
			$selected[] = $row['name'];
		}
		if (count($selected) > 1) {
			$title = implode(" | ", $selected );
		} else {
			$title = $selected[0];
		}
    }
    if ($_GET['id']) {
        $_GET['id'] = (int)$_GET['id'];

        $row=sqlval("SELECT * FROM portfolio WHERE id = {$_GET['id']}");
        if ($row['title']) {
            $title = $row['title'];    
        } else {
            $title = $row['text'];
        }
    }
	if ((preg_match('/^[a-zA-Z0-9_-]{1,}$/', $_GET['id_public']))and ($_SERVER['PHP_SELF']=='/stati_art.php') )
	{
		$r_title=sqlval("select title from publicseo where url='".$_GET['id_public']."'");
		$title=$r_title['title'];
	}
    $description=$rpage['meta'];
    $keywords=$rpage['keywords'];
    $style=$rpage['style'];
    $id_lang=$rpage['lang'];
    $name_page=$rpage['name'];
    if ($rpage['status_id'] == 1) {
        echo "Страница находится в стадии разработки";
        exit;
    }
    if ($rpage['status'] == 4) {
        if ($id_user_sess == "" || $user_right < 1) {
            echo "У Вас нет прав для просмотра этой страницы";
            exit;
        }
    }
}
//========================================================================
function generate_file_page() {
    $name="test".rand (0, 100).".php";
    if (file_exists("../".$name)) generate_file_page();
    else return $name;
}

//\============================================ Новости



//=============================================================
function ip2int($ip) {
    $a=explode(".",$ip);
    return $a[0]*256*256*256+$a[1]*256*256+$a[2]*256+$a[3];
}
//=============================================================
function int2ip($i) {
    $d[0]=(int)($i/256/256/256);
    $d[1]=(int)(($i-$d[0]*256*256*256)/256/256);
    $d[2]=(int)(($i-$d[0]*256*256*256-$d[1]*256*256)/256);
    $d[3]=$i-$d[0]*256*256*256-$d[1]*256*256-$d[2]*256;
    return "$d[0].$d[1].$d[2].$d[3]";
}
//\============================================ карта сайта

//\================== читаем слова в файлах
function contents_file($path) {
    if ($f=fopen($path,"r")) {
        $contents = fread ($f, filesize ($path));
        fclose($f);
        return $contents;
    } {
        echo "Not open: ".$path;
        return;
    }
}


function xparse($fn,$text="",$LOCALS=array()) {
    if (empty($text)) $text=contents_file($fn);
    $text=preg_replace("!^ *(#|//).*[\r\n]*!m","",$text);
    $text=preg_replace("!^  +!m"," ",$text);
    if (strpos($text,"\\=")!==false)
    $text=preg_replace("![\\\\]=([a-f0-9]{2})!e","chr(hexdec('\\1'))",$text);
    return preg_replace("!\{\\\$([a-z_][a-z0-9_]*)(\[([a-z0-9_-]+)\])?(\[([a-z0-9_-]+)\])?\}!ie","xparse_('\\1','\\3','\\5',\$LOCALS,\$fn)",$text);
}

function xparse_($n1,$n2,$n3,$LOCALS,$fn) {
    if ($n2=="") {
        if (isset($LOCALS[$n1])) return $LOCALS[$n1];
        if (isset($GLOBALS[$n1])) return $GLOBALS[$n1];
        return "";
    }
    if ($n3=="") {
        if (isset($LOCALS[$n1][$n2])) return $LOCALS[$n1][$n2];
        if (isset($GLOBALS[$n1][$n2])) return $GLOBALS[$n1][$n2];
        return "";
    }
    if (isset($LOCALS[$n1][$n2][$n3])) return $LOCALS[$n1][$n2][$n3];
    if (isset($GLOBALS[$n1][$n2][$n3])) return $GLOBALS[$n1][$n2][$n3];
    return "";
}
function cssparse($fn) {
    $text=myfile($fn);
    $text=preg_replace("!^#.*[\r\n]*!m","",$text);
    $text=preg_replace("!  +!"," ",$text);
    $text=preg_replace("![\r\n]!","",$text);
    $text=str_replace("\r","",$text);
    $text=str_replace("\n","",$text);
    $text=str_replace(": ",":",$text);
    $text=str_replace(" :",":",$text);
    $text=str_replace(" {","{",$text);
    $text=str_replace("{ ","}",$text);
    $text=str_replace(" ;",";",$text);
    $text=str_replace("; ",";",$text);
    return xparse("",$text);
}

function jsparse($fn) {
    $text=xparse($fn);
    $text=preg_replace("!^ +!m","",$text);
    $text=preg_replace("!^ *//.*!m","",$text);
    $text=preg_replace("!^ *#[^#]*!m","",$text);
    return $text;
}

function echo_news_index($kol) {
    if ($kol == "") $kol =5;
    $template=contents_file("template/news_index.html");
    $r=sql("select id, news_header, data, news_short, news_full from news where (archiv='0' or archiv = '') and status='3' order by data desc limit 0, ".$kol);
    $news="";
    $i=0;
    while ($rs=sqlget($r)) {
        $i++;
        $data=$rs['data'];
        $id_news=$rs['id'];
        $zagolovok=stripslashes($rs['news_header']);
        $news_short=stripslashes($rs['news_short']);
        if ($rs['news_full'] <> "") {
            $href="<a href=\"news_echo.php?id=".$id_news."\" class=\"podrobnee\">";
            $end_href="</a>";
            $podrobnee="Подробнее";
        }
        if ($i > 1) $class=" class=\"polosa1\"";
        $news.=xparse("",$template, get_defined_vars());
    }
    echo $news;
}
function echo_news_rubrikator($pap = 10, $archiv, $template = 'news_rubrikator.tpl' ) {
	global $smarty, $_GET;
    if ($_REQUEST['ofs'] == "") $_REQUEST['ofs'] =0;
	
	 if ($archiv == 1) {
            $sql_archiv = " archiv='1' ";
       } else $sql_archiv = " archiv='0' or archiv = '' ";
		
    $r = sql("SELECT SQL_CALC_FOUND_ROWS t1.*, t2.id sec_id, t2.name sec_name FROM news t1 LEFT JOIN news_razdel t2 ON t1.id_razdel = t2.id where (".$sql_archiv.") and t1.status='3' order by t1.data desc limit ".$_REQUEST['ofs'].", ".$pap);
    $koln=sqlval("SELECT FOUND_ROWS()");
    while ($rs=sqlget($r)) {
        $smarty->assign('id_news', $rs['id'] );
        $smarty->assign('data', $rs['data'] );
        $smarty->assign('zagolovok', stripslashes($rs['news_header']) );
        $smarty->assign('news_short', stripslashes($rs['news_short']) );
        $smarty->assign('sec_id', stripslashes($rs['sec_id']) );
        $smarty->assign('sec_name', stripslashes($rs['sec_name']) );
        $smarty->assign('img_index', $rs['img_index'] );
        $smarty->display( $template );
        $smarty->clear_all_assign() ;
    }
	if ($koln[0] > $pap) {
        echo "<div align=\"center\"><b>Страницы: </b>";
        if (empty($_GET['page'])) $page=1; else $page = $_GET['page'];
        list_all($koln[0],"?list=1",8,$page,$pap,"ofs",1);

        echo "</div>";
    }
}

function echo_news_short($kol, $id_razdel=1) {
	global $smarty, $_GET;
    if ($_REQUEST['ofs'] == "") $_REQUEST['ofs'] =0;
    $pap=10;
	
    $r=sql("select SQL_CALC_FOUND_ROWS * from news where status='3' and id_razdel='".$id_razdel."' order by data desc limit ".$_REQUEST['ofs'].", ".$pap);
    $koln=sqlval("SELECT FOUND_ROWS()");
    while ($rs=sqlget($r)) {
        $smarty->assign('id_news', $rs['id'] );
        $smarty->assign('data', $rs['data'] );
        $smarty->assign('zagolovok', stripslashes($rs['news_header']) );
        $smarty->assign('news_short', stripslashes($rs['news_short']) );
        $smarty->assign('img_index', $rs['img_index'] );
        $smarty->display( 'news_short.tpl' );
        $smarty->clear_all_assign() ;
    }
	if ($koln[0] > $pap) {
        echo "<div align=\"center\"><b>Страницы: </b>";
        if (empty($_GET['page'])) $page=1; else $page = $_GET['page'];
        list_all($koln[0],"?list=1",8,$page,$pap,"ofs",1);

        echo "</div>";
    }
}

function echo_news_anons($kol, $id_razdel=1) {
	global $smarty;
    if ($kol == "") $kol =10;
    $r=sql("select * from news where status='3' and id_razdel='".$id_razdel."' order by data desc limit 0, ".$kol);
    $koln=sqlval("SELECT FOUND_ROWS()");
    $news="";
    while ($rs=sqlget($r)) {
        $smarty->assign('id_news', $rs['id'] );
        $smarty->assign('data', $rs['data'] );
        $smarty->assign('zagolovok', stripslashes($rs['news_header']) );
        $smarty->assign('news_short', stripslashes($rs['news_short']) );
        $smarty->assign('img_index', $rs['img_index'] );
        $smarty->display( 'news_anons.tpl' );
        $smarty->clear_all_assign() ;
    }
}

function echo_news( $id_news, $template = 'news_template.tpl' ) {
	global $smarty;
    $id_news=intval($id_news);
    $row = sqlval("select * from news where id='{$id_news}' and status='3'");
	$section = sqlval("select * from news_razdel where id='{$row['id_razdel']}'");
    
	$smarty->assign('id_news', $row['id'] );
    $smarty->assign('data', $row['data'] );
    $smarty->assign('zagolovok', stripslashes($row['news_header']) );
    $smarty->assign('news_short', stripslashes($row['news_short']) );
    $smarty->assign('news_full', stripslashes($row['news_full']) );
    $smarty->assign('img_index', $row['img_index'] );
	$smarty->assign('sec_id', stripslashes($section['id']) );
    $smarty->assign('sec_name', stripslashes($section['name']) );
    $query_photo = "select * from news_foto where id_news='{$id_news}' order by id desc";
    $smarty->assign('photo', fetchAll( $query_photo ) );
    
    $smarty->display( $template );
    $smarty->clear_all_assign();
}

function echo_public_anons($kol, $id_razdel = 1) {
	global $smarty;
    if ($kol == "") $kol =10;
    $r=sql("select * from public where status='3' and id_razdel='".$id_razdel."' order by data desc limit 0, ".$kol);
    $koln=sqlval("SELECT FOUND_ROWS()");
    $news="";
    while ($rs=sqlget($r)) {
        $smarty->assign('id_news', $rs['id'] );
        $smarty->assign('data', $rs['data'] );
        $smarty->assign('zagolovok', stripslashes($rs['news_header']) );
        $smarty->assign('news_short', stripslashes($rs['news_short']) );
        $smarty->assign('img_index', $rs['img_index'] );
        $smarty->display( 'public_template_anons.tpl' );
        $smarty->clear_all_assign() ;
    }
}

function echo_public_short($kol, $id_razdel=1) {
	global $smarty, $_GET;
    if ($_REQUEST['ofs'] == "") $_REQUEST['ofs'] =0;
    $pap=10;
	
    $r=sql("select SQL_CALC_FOUND_ROWS * from public where status='3' and id_razdel='".$id_razdel."' order by data desc limit ".$_REQUEST['ofs'].", ".$pap);
    $koln=sqlval("SELECT FOUND_ROWS()");
    while ($rs=sqlget($r)) {
        $smarty->assign('id_news', $rs['id'] );
        $smarty->assign('data', $rs['data'] );
        $smarty->assign('zagolovok', stripslashes($rs['news_header']) );
        $smarty->assign('news_short', stripslashes($rs['news_short']) );
        $smarty->assign('img_index', $rs['img_index'] );
        $smarty->display( 'public_template_short.tpl' );
        $smarty->clear_all_assign() ;
    }
	if ($koln[0] > $pap) {
        echo "<div align=\"center\"><b>Страницы: </b>";
        if (empty($_GET['page'])) $page=1; else $page = $_GET['page'];
        list_all($koln[0],"?list=1",8,$page,$pap,"ofs",1);

        echo "</div>";
    }
}

function echo_public( $id_news, $template = 'public_template.tpl' ) {
	global $smarty;
    $id_news=intval($id_news);
    $row = sqlval("select * from public where id='{$id_news}' and status='3'");
    
	$smarty->assign('id_news', $row['id'] );
    $smarty->assign('data', $row['data'] );
    $smarty->assign('zagolovok', stripslashes($row['news_header']) );
    $smarty->assign('news_short', stripslashes($row['news_short']) );
    $smarty->assign('news_full', stripslashes($row['news_full']) );
    $smarty->assign('img_index', $row['img_index'] );
    $smarty->display( $template );
    $smarty->clear_all_assign();
}
//\=================== разбираем текст

/////\================= poisk
function slova($text) {
    $text=str_replace("<br>"," ", $text);
    $text=str_replace("<BR>"," ", $text);
    $text=strip_tags($text);
    $repl_symbol=array(".",",",";",":","!","?","\"","\'","\`","-","_","»","«" ,"&nbsp", "&quot","\\",")","(","/","}" ,"{","*","+","=","^","%","#","&lt","&qt","•","|", "<br>", "\"","—", "&amp","&gt","°");
    $mas_stop=array("а","без","бы", "в","за","и","из","или","на","но","по","с");

    $text=strtolower(str_replace($repl_symbol," ", $text));
    preg_match_all('/([a-zA-Zа-яА-Я0-9]+)/',$text,$ok); //for ($i=0; $i<count($ok[1]); $i++) $mas_temp[]=$ok[1][$i]."
    //$text=preg_replace("/  +/"," ",$text);
    //$mas_temp=explode(" ",$text);
    // sleep(1);
    $cnt_stop_word=count($mas_stop);
    $cnt=count($ok[1]);
    for($j=0;$j < $cnt_stop_word; $j++) {
        $del=0;
        for($i=0;$i < $cnt_stop_word; $i++) {
            if ($ok[1][$j] == $mas_stop[$i]) $del=1;
        }
        if ($del == 1) {
            unset($ok[1][$j]);
        }
    }
    return $ok[1];
}

//====================== читаем файлы в директории
function read_dir($dir, $weight = 1,$l, $koef_firm = 1) {
    global $base_url, $_SERVER, $abs_url_search;
    $host=$_SERVER['HTTP_HOST'];
    if ($handle = opendir($base_url.$dir)) {
        while ($file = readdir($handle)) {
            $i++;
            if($file=='.'||$file=='..'||$file=='_index.html'||$file=='index.html'||$file=='index.htm') continue;
            //if (is_int(strpos($file,"index."))) continue;
            if ((substr($file,strlen($file)-3,3) == "htm") || (substr($file,strlen($file)-4,4) == "html") || (substr($file,strlen($file)-3,3) == "php")) {
                $content=contents_file($base_url.$dir."/".$file);
                if (preg_match("!<title>(.*?)</title>!si",$content,$ok)) {
                    $title_obj=$ok[1];
                }
                else {
                    if (preg_match("!title=\"(.*?)\"\;!si",$content,$ok))
                    $title_obj=$ok[1];
                }



                $mas_slow=slova($content);
                $name_obj=$abs_url_search.$dir."/".$file;
                $date_time = date('Y-m-d H:i:s');
                $r_ins_sl=sql("insert into search_object (name, idate, tag) values ('".$name_obj."', '".$date_time."', '1')");
                if (!$r_ins_sl) error();
                $id_obj=mysql_insert_id($l);
                // вес для title
                if (is_int(strpos($dir, "klient"))) {
                    $mas_slow_t=slova($title_obj);
                    $cnt_mnt=count($mas_slow_t);
                    for ($i=0; $i < $cnt_mnt; $i++)  {
                        $mas_slow_t[$i]=trim($mas_slow_t[$i]);
                        if ($mas_slow_t[$i] <> "") {

                            $weight_obj_firm=$koef_firm*150;
                            $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_slow_t[$i]."', '150')");
                        }
                    }
                }
                //\===============
                if ($title_obj == "") $title_obj=$name_obj;
                $r_ins_obj_name=sql("insert into search_obj_title (id_obj, title) values ('".$id_obj."', '".addslashes(strip_tags($title_obj))."')");
                if (!$r_ins_obj_name) error();
                $cnt_mn=count($mas_slow);
                for ($i=0; $i < $cnt_mn; $i++)  {
                    $mas_slow[$i]=trim($mas_slow[$i]);
                    if ($mas_slow[$i] <> "") {
                        $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_slow[$i]."', '".$weight."')");
                    }
                }

            }
        }
        closedir($handle);
    }
}
//====================== читаем файл
function read_file($path, $weight = 1,$l) {
    global $base_url, $abs_url_search;
    $host=$_SERVER['HTTP_HOST'];

    $mas_slow=slova(contents_file($base_url.$path));
    $name_obj=$abs_url_search.$path;
    $date_time = date('Y-m-d H:i:s');
    $r_ins_sl=sql("insert into search_object (name, idate, tag) values ('".$name_obj."', '".$date_time."', '1')");
    if (!$r_ins_sl) error();
    $id_obj=mysql_insert_id($l);
    $cnt_mn=count($mas_slow);
    for ($i=0; $i < $cnt_mn; $i++)  {
        $mas_slow[$i]=trim($mas_slow[$i]);
        if ($mas_slow[$i] <> "") {
            $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_slow[$i]."', '".$weight."')");
        }
    }




}
//====================== читаем файл по ссылке ссылку
function read_url($path, $weight = 1,$l) {
    global $base_url;
    $content=contents_file($path);
    //\============
    if (preg_match("!<title>(.*?)</title>!si",$content,$ok))
    $title_obj=$ok[1];
    //\================
    $mas_slow=slova($content);
    $name_obj=$path;
    $date_time = date('Y-m-d H:i:s');
    $r_ins_sl=sql("insert into search_object (name, idate, tag) values ('".$name_obj."', '".$date_time."', '1')");
    if (!$r_ins_sl) error();
    $id_obj=mysql_insert_id($l);
    //\========== вставляем имя объекта title
    if ($title_obj == "") $title_obj=$name_obj;
    $r_ins_obj_name=sql("insert into search_obj_title (id_obj, title) values ('".$id_obj."', '".addslashes(strip_tags($title_obj))."')");
    if (!$r_ins_obj_name) error();

    //\================================
    $cnt_mn=count($mas_slow);
    for ($i=0; $i < $cnt_mn; $i++)  {
        $mas_slow[$i]=trim($mas_slow[$i]);
        if ($mas_slow[$i] <> "") {
            $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_slow[$i]."', '".$weight."')");
        }
    }

}

function translit($string) {
    $string = strtr($string,"абвгдеёзийклмнопрстуфхъыэ_", "abvgdeeziyklmnoprstufh'iei");
    $string = strtr($string,"АБВГДЕЁЗИЙКЛМНОПРСТУФХЪЫЭ_", "ABVGDEEZIYKLMNOPRSTUFH'IEI");
    $string = strtr($string, array( "ж"=>"zh", "ц"=>"ts", "ч"=>"ch", "ш"=>"sh", 
                        "щ"=>"shch","ь"=>"", "ю"=>"yu", "я"=>"ya",
                        "Ж"=>"ZH", "Ц"=>"TS", "Ч"=>"CH", "Ш"=>"SH", 
                        "Щ"=>"SHCH","Ь"=>"", "Ю"=>"YU", "Я"=>"YA",
                        "ї"=>"i", "Ї"=>"Yi", "є"=>"ie", "Є"=>"Ye", " " => "_"
                        ) );
    return $string;
}

function echo_video( $limit = 0, $template = "video_template.tpl") {
		global $smarty;
		$query = "select SQL_CALC_FOUND_ROWS * from video where status='3' and process_status='3' order by data desc, id desc";
		if ( $limit > 0 ) {
			if ( !isset( $_REQUEST['ofs'])  ) $_REQUEST['ofs'] = 0;
			$query .= " limit {$_REQUEST['ofs']}, {$limit}";
		}
		$db_data = fetchAll( $query );
		$koln=sqlval("SELECT FOUND_ROWS()");
		
		$smarty->assign('db_data', $db_data );
		$smarty->display( $template );
        $smarty->clear_all_assign() ;
		if ($limit > 0 && $koln[0] > $limit) {
			echo "<div align=\"center\"><b>Страницы: </b>";
			( !isset($_REQUEST['page'] ) ) ? $page = 1 : $page = $_REQUEST['page'];
			list_all($koln[0],"?list=1",8, $page, $limit,"ofs",1);
			echo "</div>";
		}
}


function photo_indexator($id_photo = 0, $l){

    if ($id_photo == 0) {
        $del_obj_news=sql("delete search_object.*, search_index.* from search_object, search_index where id_obj=search_object.id and name like 'db://fotogal/%'");
        if (!$del_obj_news) error();
        $r=sql("select id, name, comment from fotogal where status='3' or status = '4'");
    } elseif ($id_photo <> "") {
        $del_obj_news=sql("delete search_object.*, search_index.* from search_object, search_index where id_obj=search_object.id and name = 'db://fotogal/".$id_photo."'");
        if (!$del_obj_news) error();
        $r=sql("select id, name, comment from fotogal where (status='3' or status = '4') and id='".$id_photo."'");
    }
    if (!$r) error();
    //$r_lock=sql("LOCK TABLES search_object WRITE");
    while ($rs=sqlget($r)) {
        $date_time = date('Y-m-d H:i:s');
        $r_ins_sl=sql("insert into search_object (name, idate, tag) values ('db://fotogal/".$rs['id']."', '".$date_time."', '1')");
        if (!$r_ins_sl) error();
        $id_obj=mysql_insert_id($l);
        //========== foto_header
        $mas_news_header=slova($rs['name']);
        $cnt_mn=count($mas_news_header);
        $weight=2;
        for ($i=0; $i < $cnt_mn; $i++)  {
            $mas_news_header[$i]=trim($mas_news_header[$i]);
            if ($mas_news_header[$i] <> "") {
                $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_news_header[$i]."', '".$weight."')");
            }
        }
        //========== foto_comment
        $mas_news_short=slova($rs['comment']);
        $cnt_mn=count($mas_news_short);
        $weight=1;
        for ($i=0; $i < $cnt_mn; $i++)  {
            $mas_news_short[$i]=trim($mas_news_short[$i]);
            if ($mas_news_short[$i] <> "") {
                $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_news_short[$i]."', '".$weight."')");
            }
        }
        
       
    }
    //$r_lock=sql("UNLOCK TABLES");
    //empty_obj();
}

function photo_razdel_indexator($id_raz = 0, $l) {

    if ($id_raz == 0) {
        $del_obj_news=sql("delete search_object.*, search_index.* from search_object, search_index where id_obj=search_object.id and name like 'db://fotorazdel/%'");
        if (!$del_obj_news) error();
        $r=sql("select id, name from foto_razdel");
    } elseif ($id_raz <> "") {
        $del_obj_news=sql("delete search_object.*, search_index.* from search_object, search_index where id_obj=search_object.id and name = 'db://fotorazdel/".$id_raz."'");
        if (!$del_obj_news) error();
        $r=sql("select id, name from foto_razdel where id='".$id_raz."'");
    }
    if (!$r) error();
    //$r_lock=sql("LOCK TABLES search_object WRITE");
    while ($rs=sqlget($r)) {
        $date_time = date('Y-m-d H:i:s');
        $r_ins_sl=sql("insert into search_object (name, idate, tag) values ('db://fotorazdel/".$rs['id']."', '".$date_time."', '1')");
        if (!$r_ins_sl) error();
        $id_obj=mysql_insert_id($l);
        //========== foto_header
        $mas_news_header=slova($rs['name']);
        $cnt_mn=count($mas_news_header);
        $weight=2;
        for ($i=0; $i < $cnt_mn; $i++)  {
            $mas_news_header[$i]=trim($mas_news_header[$i]);
            if ($mas_news_header[$i] <> "") {
                $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_news_header[$i]."', '".$weight."')");
            }
        }
       
        
       
    }
    //$r_lock=sql("UNLOCK TABLES");
    //empty_obj();
}

function news_indexator($id_news, $l) {
    $id_news=intval($id_news);
    if ($id_news == 0) {
        $del_obj_news=sql("delete search_object.*, search_index.* from search_object, search_index where id_obj=search_object.id and name like 'db://news/%'");
        if (!$del_obj_news) error();
        $r=sql("select id, news_header, news_short, news_full from news ");
    } elseif ($id_news <> "") {
        $del_obj_news=sql("delete search_object.*, search_index.* from search_object, search_index where id_obj=search_object.id and name = 'db://news/".$id_news."'");
        if (!$del_obj_news) error();
        $r=sql("select id, news_header, news_short, news_full from news where id='".$id_news."'");
    }
    if (!$r) error();
    //$r_lock=sql("LOCK TABLES search_object WRITE");
    while ($rs=sqlget($r)) {
        $date_time = date('Y-m-d H:i:s');
        $r_ins_sl=sql("insert into search_object (name, idate, tag) values ('db://news/".$rs['id']."', '".$date_time."', '1')");
        if (!$r_ins_sl) error();
        $id_obj=mysql_insert_id($l);
        //========== news_header
        $mas_news_header=slova($rs['news_header']);
        $cnt_mn=count($mas_news_header);
        $weight=5;
        for ($i=0; $i < $cnt_mn; $i++)  {
            $mas_news_header[$i]=trim($mas_news_header[$i]);
            if ($mas_news_header[$i] <> "") {
                $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_news_header[$i]."', '".$weight."')");
            }
        }
        //========== news_short
        $mas_news_short=slova($rs['news_short']);
        $cnt_mn=count($mas_news_short);
        $weight=4;
        for ($i=0; $i < $cnt_mn; $i++)  {
            $mas_news_short[$i]=trim($mas_news_short[$i]);
            if ($mas_news_short[$i] <> "") {
                $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_news_short[$i]."', '".$weight."')");
            }
        }
        //========== news_full
        $mas_news_full=slova($rs['news_full']);
        $cnt_mn=count($mas_news_full);
        $weight=4;
        for ($i=0; $i < $cnt_mn; $i++)  {
            $mas_news_full[$i]=trim($mas_news_full[$i]);
            if ($mas_news_full[$i] <> "") {
                $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_news_full[$i]."', '".$weight."')");
            }
        }
    }

}
//============================ indexator public
function public_indexator($id_news = 0, $l) {

    if ($id_news == 0) {
        $del_obj_news=sql("delete search_object.*, search_index.* from search_object, search_index where id_obj=search_object.id and name like 'db://public/%'");
        if (!$del_obj_news) error();
        $r=sql("select id, news_header, news_short, news_full from public where status_id='3' or status_id = '4'");
    } elseif ($id_news <> "") {
        $del_obj_news=sql("delete search_object.*, search_index.* from search_object, search_index where id_obj=search_object.id and name = 'db://public/".$id_news."'");
        if (!$del_obj_news) error();
        $r=sql("select id, news_header, news_short, news_full from public where (status_id='3' or status_id = '4') and id='".$id_news."'");
    }
    if (!$r) error();
    //$r_lock=sql("LOCK TABLES search_object WRITE");
    while ($rs=sqlget($r)) {
        $date_time = date('Y-m-d H:i:s');
        $r_ins_sl=sql("insert into search_object (name, idate, tag) values ('db://public/".$rs['id']."', '".$date_time."', '1')");
        if (!$r_ins_sl) error();
        $id_obj=mysql_insert_id($l);
        //========== news_header
        $mas_news_header=slova($rs['news_header']);
        $cnt_mn=count($mas_news_header);
        $weight=2;
        for ($i=0; $i < $cnt_mn; $i++)  {
            $mas_news_header[$i]=trim($mas_news_header[$i]);
            if ($mas_news_header[$i] <> "") {
                $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_news_header[$i]."', '".$weight."')");
            }
        }
        //========== news_short
        $mas_news_short=slova($rs['news_short']);
        $cnt_mn=count($mas_news_short);
        $weight=1;
        for ($i=0; $i < $cnt_mn; $i++)  {
            $mas_news_short[$i]=trim($mas_news_short[$i]);
            if ($mas_news_short[$i] <> "") {
                $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_news_short[$i]."', '".$weight."')");
            }
        }
        //========== news_full
        $mas_news_full=slova($rs['news_full']);
        $cnt_mn=count($mas_news_full);
        $weight=1;
        for ($i=0; $i < $cnt_mn; $i++)  {
            $mas_news_full[$i]=trim($mas_news_full[$i]);
            if ($mas_news_full[$i] <> "") {
                $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_news_full[$i]."', '".$weight."')");
            }
        }
    }
    //$r_lock=sql("UNLOCK TABLES");
    //empty_obj();
}

function katalog_indexator($id_katalog, $l) {
    global $_SERVER, $base_url;
    if ($id_katalog == 0) {
        $del_obj_news=sql("delete search_object.*, search_index.* from search_object, search_index where id_obj=search_object.id and name like 'db://katalog/%'");
        if (!$del_obj_news) error();
        //del_file
        $r_f=sql("select file_name from katalog where status_id='3' or status_id='4'");
        if (!$r_f) error();
        while ($rs_f=sqlget($r_f)) {
            $d_f=sql("delete search_object.*, search_index.* from search_object, search_index where id_obj=search_object.id and name like 'http://".$_SERVER['HTTP_HOST']."/".$rs_f['file_name']."'");
            if (!$d_f) error();
        }
        $r=sql("select id, file_name, title, meta, keywords from katalog where (status_id='3' or status_id = '4') and file_name <> ''");
    } elseif ($id_katalog <> "") {
        $del_obj_news=sql("delete search_object.*, search_index.* from search_object, search_index where id_obj=search_object.id and name = 'db://katalog/".$id_katalog."'");
        if (!$del_obj_news) error();
        $r_f=sql("select file_name from katalog where status_id='3' or status_id='4' and id = '".$id_katalog."'");
        if (!$r_f) error();
        while ($rs_f=sqlget($r_f)) {
            $d_f=sql("delete search_object.*, search_index.* from search_object, search_index where id_obj=search_object.id and name like 'http://".$_SERVER['HTTP_HOST']."/".$rs_f['file_name']."'");
            if (!$d_f) error();
        }
        $r=sql("select id, file_name, title, meta, keywords from katalog where (status_id='3' or status_id = '4') and id='".$id_katalog."' and file_name <> ''");

    }
    if (!$r) error();
    while ($rs=sqlget($r)) {
        $date_time = date('Y-m-d H:i:s');
        $r_ins_sl=sql("insert into search_object (name, idate, tag) values ('db://katalog/".$rs['id']."', '".$date_time."', '1')");
        if (!$r_ins_sl) error();
        $id_obj=mysql_insert_id($l);
        //========== title
        $mas_title=slova($rs['title']);
        $cnt_mn=count($mas_title);
        $weight=50;
        for ($i=0; $i < $cnt_mn; $i++)  {
            $mas_title[$i]=trim($mas_title[$i]);
            if ($mas_title[$i] <> "") {
                $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_title[$i]."', '".$weight."')");
            }
        }
        //============ meta
        $mas_meta=slova($rs['meta']);
        $cnt_mn=count($mas_meta);
        $weight=30;
        for ($i=0; $i < $cnt_mn; $i++)  {
            $mas_meta[$i]=trim($mas_meta[$i]);
            if ($mas_meta[$i] <> "") {
                $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_meta[$i]."', '".$weight."')");
            }
        }
        //============ keywords
        $mas_keywords=slova($rs['keywords']);
        $cnt_mn=count($mas_keywords);
        $weight=30;
        for ($i=0; $i < $cnt_mn; $i++)  {
            $mas_keywords[$i]=trim($mas_keywords[$i]);
            if ($mas_keywords[$i] <> "") {
                $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_keywords[$i]."', '".$weight."')");
            }
        }
        //============ тело
        $mas_body=slova($rs['body']);
        $cnt_mn=count($mas_body);
        $weight=1;
        for ($i=0; $i < $cnt_mn; $i++)  {
            $mas_body[$i]=trim($mas_body[$i]);
            if ($mas_body[$i] <> "") {
                $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_body[$i]."', '".$weight."')");
            }
        }

        //=============================== domen
        if (($rs['file_name'] <> "") && (strpos($rs['file_name'], "http://") === false ) && file_exists("../".$base_url.$rs['file_name'])) {   //есть файл
            $mas_slow=slova(contents_file("../".$base_url.$rs['file_name']));

            $weight=1;
            $cnt_mn=count($mas_slow);
            for ($i=0; $i < $cnt_mn; $i++)  {
                $mas_slow[$i]=trim($mas_slow[$i]);
                if ($mas_slow[$i] <> "") {
                    $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_slow[$i]."', '".$weight."')");
                }
            }
        }
    }

}

function tovar_indexator($id, $l) {
         //if ($id == "") return;
         if ($id == "0") {
             //$del_obj_news=sql("delete search_object.*, search_index.* from search_object, search_index where id_obj=search_object.id and name like 'db://price/%'");
             //if (!$del_obj_news) error();
             $r=sql("select id, name, price,  note from price ");
             echo('okk');
         } 

         if (!$r) error();
         //$r_lock=sql("LOCK TABLES search_object WRITE");
         echo('ok');
         while ($rs=sqlget($r)) {
            echo(1);
                $date_time = date('Y-m-d H:i:s');
                print_r($rs);
                $r_ins_sl=sql("insert into search_object (name, idate, tag) values ('db://price/".$rs['id']."', '".$date_time."', '1')");
                if (!$r_ins_sl) error();
                $id_obj=mysql_insert_id($l);
                //========== name
                $mas_news_header=slova($rs['name']);
                $cnt_mn=count($mas_news_header);
                $weight=100;
                for ($i=0; $i < $cnt_mn; $i++)  {
                     $mas_news_header[$i]=trim($mas_news_header[$i]);
                     if ($mas_news_header[$i] <> "") {
                         $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_news_header[$i]."', '".$weight."')");
                     }
                }
                //========== price_ot
                $mas_news_header=slova($rs['price']);
                $cnt_mn=count($mas_news_header);
                $weight=1;
                for ($i=0; $i < $cnt_mn; $i++)  {
                     $mas_news_header[$i]=trim($mas_news_header[$i]);
                     if ($mas_news_header[$i] <> "") {
                         $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_news_header[$i]."', '".$weight."')");
                     }
                }
                //========== note
                $mas_news_header=slova($rs['note']);
                $cnt_mn=count($mas_news_header);
                $weight=8;
                for ($i=0; $i < $cnt_mn; $i++)  {
                     $mas_news_header[$i]=trim($mas_news_header[$i]);
                     if ($mas_news_header[$i] <> "") {
                         $r_ins_sl=sql("insert into search_index (id_obj, word, weight) values ('".$id_obj."', '".$mas_news_header[$i]."', '".$weight."')");
                     }
                }


         }
         //$r_lock=sql("UNLOCK TABLES");
//del_empty();
}

function parse_link($link) {
    if (substr($link, 0, 3) == "db:") {
        $link_parse[0] = "db";
        $link_parse[1] = substr($link, 5, strrpos($link, "/")-5);
        $link_parse[2] = substr($link, strrpos($link, "/")+1, 14);
    }
    if (substr($link, 0, 4) == "http") {
        $link_parse[0] = "http";
        $link=substr($link, 7, strlen($link));
        $link_parse[1] = substr($link, 0, strpos($link, "/"));
        $link_parse[2] = substr($link, strpos($link, "/") +1, strlen($link));
    }
    return $link_parse;
}

//\============================================ карта сайта
function map_echo($id_lang) {
	
	function __get_tree_cat($sqlres,$parent_name='id_parent') {
		$catalog=array('cats'=>array(),'childs'=>array());
		while($row=mysql_fetch_array($sqlres)) {
			$catalog['cats'][$row['id']]=$row;
			$catalog['childs'][$row[$parent_name]][]=$row['id'];
			}
		mysql_data_seek($sqlres,0);
		return $catalog;
		}

	function __katalog_subcat($cat_id,&$catalog) {
			?>
			<p><div class="cat_div" ><a href="<?=$catalog['cats'][$cat_id]['file_name'];?>" ><?=$catalog['cats'][$cat_id]['name'];?></a></div><p>
			<?
			if(count($catalog['childs'][$cat_id])) {
				?>
				<p><div class="subcat_div" >
				<?
				foreach($catalog['childs'][$cat_id] as $subcat_i) {
					__katalog_subcat($subcat_i,$catalog);
					}
				?>
				</div></p>
				<?
				}
			}
	
	function __news_razdel_subcat($cat_id,&$catalog) {
			?>
			<p><div class="cat_div" ><a href="press-centr.php" ><?=$catalog['cats'][$cat_id]['name'];?></a></div></p>
			<?
			if(count($catalog['childs'][$cat_id])) {
				?>
				<p><div class="subcat_div" >
				<?
				foreach($catalog['childs'][$cat_id] as $subcat_i) {
					__news_razdel_subcat($subcat_i,$catalog);
					}
				?>
				</div></p>
				<?
				}
			}
	
	function __publicseo_razdel_subcat($cat_id,&$catalog) {
			?>
			<p><div class="cat_div" ><a href="" ><?=$catalog['cats'][$cat_id]['name'];?></a></div></p>
			<?
			if(count($catalog['childs'][$cat_id])) {
				?>
				<p><div class="subcat_div" >
				<?
				foreach($catalog['childs'][$cat_id] as $subcat_i) {
					__publicseo_razdel_subcat($subcat_i,$catalog);
					}
				?>
				</div></p>
				<?
				}
			}
	?>
	<style>
	.cat_div {
		margin-left:0px;
		margin-bottom:14px;
		}
	.subcat_div {
		margin-left:25px;
		margin-bottom:14px;
		}
	</style>
	<?
	$katalog=__get_tree_cat(sql("select * from katalog where language_id='{$id_lang}' and status_id=3 and menu_hide='0' order by id_parent"),'id_parent');
	//$news_razdel=__get_tree_cat(sql("select * from news_razdel order by id"),'news_razdel_id'); // /press-centr.php?id_news=1
	//$publicseo_razdel=__get_tree_cat(sql("select * from publicseo_razdel order by public_razdel_id"),'public_razdel_id');
	
	echo '<p>';
	if(count($katalog['childs'][0])) {
		foreach($katalog['childs'][0] as $cat_i) {
			if($cat_i['id']<>8) {
				__katalog_subcat($cat_i,$katalog);
				}
			}
		}
	echo '</p>';
	
	/*
	echo '<p>';
	if(count($news_razdel['childs'][0])) {
		foreach($news_razdel['childs'][0] as $cat_i) {
			__news_razdel_subcat($cat_i,$news_razdel);
			}
		}
	echo '</p>';
	*/
	
	/*
	echo '<p>';
	if(count($publicseo_razdel['childs'][0])) {
		foreach($publicseo_razdel['childs'][0] as $cat_i) {
			__publicseo_razdel_subcat($cat_i,$publicseo_razdel);
			}
		}
	echo '</p>';
	*/
}

function ftp_write($remote_file, $file) {
    global $ftp_host,  $ftp_user,  $ftp_pass, $ftp_puth;
    $conn_id = ftp_connect($ftp_host);
    $login_result = ftp_login($conn_id, $ftp_user, $ftp_pass);
    if ((!$conn_id) || (!$login_result)) {
        die("Не удалось подключиться к FTP серверу!");
    }
    ftp_chdir ($conn_id, $ftp_puth);
    if (ftp_put($conn_id, $remote_file, $file, FTP_BINARY)) {
    } else {
        echo "Не удалось загрузить ".$remote_file." на сервер\n";
        exit;
    }
    ftp_close($conn_id);
}

function ftp_del($remote_file) {
    global $ftp_host,  $ftp_user,  $ftp_pass, $ftp_puth;
    $conn_id = ftp_connect($ftp_host);
    $login_result = ftp_login($conn_id, $ftp_user, $ftp_pass);
    if ((!$conn_id) || (!$login_result)) {
        die("Не удалось подключиться к FTP серверу!");
    }
    ftp_chdir ($conn_id, $ftp_puth);
    if (ftp_delete($conn_id, $remote_file)) {
    } else {
        echo "Не удалось удалить ".$remote_file." с сервера\n";
        exit;
    }
    ftp_close($conn_id);
}



function echo_rubrik_tovar($id_parent, $template="template/rubrik_spisok.html") {
    $template=contents_file($template);
    $r=sql("select * from price_katalog where id_parent='{$id_parent}'");
    while ($rs=sqlget($r)) {
    	$id=$rs['id'];
    	$id_parent=$rs['id_parent'];
        $name=$rs['name'];
        $note=$rs['note'];
        $img_index=$rs['img_index'];
        echo xparse("",$template, get_defined_vars());
    }
}

function echo_rubrik_info($id, $template="template/rubrik_info.html") {
    $template=contents_file($template);
    $rs=sqlval("select id, name, id_parent, img_index, note from price_katalog where id='{$id}'");
    $id=$rs['id'];
    $name=$rs['name'];
    $note = $rs['note'];
    $id_parent=$rs['id_parent'];
    $img_index=$rs['img_index'];
    echo xparse("",$template, get_defined_vars());
}

function echo_tovar( $cat_id = 0, $limit = 0, $best = 0, $template="tovar_spisok.tpl" ) {
    global $_REQUEST, $smarty;
    $cat_id = intval($cat_id);
	$query = "select * from price where status='3'";
	if ( $cat_id > 0 ) {
		$query .= " and id_razdel='{$cat_id}'";
	}
	if ( $best == 1 ) {
		$query .= " and best='1'";
	}
	$query .= ' order by position';
	if ( $limit > 0 ) {
		$query .= " limit {$_REQUEST['ofs']}, {$limit}";
	}
	$db_data = fetchAll( $query );
    $smarty->assign('db_data', $db_data );
    $smarty->display( $template );
    $smarty->clear_all_assign();
	if ($koln[0] > $pap) {
        echo "<div align=\"center\"><b>Страницы: </b>";
        if (empty($_REQUEST['page'])) $_REQUEST['page']=1;
        list_all($koln[0],"?cat_id=".$cat_id,8,$_REQUEST['page'],$pap,"ofs",1);
        echo "</div>";
    }
}

function echo_tovar_note( $product_id, $template="tovar_template.tpl" ) {
    global $smarty;
    $product_id = intval($product_id);
	$query = "select * from price where id='{$product_id}' and status='3'";
	
	$db_data = fetchAll( $query );
	$query_photo = "select * from price_foto where id_price='{$product_id}' order by id desc";
	$db_data[0]['photo'] = fetchAll( $query_photo );
    $smarty->assign('db_data', $db_data );
	
    $smarty->display( $template );
    $smarty->clear_all_assign();
}

function echo_fotogal_razdel( $id_parent, $template = 'foto_razdel.tpl' ) {
	global $smarty;
    $id_parent=intval($id_parent);
	$db_data = fetchAll( "select * from foto_razdel where id_parent='{$id_parent}' order by position" );
    $smarty->assign('db_data', $db_data );
	
    $smarty->display( $template );
    $smarty->clear_all_assign();
}

function echo_fotogal_razdel_info( $id, $template = 'foto_razdel_info.tpl' ) {
	global $smarty;
    $id = intval($id);
	$db_data = fetchAll( "select * from foto_razdel where id='{$id}'" );
    $smarty->assign('db_data', $db_data );
	
    $smarty->display( $template );
    $smarty->clear_all_assign();
}

function echo_fotogal( $gal_id, $template = 'foto_template.tpl' ) {
	global $smarty;
    $gal_id=intval($gal_id);
	$db_data = fetchAll( "select * from fotogal where id_razdel='{$gal_id}' and status='3' order by position" );
    $smarty->assign('db_data', $db_data );
	
    $smarty->display( $template );
    $smarty->clear_all_assign();
	if ($koln[0] > $pap) {
        echo "<div align=\"center\"><b>Страницы: </b>";
        if (empty($_REQUEST['page'])) $_REQUEST['page']=1;
        list_all($koln[0],"?gal_id=".$id_razdel,8,$_REQUEST['page'],$pap,"ofs",1);

        echo "</div>";
    }
}

function echo_fotogal_big($id_foto) {
    $id_foto=intval($id_foto);
    if ($id_foto <= 0) return;
    $template=contents_file("template/template_fotogal_big.html");
    $rf=sqlval("select * from fotogal where status=3 and id='".$id_foto."' ");
    $id_foto=$rf['id'];
    $alt_foto=$rf['note'];
    $img_src_small=$rf['foto'];
    $img_src_big=str_replace("_sm.", ".", $rf['foto']);
    //$r_nazad=sqlval("select id from fotogal where status=3 and data >='".$rf['data']."' and id > '".$rf['id']."' order by data asc, id asc limit 0, 1");
    $r_nazad=sqlval("select id from fotogal where status=3 and position >='".$rf['position']."' order by position asc limit 0, 1");
    if ($r_nazad['id'] > 0)  {
        $href_nazad="<a href=\"?id_foto=".$r_nazad['id']."\" class=\"menu\">";
        $href_nazad_end="</a>";
    }
    //$r_vpered=sqlval("select id from fotogal where status=3 and data <='".$rf['data']."' and id < '".$rf['id']."' order by data desc, id desc limit 0, 1");
    $r_vpered=sqlval("select id from fotogal where status=3 and position >='".$rf['position']."' order by position asc limit 0, 1");
    if ($r_vpered['id'] > 0)  {
        $href_vpered="<a href=\"?id_foto=".$r_vpered['id']."\" class=\"menu\">";
        $href_vpered_end="</a>";
    }
    echo xparse("",$template, get_defined_vars());
}

function echo_rubrik_stroka2($id_katalog) {
    do {
        $katalog = sqlval("SELECT `id`, `name`, `id_parent` FROM `price_katalog` WHERE `id`='" . $id_katalog . "'");
        if ($katalog['id_parent'] != 0) {
            $recurs = true;
            $id_katalog = $katalog['id_parent'];
        } else {
            $recurs = false;
        }
        $name_rubrik = $katalog['name'];
        $template = file_get_contents('template/stroka_katalog3.html');
        $stroka = xparse("",$template, get_defined_vars()) . $stroka;
    } while ($recurs);
    echo $stroka;
}

function check_user($sidp) {
    global $_SESSION, $ip, $ip2, $_SERVER, $login, $_POST, $_REQUEST;

    $r_ses_user=sqlval("select id, name, ip_last, ip2_last, dinamic_ip from user where md5(CONCAT(name,pass,'jflksadjjdseswaa')) = '".mysql_real_escape_string($sidp)."'");
    $r_ses_user['id']= intval($r_ses_user['id']);

    if ($r_ses_user['id'] == 0 || $r_ses_user['id'] == "") {
        unset($login);
        unset($pass);
        return "0";
    }
    else {
        $_SESSION['login']=$r_ses_user['name'];
        $login = $r_ses_user['name'];
        $_SESSION['sidp'] = $sidp;
        if (($_SESSION['login'] <> "") and ($r_ses_user['ip_last'] <> "") && $_POST['login1'] == "" && $r_ses_user['dinamic_ip'] == 0) {
            $ip_pods=substr($ip,0,strrpos($ip,"."));
            $ip_pods_pr=substr($ip2,0,strrpos($ip2,"."));
            $ip_sess=substr($r_ses_user['ip_last'],0,strrpos($r_ses_user['ip_last'],"."));
            $ip_sess2=substr($r_ses_user['ip2_last'],0,strrpos($r_ses_user['ip2_last'],"."));
            if (($ip_sess <> $ip_pods) or ($ip_sess2 <> $ip_pods_pr)) {
                $_SESSION=Array();
                unset($_REQUEST['sidp']);
                unset($_COOKIE['sidp']);
                setcookie("sidp","",time());
                $r_upd_ip=sql("update user set ip_last = '".$ip."', ip2_last = '".$ip2."' where id= '".$r_ses_user['id']."'");

                header("Location: http://".$_SERVER['HTTP_HOST']);
                exit;

            }
        }
        $r_last_data=sql("update user set data_last = '".date('Y-m-d H:i:s')."', ip_last='".$ip."', ip2_last='".$ip2."' where id='".$r_ses_user['id']."'");
        return $r_ses_user['id'];
    }
}

function check_user_admin($sidpad) {
         global $_SESSION, $ip, $ip2, $_SERVER, $login_admin, $_POST, $_REQUEST;

         $r_ses_user=sqlval("select id, name, fio from user_admin where md5(CONCAT(name,pass,'Heedu63bkds63mc')) = '".mysql_real_escape_string($sidpad)."'");

         if ($r_ses_user['id'] == 0 || $r_ses_user['id'] == "") {
              unset($login);
              unset($pass);
              return "0";
         }
         else {
         	   $_SESSION['admid']=$r_ses_user['id'];
               $_SESSION['admlogin']=$r_ses_user['name'];
               $id_admin = $r_ses_user['id'];
               $login_admin = $r_ses_user['name'];
               $_SESSION['sidpad'] = $sidpad;
               return $r_ses_user['id'];
         }
}

/*function ShowTree($tree, $pid = 0, $spliter = '', $sel_key) {//Native
	foreach ( $tree as $id => $root ) {
		if ($pid != $id)
			continue;
		if (count ( $root )) {
			foreach ( $root as $key => $title ) {
				if ($sel_key == $key)
					$sel = "selected";
				else
					$sel = "";
				if (isset($title['count'])) {
					echo "<option value=\"" . $key . "\" " . $sel . "><b>{$spliter}{$title['name']} ({$title['count']}) </b></option>";
				} else {
					echo "<option value=\"" . $key . "\" " . $sel . "><b>{$spliter}{$title['name']} </b></option>";
				}
				if (array_key_exists ( $key, $tree )) {
					$spliter .= '&nbsp;&nbsp;&nbsp;&nbsp;';
                    if ($pid != $key) {
                        ShowTree ( $tree, $key, $spliter, $sel_key );    
                    }
					ShowTree ( $tree, $key, $spliter, $sel_key );
					$spliter = substr($spliter, 0, strlen($spliter) - 24);
				}
			}
		}
	}
}*/

function ShowTree($tree, $pid = 0, $spliter = '', $sel_key) {//From medlib
    foreach ( $tree as $id => $root ) {
        if ($pid != $id)
            continue;
        if (count ( $root )) {
            foreach ( $root as $key => $title ) {
                if ($sel_key == $key)
                    $sel = "selected";
                else
                    $sel = "";
                if (isset($title['count'])) {
                    echo "<option value=\"" . $key . "\" " . $sel . "><b>{$spliter}{$title['name']} ({$title['count']}) </b></option>";
                } else {
                    echo "<option value=\"" . $key . "\" " . $sel . "><b>{$spliter}{$title['name']} </b></option>";
                }
                if (array_key_exists ( $key, $tree )) {
                    $spliter .= '&nbsp;&nbsp;&nbsp;&nbsp;';
                    ShowTree ( $tree, $key, $spliter, $sel_key );
                    $spliter = substr($spliter, 0, strlen($spliter) - 24);
                }
            }
        }
    }
}

function ShowMenu($tree, $selected, $pid=0, $level = 0){
	  global $_SERVER;
      if ( $level == 0) echo "<ul class='Menu'>"; else echo "<ul>";
       $level = 1;
       foreach( $tree as $id=>$root){
          if($pid!=$id)continue;
          if(count($root)){
              foreach($root as $key => $title){
                  if ( $id == 0 ) {
		               ( array_search($key, $selected) === false ) ? $class = '' : $class = 'active';
	                   echo "<li class=\"{$class}\"><a href=\"{$title['file_name']}\"><span>{$title['name']}</span></a>";
                  } elseif ( count($tree[$key]) ) {
	                  ( array_search($key, $selected) === false ) ? $class = '' : $class = 'active';
	                  echo "<li class=\"{$class}\"><a href=\"{$title['file_name']}\"><span>{$title['name']}</span></a>";
                  } else {
	                  echo "<li><a href=\"{$title['file_name']}\">{$title['name']}</a>";
                  }
                  if(count($tree[$key]))ShowMenu($tree, $selected, $key, $level);
          }
          }
       }
       echo "</ul>";
}

//\============ banner
function echo_banner($type, $kol = 1, $keyw, $script = 0) {
         global $id_user_sess, $base_url, $abs_url;
         if ($keyw <> "") {    // ключевое слово
             $sql_keyw = " and keyw like '%".mysql_real_escape_string($keyw)."%'";
         }
         if ($type == "rand") { // случайно
             if ($id_user_sess == "") {
                 $r_count=sqlval("select count(*) from bannercl where status='3' and curdate() between data and data_end ".$sql_keyw."");
                 $ofs_rand=rand(0, $r_count[0]-1);
                 $r=sql("select bannercl.*,banner_type.template as template from bannercl, banner_type where banner_type.id=type and status='3' and (curdate() between data and data_end) ".$sql_keyw." limit ".$ofs_rand.", ".$kol);
             }
             else {
                   $r_count=sqlval("select count(*) from bannercl where (status='3' or status='4') and (curdate() between data and data_end) ".$sql_keyw."");
                   $ofs_rand=rand(0, $r_count[0]-1);
                   $r=sql("select bannercl.*,banner_type.template as template from bannercl, banner_type where banner_type.id=type and (status='3' or status='4') and (curdate() between data and data_end) ".$sql_keyw." limit ".$ofs_rand.", ".$kol);
                  }
         }
         if ($type == "plain") { // планомерно
             if ($id_user_sess == "") {
                 $r=sql("select bannercl.*,banner_type.template as template, type from bannercl, banner_type where banner_type.id=type and status='3' and (curdate() between data and data_end) ".$sql_keyw." order by pozis, bannercl.id limit 0, ".$kol);
             }
             else {
                   $r=sql("select bannercl.*,banner_type.template as template from bannercl, banner_type where banner_type.id=type and (status='3' or status='4') and (curdate() between data and data_end) ".$sql_keyw." order by pozis, bannercl.id limit 0, ".$kol);
                  }
         }
         if ($type == "next") { // планомерно

             if ($id_user_sess == "") {
                 $r=sql("select bannercl.*,banner_type.template as template, type from bannercl, banner_type where banner_type.id=type and status='3' and (curdate() between data and data_end) ".$sql_keyw." order by pozis, bannercl.id limit 0, ".$kol);

             }
             else {
                   $r=sql("select bannercl.*,banner_type.template as template from bannercl, banner_type where banner_type.id=type and (status='3' or status='4') and (curdate() between data and data_end) ".$sql_keyw." order by pozis, bannercl.id limit 0, ".$kol);
                  }
         }
             if (!$r) error();
              while ($res=sqlget($r)) {
              
               $r_templ=sqlval("select template from banner_razdel where keyw like '%".$keyw."%'");
               if (!$r_templ) error();
               $template=stripslashes($r_templ['template']);

               if ($res['type'] == 2) $link=urlencode($abs_url."click_b.php?id=".$res['id']);
               else $link=$abs_url."click_b.php?id=".$res['id'];
               $link2=$abs_url."click_b.php?id=".$res['id'];
               $src_banner=$abs_url."view_b.php?id=".$res['id']."&link1=".$link;
               $src_banner2=$abs_url."view_b.php?id=".$res['id']."&baner=2";
               $banner_width=$res['width'];
               $banner_height=$res['height'];
               $alt=$res['alt'];
               $target=$res['target'];
               $source=xparse("",$res['template'], get_defined_vars());
               if ($r_templ['template'] <> "") {	       
                   if ($script == 0) echo xparse("",$template, get_defined_vars());
                   if ($script == 1) return xparse("",$template, get_defined_vars());
                  }
               else {
                     if ($script == 0) echo $source;
                     if ($script == 1) return $source;
                    }
               if ($res['file'] == "" && $res['file2'] == "") {
                   $r_ins=sql("insert into banner_stat (id_ban, status, data, time) values
                               ('".$res['id']."', '0', curdate(), '".date('H')."')");
                   if (!$r_ins) error();
               }
              }

}

function echo_tovar_smarty( $id_parent = 0, $pap = 10, $template = "tovar_spisok.tpl") {
	global $_REQUEST, $ofs, $page, $smarty;
	if ($_REQUEST['ofs'] == "") $_REQUEST['ofs']=0;
	$result = sql("select SQL_CALC_FOUND_ROWS * from price where id_katalog='{$id_parent}' order by name limit ".$_REQUEST['ofs'].",".$pap);
	$kol_tovar=sqlval("SELECT FOUND_ROWS()");
	while ( $row = sqlget( $result ) ) {
		$db_data[$row['id']] = array( "name" => $row['name'], "price" => $row['price1'], "edin" => $row['edin'], "img_index_small" => str_replace(".", "_sm.", $row['img_index']), "img_index" => $row['img_index'], "note" => $row['note'] );
	}
	$smarty->assign( 'db_data', $db_data );
        $smarty->display( $template );
        $smarty->clear_all_assign();
    	if ($kol_tovar[0] > $pap) {
        echo "<strong>Страницы: </strong>";
        if (empty($_REQUEST['page'])) $_REQUEST['page']=1;
        list_all($kol_tovar[0],"?cat_id=".$id_parent,8,$_REQUEST['page'],$pap,"ofs",1);

        }

}

function echo_tovar_note_smarty($id, $template = "tovar_note.tpl") {
    global $smarty;
    $row=sqlval("select * from price where id='{$id}'");
	$smarty->assign('id', $row['id']);
	$smarty->assign('name', $row['name']);
	$smarty->assign('edin', $row['edin']);
	$smarty->assign('price', $row['price1']);
	$smarty->assign('note', $row['note']);
	foreach( unserialize($row['params']) as $key => $value) {
		$smarty->assign( $key, $value );
	}
    $smarty->display( $template );
    $smarty->clear_all_assign() ;
}

function echo_stroka($id) {    
    $row=sqlval("select * from price_katalog where id='{$id}'");
    $selected[] = $row['name'];
    while ( $row['id_parent'] != 0 ) {
	    $row=sqlval("select * from price_katalog where id='{$row['id_parent']}'");
	    $selected[] = "<a href=\"?cat_id={$row['id']}\">{$row['name']}</a>";
    }
    if (count($selected) > 1) {
    	echo implode(" \\ ", array_reverse( $selected ) );
	}
}

function echo_photo_stroka($id) {    
    $row=sqlval("select * from foto_razdel where id='{$id}'");
    $selected[] = $row['name'];
	echo $row['name'];
    while ( $row['id_parent'] != 0 ) {
	    $row=sqlval("select * from foto_razdel where id='{$row['id_parent']}'");
	    $selected[] = "<a href=\"{$_SERVER['PHP_SELF']}\">{$row['name']}</a>";
    }
    if (count($selected) > 1) {
    	echo implode(" >> ", array_reverse( $selected ));
	}
}
	
	
function echo_gbook( $limit = 0, $template = "gbook_template.tpl") {
		global $smarty;
		$query = "select SQL_CALC_FOUND_ROWS * from gbook where status='3' order by data desc, id desc";
		if ( $limit > 0 ) {
			if ( !isset( $_REQUEST['ofs'])  ) $_REQUEST['ofs'] = 0;
			$query .= " limit {$_REQUEST['ofs']}, {$limit}";
		}
		$db_data = fetchAll( $query );
		$koln=sqlval("SELECT FOUND_ROWS()");
		
		$smarty->assign('db_data', $db_data );
		$smarty->display( $template );
        $smarty->clear_all_assign() ;
		if ($limit > 0 && $koln[0] > $limit) {
			echo "<div align=\"center\"><b>Страницы: </b>";
			( !isset($_REQUEST['page'] ) ) ? $page = 1 : $page = $_REQUEST['page'];
			list_all($koln[0],"?list=1",8, $page, $limit,"ofs",1);
			echo "</div>";
		}
}

function echo_gbook_anons( $limit = 0, $template = "gbook_anons_template.tpl") {
		global $smarty;
		$query = "select SQL_CALC_FOUND_ROWS * from gbook where status='3' order by data desc, id desc";
		if ( $limit > 0 ) {
			if ( !isset( $_REQUEST['ofs'])  ) $_REQUEST['ofs'] = 0;
			$query .= " limit {$_REQUEST['ofs']}, {$limit}";
		}
		$db_data = fetchAll( $query );
		$koln=sqlval("SELECT FOUND_ROWS()");
		
		$smarty->assign('db_data', $db_data );
		$smarty->display( $template );
        $smarty->clear_all_assign() ;
}

function echo_map($id_lang = 1, $id_parent = 0, $vlog = 1, $j=0, $style = 1) {
    $result = sql("select * from katalog where status='3' and menu_hide='0' order by menu asc, katalog.id asc");
        while($row = sqlget($result)){
      $menu[$row['id_parent']][$row['id']] = array("name" => $row['name'], "file_name" => $row['file_name']);
        }
        ShowMap1( $menu );
}
function ShowMap1($tree, $pid=0, $level = 0){
      if ( $level == 0) echo "<ul id='map'>"; else echo "<ul>";
       $level = 1;
       foreach( $tree as $id=>$root){
          if($pid!=$id)continue;
          if(count($root)){
              foreach($root as $key => $title){
                      echo "<li><a href=\"{$title['file_name']}\">{$title['name']}</a>";
                  if(count($tree[$key]))ShowMap1($tree,$key, $level);
              }
          }
       }
       echo "</ul>";
}

/*
*   Функция поиска потомков у переданного узла и добавление в json
*   $table_name - имя таблицы, из которой строим дерево
*   $root_id - переданный узел
*   $parent_col_name - имя колонки таблицы с id родителя 
*/
function getChildren($table_name, $root_id, $parent_col_name) {

}

/*
*   Функция построения дерева в формате json для jstree плагина
*   $table_name - имя таблицы, из которой строим дерево
*   $root_id - корневой элемент для дерева
*   $parent_col_name - имя колонки таблицы с id родителя
*/
function buildTreeFromTable($table_name, $root_id = null, $parent_col_name) {
    $tree = "{ ";
    $tree = " } ";
}

function blowfishSalt($cost = 13)
{
    if (!is_numeric($cost) || $cost < 4 || $cost > 31) {
        throw new Exception("cost parameter must be between 4 and 31");
    }
    $rand = array();
    for ($i = 0; $i < 8; $i += 1) {
        $rand[] = pack('S', mt_rand(0, 0xffff));
    }
    $rand[] = substr(microtime(), 2, 6);
    $rand = sha1(implode('', $rand), true);
    $salt = '$2a$' . str_pad((int) $cost, 2, '0', STR_PAD_RIGHT) . '$';
    $salt .= strtr(substr(base64_encode($rand), 0, 22), array('+' => '.'));
    return $salt;
}

class PaginationHelper
{
    
	public static function display( $total, $perpage, $end_list = true, $link_count = 8 )
    {
            
        $uri = explode("&", $_SERVER['QUERY_STRING']);
		foreach ( $uri as $key => $param ) {
			if ( preg_match("/page=[0-9]+/", $param) ) {
				unset($uri[$key]);
			}
		}
		
         echo '<div class="boxing"><ul class="pagination"><li class="disabled"><a href="#">Страницы:</a></li> ';
         $base_link = implode('&',$uri);
         if ($base_link != '') $base_link .= '&';
		
         ( !isset($_REQUEST['page'] ) ) ? $page = 1 : $page = $_REQUEST['page'];
         
         $min = $page - $link_count;
         $max = $page + $link_count;
         
         if ($min < 1) $min=1;
         if ($max >= ceil($total/$perpage)) $max = ceil( $total/$perpage );
         if (($min) > 1) {
             if ( $end_list ) {
                if ($base_link != '') {
                $tmp = substr($base_link, 0, strlen($base_link)-1);
                 echo "<li><a href='{$_SERVER['SCRIPT_NAME']}?{$tmp}' title='Первая'>1</a></li>";
                 } else {
                    echo "<li><a href='{$_SERVER['SCRIPT_NAME']}' title='Первая'>1</a></li>";
                 }
             }
             $min = $min-1;
             if ( $min < 1 ) $min=1;
             $ofs = ( $min-1 ) * $perpage;
             echo "<li><a href=\"{$_SERVER['SCRIPT_NAME']}?{$base_link}page={$min}\" title='Предыдущая'>...</a></li>";
             $min=$min+1;
         }
         for  ($i = $min; $i <= $max; $i++) {
               $ofs = ($i - 1) * $perpage;
               if ($i != $page) {
					if ( $i == 1 ) {
                        if ($base_link != '') {
                            $tmp = substr($base_link, 0, strlen($base_link)-1);
                            echo "<li><a href='{$_SERVER['SCRIPT_NAME']}?{$tmp}'>{$i}</a></li>";
                        } else {
                            echo "<li><a href='{$_SERVER['SCRIPT_NAME']}'>{$i}</a></li>";
                        }
					} else {
						echo "<li><a href=\"{$_SERVER['SCRIPT_NAME']}?{$base_link}page={$i}\">{$i}</a></li>";
					}
			   } else {
					echo "<li class='active'><a href='#'>{$i}</a></li>";
			   }
         }
         if ($max < ceil($total/$perpage)) {
             $ofs=$max*$perpage;
             $max=$max+1;
             echo "<li><a href=\"{$_SERVER['SCRIPT_NAME']}?{$base_link}page={$max}\" title='Следующая'>...</a></li>";
            }
         if ( $end_list ) {
             if ($max < ceil($total/$perpage)) {
             $ofs=(ceil($total/$perpage) - 1)*$perpage;
			 $last = ceil($total/$perpage);
             echo "<li><a href=\"{$_SERVER['SCRIPT_NAME']}?{$base_link}page={$last}\" title='Последняя'>{$last}</a></li>";
            }
         }
         echo '</ul></div>';
    }
	public static function displayadmin( $total, $perpage, $end_list = true, $link_count = 8 )
    {
            
        $uri = explode("&", $_SERVER['QUERY_STRING']);
		foreach ( $uri as $key => $param ) {
			if ( preg_match("/page=[0-9]+/", $param) ) {
				unset($uri[$key]);
			}
		}
		
         echo '<div class="pagination"><ul><li class="disabled"><a href="#">Страницы:</a></li> ';
         $base_link = implode('&',$uri);
         if ($base_link != '') $base_link .= '&';
		
         ( !isset($_REQUEST['page'] ) ) ? $page = 1 : $page = $_REQUEST['page'];
         
         $min = $page - $link_count;
         $max = $page + $link_count;
         
         if ($min < 1) $min=1;
         if ($max >= ceil($total/$perpage)) $max = ceil( $total/$perpage );
         if (($min) > 1) {
             if ( $end_list ) {
                if ($base_link != '') {
                $tmp = substr($base_link, 0, strlen($base_link)-1);
                 echo "<li><a href='{$_SERVER['SCRIPT_NAME']}?{$tmp}' title='Первая'>1</a></li>";
                 } else {
                    echo "<li><a href='{$_SERVER['SCRIPT_NAME']}' title='Первая'>1</a></li>";
                 }
             }
             $min = $min-1;
             if ( $min < 1 ) $min=1;
             $ofs = ( $min-1 ) * $perpage;
             echo "<li><a href=\"{$_SERVER['SCRIPT_NAME']}?{$base_link}page={$min}\" title='Предыдущая'>...</a></li>";
             $min=$min+1;
         }
         for  ($i = $min; $i <= $max; $i++) {
               $ofs = ($i - 1) * $perpage;
               if ($i != $page) {
					if ( $i == 1 ) {
                        if ($base_link != '') {
                            $tmp = substr($base_link, 0, strlen($base_link)-1);
                            echo "<li><a href='{$_SERVER['SCRIPT_NAME']}?{$tmp}'>{$i}</a></li>";
                        } else {
                            echo "<li><a href='{$_SERVER['SCRIPT_NAME']}'>{$i}</a></li>";
                        }
					} else {
						echo "<li><a href=\"{$_SERVER['SCRIPT_NAME']}?{$base_link}page={$i}\">{$i}</a></li>";
					}
			   } else {
					echo "<li class='active'><a href='#'>{$i}</a></li>";
			   }
         }
         if ($max < ceil($total/$perpage)) {
             $ofs=$max*$perpage;
             $max=$max+1;
             echo "<li><a href=\"{$_SERVER['SCRIPT_NAME']}?{$base_link}page={$max}\" title='Следующая'>...</a></li>";
            }
         if ( $end_list ) {
             if ($max < ceil($total/$perpage)) {
             $ofs=(ceil($total/$perpage) - 1)*$perpage;
			 $last = ceil($total/$perpage);
             echo "<li><a href=\"{$_SERVER['SCRIPT_NAME']}?{$base_link}page={$last}\" title='Последняя'>{$last}</a></li>";
            }
         }
         echo '</ul></div>';
    }
}
require_once('modules/public.module.php');
require_once('modules/faq.module.php');
$FaqModule = new FaqModule();
$PublicModule  = new PublicModule();
?>
