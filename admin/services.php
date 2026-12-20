<?php 
include_once('chklogin.php');
if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
			
		$tday=date("Y-m-d");
		$yday=date("Y-m-d",strtotime("-1 days"));
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		$qrycat="select * from pr_category where company_id='".$_SESSION['company_id']."';";
		$rscat = mysql_query($qrycat) or die (mysql_error($db));
		$cat='<option value="" > Select any category</option>';
		while($rowcat = mysql_fetch_assoc($rscat))
		{
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
		}
		//===========================Close===============================// 
		
		
		//-------------------------------------------------------//
		//************** Service UOM List ******************//  
		//-------------------------------------------------------// 
		$qryuom="select * from pr_uom where company_id='".$_SESSION['company_id']."';";
		$rsuom = mysql_query($qryuom) or die (mysql_error($db));
		$uom='<option value="" > Select any uom</option>';
		while($rowuom = mysql_fetch_assoc($rsuom))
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
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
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
</style>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Services Lists</li>
          </ol>
        </section>
        
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
          <h1>Services Lists</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box--> 
            <li>
                <form class="form-inline" method='GET' action='services.php?p=1' style="float:right; padding-right:30px;">
                 <div class="form-group">
                   <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                   <input type="hidden" name="p" value="1">
               </div>
               <div class="form-group">
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
                                   </form>
           </li>   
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
                      <form class="form-horizontal" id="serviceRes" action="services.php?p=1" method="post"><!----------- Form Starts here ----------------->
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
                                <input class="form-control input-circle-right"  name="gst" id="gst" placeholder="GST %" type="text" >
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
                            <th>Action</th>
                        
                          </tr>
                        </thead>
                        <tbody class="bg-same">
                          <?php
            if (isset($_REQUEST['c_search'])) {
 
                     $agg="where (sac like '%".$_REQUEST['keyword']."%' or category like '%". $_REQUEST['keyword']."%' or service like '%".$_REQUEST['keyword']."%' or remark like '%".$_REQUEST['keyword']."%') and company='".$_SESSION['company'];
                } 
                else{
                   $agg = "where company='".$_SESSION['company'];
                }
		    $qrytrans = "select * from services ".$agg."'";
//            $qrytrans="select * from services where company='".$_SESSION['company']."'";
							
                                                        
                                                        
                                                        $result1=  mysql_query($qrytrans);          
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
              $qrytrans = "select * from services ".$agg."' order by service ASC limit $s,15";
//							$qrytrans="select * from services where company='".$_SESSION['company']."' order by sno limit $s,15";
							$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
								 
							$i=1; /// intializing for row generation
							$o=0;
								  while ($rowtrans = mysql_fetch_array($rstrans))
							{
								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';   //---Row Started 
								echo '<td>'.$j.'</td>';		 //--- serial Number
								echo '<td id="ser_id'.$j.'">'.$rowtrans['sno'].'</td>'; 		 //--- service unique sno
								echo '<td class="wd200" id="service'.$j.'">'.$rowtrans['service'].'</td>';  //--- service name
								echo '<td><input class="wd200" type="text" readonly="readonly"  name="category'.$j.'" id="category'.$j.'" value ="'.$rowtrans['category'].'"></td>';						 //--- service catagory name 
								
								echo '<td><input class="wd150" type="text" readonly="readonly"  name="remark'.$j.'" id="remark'.$j.'" value ="'.$rowtrans['remark'].'"></td>'; //--remark
                                                               echo '<td><input class="wd150" type="text" readonly="readonly"  name="sac'.$j.'" id="sac'.$j.'" value ="'.$rowtrans['sac'].'"></td>'; //--sac
                                                                echo '<td style="width=70px;">'
                                                               . '<a class="btn btn-default btn-xs" href="edit_ser.php?id='.$rowtrans['sno'].'" title="Edit"><i class="fa fa-pencil"></i></a>';
//                                                               . '<button id="nwbtn'.$j.'" onclick=editable('.$j.',\'nwbtn'.$j.'\')  type="button" value="Edit" class="btn btn-default btn-xs" style="margin-right:5px;"><i class="fa fa-pencil"></i></button>'; //--- edit button
								echo '<button id="delbtn'.$j.'" onclick=delbtn('.$j.',\'delbtn'.$j.'\')  type="button" class="btn btn-default btn-xs" title="Delete
                                                                    "><i class="fa fa-trash"></i></button>
										  <button id="cancel'.$j.'" onclick=rowCancel('.$j.',\'nwbtn'.$j.'\') type="button" class="hide-btn btn btn-default btn-xs"><i class="fa fa-close"></i></button>
									  </td>';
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
<script src="js/servicesScript.js"></script>  <!------------Customers Page Script ------------>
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
 