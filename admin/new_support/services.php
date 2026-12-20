<?php 



include_once('chklogin.php');
if ($val==1)
    {
     visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Services Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			
		$tday=date("Y-m-d");
		$yday=date("Y-m-d",strtotime("-1 days"));
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		
		
		//-------------------------------------------------------// 
		$qrycat="select * from pr_category where company_id='".$_SESSION['company_id']."' order by name";
		$rscat = $conn->query($qrycat);
		$cat='<option value="" > Select any category</option>';
		 while ($rowcat = $rscat->fetch_assoc())
		{
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
		}
		//===========================Close===============================// 
		
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		
		//===========================Close===============================// 
		$menu_active="services";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//============================Close===============================// 
 ?>

<?php

if (isset($_GET['search'])) {
	     visited($_SERVER['REMOTE_ADDR'], 'Searched:Help Desk Management/Searched Services ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

  $agg="where (service like '%".$_GET['keyword']."%' or feature like '%". $_GET['keyword']."%' or category like '%".$_GET['keyword']."%' or remark like '%".$_GET['keyword']."%') and company='".$_SESSION['company']."'";
} else{
  $agg = "where company='".$_SESSION['company']."'";
}

?>

<!----------------------- Start : Your page Content ----------------------->
<!----- Pagination ---->

 <style>
	  @media screen and (max-width:700px){
		
	  }
	 
	  </style>

<section class="content-header col-md-12 res_dev">
<div class="row" style="margin-bottom: 12px;">
<?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select * from services $agg";
        $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);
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

        $s=($p-1)*$r_page;
        $t=($r*$r_page);
        $start=$s+1; 
        if($a>$start+$r_page){
            $end=$start+($r_page-1); 
        } else{
            $end=$a;
        } 
        if($a=='0'){
            $start1 = '0';
        } else {
            $start1 = $start;
        }

        $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
        $pag='p='.$_REQUEST['p'];
        $lop=$_REQUEST['p']-1;
        $pop=$_REQUEST['p']+1;
        $amla='p='.$lop;
        $amlp='p='.$pop;
        $frt ='p=1';
        $lst='p='.$max;
        ?>
<div class="row">
        <div class="col-md-12 pagination_new">
         <div class="col-md-9 col-sm-7 col-xs-12 no-padding " style="margin:10px 0;">
            <div class="col-md-2  col-xs-3 ">
              <a href="<?=str_replace($pag, $frt, $change)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($_REQUEST['p'] > 1){ ?>
              <a href="<?=str_replace($pag, $amla, $change);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-7  col-xs-6 text-center">
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Contacts: <?=$a;?>)
            </div>
            <div class="col-md-2  col-xs-3 text-right">
                <?php if ($_REQUEST['p']<$max) {  ?>
                    <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
         <div class="col-md-3 col-sm-5 col-xs-12 text-right" style="padding: 5px 0;">
		  <button id="open_srch"style="margin: 0px 4px;width: auto;height: 30px;background-color:#337ab7;border:4px solid #337ab7;border-radius: 4px;"><i class="fa fa-search" style="color:white;"></i></button> 
          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
          <li><a data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i> Add New Service</a>
              <!-- Modal -->
              <div class="modal fade text-left" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
                      <h4 class="modal-title" id="myModalLabel">Add New Service</h4>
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
						  
						  
						  <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Remark</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <textarea class="form-control input-circle-right" name="remark" id="remark" placeholder="Remark" type="text" ></textarea>
								  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_remark">asdadasd</span><!---Alredy exists  ! -->
                              </div>
                            </div>
                          </div>
						  
						 	
						
                          
                           <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                
                                <input type="button" class="btn btn-circle blue " value="Added" onclick="formValidJson();" />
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
            <li><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                <form action="download_ser.php" method="get">
                    <input type="hidden" name="userid" value="<?=$_GET['userid'];?>">
                    <input type="hidden" name="mobile" value="<?=$_GET['mobile'];?>">
                    <button type="submit" class="btn_download"  value="Export Customer Details"><i class="fa fa-download"></i> Export Customer Details</button>
                </form>
            </li>
          </ul>
          </div>
        </div>
        </div>
        <!--- Pagination #END --->
        <div class="row">
        <div class="col-md-12">
          <section class="search" id="hideshow">
          
            <form method="get" action="services.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>
              
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15"> 15 Records Per Page</option>
                    <option value="30"> 30 Records Per Page</option>
                    <option value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
                
                </div>
              </div>

          </section>
        </div>
        </div>
        
        
        </div>
        </section>
      <!-- Content Wrapper. Contains page content -->
      
        
        

        <!--BEGINS SERVICES LISTS-->
        <section class="ser-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <!---<div class="portlet box yellow">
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
                -->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Services Lists </h4>
                    </div>
                    
                  </div>
                    <div class="box-body">
                    <div class="table-scrollable">
                      <table class="table  table-hover">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Service ID</th>
                            <th>Service Name</th>
							              <th>Service Category</th>
							              <th>GST %</th>
                            <th>Remark</th>
                            <th>Action</th>
                          <!---  <th>Delete</th>  -->
                          </tr>
                        </thead>
						
                        <tbody class="bg-same">
						
                          <?php
            
							
							$qrytrans="select * from services $agg order by sno DESC limit $s,$r_page";
							$rstrans=  $conn->query($qrytrans); 
							
							
								 
							$i=1; /// intializing for row generation
							$o=0;
								  
									  
								   while ($rowtrans = $rstrans->fetch_assoc())
							{
								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';   //---Row Started 
								echo '<td>'.$j.'</td>';		 //--- serial Number
								echo '<td id="ser_id'.$j.'">'.$rowtrans['sno'].'</td>'; 		 //--- service unique sno
								echo '<td class="wd200" id="service'.$j.'">'.$rowtrans['service'].'</td>';  //--- service name
								echo '<td><input class="wd200" type="text" readonly="readonly"  name="category'.$j.'" id="category'.$j.'" value ="'.$rowtrans['category'].'"></td>';						 //--- service catagory name 
								echo '<td><input class="wd200" type="number" name="gst_per'.$j.'" id="gst_per'.$j.'" value ="'.$rowtrans['gst_per'].'"></td>';						 //--- service catagory name 
								echo '<td><input class="wd150" type="text" readonly="readonly"  name="remark'.$j.'" id="remark'.$j.'" value ="'.$rowtrans['remark'].'"></td>'; //--remark
								?>

<td class="text-center">
      <span onclick="displaySubMenu1('<?=$rowtrans['sno'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$rowtrans['sno'];?>">
        <li>
          <button id="nwbtn<?=$j;?>" onclick="editable(<?=$j;?>,'nwbtn<?=$j;?>')"  type="button" value="Edit Services" class="btn_download" title="Edit"><i class="fa fa-pencil"> </i> Edit Services</button>
        </li>
        <li>
          <button id="delbtn<?=$j;?>" onclick="delbtn(<?=$j;?>,'delbtn<?=$j;?>')"  type="button" class="btn_download" title="Delete"><i class="fa fa-trash"></i> Delete Services</button>
					<button id="cancel<?=$j;?>" onclick="rowCancel(<?=$j;?>, 'nwbtn<?=$j;?>')" type="button" class="hide-btn btn_download"><i class="fa fa-close"></i></button>
        </li>
      </ul>
</td>
                <?php 
                
               
								echo '</tr>';
								$i++;
							}
						?>
                        </tbody>
                      </table>
                    </div>
                    
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
        <!--ENDS SERVICES LISTS-->
      </div>
      
	  
	  <script>
//------------------------ validation thru getjson -------------------------
 var url = 'getAjax_services.php';  // universal usr being called for ADD/UPDATE/DELETE
function formValidJson(){



	
	  formName = "form#serviceRes"; 
	  category = "select#category"; 
	  new_category = "input#n_cat";
	  service = "input#service";
	  sac = "input#sac";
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
			rem_gst_per  = $(gst_per).val();
			// alert(rem_gst_per);
			 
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
				   data: {datafor:'validCusForm',category : rem_cataegory, new_category:rem_new_catagory, service: rem_service, sac: rem_sac, gst_percent: rem_gst_per,  remark: rem_remark, uom:rem_uom,new_uom: rem_new_uom},                     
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
    proper_colname6  =  "input#"+"gst_per"+colid ;	 // service sac --
    	
     //**************** saving Data in to variables *****************
	
    rem_serviceid = row.children(proper_colname1).text();   //---- service id 
    rem_service   = row.children(proper_colname2).text();   //---- service name
    rem_category = $(proper_colname3).val();				//---- service category to be edited
    rem_remark = $(proper_colname4).val();   				//---- service remark to be edited
    rem_sac= $(proper_colname5).val();   				//---- service remark to be edited
    rem_per= $(proper_colname6).val();   				//---- service remark to be edited
	// alert(rem_per);
	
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
			gst = $(proper_colname6).val(); 					//---- service sac to be edited
			
			// alert(gst);
		//-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
		
			$.ajax({
			  url: url,
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'rowupdate',serid : serviceid, service : service , category: category, sac:sac,gst:gst,remark: remark, },                     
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


<!----------------------- End : Your page Content ----------------------->
<script src="js/servicesScript1.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}

 ?>
 <script type="text/javascript">
 $(document).ready(function(){			//------- To show New Catgory Box 
    $(".new-cat").click(function(){
        $(".add-new").show();
		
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
	
});

 </script>
 

 <script type="text/javascript">
  function displaySubMenu(){
    var x = document.getElementById("actn_btn_menu");
    if (x.style.display === "block") {
      $("#actn_btn_menu").slideUp("slow");
    } else {
      $("#actn_btn_menu").slideDown("slow");
    }
  }

  function displaySubMenu1(ids){
    var x = document.getElementById("tbl_actn_btn_menu"+ids);
    if (x.style.display === "block") {
      $("#tbl_actn_btn_menu"+ids).slideUp("slow");
    } else {
      $(".tbl_actn_btn_menu").slideUp("slow");
      $("#tbl_actn_btn_menu"+ids).slideDown("slow");
    }
  }

  function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }

  
</script>