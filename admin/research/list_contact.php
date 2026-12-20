<!DOCTYPE html>
<?php
include_once('chklogin.php');
  
  if ($val==1)
    {
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                    


  //      $qry_source = "SELECT * FROM research_contact_details group by company_name order by sno";
  //   $rs_source = mysql_query($qry_source);
  //   $company_name = '';
  //   while ($row_source = mysql_fetch_array($rs_source)) {
  //         $company_name.='<option value="' . $row_source['company_name'] . '">' . $row_source['company_name'] . '</option>';
  //   }


  //      $qry_source = "SELECT * FROM research_contact_details group by state order by sno";
  //   $rs_source = mysql_query($qry_source);
  //   $state = '';
  //   while ($row_source = mysql_fetch_array($rs_source)) {
  //         $state.='<option value="' . $row_source['state'] . '">' . $row_source['state'] . '</option>';
  //   }

  // $qry_source = "SELECT * FROM research_contact_details where country != 'NA' group by country order by sno";
  //   $rs_source = mysql_query($qry_source);
  //   $country = '';
  //   while ($row_source = mysql_fetch_array($rs_source)) {
  //         $country.='<option value="' . $row_source['country'] . '">' . $row_source['country'] . '</option>';
  //   }


    //  $qry_source = "SELECT * FROM lead_info where company='".$_SESSION['company']."' $sqlQlfed group by source order by sno";
    // $rs_source = mysql_query($qry_source);
    // $source = '';
    // while ($row_source = mysql_fetch_array($rs_source)) {
    //       $source.='<option value="' . $row_source['source'] . '">' . $row_source['source'] . '</option>';
    // }
   
		$menu_active="list_ticket";
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
         
	?>

<script>
    /*
window.onload = function() {

        //Get a reference to the link on the page
        // with an id of "mylink"
        var a = document.getElementById("mylink");
        a.onclick = myFunction();

        function myFunction() {

            var x;
            if (confirm("Are you sure to Delete") == true) {
                window.location = 'dltc_cus.php';
            } else {
                window.location = 'index.php?p=1';

            }

        }
}
*/
</script>


<!----------------------- Start : Your page Content ----------------------->
<!--- Its start from sider.php ---->
      <!-- Content Wrapper. Contains page content -->
      
        
        <section class="content-header col-md-12">
<?php

if(isset($_GET['tkt_id'])){
    $tkt_id = $_GET['tkt_id'];
} else {
    $tkt_id='';
}

if(isset($_GET['userid'])){
    $userid = $_GET['userid'];
} else {
    $userid='';
}

if(isset($_GET['service'])){
    $service = $_GET['service'];
} else {
    $service='';
}

if(isset($_GET['s_date'])){
    $s_date = date('Y-m-d',strtotime($_GET['s_date']));
} else {
    $s_date='';
}

if(isset($_GET['e_date'])){
    $e_date = date('Y-m-d',strtotime($_GET['e_date']));
} else {
    $dateto=date('Y-m-d');
    $e_date = date('Y-m-d');
}
    
if(isset($_GET['search'])){
    if($s_date!='1970-01-01'){
        $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
    }
    $ad='';
    if($_GET['level']){
      $ad="level='".$_GET['level']."' and ";  
    }
    if($_GET['status']){

         $ad="status='".$_GET['status']."' and ";
    
    }
    $aaa_key="";
    if($_GET['keyword']){
        $aaa_key=" (tkt_id like '%".$_GET['keyword']."%' or sub_ticket like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' ) and "; 
   }
   
    $aaa.="where $b_b  $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'  ";
   //  if($GET['tkt_id']) {

   // $aaa.= "and sub_ticket like '%".$_GET['tkt_id']."%' ";
   // }
} elseif (isset($_GET['c_search'])) {
    $aaa="where (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
} else {
   $aaa="where company_id='".$_SESSION['company_id']."'";
            
}

// print_r($aaa);
?>
          
           
           
          
        </section>

        <!----- Pagination Start ---->

        <?php 
      if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select * from support_tktdetails $aaa";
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
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    
        <!--- Pagination #END --->
        <section class="content-header">

             <h1>Manage Contacts</h1>
          <ul class="nav navbar-nav navbar-right">
            <li class="bul-btn"><a data-toggle="modal" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i></a>
              <!-- Download Modal -->
              <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Register Manage Contacts  using Excel file</h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal" method="post" action="contacts_store.php?p=1" enctype="multipart/form-data">
                        <div class="form-body padlr20">
                          <div class="form-group text-center">
                            <input id="exampleInputFile1" type="file" name="file" title="Example : filename.csv " required>
                          </div>
                          <div class="form-group mart30">
                              <div class="form-action">
                              <div class="">
                                
                                <input type="submit" name="upload" value="Upload File" class="btn btn-circle btn-success">
                                <input type="reset" name="reset" value="Reset" class="btn btn-circle btn-info">
                              </div>
                            </div>
                          </div>
                          <div class="form-group mart30">
                            <p class="note-dec">Note: Only CSV(Comma Separated) File Import.</p>
                          </div>
                         <div class="form-group">
                            <a class="btn btn-default btn-outline" href="Research_contact_details_sample.csv">Click here to download sample CSV file.</a>
                        </div>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </li>
          </ul>



        </section> <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                                      <div class="col-md-12 col-sm-12 col-xs-12">

                                                                                <span id="filter_add"></span>
                                                                              </div>
                                                                              </div>
                                                                            </div>
                                                                          </section>

        <br>
    
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Manage Contacts </h4>
                    </div>
                    
                    <?php
                    $qry_total="select * from support_tktdetails $aaa";
                    $data = mysqli_query($conn, $qry_total);
                    $total_records = mysqli_num_rows($data);

                    ?>
                    
                  </div>
                  
<!--start code for delete records ajax-->                            
<script type="text/javascript">

$(function() {
$(".delbutton").click(function(){
var element = $(this);
var del_id = element.attr("id");
console.log(del_id);
var info = 'id=' + del_id;
if(confirm("Are you sure you want to delete this Record?")){
    $.ajax({
        type: "GET",
        url: "support_ticket_delete.php",
        data: info,
        success: function(){   
          // alert("Successfully Delete ");
          location.reload();

    }

});
    $(this).parents(".record").animate({ backgroundColor: "#fbc7c7" }, "fast")
    .animate({ opacity: "hide" }, "slow");

    $(element).closest('tr').remove();
}

return false;
});
});

</script>
<!--end code for delete records ajax-->

                                <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
                          <div class="box-body">

                                <div class="table-scrollable" >
                                    <table id="example1" class="table table-hover">

                                      <thead>   

                                        <tr>
                                          <th width="1">SNo</th>
                                            <th>Company Name</th>
                                          <th>Investor First Name</th>
                              <!--             <th>Investor Middle Name</th>
                                          <th>Investor Last Name</th> -->
                                          <th>Father/Husband First Name</th>
                                         <!--  <th>Father/Husband Middle Name</th>
                                          <th>Father/Husband Last Name</th> -->
                                          <th>Address</th>
                                          <th>Country</th>
                                          <th>State</th>
                                          <th>District</th>
                                          <th>Pin Code</th>
                                          <th>Folio Number</th>
                                          <th>DP Id-Client Id-Account Number</th>
                                          <th>Number of shares</th>
                                      <!--     <th>Status</th>
                                          <th>Mobile no</th>
                                          <th>Email id</th>
                                        
                                          <th>Purchase Date</th> 
                                       <th >Bonus (1985)  </th>
                                          <th id="sh2">Bonus (1986)</th>
                                          <th id="sh3">Bonus (1987)</th>
                                          <th id="sh4">Bonus (1988)</th>
                                          <th id="sh5">Bonus (1989)</th>
                                          <th id="sh6">Bonus (1990)</th>
                                          <th id="sh7">Bonus (1991)</th>
                                          <th id="sh8">Bonus (1992)</th>
                                          <th id="sh9">Bonus (1993)</th>
                                          <th id="sh10">Bonus (1994)</th>
                                          <th id="sh11">Bonus (1995)</th>
                                          <th id="sh12">Bonus (1996)</th>
                                          <th id="sh13">Bonus (1997)</th>
                                          <th id="sh14">Bonus (1998)</th>
                                          <th id="sh15">Bonus (1999)</th>
                                          <th id="sh16">Bonus (2000)</th>
                                          <th id="sh17">Bonus (2001)</th>
                                          <th id="sh18">Bonus (2002)</th>
                                          <th id="sh19">Bonus (2003)</th>
                                          <th id="sh20">Bonus (2004)</th>
                                          <th id="sh21">Bonus (2005)</th>
                                          <th id="sh22">Bonus (2006)</th>
                                          <th id="sh23">Bonus (2007)</th>
                                          <th id="sh24">Bonus (2008)</th>
                                          <th id="sh25">Bonus (2009)</th>
                                          <th id="sh26">Bonus (2010)</th>
                                          <th id="sh27">Bonus (2011)</th>
                                          <th id="sh28">Bonus (2012)</th>
                                          <th id="sh29">Bonus (2013)</th>
                                          <th id="sh30">Bonus (2014)</th>
                                          <th id="sh31">Bonus (2015)</th>
                                          <th id="sh32">Bonus (2016)</th>
                                          <th id="sh33">Bonus (2017)</th>
                                          <th id="sh34">Bonus (2018)</th>
                                          <th id="sh35">Bonus (2019)</th>
                                          <th id="sh36">Bonus (2020)</th>
                                          <th id="sh37">Bonus (2021)</th>
                                          <th id="sh38">Bonus (2022)</th>
                                          <th id="sh39">Bonus (2023)</th>
                                          <th id="sh40">Bonus (2024)</th> 
                                        
                                         <th>Split</th>
                                          <th>Current Share</th>
                                          <th>Script Code</th> -->
                                        
                                          <th>Live Share price</th>
                                          <th>Valuation</th>
                                            <th>Select IEPF</th>
                                          <th>Date of Transfer to IEPF</th>
                                        
                                          <th width="1">Action</th>
                                       </tr>
                                    </thead>
                                <tbody>


                                </tbody>

                              </table>



                              <script>
                                function show_table(){
                                  console.log("okkk")
                                  for(i=1; i < 41; i++){
                                  $("#1985").hide();

                                  }
                                }
                              </script>


                              <script>

                                function contacts_update(sno){

                                  var contacts = $("#contact"+sno).val();
                                  var email = $("#email"+sno).val();
                                  var purchase_date = $("#purchase_date"+sno).val();
                                  var bounse_1 = $("#bounse_1"+sno).val();
                                  var bounse_2 = $("#bounse_2"+sno).val();
                                  var bounse_3 = $("#bounse_3"+sno).val();
                                  var split = $("#split"+sno).val();
                                  var cruent_share = $("#cruent_share"+sno).val();
                                  var script_code = $("#script_code"+sno).val();
                                  var company_name = $("#company_name"+sno).val();
                                  var live_share_price = $("#live_share_price"+sno).val();
                                  var valuation = $("#valuation"+sno).val();
                                  var iepf = $("#iepf"+sno).val();
                                  var date_of_transfer_ief = $("#date_of_transfer_ief"+sno).val();
                                  var ief_type = $("#ief_type"+sno).val();
                                  $.ajax({
                                    url: "contacts_update_ajax.php",
                                    type: "POST",
                                    data: {
                                      sno : sno,
                                        contacts : contacts,
                                        email : email,
                                        purchase_date : purchase_date,
                                        bounse_1 : bounse_1,
                                        bounse_2 : bounse_2,
                                        bounse_3 : bounse_3,
                                        split : split,
                                        cruent_share : cruent_share,
                                        script_code : script_code,
                                        company_name : company_name,
                                        live_share_price : live_share_price,
                                        valuation : valuation,
                                        iepf : iepf,
                                        date_of_transfer_ief : date_of_transfer_ief,
                                        ief_type : ief_type,
                                    },
                                  })
                                   
                                 
                                }
                              </script>

                              <script>

function ad_to_cart(sno){
                                $.ajax({
                                    url: "contacts_add_to_cart_ajax.php",
                                    type: "POST",
                                    data: {
                                      sno : sno,
                                        },
                                  })

}


                                  function dd(i){
    console.log("saurav")
    var filter_get = $("#Filter"+i).val();
       if ( table.column(i).search() !== filter_get ) {
                table
                    .column(i)
                    .search( filter_get)
                    .draw();
            }
  }
$(document).ready(function() {

  $("#filter_add").append(`
    <div class="row">

     <div class="col-md-2">
   <select type="text" id="Filter1" class="form-control"  aria-controls="example1"  data-offercode="1" >
   <option>Select Company</option>
   </select>

    </div>

    <div class="col-md-2">
    <input id="Filter8" class="form-control"  type="text"  data-offercode="8"  placeholder="Address"  aria-controls="example1" />
    </div>
    
     <div class="col-md-2">
     <input id="Filter13" class="form-control"  type="text"   placeholder="Folio No" data-offercode="13"  aria-controls="example1" />
    </div>


    <div class="col-md-2">
     <input id="Filter12" class="form-control"  type="text"   placeholder="Pin Code" data-offercode="12"  aria-controls="example1" />
    </div>


      <div class="col-md-2">
     <input id="Filter12" class="form-control"  type="text"   placeholder="Investor First Name" data-offercode="2"  aria-controls="example1" />
    </div>

      <div class="col-md-2">
     <input id="Filter12" class="form-control"  type="text"   placeholder="Investor Middle Name" data-offercode="3"  aria-controls="example1" />
    </div>


    </div>

    <br>  

    <div class="row">


    <div class="col-md-2">
     <input id="Filter12" class="form-control"  type="text"   placeholder="F/H First Name" data-offercode="5"  aria-controls="example1" />
    </div>

    <div class="col-md-2">
     <select class="form-control" id="Filter10" data-offercode="10" >

    <option value="">Select State </option>

   </select>
    </div>
   <div class="col-md-2">
     <select class="form-control" id="Filter9" data-offercode="9" >

    <option value="">Select Country </option>
                    <?php echo $country ?>

   </select>
    </div>


    <div class="col-md-2">
     <input id="Filter12" class="form-control"  type="text"   placeholder="No of shares" data-offercode="15"  aria-controls="example1" />
    </div>

    <div class="col-md-2">
     <input id="Filter12" class="form-control"  type="text"   placeholder="Email" data-offercode="18"  aria-controls="example1" />
    </div>

   <div class="col-md-2">
     <input id="Filter12" class="form-control"  type="text"   placeholder="Mobile No" data-offercode="17"  aria-controls="example1" />
    </div>

    <div>
    `);
 
  // $('#example1 thead tr').clone(true).appendTo( '#example1 thead' );
  //   $('#example1 thead th').each( function (i) {
  //     console.log(i)
  //       var title = $(this).text();
  //       if(i != 7 && i != 25 ){

  //       }else{
  //                   $(this).html( '<input id="Filter'+i+'"  type="text"  placeholder="'+ title +'" aria-controls="example1" />' );

  //       }

   $("select").change(function(event){
         var i = $(this).data('offercode');

            if ( table.column(i).search() !== this.value ) {
               var x =  table
                    .column(i)
                    .search( this.value )
                    .draw();

                    console.log(x)
            }
        } );
         
  $("input").keyup(function(event){
         var i = $(this).data('offercode');

            if ( table.column(i).search() !== this.value ) {
               var x =  table
                    .column(i)
                    .search( this.value )
                    .draw();

                    console.log(x)
            }
        } );
  //   } );
  var table =   $('#example1').DataTable({
            "serverSide":true,
            "searching": true,
            "processing": true,

         
  "ajax":{
        url :"get_contacts_ajax.php",
        type: "POST",
        data:{
                  'id': $('#Filter0').val(),
                  'sbe_name': $('#Filter1').val(),
                  'au_name': $('#Filter2').val(),
                  'date_fr': $('#Filter3').val(),
                  'date_to': $('#Filter4').val(),
                  'duration': $('#Filter5').val(),
                },
        error: function(){
          $("#get_contacts_ajax").css("display","none");
        }
    }
});
});
</script>


                    </div>

                    
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 
<?php

}
	 ?>

