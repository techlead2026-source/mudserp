<?php 

include 'chklogin.php';

 $qrytransv="select content from tbl_sev_template where id='".$_GET['temp_id']."'";
                        $rstransv = mysqli_query($db,$qrytransv) or die (mysqli_error($db));
                        $rowtransv1 = mysqli_fetch_array($rstransv);
						
						
						echo $content= $rowtransv1['content'];  
						  


?>