<?php 
include_once('chklogin.php');
if ($val==1)
    {
    visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);   
      
    $tday=date("Y-m-d");
    $yday=date("Y-m-d",strtotime("-1 days"));
    
    //=================================================================================// 
    /*--------------  Start: code for register customer using excel/csv file ----------*/
    /*--------------        added by deepak jangir on 29/07/2015  ---------------------*/ 
    //=================================================================================// 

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
          
              $query1="insert into mudsborg_research.research_contact_details (company_name ,invester_first_name,invester_middle_name,invester_last_name,fh_first_name,fh_middle_name,fh_last_name,address,country,state,district,pin_code,follio_no,account_no,no_of_shares,cruent_share,script_code,ief_type,date_of_transfer_ief,company_id) 
              values (
              '".($emapData[0])."',
              '".mysql_real_escape_string($emapData[1])."',
                '".mysql_real_escape_string($emapData[2])."',
                '".mysql_real_escape_string($emapData[3])."',
                '".mysql_real_escape_string($emapData[4])."',
                '".mysql_real_escape_string($emapData[5])."',
                '".mysql_real_escape_string($emapData[6])."',
                '".mysql_real_escape_string($emapData[7])."',
                '".mysql_real_escape_string($emapData[8])."',
                '".mysql_real_escape_string($emapData[9])."',
                '".mysql_real_escape_string($emapData[10])."',
                '".mysql_real_escape_string($emapData[11])."',
                '".mysql_real_escape_string($emapData[12])."',
                '".mysql_real_escape_string($emapData[13])."',
                '".mysql_real_escape_string($emapData[14])."',
                '".mysql_real_escape_string($emapData[15])."',
                '".mysql_real_escape_string($emapData[16])."',
                '".mysql_real_escape_string($emapData[17])."',
                '".mysql_real_escape_string($emapData[18])."',
                '".$_SESSION['company_id']."'
            )";

     
              $rstrans = $conn->query($query1);

       
                                                        $success_count++;
                                                                

            
          }
        }



                                print'<script>alert ("Contacts successfully added \r\n  Uploaded Contacts = '. $success_count .'");window.location="list_contact.php?p=1";</script>';  
                                
      }
        else { print'<script>alert ("Please first select customer details file for upload");</script>'; }
    }


    print_r($_POST);

    if (isset($_POST['update_customer'])) {

       $query1="insert into mudsborg_research.research_contact_details (invester_first_name,invester_middle_name,invester_last_name,fh_first_name,fh_middle_name,fh_last_name,address,country,state,district,pin_code,follio_no,account_no,no_of_shares,company_name,company_id) 
              values (
              '".mysql_real_escape_string($_POST['invester_first_name'])."',
              '".mysql_real_escape_string($_POST['invester_middle_name'])."',
                '".mysql_real_escape_string($_POST['invester_last_name'])."',
                '".mysql_real_escape_string($_POST['fh_first_name'])."',
                '".mysql_real_escape_string($_POST['fh_middle_name'])."',
                '".mysql_real_escape_string($_POST['fh_last_name'])."',
                '".mysql_real_escape_string($_POST['address'])."',
                '".mysql_real_escape_string($_POST['country'])."',
                '".mysql_real_escape_string($_POST['state'])."',
                '".mysql_real_escape_string($_POST['district'])."',
                '".mysql_real_escape_string($_POST['pin_code'])."',
                '".mysql_real_escape_string($_POST['follio_no'])."',
                '".mysql_real_escape_string($_POST['account_no'])."',
                '".mysql_real_escape_string($_POST['no_of_shares'])."',
                '".mysql_real_escape_string($_POST['company_name'])."',
                '".$_SESSION['company_id']."'
            )";
              $rstrans = $conn->query($query1);
      

print'<script>alert ("Contacts successfully added ");window.location="list_contact.php?p=1";</script>';  

    }

}

 ?>
