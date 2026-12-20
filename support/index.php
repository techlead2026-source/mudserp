<?php
$filename=$_SERVER['HTTP_HOST'].'/index.php';
//echo $filename;
if (file_exists($filename))
{
  echo '';
include($filename);

}
else
{
  echo '';
 
  header('Location: https://borgerp.com/supports.html');
include('index/index.php');
}
?>	