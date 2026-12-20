<?php 
require_once('../config.php');

$qry_news="select * from support_news where news_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
$rs_news=mysqli_query($db,$qry_news) or die(mysqli_error($db));
$row_news=mysqli_fetch_array($rs_news);

if(isset($_POST['submit']))
{
    $qry_name="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
    $rs_name=mysqli_query($db,$qry_name) or die(mysqli_error($db));
    $row_name=mysqli_fetch_array($rs_name);
    
   $qry_news="update support_news set heading='".$_POST['headline']."',news='".$_POST['news']."' where news_id='".$_POST['id']."'";
    $exe_news=mysqli_query($db,$qry_news);
    
    $qry_news_update="insert into support_news_update (news_id,heading,news,company_id) values('".$_POST['id']."','".$_POST['headline']."','".$_POST['news']."','".$_SESSION['company_id']."')";
//    echo $qry_news_update;
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Helpdesk Manager Page/News update Successfully', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 

    $exe_news_update=mysqli_query($db,$qry_news_update);
    print "<script>window.location='index.php'</script>";
}
else{
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Helpdesk Manager Page/News edit page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 

}

?>
<style>
@media only screen and (max-width: 768px){
	.modal-content{
		margin:0 auto;
	}
}
</style>
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="javascript:window.location.reload(true)">&times;</button>
<h5 class="modal-title"><b>Add News</b></h5>
</div>
<div class="modal-body col-xs-12">

        <!-- form code starts -->
		
		
                    <form role="form" method="post" action="news_edit.php">
			
                        <div class="row">
			    <div class="form-group col-xs-12">
				<label>News Headline</label>
                                <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" required>
                                <input type="text" name="headline" class="form-control input-sm" value="<?php echo $row_news['heading']; ?>" required>
                            </div>
			</div>
			
                        <div class="row">
			    <div class="form-group col-xs-12">
				<label>News</label>
                                <textarea name="news" class="form-control input-sm" placeholder="News"><?php echo $row_news['news']; ?></textarea>
			    </div>
			</div>
                        
                        <div class="row">
                            <div class="form-group" style="margin:10px;">			    			
			    	<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
                            </div>
                            <div class="form-group" style="margin:10px;">
			    	<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block">
                            </div>
			
                        
                    </form>
		</div>
		
	<!--form code ends-->
	
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>




