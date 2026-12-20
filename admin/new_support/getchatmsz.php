<?php 

include 'chklogin.php';

$id = $_GET['id']; 

echo $qrytransv="select * from tbl_support_chat_template where id='".$_GET['id']."'"; die;
    $rstransv = mysqli_query($db, $qrytransv) or die (mysqli_error($db));
	 

while ($row = mysqli_fetch_array($rstransv)) {
   $content = strip_tags($row['content']);
}

echo $content; 


?>