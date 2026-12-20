<?php 
include_once('chklogin.php');
if ($val==1)
    {
		if (!has_permissions('SD_9')) {
		$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
		echo "<script>
			alert('You do not have permission to access this page.');
			window.location.href = " . json_encode($back) . ";
		</script>";
		exit;
	}
			visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Services List Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
			
		$tday=date("Y-m-d");
		$yday=date("Y-m-d",strtotime("-1 days"));
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		$qrycat="select * from pr_category where company_id='".$_SESSION['company_id']."' order by name";
		$rscat = mysqli_query($db,$qrycat) or die (mysqli_error($db));
		$cat='<option value="" > Select any category</option>';
		while($rowcat = mysqli_fetch_assoc($rscat))
		{
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
		}
		//===========================Close===============================// 
		
		
		//-------------------------------------------------------//
		//************** Service UOM List ******************//  
		//-------------------------------------------------------// 
		$qryuom="select * from pr_uom where company_id='".$_SESSION['company_id']."';";
		$rsuom = mysqli_query($db,$qryuom) or die (mysqli_error($db));
		$uom='<option value="" > Select any uom</option>';
		while($rowuom = mysqli_fetch_assoc($rsuom))
		{
          $uom.='<option value="'.$rowuom['name'].'">'.$rowuom['name'].'</option>';
		}
		//===========================Close===============================// 
		
		
		
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		
		//===========================Close===============================// 
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//============================Close===============================// 
 ?>
<style>
.new-uom {
    width: 25px;
    height: 25px;
    line-height: 25px;
    text-align: center;
    display: inline-block;
}

.add-new_uom {
    display: none;
}
.section-form{
	margin-top:8px;
}
.section-form .form-inline{
	float:right;
}
.s_mobile{
	display:none;
}
@media (max-width: 768px) {
	#keyword{
		margin-top:0;
	}
	.section-form{
		margin-top:0px;
	}
	.section-form > .form-inline > .form-group{
		margin-bottom:0;
	}
	.section-form .form-inline{
		float:left;
		display:flex;
		margin-bottom:10px;
	}
	.blue.btn {
		margin-left:10px;
	}
	.modal{
		top:100px;
	}
	.l_device{
		display:none;
	}
	.s_mobile{
		display:block;
	}
	.content-header h1 {
        margin: 10px 0px 0px !important;
    }
	.navbar-nav {
		margin: 0 -15px 7.5px;
	}
	.btn.btn-circle.default{
		float:right;
	}
}

