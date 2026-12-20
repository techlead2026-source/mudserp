<?php 
require_once('../config.php');

if(isset($_POST['submit']))
{
    $qry_name="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
    $rs_name=mysqli_query($db,$qry_name) or die(mysqli_error($db));
    $row_name=mysqli_fetch_array($rs_name);
    
   $qry_news="insert into support_news (heading,news,news_adder,company_id) values('".$_POST['headline']."','".$_POST['news']."','".$row_name['name']."','".$_SESSION['company_id']."')";
    $exe_news=mysqli_query($db,$qry_news);
    
    $qry_id="select max(news_id) as news_id from support_news where company_id='".$_SESSION['company_id']."'";
    $rs_id=mysqli_query($db,$qry_id);
    $row_id=  mysqli_fetch_array($rs_id);
    $news_id=$row_id['news_id'];
        
    $qry_news_update="insert into support_news_update (news_id,heading,news,company_id) values('".$news_id."','".$_POST['headline']."','".$_POST['news']."','".$_SESSION['company_id']."')";
    //echo $qry_news_update;
    $exe_news_update=mysqli_query($db,$qry_news_update);
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Helpdesk Manager Page/New News added Successfully', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 

    print "<script>window.location='index.php'</script>";
}
else{
     visited($_SERVER['REMOTE_ADDR'], 'Visited:Helpdesk Manager Page/News added page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 

}

?>

<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="javascript:window.location.reload(true)">&times;</button>
<h5 class="modal-title"><b>Add News</b></h5>
</div>
<div class="modal-body col-xs-12">

        <!-- form code starts -->
		
		<div class="panel-body">
                    <form role="form" method="post" action="news_add.php">
			
                        <div class="row">
			    <div class="form-group col-xs-10 col-md-offset-1">
				<label>News Headline</label>
                                <input type="text" name="headline" class="form-control input-sm" required>
                            </div>
			</div>
			
                        <div class="row">
			    <div class="form-group col-xs-10 col-md-offset-1">
				<label>News</label>
                                <textarea name="news" class="form-control input-sm" placeholder="News"></textarea>
			    </div>
			</div>
                        
                     
						
						
						 <div class="row">
                            <div class="form-group" style="margin:10px;">			    			
			    	<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
                            </div>
                            <div class="form-group" style="margin:10px;">
			    	<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block">
                            </div>
							</div>
                        
                    </form>
		</div>
		
	<!--form code ends-->
	
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>




