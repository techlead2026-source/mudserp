<!DOCTYPE html>
<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */
  
	  
	if (isset($_POST['submit_category'])){ 
       
        $custom =$_REQUEST['custom'];

        
        $qrycat="select category from task_category where company_id='".$_SESSION['company_id']."'";
        $rscat = mysql_query($qrycat) or die (mysql_error($db));
        while($row_cat = mysql_fetch_assoc($rscat)){
          $old_status_data = $row_cat['category'];
        }
        $old_status_data = str_replace('[', '', $old_status_data);
        $old_status_data = str_replace(']', '', $old_status_data);
        $old_status_data = str_replace('"', '', $old_status_data);
        $old_status_data = explode(",",$old_status_data);

        $arr_dffs = array_diff($custom, $old_status_data);
        $array_merge = array_merge($arr_dffs, $old_status_data);

        if( php8_count($arr_dffs) > 0){
          ##$custom = array_unique($array_merge);
          $custom = $custom;
        } else {
          $custom = $custom;
        }
        
        if($custom){
             $custom_data =json_encode($custom);
        }else{
            $custom_data='';
        }

        
        $comp_id =$_SESSION['company_id']; 
        $qrycat="select * from task_category where company_id='".$_SESSION['company_id']."'";
        $rscat = mysql_query($qrycat) or die (mysql_error($db));
        $rowre = mysql_fetch_assoc($rscat); 
        if($rowre){
          $query="update task_category set category='".$custom_data."' where company_id='".$comp_id."'";   
        }else{
           $query ="INSERT INTO task_category (category,company_id) VALUES ('$custom_data', $comp_id)"; 
        }
        $rstran = mysql_query($query, $db) or die (mysql_error($db));

        print'<script>alert ("Category Update Successfully");</script>';  
        //print'<script>window.location="add_category.php?p=1";</script>';
    }
     
	?>

  
  <div class="content-wrapper1" style="margin-left: 0 !important; min-height: 50px !important;">
        
        <div class="container-fluid">
		
        <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-gears"></i>
                  Edit Category
                </div>
              </div>
  
            <div class="portlet-body form">

                
                    <?php  
                        $qrycat="select * from task_category where company_id='".$_SESSION['company_id']."' order by sno DESC";
                        $rscat = mysql_query($qrycat) or die (mysql_error($db));
                        $cat='';
                        $ipi=0;
                        while($row_cat = mysql_fetch_assoc($rscat)){  
                          $df =  json_decode($row_cat['category']);  
                        }
                        ?> 
                
                
                
                <form role="form" method="post" class="form-horizontal" action="" enctype="multipart/form-data">
                     <div class="col-md-12">
                        
                    <?php $dat='';
                    ?>
                    <div class="form-group col-md-12">
                        <table id="custom-field-value" class="table table-striped table-bordered table-hover" style="display: <?php echo $dat;?>">
                        <thead>
                          <tr>
                            <td class="text-left"><b>Category</b></td>
                            <td></td>
                          </tr>
                        </thead>
                        <tbody>
                            
                          
                          <?php 
                            if($df) { 
                               $upo=0;
                                foreach($df as $re){
                                    $upo++;  
                                    
                                    ?>
                                    <tr id="custom<?php echo $upo;?>"> 
                                        
                                        <td class="text-left" style="">    
                                          <div class="input-group1"> 
                                                <input type="text" name="custom[]" value="<?php echo $re;?>" class="form-control" maxlength="20">
                                          </div> 
                                        </td>
                                        <td class="text-left">
                                            <button type="button" onclick="$('#custom<?php echo $upo;?>').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button>
                                        </td>
                                   </tr>
                                <?php
                                }
                            } 
                        ?>
                        </tbody>
                        <tfoot>
                          <tr>
                            
                            <td class="text-left"><button type="button" onclick="addCustomFieldValue();"  data-toggle="tooltip" title="Add Custom Field" class="btn btn-primary"><i class="fa fa-plus-circle"></i></button></td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                   
                    <div class="clearfix"></div>
                    <div class="form-group col-md-4 pull-right">
                        <label style="width: 100%"> &nbsp;<br></label>
                        <input type="hidden" name="sno" value="<?php echo $row_cat['sno']; ?>" />
                            <input type="submit" name="submit_category" value="Update" class="btn blue no-border-radius">
                    </div>
                     </div>
                </form>
                <div class="clearfix"></div>
                
                            
                              
            </div>
	    		</div>
    		</div>
    	</div>
 
    </div>
      </div>

	</div>
  </body>
</html>

<script language="JavaScript" type="text/javascript">
$(document).ready(function(){
    $("a.delete").click(function(e){
        if(!confirm('Are you sure?')){
            e.preventDefault();
            return false;
        }
        return true;
    });
});
</script>
<script type="text/javascript">
    

var custom_field_value_row = 100; 

function addCustomFieldValue() {
	html  = '<tr id="custom' + custom_field_value_row + '">';	
    html += '  <td class="text-left" style="">';
		html += '    <div class="input-group1">';
	html += '     <input type="text" name="custom[]" value="" placeholder="Category" class="form-control" maxlength="20" />';
    html += '    </div>';
		html += '  </td>';
	html += '  <td class="text-left"><button type="button" onclick="$(\'#custom' + custom_field_value_row + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
	html += '</tr>';	
	
	$('#custom-field-value tbody').append(html);
	
	custom_field_value_row++;
}
</script>


