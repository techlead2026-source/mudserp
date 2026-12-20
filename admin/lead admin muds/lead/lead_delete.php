
<?php require_once __DIR__.'/../../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');

if ($val == 1) {
    if(isset($_POST['del_lead'])){

        $checkbox1=$_POST['check_list'];
        $ckhkCount = php8_count($_POST['check_list']);
        $chk=""; 
        foreach($checkbox1 as $chk1) {  
             $chk = $chk1;
             $qry = "DELETE FROM `lead_info` WHERE company='".$_SESSION['company']."' AND sno = '".$chk1."'";
             $qryRun = mysql_query($qry);
             if($ckhkCount == $i) { break; }
        }


        if ( empty($chk)) {
            print'<script>alert ("Select Lead First!!");</script>';  print'<script>window.location="lead.php?p=1"</script>';
            die();
        }

        print'<script>alert ("Lead Deleted Successfully!!");</script>';  print'<script>window.location="lead.php?p=1"</script>';
    }
}
?>
    