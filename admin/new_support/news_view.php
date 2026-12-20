<?php 
require_once('../config.php');

$qry_news="select * from support_news where news_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
$rs_news=mysqli_query($db,$qry_news) or die(mysqli_error($db));
$row_news=mysqli_fetch_array($rs_news);



?>

<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="javascript:window.location.reload(true)">&times;</button>
<h5 class="modal-title"><b>Recent News</b></h5>
</div>
<div class="modal-body">
 <!--<h5 class="modal-title"><b>Headline: <?php echo $row_news['heading']; ?></b></h5>-->
        
<?php       

   // echo "<b>".$row_news['news_adder']." - ".$row_news['date']."</b><br>";
    //echo "<pre>".$row_news['news']."</pre>";
    
    $qry_news_update="select * from support_news_update where news_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."' order by date desc";
$rs_news_update=mysqli_query($db,$qry_news_update) or die(mysqli_error($db));
while($row_news_update=mysqli_fetch_array($rs_news_update))
{
    echo "<b>".$row_news['news_adder']." - ".$row_news_update['date']."</b><br>";
    echo "<b>".$row_news_update['heading']."</b><br>";
    echo "<pre>".$row_news_update['news']."</pre>";
}
?>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>





