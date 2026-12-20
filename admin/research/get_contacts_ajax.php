<?php
include_once('chklogin.php');

      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/List All Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);             
$params = $columns = $totalRecords = $data = array();

  $params = $_REQUEST;

  $columns = array(
    0 => 'sno',
    1 => 'invester_first_name',
    2 => 'invester_first_name'
  );
  $where_condition = $sqlTot = $sqlRec = "";

  if( !empty($params['search']['value']) ) {
    $where_condition .= " and ";
    $where_condition .= " (   invester_first_name LIKE '%".$params['search']['value']."%' ";    
    $where_condition .= " OR fh_first_name LIKE '%".$params['search']['value']."%' ";
    $where_condition .= " OR address LIKE '%".$params['search']['value']."%' ";
    $where_condition .= " OR country LIKE '%".$params['search']['value']."%' ";
    $where_condition .= " OR contact LIKE '%".$params['search']['value']."%' ";
    $where_condition .= " OR pin_code LIKE '%".$params['search']['value']."%' ";
    $where_condition .= " OR follio_no LIKE '%".$params['search']['value']."%' )";
  }


  if( !empty($params['columns'][8]['search']['value']) ) {
    $where_condition .= " and ";
    $where_condition .= " ( address LIKE '%".$params['columns'][8]['search']['value']."%' ) 
     ";    
  }

  if( !empty($params['columns'][1]['search']['value']) ) {
    $where_condition .= " and ";
    $where_condition .= " ( company_name = '".$params['columns'][1]['search']['value']."' )  ";    
  }

  if( !empty($params['columns'][13]['search']['value']) ) {
    $where_condition .= " and ";
    $where_condition .= " ( follio_no LIKE '%".$params['columns'][13]['search']['value']."%' )  ";    
  }
  
  if( !empty($params['columns'][12]['search']['value']) ) {
    $where_condition .= " and ";
    $where_condition .= " ( pin_code LIKE '%".$params['columns'][12]['search']['value']."%' )  ";    
  }



  if( !empty($params['columns'][2]['search']['value']) ) {
    $where_condition .= " and "; 
    $where_condition .= " ( invester_first_name LIKE '%".$params['columns'][2]['search']['value']."%' )  ";    
  }



  if( !empty($params['columns'][3]['search']['value']) ) {

    $where_condition .= " and ";
    $where_condition .= " ( invester_middle_name LIKE '%".$params['columns'][3]['search']['value']."%' )  ";      
  
  }

  if( !empty($params['columns'][5]['search']['value']) ) {
    $where_condition .= " and ";
    $where_condition .= " ( fh_first_name LIKE '%".$params['columns'][5]['search']['value']."%' )  ";    
  }

 if( !empty($params['columns'][10]['search']['value']) ) {
    $where_condition .= " and ";
    $where_condition .= " ( state LIKE '%".$params['columns'][10]['search']['value']."%' )  ";    
  }
 if( !empty($params['columns'][9]['search']['value']) ) {
    $where_condition .= " and ";
    $where_condition .= " ( country LIKE '%".$params['columns'][9]['search']['value']."%' )  ";    
  }


 if( !empty($params['columns'][15]['search']['value']) ) {
    $where_condition .= " and ";
    $where_condition .= " ( no_of_shares LIKE '%".$params['columns'][15]['search']['value']."%' )  ";    
  }


 if( !empty($params['columns'][18]['search']['value']) ) {
    $where_condition .= " and ";
    $where_condition .= " ( email LIKE '%".$params['columns'][18]['search']['value']."%' )  ";    
  }


  if( !empty($params['columns'][17]['search']['value']) ) {
    $where_condition .= " and ";
    $where_condition .= " ( contact LIKE '%".$params['columns'][17]['search']['value']."%' )  ";    
  }


  $sql_query = " SELECT * FROM mudsborg_research.research_contact_details where company_id = '".$_SESSION['company_id']."'  ";
  $sqlTot .= $sql_query;
  $sqlRec .= $sql_query;
  
  if(isset($where_condition) && $where_condition != '') {
    $where_condition = "and sno LIKE '%".$params['search']['value']."%' ".$where_condition;
    $sqlTot .= $where_condition;
    $sqlRec .= $where_condition;
  }
  
  $sqlRec .=  " ORDER BY ". $columns[$params['order'][0]['column']]."   ".$params['order'][0]['dir']."  LIMIT ".$params['start']." ,".$params['length']." ";

  $queryTot = mysqli_query($conn, $sqlTot) or die("Database Error:". mysqli_error($con));

  $totalRecords = mysqli_num_rows($queryTot);

  // $totalRecords = md5($totalRecords);

  $queryRecords = mysqli_query($conn, $sqlRec) or die("Error to Get the Post details.");
  $sno = 1;
  while( $row = mysqli_fetch_assoc($queryRecords) ) { 

    $user_id = $_SESSION['user_id'];

    // if ($user_id == "MMPL" or $user_id == "Borg Team") {
    if ($user_id == "mmpl" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['phone_p'] == "yes" ) {
      # code...
        $contact = $row['contact'];
      
        $script_code = $row['script_code'];
    }else{

    $contact = $row['contact'];
    $contact = md5($contact);
    $script_code = $row['script_code'];
    $script_code = md5($script_code);
  }
    if ($user_id == "mmpl" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['email_p'] == "yes" ) {
              $email = $row['email'];

    }else{
       $email = $row['email'];
    $email = md5($email);
    }

     if ($user_id == "mmpl" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['company_p'] == "yes" ) {
              $company_name = $row['company_name'];

    }else{
       $company_name = $row['company_name'];
    $company_name = md5($company_name);
    } 

    if ($user_id == "mmpl" or $user_id == 'demo' or $_SESSION['research'] == 'yes' and  $_SESSION['follio_p'] == "yes" ) {
           $follio_no = $row['follio_no'];
    }else{
       $follio_no = $row['follio_no'];
     $follio_no = md5($follio_no);
    }


    // $sn =  $row['sno'];

    // $qrytransv2 = "select * from research_bouns_year where research_no = '" . $row['sno'] . "'  ";
    //   $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
    //   $get_bonus_year = mysql_fetch_assoc($rstransv2); 

    $data[] =
    
    array(
      "0"=>$sno,
            "1"=> " <input type='checkbox' onclick='ad_to_cart(".$sn.")'> <span onkeyup='contacts_update(".$sn.")' type='text' id='company_name".$sn."' name='company_name' value=".$company_name." > ".$company_name." </a> ",
      "2"=>($row['invester_first_name']),
      // "3"=>$row['invester_middle_name'],
      // "4"=>$row['invester_last_name'],
      "3"=>$row['fh_first_name'],
      // "6"=>$row['fh_middle_name'],
      // "7"=>$row['fh_last_name'],
      "4"=>$row['address'],
      "5"=>$row['country'],
      "6"=>$row['state'],
      "7"=>$row['district'],
      "8"=>$row['pin_code'],
      "9"=>$follio_no,
      "10"=>$row['account_no'],
      "11"=>$row['no_of_shares'],
      // "12"=>$row['status'],
      // "13"=>"<input onkeyup='contacts_update(".$sn.")' type='' id='contact".$sn."' name='contact' value=".$contact." >  </a> ",
      // "14"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='email".$sn."' name='email' value=".$email." >  </a> ",
      // "15"=> "<input onchange='contacts_update(".$sn.")' type='date' id='purchase_date".$sn."' name='purchase_date' value=".$row['purchase_date']." >  </a> ",
      // "20"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1985".$sn."' name='1985' value=".$row['1985']." >  </a> ",
      // "21"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1986".$sn."' name='1986' value=".$row['1986']." >  </a> ",
      // "22"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1987".$sn."' name='1987' value=".$row['1987']." >  </a> ",
      // "23"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1988".$sn."' name='1988' value=".$row['1988']." >  </a> ",
      // "24"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1989".$sn."' name='1989' value=".$row['1989']." >  </a> ",
      // "25"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1990".$sn."' name='1990' value=".$row['1990']." >  </a> ",
      // "26"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1991".$sn."' name='1991' value=".$row['1991']." >  </a> ",
      // "27"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1992".$sn."' name='1992' value=".$row['1992']." >  </a> ",
      // "28"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1993".$sn."' name='1993' value=".$row['1993']." >  </a> ",
      // "29"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1994".$sn."' name='1994' value=".$row['1994']." >  </a> ",
      // "30"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1995".$sn."' name='1995' value=".$row['1995']." >  </a> ",
      // "31"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1996".$sn."' name='1996' value=".$row['1996']." >  </a> ",
      // "32"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1997".$sn."' name='1997' value=".$row['1997']." >  </a> ",
      // "33"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1998".$sn."' name='1998' value=".$row['1998']." >  </a> ",
      // "34"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='1999".$sn."' name='1999' value=".$row['1999']." >  </a> ",
      // "35"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2000".$sn."' name='2000' value=".$row['2000']." >  </a> ",
      // "36"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2001".$sn."' name='2001' value=".$row['2001']." >  </a> ",
      // "37"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2002".$sn."' name='2002' value=".$row['2002']." >  </a> ",
      // "38"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2003".$sn."' name='2003' value=".$row['2003']." >  </a> ",
      // "39"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2004".$sn."' name='2004' value=".$row['2004']." >  </a> ",
      // "40"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2005".$sn."' name='2005' value=".$row['2005']." >  </a> ",
      // "41"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2006".$sn."' name='2006' value=".$row['2006']." >  </a> ",
      // "42"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2007".$sn."' name='2007' value=".$row['2007']." >  </a> ",
      // "43"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2008".$sn."' name='2008' value=".$row['2008']." >  </a> ",
      // "44"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2009".$sn."' name='2009' value=".$row['2009']." >  </a> ",
      // "45"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2010".$sn."' name='2010' value=".$row['2010']." >  </a> ",
      // "46"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2011".$sn."' name='2011' value=".$row['2011']." >  </a> ",
      // "47"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2012".$sn."' name='2012' value=".$row['2012']." >  </a> ",
      // "48"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2013".$sn."' name='2013' value=".$row['2013']." >  </a> ",
      // "49"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2014".$sn."' name='2014' value=".$row['2014']." >  </a> ",
      // "50"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2015".$sn."' name='2015' value=".$row['2015']." >  </a> ",
      // "51"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2016".$sn."' name='2016' value=".$row['2016']." >  </a> ",
      // "52"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2017".$sn."' name='2017' value=".$row['2017']." >  </a> ",
      // "53"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2018".$sn."' name='2018' value=".$row['2018']." >  </a> ",
      // "54"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2019".$sn."' name='2019' value=".$row['2019']." >  </a> ",
      // "55"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2020".$sn."' name='2020' value=".$row['2020']." >  </a> ",
      // "56"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2021".$sn."' name='2021' value=".$row['2021']." >  </a> ",
      // "57"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2022".$sn."' name='2022' value=".$row['2022']." >  </a> ",
      // "58"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2023".$sn."' name='2023' value=".$row['2023']." >  </a> ",
      // "59"=> "<input onkeyup='contacts_update(".$sn.")' type='' id='2024".$sn."' name='2024' value=".$row['2024']." >  </a> ",
      // "16"=> "<input onkeyup='contacts_update(".$sn.")' type='text' id='split".$sn."' name='split' value=".$row['split']." >  </a> ",
      // "17"=> "<input onkeyup='contacts_update(".$sn.")' type='text' id='cruent_share".$sn."' name='cruent_share' value=".$row['cruent_share']." >  </a> ",
      // "18"=> "<input onkeyup='contacts_update(".$sn.")' type='text' id='script_code".$sn."' name='script_code' value=".$script_code." >  </a> ",

      "12"=> "<input onkeyup='contacts_update(".$sn.")' type='text' id='live_share_price".$sn."' name='live_share_price' value=".$row['live_share_price']." >  </a> ",
      "13"=> "<input onkeyup='contacts_update(".$sn.")' type='text' id='valuation".$sn."' name='valuation' value=".$row['valuation']." >  </a> ",
      "14"=> "<textarea onkeyup='contacts_update(".$sn.")' type='text' id='ief_type".$sn."' name='ief_type' rows='1' cols='20' style=' resize: none;' > ".$row['ief_type']." ",
      "15"=> "<textarea onkeyup='contacts_update(".$sn.")' type='text' id='date_of_transfer_ief".$sn."' name='date_of_transfer_ief' rows='1' cols='20' style=' resize: none;' > ".$row['date_of_transfer_ief']."   ",
    
      "16"=> "<input onkeyup='contacts_update(".$sn.")' type='text' id='iepf".$sn."' name='iepf' value=".$row['iepf']." >  </a> ",
   
    );

?>

  <?php
    $sno++;
  } 

    if ($user_id == "mmpl" or $user_id == 'demo'  ) {
      $json_data = array(
        "draw"            => intval( $params['draw'] ),   
        "recordsTotal"    => intval( $totalRecords ),  
        "recordsFiltered" => intval($totalRecords),
        "data"            => $data
      );
    }else{
       $json_data = array(
          "draw"            => intval( $params['draw'] ),   
          // "recordsTotal"    => intval( $totalRecords ),  
          // "recordsFiltered" => intval($totalRecords),
          "data"            => $data
        );
    }



  echo json_encode($json_data);


?>