<script>

  $(document).ready(function() {
    // $('#Filter1').on('click', function() {
        var query = $(this).val();
        $.ajax({
            type: 'GET',
            url: 'getSuggestions.php',
            data: { query: query,f:1 },
            success: function(response) {
                displaySuggestions(response);
            },
            error: function(error) {
                console.error('Error fetching suggestions:', error);
            }
        });
    // });
    function displaySuggestions(suggestions) {
        var suggestionList = $('#Filter1');
        suggestionList.empty();
        suggestionList.append(suggestions);
    }



        // $('#Filter1').on('click', function() {
        var query = $(this).val();
        $.ajax({
            type: 'GET',
            url: 'getSuggestions.php',
            data: { query: query,f:9 },
            success: function(response) {
                displaySuggestions9(response);
            },
            error: function(error) {
                console.error('Error fetching suggestions:', error);
            }
        });
    // });
    function displaySuggestions9(suggestions) {
        var suggestionList = $('#Filter9');
        suggestionList.empty(); 
        suggestionList.append(suggestions);
    }




        // $('#Filter1').on('click', function() {
        var query = $(this).val();
        $.ajax({
            type: 'GET',
            url: 'getSuggestions.php',
            data: { query: query,f:10 },
            success: function(response) {
                displaySuggestions10(response);
            },
            error: function(error) {
                console.error('Error fetching suggestions:', error);
            }
        });
    // });
    function displaySuggestions10(suggestions) {
        var suggestionList = $('#Filter10');
        suggestionList.empty(); 
        suggestionList.append(suggestions);
    }

});

</script>
