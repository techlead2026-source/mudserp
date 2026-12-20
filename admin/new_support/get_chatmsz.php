<?php 

include 'chklogin.php';
 mysqli_set_charset($db, "utf8mb4");

$id = $_GET['id']; 

 $qrytransv="select * from tbl_support_chat_template where id='".$_GET['id']."'"; 
    $rstransv = mysqli_query($db, $qrytransv) or die (mysqli_error($db));
	 

while ($row = mysqli_fetch_array($rstransv)) {
   $content = $row['content'];
}

echo $content; 


?>