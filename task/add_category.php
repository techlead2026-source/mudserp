<!DOCTYPE html>


  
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
                        $rscat = mysqli_query($conn,$qrycat) or die (mysqli_error($conn));
                        $cat='';
                        $ipi=0;
                        while($row_cat = mysqli_fetch_assoc($rscat)){  
                          $df =  json_decode($row_cat['category']);  
                        }
                        ?> 
                
                
                
                <form role="form" method="post" class="form-horizontal" action="add_category_query.php" enctype="multipart/form-data">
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


