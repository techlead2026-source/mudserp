<?php
include_once('chklogin.php');

$f = $_GET['f'];


  
  if ($f == 1) {
       $qry_source = "SELECT company_name FROM mudsborg_research.research_contact_details  where company_name != ''  group by company_name order by sno";
    $rs_source = mysql_query($qry_source);
    $company_name = '<option value="">Select Company</option>';
    while ($row_source = mysql_fetch_array($rs_source)) {
          $company_name.='<option value="' . $row_source['company_name'] . '">' . $row_source['company_name'] . '</option>';
    }
     print_r($company_name);
  }
  if ($f==9) {
   $qry_source = "SELECT * FROM mudsborg_research.research_contact_details where country != 'NA' group by country order by sno";
    $rs_source = mysql_query($qry_source);
    $country = '<option value="">Select Country </option>';
    while ($row_source = mysql_fetch_array($rs_source)) {
          $country.='<option value="' . $row_source['country'] . '">' . $row_source['country'] . '</option>';
    }
     print_r($country);
  }
  if ($f == 10) {    
       $qry_source = "SELECT * FROM mudsborg_research.research_contact_details group by state order by sno";
    $rs_source = mysql_query($qry_source);
    $state = '<option value="">Select State </option>';
    while ($row_source = mysql_fetch_array($rs_source)) {
          $state.='<option value="' . $row_source['state'] . '">' . $row_source['state'] . '</option>';
    }

     print_r($state);


  }


?>
