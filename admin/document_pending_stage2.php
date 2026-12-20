<?php
include_once('chklogin.php');
if ($val==1)
{
    visited($_SERVER['REMOTE_ADDR'], 'Visited document pending 2 master', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
        
    

    
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");       /*----------*/
    /*-------------*/   include_once("header.php");     /*----------*/
    /*-------------*/   include_once("sidebar.php");    /*----------*/
    //============================Close===============================// 
	
	if(isset($_POST['submit'])){
		$document_name = mysql_real_escape_string(trim($_POST['document_name']));
		$company_id = mysqli_real_escape_string($conn,$_SESSION['company_id']);
		
		$qey_ins = "insert into stage2_document set document_name ='$document_name',company_id='$company_id'";
		mysqli_query($conn,$qey_ins);
		visited($_SERVER['REMOTE_ADDR'], 'add document pending 2 master', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
		echo "<script>alert('Dcouemnt added successfuly');window.location.href='document_pending_stage2.php?p=1';</script>";
	}
	
	if(isset($_GET['del'])){
		
visited($_SERVER['REMOTE_ADDR'], 'deleted document pending 2 master', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
	$qry_dlt = "delete from stage2_document where id='".$_GET['del']."'";
	mysqli_query($conn,$qry_dlt);
	echo "<script>alert('Dcouemnt deleted successfuly');window.location.href='document_pending_stage2.php?p=1';</script>";
	}
	


?>


<!-- Content Wrapper. Contains page content -->
<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Document Pending Stage2</li>
        </ol>
    </section>
    <section class="content-header">
        <h1>Document Pending Stage2</h1>
		 <ul class="nav navbar-nav navbar-right">
          <li class="cus-btn"><a data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
    </section>
    <!-- new section starts here-->
	
	     <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="myModalLabel">Add Document for stage2</h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal"  action="document_pending_stage2.php?p=1" method="post">
                        <div class="form-body">
							
				
						  
						  <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Document Name</label>
                            <div class="col-md-8">
							<input type="text" class="form-control" name="document_name" required />
							</div>
                          </div>
						  
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                
                                <input type="submit" name="submit" class="btn btn-circle blue" value="Add" />
								<input type="reset" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>				<!----------- Form Ends here ----------------->
                    </div>
                  </div>
                </div>
              </div>
			  </li>
			  </ul>

    <section class="user-info">
        <div class="container-fluid">
            <div class="row">
                <div class="tab-content">
                    <!-- list starts here-->
                    <div id="list" class="tab-pane fade in active">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <!--BEGIN SAMPLE TABLE PORTLET-->
                            <div class="portlet box yellow">
                                <div class="portlet-title">
                                    <div class="caption pull-left">
                                        <i class="fa fa-cogs"></i>Manage Documents
                                    </div>
                                    <div class="tools pull-right">
                                        <a title="" data-original-title="" href="javascript:;" class="reload">
                                            <i class="fa fa-refresh"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="portlet-body" style="display: block;">
                                    <div class="table-scrollable">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Document Name</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-same">
                                                <?php
                                                 
                                                  $agg = "where company_id='".$_SESSION['company_id'];
                                                     $qrytrans = "select * from stage2_document ".$agg."' ";
                                                    $result1=  mysql_query($qrytrans);   
                                                    $total_cus=  mysql_num_rows($result1);
                                                         
                                                    $a = mysql_num_rows($result1);
                                                    $max= ceil($a/15);
                                                    if (isset($_GET['p']))
                                                       { 
                                                        if ($_GET['p']<1)
                                                            { $p=1; }
                                                            else{
                                                        $p= $_REQUEST['p']; }}
                                                    else
                                                       { $p=1; }

                                                    if ($p>=$max)
                                                       { if ($p==1)
                                                            { $q=$r=1; }
                                                            
                                                         else
                                                            { $q= $p-1;
                                                              $r= $p;
                                                            }
                                                       }
                                                    elseif ($p=="1") 
                                                           { $q= $p;
                                                             $r= $p;
                                                           } 
                                                    else 
                                                       { $q= $p-1;
                                                         $r= $p;
                                                       }

                                                    $s=($p-1)*15;
                                                    $t=($r*15);
                                                     $qrytrans = "select * from stage2_document ".$agg."' limit $s,15";  
                                                    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                                                         
                                                    $i=1; 
                                                    $o=0;
                                                          while ($rowtrans = mysql_fetch_array($rstrans))
                                                    {
														
                                                        
                                                        $j=(($_REQUEST['p']-1)*15)+$i;

													 ?>
													 
													 <td><?php echo $i++;?></td>
													<td>
    <input type="text"
           class="form-control editable_document"
           data-id="<?php echo $rowtrans['id']; ?>" data-table="stage2_document"
           value="<?php echo htmlspecialchars($rowtrans['document_name']); ?>">
</td>
													
													 <td>
													 
													 <a href ="document_pending_stage2.php?del=<?php echo $rowtrans['id']?>" onclick ="return confirm('Are you sure to delete this row?')"><i class ="fa fa-trash"></i></a>
													 </td>
													 </tr>
													
													<?php
                                                       // $i++;
                                                    }
                                                  ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-5 col-sm-6">
                                            <div aria-live="polite" role="status" id="sample_1_info"
                                                class="dataTables_info">
                                                <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-7 col-sm-6">
                                            <div id="sample_1_paginate"
                                                class="dataTables_paginate paging_bootstrap_full_number">
                                                <ul style="visibility: visible;" class="pagination">
                                                    <?php
                                                    $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
                                                    $pag='p='.$_REQUEST['p'];
                                                    $lop=$_REQUEST['p']-1;
                                                    $pop=$_REQUEST['p']+1;
                                                    $amla='p='.$lop;
                                                    $amlp='p='.$pop;
                                                    $frt ='p=1';
                                                    $lst='p='.$max;

                                                    echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
                                                    if ($_REQUEST['p']>1)
                                                    { 

                                                    echo"<li class='prev'><a href='".str_replace($pag, $amla, $change)."' title='Prev'><i class='fa fa-angle-left'></i></a></li>"; 
                                                    }
                                                    for($i=1; $i<=$max; $i++)
                                                    { 
                                                         if($i>=($_REQUEST['p']-4) && $i<=($_REQUEST['p']+4) )
                                                          {
                                                        $pag='p='.$_REQUEST['p'];
                                                          $aml='p='.$i;
                                                          if($i==$_REQUEST['p'])
                                                          {
                                                          $active='active';
                                                          }
                                                          else{$active='';}
                                                         echo"<li class=$active><a href='".str_replace($pag, $aml, $change)."'>";
                                                          echo $i;
                                                          
                                                          echo "</a></li>";
                                                        }
                                                        }

                                                    if ($_REQUEST['p']<$max)
                                                    { 
                                                        echo "<li class='next'><a href='".str_replace($pag, $amlp, $change)."' title='Next'><i class='fa fa-angle-right'></i></a></li>"; 
                                                    }

                                                     echo "<li class='next'><a href='".str_replace($pag, $lst, $change)."' title='Last'><i class='fa fa-angle-double-right'></i></a></li>"; 

                                                    ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--END SAMPLE TABLE PORTLET-->

                            <!-- Important Note about page -->
                           
                            <!-- /Important Note about page -->

                        </div>
                    </div>
                    <!--/ list ends here-->
                    <!--add user starts here-->
                  
                </div>
            </div>
        </div>
    </section>
    <!--ends section here---->
</div>



<!----------------------- End : Your page Content ----------------------->
<script src="js/usersScript.js"></script>
<!------------Customers Page Script ------------>
<?php include_once("footer.php");
    }
 ?>
 
 <script>
$(document).on('blur', '.editable_document', function(){

    var id = $(this).data('id');
    var table = $(this).data('table');
    var document_name = $(this).val().trim();

    $.ajax({
        url:'ajax_update_document.php',
        type:'POST',
        data:{
            id:id,
            table:table,
            document_name:document_name
        },
        success:function(response){
            alert(response);
        }
    });

});
</script>
<script type="text/javascript">
function check_user() {
    var check_priority = $('#userid').val();
    var dt = "username=" + check_priority;
    $.ajax({
        url: 'check_username.php',
        type: 'GET',
        cache: false,
        contentType: false,
        crossDomain: true,
        processData: false,
        data: dt,
        success: function(result) {
            if (result.priority == 'FALSE') {
                $('#username_msg').html(result.priority_msg);
                $('#userid').val('');
            } else {
                $('#username_msg').html(result.priority_msg);
            }
        },
        error: function(e) {
            alert(JSON.stringify(e));
        }
    });
}
//    -------------------------get HSN
function get_lic_key(obj) {
    //   var pat = $(obj).val();
    var pat = document.getElementById("lic_key").value;
    //   var pat2 = '#'+$(obj).data('id');
    var pat2 = 'expired_date'; //.data('id');
    //    alert(pat2+''+pat);
    $.post('get_lic_key.php', {
        id: pat
    }, function(result) {
        if (result.sts == 'FALSE') {
            $('#span_lic_key').show();
            $('#span_lic_key').text(result.val);
            //           $(pat2).val('');  
            $('#expired_date').val('');
        } else {
            //            $(pat2).val(result.sts); 
            $('#expired_date').val(result.sts);
            $('#span_lic_key').hide();
        }

        //            alert('ee'+result); 
    });
}
</script>
<script type="text/javascript">
$(document).ready(function() {
});
</script>