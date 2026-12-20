<?php 
include_once('chklogin.php');
if ($val==1)
    {
    visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);   
      

	







    $tday=date("Y-m-d");
    $yday=date("Y-m-d",strtotime("-1 days"));

    
    
    //-------------------------------------------------------//
    //************** Service UOM List ******************//  
    //-------------------------------------------------------// 
  
    //===========================Close===============================// 
    
    
    
    //-------------------------------------------------------//
    //************** Service Category List ******************//  
    //-------------------------------------------------------// 
    
    //===========================Close===============================// 
    
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");  /*----------*/
    //============================Close===============================// 
 ?>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

            <script>
                          function script_update(id,j,script_id,script_name){
                            console.log("okk")

                              if (id == 'last_pricee') {
                                    var f1985 = $("#last_pricee"+j).val();
                                  $.ajax({
                                    url: "script_update_ajax.php",
                                    type: "POST",
                                    data: {
                                      sno : script_id,
                                        id : 'last_pricee',
                                        dataa : f1985,
                                        script_name : script_name,
                                    },
                                  })
                              }else{

                                  var f1985 = $("#"+id+j).val();
                                  $.ajax({
                                    url: "script_update_ajax.php",
                                    type: "POST",
                                    data: {
                                      sno : script_id,
                                        id : id,
                                        dataa : f1985,
                                        script_name : script_name,
                                    },

                                  })
                                   

                                }

                                 
                                }
                              </script>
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
      <div style="min-height: 903px;" class="">
        
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Scripts Lists</li>
          </ol>
        </section>
                    <script>
              $(document).ready(function(){
                $("#add_script").hide();
              })

              function sh1(){
                $("#add_script").show();
              }
            </script>
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
          <h1>Scripts Lists</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box--> 
            <li>
                <form class="form-inline" method='post' action='script_master.php?p=1' style="float:right; padding-right:30px;">
                 <div class="form-group">
                   <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                   <input type="hidden" name="p" value="1">
               </div>
               <div class="form-group">
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
                                   </form>
           </li>   

           <script>
             function closee(){
              $("#add_script").hide();
             }
			   function cl(){
              $("#bulkmodal1").hide();
             }
			 function closeeee(){
              $("#bulkmodal").hide();
             }
           </script>


            <script>
              $(document).ready(function(){
                $("#bulkmodal").hide();
                $("#bulkmodal1").hide();
              })

              function sh(){
                $("#bulkmodal").show();
              }function sh1(){
                $("#bulkmodal1").show();
              }
              function sh11(){
                $("#add_script").show();
              }
			  
    $('#close').click(function() {
		alert('abc');
        $('#bulkmodal1').hide();
    });


            </script>






 
            <!---/ Add Customer Modal box-->
            <!--- bulk Modal box-->
            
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
                      <i class="fa fa-cogs"></i>Scripts Lists
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                      <table class="table table-bordered  table-hover" id="example1">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Script code</th>
                            <th>Script Name</th>
                            <th>Registered Address</th>
                            <th>RTA Pincode</th>
                            <th>RTA Name</th>
                            <th>RTA Address</th>
                            <th>RTA Contact</th>
                            <th>RTA Email</th>
                            <th>Price</th>
							
                            
                        
                          </tr> 

						


                        </thead>
                        <form action="script_master.php" method="POST">
                        <tbody class="bg-same">
							<?php
								if (isset($_POST['c_search'])) {
									$agg .= ' LEFT join  script_master_bouns_year  on script_master_bouns_year.script_no =  script_master.sno ';
		  
									$agg.="where (script_master.script_name like '%".$_POST['keyword']."%' or registered_address like '%". $_POST['keyword']."%' or rta_contact like '%".$_POST['keyword']."%' or script_master.rta_name like '%".$_POST['keyword']."%' or script_master.script_code like '%".$_POST['keyword']."%') and company='".$_SESSION['company']."' " ;
								}else{
									$agg .= ' LEFT join  script_master_bouns_year  on script_master_bouns_year.script_no =  script_master.sno ';
									$agg .= "where company='".$_SESSION['company']."' ";
								}
				   
								$qrytrans = "select * from script_master ".$agg."  ";
								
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
								$qrytrans = "select *,script_master.rta_name as sc_rta_name from script_master ".$agg."  order by script_master.sno ASC limit $s,15";

								$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
								 
								$i=1; 
								$o=0;
								while ($rowtrans = mysql_fetch_array($rstrans)){

								$j=(($_REQUEST['p']-1)*15)+$i;
								echo '<tr id="row'.$j.'">';   //---Row Started 
								echo '<td>'.$j.'</td>';    //--- serial Number
								echo '<td id="ser_idd'.$j.'">'.$rowtrans['script_code'].'</td>';      //--- service unique sno
								echo '<td id="ser_id'.$j.'">'.$rowtrans['script_name'].'</td>';      //--- service unique sno
								echo '<td class="wd200" id="service'.$j.'">'.$rowtrans['registered_address'].'</td>';  //--- service name
								echo '<td class="" id="'.$j.'">'.$rowtrans['rta_pin_code'].'</td>';  //--- service name
								echo '<td><input class="wd200" type="text" readonly="readonly"  name="category'.$j.'" id="category'.$j.'" value ="'.$rowtrans['sc_rta_name'].'"></td>';             //--- service catagory name  
								
								echo '<td><input class="wd200" type="text" readonly="readonly"  name="rta_address'.$j.'" id="rta_address'.$j.'" value ="'.$rowtrans['rta_address'].'"></td>'; 
								
								echo '<td><input class="wd150" type="text" readonly="readonly"  name="remark'.$j.'" id="remark'.$j.'" value ="'.$rowtrans['rta_contact'].'"></td>'; //--remark
								echo '<td><input class="wd150" type="text" readonly="readonly"  name="rta_email'.$j.'" id="rta_email'.$j.'" value ="'.$rowtrans['rta_email'].'"></td>'; //--sac
								echo '<td><input class="wd150" type="text" onkeyup="script_update(`last_pricee`,'.$j.','.$rowtrans['sno'].',`'.$rowtrans['script_name'].'`)"  name="last_pricee'.$j.'" id="last_pricee'.$j.'" value ="'.$rowtrans['last_pricee'].'"></td>';

								
								//--sac
								
								echo '</tr>';
								$i++;
							  }
							?>
                        </tbody>
                      </table>
                    </div>
                   
					</form> 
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
    1.  Based on nature of business, Enterprise can define either products or services or both.  Example: Enterprises which are not dealing with Services can leave Services as optional.
    <br>2.  Select  the defined category &  name the Service belonging to the same.
    <br>3.  Brief description & features of Service is needed to generate quote/proposal  to share with prospects.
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
 $(document).ready(function(){      //------- To show New Catgory Box 
    $(".new-cat").click(function(){
        $(".add-new").show();
    
    });
  
  $(".new-uom").click(function(){  //------- To show New UOM Box 
        $(".add-new_uom").show();
    
    });
  
  
  
  $('#n_cat').keyup( function() {   //------- To reset Cataegory List on choosing new category
    $("select#category > option:first").prop( 'selected', 'selected' );
    

  });
  
  $("#category").on('change',function(){//------- To hide New Catgory Box after selecting category
        category_value = $(this).val();
    if(category_value != ""){
      $('#n_cat').val("");
      $(".add-new").hide();
    }
    });
  
  
  
  $('#n_uom').keyup( function() {   //------- To reset Cataegory List on choosing new category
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
 