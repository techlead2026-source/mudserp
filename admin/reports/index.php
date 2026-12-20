<!DOCTYPE html>
<?php
include_once "chklogin.php";



if ($val == 1) {
	

	
	
	

    visited(
        $_SERVER["REMOTE_ADDR"],
        "Visited:View sales report page",
        $_SERVER["REQUEST_URI"],
        $_SERVER["HTTP_REFERER"]
    );



    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /* ------------- */ include_once "head.php"; /* ---------- */
    /* ------------- */ include_once "header.php"; /* ---------- */
    /* ------------- */ include_once "sidebar.php"; /* ---------- */
    //==============================================================//
	
	
	function generateFinancialYearOptions($startYear = 2015, $selectedYear = null)
{
    $currentYear = date('Y');

    // default selected year
    if ($selectedYear === null) {
        $selectedYear = $currentYear;
    }

    $options = "<option value=''>Please Select Year</option>\n";

    for ($year = $currentYear; $year >= $startYear; $year--) {
        $nextYear = $year + 1;

        if ($year == $selectedYear) {
            $selected = " selected='selected'";
        } else {
            $selected = "";
        }

        $options .= "<option value='".$year."'".$selected.">".$year."-".$nextYear."</option>\n";
    }

    return $options;
}


if(isset($_GET['submit'])){
	
	 $currentYears= $_GET['select_year']; 
	$nextYears = $currentYears + 1;
		visited($_SERVER['REMOTE_ADDR'], "Visited:MIS Report Management/Cash Flow MIS Report Page | Year Selected: ".$currentYears."-".$nextYears, $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

}

 else {
    $currentMonth = date('n');
    if ($currentMonth >= 4) {
        $currentYears = date('Y'); // Current year
        $nextYears = $currentYears + 1; // Next year
    } else {
        $currentYears = date('Y') - 1; // Previous year
        $nextYears = $currentYears + 1; // Adjust for next year
    }
    
}
   
    ?>
    <!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">


               <section class="content-header md_dvice">
		<div class="row">
         <div class="col-md-6 col-sm-5 col-xs-12">
            <h1 style="float:left;">MIS Dashboard</h1>
		 </div>
		 <div class="col-md-3 col-sm-3 col-xs-12">
	
		</div>
		
		</div>
        </section>


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                  
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>MIS Dashboard 
                                </div>

                            </div>
                            <div class="portlet-body">
                                
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                

                                </div>
                               



                               
                              

                           
                            </div>
                        </div>
                        <!--END SAMPLE TABLE PORTLET-->
                    
                        <!--END SAMPLE TABLE PORTLET-->
                    </div>
                    
                </div>
         
           </div>
        
        </section>
        <!--END TAB INFO-->
   
    </div>
    <!-- End : Your page Content -->
    <?php include_once "footer.php"; ?>  
    <?php
}

//end of check login if condition
?>





