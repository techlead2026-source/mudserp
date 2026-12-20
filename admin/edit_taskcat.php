 <div class="modal-header buk-bg">
 <button type="button" class="close" style="" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel" style="">Edit Task Category</h4>
<?php 
require_once('config.php');
$id =$_GET['id'];


$qry4ddc1 = "select * from task_category_normalized where id='$id'";
						$rs4ddc1 = mysqli_query($conn,$qry4ddc1) or die(mysqli_error($conn));						
						$row= mysqli_fetch_array($rs4ddc1);
						
							
							?>
							
</div>
<div class="modal-body" style="text-align:left;">
                                  <form class="form-horizontal" method="post" action="edit_taskcat_query.php?p=1" enctype="multipart/form-data">
    <input type="hidden" value="<?php echo $id; ?>" name="id">
	<input type="hidden" name="old_category" value="<?php echo $row['category_name']?>">
    <div class="form-body padlr20">

        <div class="form-group row">
    
            <div class="col-md-12">
                <label>Category Name</label>
                <input type="text" class="form-control" name="category_name" placeholder="Enter Category Name" 
                    value="<?php echo $row['category_name']; ?>" required>
            </div>
        </div>

        
       
       
        <div class="footer float-right">
            <input class="btn btn-primary" name="location_add" type="submit" value="Update">
        </div>
        
    </div>
</form>

</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>