</style>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="">
        
     
        
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
		<div class="row">
		<div class="col-md-4">
          <h1>Services Lists</h1>
		  	   <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()" style=""><?= BACK_BUTTON?></a>
		 
		</div>  
		<div class="col-md-5 section-form l_device">
                <form class="form-inline" method='post' action='services11.php?p=1'>
                 <div class="form-group">
                   <input class="form-control" type="text" name="keyword" id="keyword" style="width:220px;" placeholder="Search by Keyword">
                   <input type="hidden" name="p" value="1">
               </div>
               <div class="form-group">
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
                                   </form>
           </div>  
		  <div class="col-md-3"> 
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box--> 
            
			<?php if(logged_userdata('level')== 'admin' || logged_userdata('level')  == 'admin_right'){?>
            <li class="cus-btn"><a data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
              <!-- Modal -->
              <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="myModalLabel">Add New Service </h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal" id="serviceRes" action="services11.php?p=1" method="post"><!----------- Form Starts here ----------------->
                        <div class="form-body">
							<div class="form-group">
                            <label class="col-md-4 control-lable text-left">Service Category</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <select name="category" id="category" class="form-control input-circle-right" placeholder="Service Name" >
                                  <?php echo $cat; ?> <!----------------Service List--------------------->
                                </select>
                                    <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_category"></span><!---Alredy exists  ! -->
                                    <label class="control-label text-center" style=" position:absolute;margin-left:-26px;margin-top:-3px;">
                                            <span data-original-title="Add New Category" title="" data-toggle="tooltip" data-placement="top">
                                              <a href="" id="" class="new-cat yellow-cat" data-toggle="modal" data-target="#deModal"><i class="fa fa-plus"></i></a>
                                            </span>
                                </label>
                              </div>
                            </div>
                            </div>
						
							<div class="form-group add-new">
                            <label class="col-md-4 control-lable text-left">Add New Category</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
								<span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input name="n_cat" id="n_cat" class="form-control input-circle-right" placeholder="New Category Name" type="text" >
								<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_new_category"></span><!---Alredy exists  ! -->
								
                              </div>
                            </div>
                          </div>
						  
						  
						
						  
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Service Name</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="service" id="service" placeholder="Enter Service Name.." type="text" >
								<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_service"></span><!---Alredy exists  ! -->
                              </div>
                            </div>
                          </div>
						  
						<?php /* Add UOM */ ?>
						              <div class="form-group" style="display: none">
                            <label class="col-md-4 control-lable text-left">Service UOM</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <select name="uom" id="uom" class="form-control input-circle-right" placeholder="Service UOM " >
                                  <?php echo $uom; ?> <!----------------Service List--------------------->
                                </select>
                                <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_uom"></span><!---Alredy exists  ! -->
                                <label class="control-label text-center" style=" position:absolute;margin-left:-26px;margin-top:-3px;">
                                <span data-original-title="Add New UOM" title="" data-toggle="tooltip" data-placement="top">
                                <a href="" id="" class="new-uom yellow-cat" data-toggle="modal" data-target="#uomModal"><i class="fa fa-plus"></i></a>
                                </span>
                                </label>
                              </div>
                            </div>
                            </div>
						
							<div class="form-group add-new_uom" style="display: none">
                            <label class="col-md-4 control-lable text-left">Add New UOM</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
								<span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input name="n_uom" id="n_uom" class="form-control input-circle-right" placeholder="New UOM Name" type="text" >
								
								<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_new_uom"></span><!---Alredy exists  ! -->
								
                              </div>
                            </div>
                          </div>
						  
						  
                        <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Remark</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <textarea class="form-control input-circle-right" name="remark" id="remark" placeholder="Remark" type="text" ></textarea>
							<!----	  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_remark">asdadasd</span> ---><!---Alredy exists  ! -->
                              </div>
                            </div>
                          </div>
			<div class="form-group">
                            <label class="col-md-4 control-lable text-left">SAC ID</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="sac" id="sac" placeholder="SAC ID" type="text" >
							<!-----	<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_sac"></span>  ---><!---Alredy exists  ! -->
                              </div>
                            </div>
                          </div>

							<div class="form-group">
                            <label class="col-md-4 control-lable text-left">Unit Price</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="unit_price" id="unit_price" placeholder="Ex: 654.12" type="number" >
							<!-----	<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_sac"></span>  ---><!---Alredy exists  ! -->
                              </div>
                            </div>
                          </div>							  

							<div class="form-group">
                            <label class="col-md-4 control-lable text-left">GST %</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="gst_percent" id="gst_percent" placeholder="Ex: 12" type="number" >
							<!-----	<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_sac"></span>  ---><!---Alredy exists  ! -->
                              </div>
                            </div>
                          </div>							  
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                
                                <input type="button" class="btn btn-circle blue" value="Add service" onclick="formValidJson();" />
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
			<?php }?>
            <!---/ Add Customer Modal box-->
            <!--- bulk Modal box-->
            <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                <form action="download_ser.php" method="get">
                    <input type="hidden" name="userid" value="'.$_GET['userid'].'">
                    <input type="hidden" name="mobile" value="'.$_GET['mobile'].'">
                    <button type="submit" class="dow-btn"  value="Export Customer Details"><i class="fa fa-download"></i></button>
                </form>
            </li>
            <!---/ bulk Modal box-->
          </ul>
		  </div> 
			<div class="col-md-5 section-form s_mobile">
                <form class="form-inline" method='post' action='services11.php?p=1'>
                 <div class="form-group">
                   <input class="form-control" type="text" name="keyword" id="keyword" style="width:220px;" placeholder="Search by Keyword">
                   <input type="hidden" name="p" value="1">
               </div>
               <div class="form-group">
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
                                   </form>
           </div>
		  </div>
        </section>
        <!--CONTENT HEADER ENDS-->

        <!--BEGINS SERVICES LISTS-->
        <section class="ser-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Services Lists
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                      <table class="table table-bordered  table-hover">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Service ID</th>
                            <th>Service Name</th>
							<th>Service Category</th>
							
                            <th>Remark</th>
                            <th>SAC</th>
                            <th>Price</th>
                            <th>GST %</th>
							<?php if(logged_userdata('level')== 'admin' || logged_userdata('level')  == 'admin_right'){?>
                            <th>Action</th>
							<?php }?>
                        
                          </tr>
                        </thead>
                        <tbody class="bg-same">
                          <?php
            if (isset($_POST['c_search'])) {
 
                     $agg="where (sac like '%".$_POST['keyword']."%' or category like '%". $_POST['keyword']."%' or service like '%".$_POST['keyword']."%' or remark like '%".$_POST['keyword']."%') and company='".$_SESSION['company'];
                } 
                else{
                   $agg = "where company='".$_SESSION['company'];
                }
		    $qrytrans = "select * from services ".$agg."'";
