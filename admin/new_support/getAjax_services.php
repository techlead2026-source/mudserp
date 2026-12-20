<?php 
ini_set('display_errors', 1);
error_reporting(E_ALL);
header("Access-Control-Allow-Origin: *"); 
include_once('chklogin.php');                   
//echo $_POST['serid']."<br>";
//echo $_POST['service']."<br>";
//echo $_POST['category']."<br>";
//echo $_POST['remark'];
if($_POST['datafor'] == 'rowupdate' ) //-----------====Code runs for Edit Service===--------------
{
	$qry_email="select * from services where service='".$_POST['service']."' and sno<>'".$_POST['serid']."' and company='".$_SESSION['company']."'";
//	echo $qry_email;
        $rs_email=$conn->query($qry_email);
	$num_email=$rs_email->num_rows;
	if($num_email==0)
	{    	
		 $query1="update services set service='".mysqli_real_escape_string($db,$_POST['service'])."',category='".mysqli_real_escape_string($db,$_POST['category'])."', remark='".mysqli_real_escape_string($db,$_POST['remark'])."', sac='".mysqli_real_escape_string($db,$_POST['sac'])."' where sno='".$_POST['serid']."' and company='".$_SESSION['company']."'";
		$rstrans = $conn->query($query1);
		if($rstrans)
		{
			
			echo "Service (".$_POST['service'].") information Updated.";}
		else
		{echo "something is wrong, Please try later !";}
	}
	else
	{
		print "This service is already exists, use another email";  
	}
}
else if($_POST['datafor'] == 'rowdelete' )  //-----------====Code runs for Delete Service===--------------
{
	
	$qry_email="select * from services where service='".$_POST['service']."' and sno = '".$_POST['serid']."'";
	$rs_email=$conn->query($qry_email);
	$num_email=$rs_email->num_rows;
	//echo $num_email;
	if($num_email==1)
	{    
		$query1="DELETE FROM services WHERE sno='".$_POST['serid']."' and company='".$_SESSION['company']."'";
		$rstrans = $conn->query($query1);
		if($rstrans)
		{
			 visited(
        $_SERVER['REMOTE_ADDR'],
        'Deleted:Help Desk Management/Deleted Service: '.$_POST['service'].' (ID: '.$_POST['serid'].')',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER'] ?? ''
    );
			echo "Serive (".$_POST['service'].") Deleted !";
		}
		
	}
	
 
}
else if($_POST['datafor'] == 'cusAdd' )  //-----------====Code runs for Add Service===--------------
{
	//echo $_POST['name'];
	//echo $_POST['userid'];
	//echo $_POST['contact'];
	//echo $_POST['email'];
	//echo $_POST['address'];
  	
	$queryck="select * from Service where name= '".mysqli_real_escape_string($db,$_POST['name'])."' and company_id='".$_SESSION['company_id']."'";
	$rstrans = $conn->query($queryck);
	$num=  $rstrans->num_rows;

	if ($num==0 && $_POST['name']!='' && $_POST['name']!=' ')
	{	 

		$qry_email="select * from Service where email='".$_POST['email']."'";
		$rs_email=$conn->query($qry_email);
		$num_email=$rs_email->num_rows;
		if($num_email==0)
		{
				
		$query1="insert into Service (name,userid,contact,email,password,address,company,company_id) 
		values ('".mysqli_real_escape_string($db,$_POST['name'])."','".mysqli_real_escape_string($db,$_POST['userid'])."',
			'".mysqli_real_escape_string($db,$_POST['contact'])."' ,'".mysqli_real_escape_string($db,$_POST['email'])."','NA','".mysqli_real_escape_string($db,$_POST['address'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";

				$conn->query($query1);
			visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Customers/Add Service/Service Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
			print "Service successfully added";  
		}else{
			print "This email is already exists, use another email.";  
		}	
	}else{
		print "Service already exists"; 
	}
			 
	
	
 
}

//-------------QUERY for add service --------------------------------------------------------------
else if($_POST['datafor'] == "validCusForm") {

// Initialize an empty JSON array and variables
$json = array();
$category = '';
$uom = '';

// Database connection (ensure you have a $db variable for connection)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if new category exists
    $new_category = isset($_POST['new_category']) ? trim($_POST['new_category']) : '';
    $new_uom = isset($_POST['new_uom']) ? trim($_POST['new_uom']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $service = isset($_POST['service']) ? trim($_POST['service']) : '';
    $remark = isset($_POST['remark']) ? trim($_POST['remark']) : '';
    $sac = isset($_POST['sac']) ? trim($_POST['sac']) : '';
	

     $gst_per = isset($_POST['gst_percent']) ? trim($_POST['gst_percent']) : '';   
     $unit_price = isset($_POST['unit_price']) ? trim($_POST['unit_price']) : '';   

    // Check if new category already exists
    $stmt = $db->prepare("SELECT DISTINCT category FROM services WHERE category = ? AND company = ?");
    $stmt->bind_param('ss', $new_category, $_SESSION['company']);
    $stmt->execute();
    $result = $stmt->get_result();
    $num1 = $result->num_rows;
    $stmt->close();

    // Check if new UOM exists
    $stmt = $db->prepare("SELECT DISTINCT uom FROM services WHERE uom = ? AND company = ?");
    $stmt->bind_param('ss', $new_uom, $_SESSION['company']);
    $stmt->execute();
    $result = $stmt->get_result();
    $num_rows = $result->num_rows;
    $stmt->close();

    if ($num1 == 0) {
        // Check if service already exists
        $stmt = $db->prepare("SELECT * FROM services WHERE service = ? AND category = ? AND company = ?");
        $stmt->bind_param('sss', $service, $category, $_SESSION['company']);
        $stmt->execute();
        $result = $stmt->get_result();
        $num = $result->num_rows;
        $stmt->close();

        if ($num == 0 && !empty($service)) {
            // Handle category and new category logic
            if (!empty($category)) {
                $category = trim($category);
            } elseif (!empty($new_category)) {
                $category = trim($new_category);

                // Insert new category into the database
                $stmt = $db->prepare("INSERT INTO pr_category (name, company, company_id) VALUES (?, ?, ?)");
                $stmt->bind_param('sss', $new_category, $_SESSION['company'], $_SESSION['company_id']);
                $stmt->execute();
                $stmt->close();
            }

            // Handle UOM logic
            if (!empty($new_uom)) {
                $uom = trim($new_uom);
				$feature = ''; 

				// Insert new UOM into the database
				$stmt = $db->prepare("INSERT INTO pr_uom (name, company, company_id, feature, remark) VALUES (?, ?, ?, ?, ?)");
				$stmt->bind_param('sssss', $uom, $_SESSION['company'], $_SESSION['company_id'], $feature, $remark);
				$stmt->execute();
				$stmt->close();

            } elseif (!empty($_POST['uom'])) {
                $uom = trim($_POST['uom']);
            }

            // Insert new service into the database
            if (!empty($category)) { 
				$feature = '';
                $stmt = $db->prepare("INSERT INTO services (service, category, remark, sac, company, company_id, uom, feature,gst_per,unit_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?,?,?)");
                $stmt->bind_param('ssssssssss', $service, $category, $remark, $sac, $_SESSION['company'], $_SESSION['company_id'], $uom, $feature,$gst_per,$unit_price);
                $stmt->execute();
                $stmt->close();
visited(
    $_SERVER['REMOTE_ADDR'],
    'Added:Help Desk Management/Added Service: '.$service,
    $_SERVER['REQUEST_URI'],
    $_SERVER['HTTP_REFERER'] ?? ''
);
                $error = 3; // Service added successfully
            }
        } else {
            $error = 2; // Service already exists
        }
    } else {
        $error = 1; // Service category already exists
    }

    // Return JSON response
    $json[] = $error;
    $json[] = $service;
    echo json_encode($json);
    die();
} else {
    echo json_encode(["error" => "Invalid request method"]);
    die();
} 

} 

?>