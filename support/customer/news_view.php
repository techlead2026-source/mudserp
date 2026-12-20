<?php 
require_once('config.php');

$qry_news="select * from support_news where news_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
$rs_news=$conn->query($qry_news);
$row_news=$rs_news->fetch_array();

?>

<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="javascript:window.location.reload(true)">&times;</button>
<h5 class="modal-title"><b>Recent News</b></h5>
</div>
<div class="modal-body">
 <h5 class="modal-title"><b>Headline: <?php echo $row_news['heading']; ?></b></h5>
        
<?php       

    echo "<b>".$row_news['news_adder']." - ".$row_news['date']."</b><br>";
    echo "<pre style='width:500px;'>".$row_news['news']."</pre>";

?>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>






