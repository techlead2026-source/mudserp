<?php 
include_once('chklogin.php');
if ($val==1)
    {
    visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);   
    

     if (isset($_GET['del'])) {

    $protransv="delete from script_master where sno='".$_GET['del']."'";
      $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
    
 echo "<script language=javascript>window.location = 'script_master.php?p=1'</script>"; 
         # code...
       }

    if (isset($_POST['upload']))
    {


      $filename=$_FILES["file"]["tmp_name"];
      $target_file = basename($_FILES["file"]["name"]);
      $FileType = pathinfo($target_file,PATHINFO_EXTENSION);
      if($FileType != "csv") 
      {
        echo"<script>alert('Sorry, only csv files are allowed.')</script>";    
      }
      elseif($_FILES["file"]["size"] > 0)
      {

        $file = fopen($filename, "r");
        $count = 0; 
                                $success_count=0;
                                $SERVER_DATE=  date('Y-m-d H:i:s');
        while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE)
        {



          $count++;                                     

          if($count>1)
          {
            $queryck="select * from script_master where script_name= '".mysql_real_escape_string($emapData[0])."' and company='".$_SESSION['company']."'";
            $rstrans = $conn->query($queryck);
            $num=  $rstrans->num_rows;
            // echo "fiurst";
            if ($num==0 && $emapData[0]!='' && $emapData[0]!=' ')
            {
              if($emapData[3]==''){
              $num_email=0;
              }
              else{
              $qry_email="select * from script_master where script_name='".$emapData[0]."' and company_id='".$_SESSION['company_id']."'";
              $rs_email=$conn->query($qry_email);
              $num_email=$rs_email->num_rows;
              }
              
              if($num_email==0)
              {
              $query1="insert into script_master (script_name,registered_address,script_code,price_base,rta_name,rta_contact,rta_email,rta_address,rta_pin_code,company) 
              values ('".mysql_real_escape_string($emapData[0])."','".mysql_real_escape_string($emapData[1])."',
                '".mysql_real_escape_string($emapData[2])."' ,'".mysql_real_escape_string($emapData[3])."',". "'".mysql_real_escape_string($emapData[4])."',". "'".mysql_real_escape_string($emapData[5])."','".mysql_real_escape_string($emapData[6])."',". "'".mysql_real_escape_string($emapData[7])."','".mysql_real_escape_string($emapData[8])."','".$_SESSION['company']."')";
              $rstrans = $conn->query($query1);

              print($query1);
                                                        $success_count++;
                                                                
              }

            }
          }
        }


        // die;
                                print'<script>alert ("Script successfully added \r\n Contacts uploaded = '. $success_count .'");window.location="script_master.php?p=1";</script>';  
                                
      }
        else { print'<script>alert ("Please first select customer details file for upload");</script>'; }
    }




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
  <!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script> -->

            <script>
                          function script_update(id,j,script_id,script_name){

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
      <div style="min-height: 903px;" class="content-wrapper">
        
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Scripts ADD</li>
          </ol>
        </section>
        
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
          <h1>Scripts ADD</h1>
          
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
                      <i class="fa fa-cogs"></i>Scripts ADD
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
        
                    <div class="modal-body mart15">
                      <form class="form-horizontal"  action="add_script.php?p=1" method="post"><!----------- Form Starts here ----------------->
                        <div class="form-body">
            



                           <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Script Name</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="script_name" id="script_name" placeholder="SAC ID" type="text" >
                              </div>
                            </div>
                          </div>



                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Registered Address</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="registered_address" id="sac" placeholder="registered_address" type="text" >
                              </div>
                            </div>
                          </div>

                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Script Code</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="script_code" id="sac" placeholder="script_code" type="text" >
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Base on formula</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="price_base" id="sac" placeholder="price_base" type="text" >
                              </div>
                            </div>
                          </div>


                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Name</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_name" id="sac" placeholder="rta_name" type="text" >
                              </div>
                            </div>
                          </div>





                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Contact</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_contact" id="sac" placeholder="rta_contact" type="text" >
                              </div>
                            </div>
                          </div>


                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Email ID</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_email" id="sac" placeholder="rta_email" type="text" >
                              </div>
                            </div>
                          </div>

                         <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Rta Address</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_address" id="sac" placeholder="rta_address" type="text" >
                              </div>
                            </div>
                          </div>

                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">RTA Pin Code</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="rta_pin_code" id="gst" placeholder="rta_pin_code" type="text" >
                              </div>
                            </div>
                          </div>      
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                
                                <input type="submit" class="btn btn-circle blue" value="Add Script" />
                                      <input type="reset" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>       <!----------- Form Ends here ----------------->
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
 