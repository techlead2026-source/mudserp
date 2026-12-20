<?php 
 
// error_reporting(E_ALL); 
// ini_set('display_errors', 1); 
// ini_set('display_startup_errors', 1); 
 
include('chklogin.php'); 
 
if (empty($_POST['script_ids'])) { 
    die("No scripts selected."); 
} 
 
$scriptIds = $_POST['script_ids']; 


/*
|----------------------------------------------------------
| Get Selected Sub Company
|----------------------------------------------------------
*/

$sub_company = isset($_POST['sub_company'])
    ? intval($_POST['sub_company'])
    : 0;


/*
|----------------------------------------------------------
| Validate Sub Company
|----------------------------------------------------------
*/

if ($sub_company <= 0) {
    die("Please select Sub Company.");
}


/* 
|---------------------------------------------------------- 
| Get Selected Sub Company Details
|---------------------------------------------------------- 
*/ 

$sub_company_logo = '';
$sub_company_full_name = '';

$qry_sub_company_details = mysql_query(" 
    SELECT 
        logo,
        company_name
    FROM company_invoice_master 
    WHERE id = '".$sub_company."'
	AND company_id = '".$_SESSION['company_id']."'
	AND status = 1
    LIMIT 1 
") or die(mysql_error()); 

if (mysql_num_rows($qry_sub_company_details) > 0) { 

    $row_sub_company_details = mysql_fetch_assoc(
        $qry_sub_company_details
    );

    /*
    | Company Logo
    */

    $sub_company_logo = isset($row_sub_company_details['logo'])
        ? $row_sub_company_details['logo']
        : '';


    /*
    | Full Company Name
    */

    $sub_company_full_name = isset($row_sub_company_details['company_name'])
        ? $row_sub_company_details['company_name']
        : '';
}

/*
|----------------------------------------------------------
| Variables
|----------------------------------------------------------
*/

$openOldAgreement = false; 
$agreementIds = array(); 
$customer_id = 0; 
 
 
/*
|----------------------------------------------------------
| Loop Selected Agreement Variable Records
|----------------------------------------------------------
*/

foreach ($scriptIds as $id) { 
 
    $id = intval($id); 

    if ($id <= 0) {
        continue;
    }
 
 
    /*
    |----------------------------------------------------------
    | Get Quotation ID
    |----------------------------------------------------------
    */ 
 
    $quotation_id = isset($_POST['quotation_id'.$id]) 
        ? intval($_POST['quotation_id'.$id]) 
        : 0; 
         
         
    /*
    |----------------------------------------------------------
    | Get Agreement Details
    |----------------------------------------------------------
    */ 
 
    $query = mysql_query(" 
        SELECT * 
        FROM agreement_variable 
        WHERE sno = '".$id."' 
        LIMIT 1
    ") or die(mysql_error()); 
 
    $row = mysql_fetch_assoc($query); 
 
    if (!$row) { 
        continue; 
    } 
 
 
    /*
    |----------------------------------------------------------
    | Update Selected Agreement Variable
    |
    | quotation_id + sub_company
    |----------------------------------------------------------
    */ 
 
    mysql_query(" 
        UPDATE agreement_variable 
        SET 
            quotation_id = '".$quotation_id."',
            sub_company = '".$sub_company."'
        WHERE sno = '".$id."' 
    ") or die(mysql_error()); 
 
  
 
    /*
	|----------------------------------------------------------
	| Customer ID and Selected Agreement ID
	|----------------------------------------------------------
	*/

		$customer_id = $row['cust_id'];

		$agreementIds[] = $row['sno'];


		/*
		|----------------------------------------------------------
		| Check Old Agreement
		| Loop continue rahega taaki sabhi selected records update hon
		|----------------------------------------------------------
		*/

		if (trim($row['shares']) == 'Recovery Of Shares') {

			$openOldAgreement = true;
		}
 
 
    /*
    |----------------------------------------------------------
    | New Agreement IDs
    |----------------------------------------------------------
    */ 
  
} 
 
 
/*
|----------------------------------------------------------
| Open Agreement
|----------------------------------------------------------
*/

$ids = implode(',', $agreementIds); 
	
if ($openOldAgreement) { 
 
    header( 
        "Location: agreement1.php?customer_id=".$customer_id."&p=1&ids=".$ids 
    ); 
 
    exit; 
 
} else { 
 
 
    header( 
        "Location: agreement_new.php?customer_id=".$customer_id."&ids=".$ids 
    ); 
 
    exit; 
} 
 
?>