//            $qrytrans="select * from services where company='".$_SESSION['company']."'";
							
                                                        
                                                        
                                                        $result1=  mysqli_query($db,$qrytrans);          
							 $a = mysqli_num_rows($result1);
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
              $qrytrans = "select * from services ".$agg."' order by sno DESC limit $s,15";
//							$qrytrans="select * from services where company='".$_SESSION['company']."' order by sno limit $s,15";
							$rstrans = mysqli_query($db,$qrytrans ) or die (mysqli_error($db));
								 
							$i=1; /// intializing for row generation
							$o=0;
								  while ($rowtrans = mysqli_fetch_array($rstrans))
							{
								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';   //---Row Started 
								echo '<td>'.$j.'</td>';		 //--- serial Number
								echo '<td id="ser_id'.$j.'">'.$rowtrans['sno'].'</td>'; 		 //--- service unique sno
								echo '<td class="wd200" id="service'.$j.'">'.$rowtrans['service'].'</td>';  //--- service name
								echo '<td><input class="wd200" type="text" readonly="readonly"  name="category'.$j.'" id="category'.$j.'" value ="'.$rowtrans['category'].'"></td>';						 //--- service catagory name 
								
								echo '<td><input class="wd150" type="text" readonly="readonly"  name="remark'.$j.'" id="remark'.$j.'" value ="'.$rowtrans['remark'].'"></td>'; //--remark
                                echo '<td><input class="wd150" type="text" readonly="readonly"  name="sac'.$j.'" id="sac'.$j.'" value ="'.$rowtrans['sac'].'"></td>'; //--sac
                                echo '<td><input class="wd150" type="text" readonly="readonly"  name="unit_price'.$j.'" id="unit_price'.$j.'" value ="'.$rowtrans['unit_price'].'"></td>'; //--sac
                                echo '<td><input class="wd150" type="text" readonly="readonly"  name="gst_per'.$j.'" id="gst_per'.$j.'" value ="'.$rowtrans['gst_per'].'"></td>'; //--sac
								if(logged_userdata('level')== 'admin' || logged_userdata('level')  == 'admin_right'){
                                echo '<td style="width=70px; display:flex;">'
                                 . '<a class="btn btn-default btn-xs" href="edit_ser.php?id='.$rowtrans['sno'].'" title="Edit"><i class="fa fa-pencil"></i></a>';
								//     . '<button id="nwbtn'.$j.'" onclick=editable('.$j.',\'nwbtn'.$j.'\')  type="button" value="Edit" class="btn btn-default btn-xs" style="margin-right:5px;"><i class="fa fa-pencil"></i></button>'; //--- edit button
								echo '<button id="delbtn'.$j.'" onclick=delbtn('.$j.',\'delbtn'.$j.'\')  type="button" class="btn btn-default btn-xs" title="Delete
                                                                    "><i class="fa fa-trash"></i></button>
										  <button id="cancel'.$j.'" onclick=rowCancel('.$j.',\'nwbtn'.$j.'\') type="button" class="hide-btn btn btn-default btn-xs"><i class="fa fa-close"></i></button>
									  </td>';
								}
								echo '</tr>';
								$i++;
							}
						?>
                        </tbody>
                      </table>
                    </div>
                      <div class="row">
                      <div class="col-md-5 col-sm-6">
                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                         <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>
                        </div>
                      </div>
                      <div class="col-md-7 col-sm-6">
                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                          <ul style="visibility: visible;" class="pagination">
                            <?php
							   $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$change = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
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
              </div>
            </div>
          </div>
        </section>
        <!--ENDS SERVICES LISTS-->
		
		<!-- Important Note about page -->
        <section class="content-header">
		<div class="row">
		<div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	Based on nature of business, Enterprise can define either products or services or both.  Example: Enterprises which are not dealing with Services can leave Services as optional.
		<br>2.	Select  the defined category &  name the Service belonging to the same.
		<br>3.	Brief description & features of Service is needed to generate quote/proposal  to share with prospects.
		</div>
		</div>
		</div>
		</div>
		</section>
		<!-- /Important Note about page -->
		
      </div>
      
<!----------------------- End : Your page Content ----------------------->
<script>
//------------------------ validation thru getjson -------------------------
 var url = 'getAjax_services.php';  // universal usr being called for ADD/UPDATE/DELETE
function formValidJson(){



	
	  formName = "form#serviceRes"; 
	  category = "select#category"; 
	  new_category = "input#n_cat";
	  service = "input#service";
	  sac = "input#sac";
	  unit_price = "input#unit_price";
	  gst_per = "input#gst_percent";
          remark = "textarea#remark";
	 
			//---Capturing Form Data ---------------------
			rem_cataegory   = $(category).val(); // --- customer id 
			rem_new_catagory  = $(new_category).val();
			
			//rem_new_uom  = $('#n_uom').val();
			//rem_uom  = $('#uom').val();
			rem_new_uom  = "NA";
			rem_uom  = "NA1";
			
			rem_service = $(service).val();
			rem_remark   = $(remark).val();
			rem_sac  = $(sac).val();
			rem_unit_price  = $(unit_price).val();
			rem_gst_per  = $(gst_per).val();
			 //alert(rem_unit_price);
			 
			if(rem_cataegory == "" && rem_new_catagory =="" )
			{
				$('#span_category').show().html("Required !");		
				$error = true;
			}
			else{
				$('#span_category').html("");						
				$error = false;
				$('#span_category').hide();	$error1 = false;
			}
			
			if(rem_new_catagory == ""){
				$('#span_new_catagory').show().html("Required !");  
				$error = true;
			}
			else{
				$('#span_new_catagory').html("");					
				$error = false;
				$('#span_new_catagory').hide();	
			}
			if(rem_service == ""){
				$('#span_service').show().html("Required !"); 		
				$error = true;
			}
			else{
				$('#span_service').html("");				 		
				$error = false;
				$('#span_service').hide();	
			}
			if(rem_sac == ""){
				$('#span_sac').show().html("Required !"); 	
                $error = true;
			}
			else{
				$('#span_sac').html("");	
                $error = false;
				$('#span_sac').hide();	
			}
			if(rem_remark == ""){
				$('#span_remark').show().html("Required !");		$error = true;
			}
			else{
				$('#span_remark').html("");							
				$error = false;
				$('#span_remark').hide();	
			}
			
			
			if(rem_uom == "" && rem_new_uom =="" )
			{
				$('#span_uom').show().html("Required !");		
				$error = true;
			}
			else{
				$('#span_uom').html("");						
				$error = false;
				$('#span_uom').hide();	
				$error1 = false;
			}
			
			
			if($error == false )
			{
				
				//alert("Now You can make query !");
				$.ajax({
				   type: "POST",
				   url: url,
				   async: false,
				   data: {datafor:'validCusForm',category : rem_cataegory, new_category:rem_new_catagory, service: rem_service, sac: rem_sac, gst_percent: rem_gst_per,unit_price: rem_unit_price,  remark: rem_remark, uom:rem_uom,new_uom: rem_new_uom},                     
				   dataType: "json",
				   success: function(mdata)
				    {       
						    
						//alert(mdata.length);
						// form Name validation---------------------
						//alert(mdata);
						if(mdata[0] == 1){		
							$('#span_new_category').show().html("Already exists !");	
							$('#span_service').html("");	
							$('#span_service').hide();							
						}
						
						if(mdata[0] == 5){		
							$('#n_uom').show().html("Already exists !");	
							$('#span_service').html("");	
							$('#span_service').hide();							
						}
						
						
						if(mdata[0] == 2){
							$('#span_service').show().html("Already exist !");		
							$('#span_new_catagory').html("");	
							$('#span_new_catagory').hide();
						}
						
						// form Email validated result---------------------
			
						if(mdata[0] == 3 ) {
							$('reset').click(); 
							alert("Service successfully added.")
							// $('reset').click(); 
							$(formName).submit(); 
							
						}
						if( mdata[0] == 4) {
							$('reset').click(); 
							alert("Service successfully added.")
							// $('reset').click(); 
							$(formName).submit(); 
							
						}
						
						
						
				    }
				}); 
			}

			
	

}
//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
//----here idzzz : cusRes;cmpny_name;cmpny_userid;cmpny_contact;cmpny_email;cmpny_address;
function validateReg()
    {   
	  //------------------- All idz ---------------  
	  formName = "form#cusRes"; name = "input#cmpny_name";userid = "input#cmpny_userid";
	  contact = "input#cmpny_name";email = "input#cmpny_email";address = "input#cmpny_address";
	  //--------------------------------------
			//---Capturing Edited Data ---------------------
			rem_name    = $(name).val(); // --- customer id 
			  rem_userid   = $(userid).val();
				rem_contact = $(contact).val();
			   rem_email   = $(email).val();
		    rem_address    = $(address).val();
		 //-------End ----------------------------
		alert(rem_name);
		 //-------- AJAX CALL TO UPDATE DADTABASE ----------------------------

			$.ajax({
			  url: url,
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'cusAdd',name : rem_name,userid:rem_userid, contact: rem_contact, email: rem_email,address :  rem_address, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				if(data)
				{
					//row.remove();  // -------Row delete
					alert(data);
				}
				
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   }); 

		 //----------------End -------------------------------
	}

//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++	
//+++++++++++++++++++++++++++++++++++ Editable FUNCTION ++++++++++++++++++++++++++++++++++++++++++++++++++	
	
	rem_name    = "";   rem_userid   = "";rem_contact =""; rem_email   = "";  rem_address    = "";
 
var rem_value = "";
//------------ function "editable()" starts here -------------------- cust_id // userid // mobile //email
 function editable(rowid,btnName) {
  colid = rowid;
  rowid = "row"+ rowid ;  //----- proper row id
  row = $("#"+rowid);
  cancelBtn = "#cancel"+ colid ;  //----- cancel button name
  deleteBtn = "#delbtn"+ colid ;  //----- delete button name
  
    proper_colname1  =  "td#ser_id"+colid ;  //----- service id --
    proper_colname2  =  "td#service"+colid ;  // service name --
    proper_colname3  =  "input#"+"category"+colid ;  // service category --
    proper_colname4  =  "input#"+"remark"+colid ;	 // service remark --
    proper_colname5  =  "input#"+"sac"+colid ;	 // service sac --
    	
     //**************** saving Data in to variables *****************
	
    rem_serviceid = row.children(proper_colname1).text();   //---- service id 
    rem_service   = row.children(proper_colname2).text();   //---- service name
    rem_category = $(proper_colname3).val();				//---- service category to be edited
    rem_remark = $(proper_colname4).val();   				//---- service remark to be edited
    rem_sac= $(proper_colname5).val();   				//---- service remark to be edited
	
    var btnavlue = $( "#"+btnName).val();
    if(btnavlue == "Edit") //-------------- Checking Edit Button exists
    {
      var row = $("#"+rowid);
      row.find('input:text').removeAttr('readonly');
      $("#"+btnName).attr('value','Save');
      $("#"+btnName).html('<i class="fa fa-save"></i>');
      row.find('input:text').css("color","#555").css("background-color", "#fff").css("height", "29px").css("border","1px solid rgb(0,0,0,0.15)").css("outline","grey dashed thin");
      row.find(deleteBtn).hide();
      row.find(cancelBtn).show();
    }
    else				  
    {
		//-------------- IF SAVE BUTTON IS CLICKED ... again capturing the last edited value
		//------- UPDATING DATA AFTER CLICK ON SAVE BUTTON----------userid // password /mobile //email
		    serviceid = row.children(proper_colname1).text();   //---- service id 
			service   = row.children(proper_colname2).text();   //---- service name
			category = $(proper_colname3).val();				//---- service category to be edited
			remark = $(proper_colname4).val(); 					//---- service remark to be edited
			sac = $(proper_colname5).val(); 					//---- service sac to be edited
		//-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
		
			$.ajax({
			  url: url,
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'rowupdate',serid : serviceid, service : service , category: category, sac:sac, remark: remark, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				alert(data);
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   });  
		//-------------------------------------------------------
	  //--------IF CANCEL BUTTON BEING CLICKED	
      var row = $("#"+rowid);
      row.find('input:text').attr( "readonly", "readonly" );
      $("#"+btnName).attr('value','Edit');
      $("#"+btnName).html('<i class="fa fa-pencil"></i>');
      row.find('input:text').css("border","0px").css("color","Black").css("padding","0px").css("outline","");
      row.find(cancelBtn).hide();
	  row.find(deleteBtn).show();
      //$(proper_colname4).val("===============");
    }

}

//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
	  //--------IF CANCEL BUTTON BEING CLICKED	
function rowCancel(rowid,btnName)
    {   //-------------- for cancel Button
      colid = rowid;
      rowid = "row"+ rowid ;
      var row = $("#"+rowid);
      row.find('input:text').removeAttr('readonly');
      row.find('input:text').attr( "readonly", "readonly" );
      $("#"+btnName).attr('value','Edit');
      $("#"+btnName).html('<i class="fa fa-pencil"></i>');
      row.find('input:text').css("border","0px").css("color","Black").css("padding","0px").css("outline","");
      row.find(cancelBtn).hide();
      row.find(deleteBtn).show();
      $(proper_colname3).val(rem_category); //------- AFTER PRESSING CANCEL : EXISTED CATEGORY
      $(proper_colname4).val(rem_remark); //------ AFTER PRESSING CANCEL  : EXISTED REMARK
    }
	//------------ function "delbtn()" starts here --------------------userid // password /mobile //email
function delbtn(rowid,btnName)
    {   //-------------- for cancel Button
		colid = rowid;
		rowid = "row"+ rowid ;  //----- proper row id
		row = $("#"+rowid);
		//cancelBtn = "#cancel"+ colid ;  //----- cancel button name
		deleteBtn = "#delbtn"+ colid ;  //----- delete button name

		proper_colname1  =  "td#ser_id"+colid ;  //----- service id --
		proper_colname2  =  "td#service"+colid ;  // service name --
		proper_colname3  =  "input#"+"category"+colid ;  // service category --
		proper_colname4  =  "input#"+"remark"+colid ;	 // service remark --
		  
	    var yesnoRes = confirm("are you sure to delete");
	    if(yesnoRes)
	    {
		  
			 //**************** saving Data in to variables *****************
			
			rem_serviceid = row.children(proper_colname1).text();   //---- service id 
			rem_service   = row.children(proper_colname2).text();   //---- service name
			rem_category = $(proper_colname3).val();				//---- service category to be edited
			rem_remark = $(proper_colname4).val();   				//---- service remark to be edited
		    //-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
		
			$.ajax({
			  url: url,
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'rowdelete',serid : rem_serviceid, service : rem_service , category: rem_category, remark: rem_remark, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				if(data)
				{
					row.remove();  // -------Row delete
					alert(data);
				}
				
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   }); 
			
		 //----------------End -------------------------------
	    }


    }

</script>
<script src="js/servicesScript11.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}

 ?>
 <script type="text/javascript">
 $(document).ready(function(){			//------- To show New Catgory Box 
    $(".new-cat").click(function(){
        $(".add-new").show();
		
    });
	
	$(".new-uom").click(function(){  //------- To show New UOM Box 
        $(".add-new_uom").show();
		
    });
	
	
	
	$('#n_cat').keyup( function() {		//------- To reset Cataegory List on choosing new category
		$("select#category > option:first").prop( 'selected', 'selected' );
		

	});
	
	$("#category").on('change',function(){//------- To hide New Catgory Box after selecting category
        category_value = $(this).val();
		if(category_value != ""){
			$('#n_cat').val("");
			$(".add-new").hide();
		}
    });
	
	
	
	$('#n_uom').keyup( function() {		//------- To reset Cataegory List on choosing new category
		$("select#uom > option:first").prop( 'selected', 'selected' );
		

	});
	
	
	$("#uom").on('change',function(){ //------- To hide New UOM Box after selecting category
        uom_value = $(this).val();
		if(uom_value != ""){
			$('#n_uom').val("");
			$(".add-new_uom").hide();
		}
    });
	
});

 </script>
 