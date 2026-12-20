<!DOCTYPE html>
<?php
include_once 'chklogin.php';

// IVR Accounts
$acc_activate="0";
$deskphone="";
$authcode = "";
$qry_exist = "select * from tbl_ivr_acc_setting where company_id = '".$_SESSION['company_id']."'";
$dataExist = mysql_query($qry_exist);
while($info = mysql_fetch_assoc( $dataExist )){
	$acc_activate = $info['acc_activate'];
	$deskphone = $info['deskphone'];
	$authcode = $info['authcode'];
}

$qualified_data="";
$qualified_followup="";
$qrycat="select qualified_data, qualified_followup from custom_lead_status where company_id='".$_SESSION['company_id']."'";
$rscat = mysql_query($qrycat) or die (mysql_error($db));
while($row_cat = mysql_fetch_assoc($rscat)){
	$qualified_data = $row_cat['qualified_data'];
	$qualified_followup = $row_cat['qualified_followup'];
}
$qualified_data = str_replace("[", "(",$qualified_data);
$qualified_data = str_replace("]", ")",$qualified_data);
if(!empty($qualified_data)){
	$sqlQlfed = " AND status IN ".$qualified_data."";
} else {
	$sqlQlfed = "";
}

$qualified_followup = str_replace("[", "(",$qualified_followup);
$qualified_followup = str_replace("]", ")",$qualified_followup);
if(!empty($qualified_followup)){
	$sqlQlfed1 = " AND status IN ".$qualified_followup."";
} else {
	$sqlQlfed1 = "";
}

//                     $qry_total="select * from lead_info where company='" . $_SESSION['company'] . "'";
//                    $data = mysqli_query($conn, $qry_total);
//                    $total_records = mysqli_num_rows($data);

if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:View All Lead Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    /*********************************
     * BEGIN Company wise leadId
     *********************************/

    $qry_clead_id = "SELECT * FROM lead_info where company='" . $_SESSION['company'] . "' $sqlQlfed $sqlQlfed1 order by sno";
    $rs_clead_id  = mysql_query($qry_clead_id);
    $ci           = 1;
    $clead        = '';
    while ($row_clead_id = mysql_fetch_array($rs_clead_id)) {
        $sn = $row_clead_id['sno'];
        if ($ci == 1) {

            $clead_id = array($row_clead_id['sno'] => $ci);
            //echo $clead_id[$sn];
            $clead .= '<option value="' . $row_clead_id['sno'] . '">' . $ci . '</option>';
        } else {
            $clead_id += array($row_clead_id['sno'] => $ci);
            //echo $clead_id[$sn];
            $clead .= '<option value="' . $row_clead_id['sno'] . '">' . $ci . '</option>';
        }

        $ci++;
    }
	//print_r($clead_id);
    /*     * *******************************
     * END Company wise leadId
     * ******************************* */

    $qryuser = "select name from user where userid='" . $_SESSION['user_id'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser1 = mysql_query($qryuser) or die(mysql_error($db));
    $rsuser  = mysql_fetch_assoc($rsuser1);
    //echo $rsuser['name'].'<br>';

    $userid  = "'" . $rsuser['name'] . "'";
    $qryuser = "select name from user where manager='" . $rsuser['name'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser  = mysql_query($qryuser) or die(mysql_error($db));
    while ($rowuser = mysql_fetch_array($rsuser)) {
        $userid .= ',' . "'" . $rowuser['name'] . "'";
    }

    $qrytra  = "select distinct lead_company from lead_info where lead_company<>'' and company='" . $_SESSION['company'] . "' $sqlQlfed $sqlQlfed1 order by lead_company";
    $rstr    = mysql_query($qrytra) or die(mysql_error($db));
    $company = '';
    while ($rst = mysql_fetch_assoc($rstr)) {
        $company .= '<option value="' . $rst['lead_company'] . '">' . $rst['lead_company'] . '</option>';
    }

	$qrytra  = "select distinct assign_to from lead_info where assign_to<>'' and company='" . $_SESSION['company'] . "' $sqlQlfed $sqlQlfed1 order by assign_to";
    $rstr    = mysql_query($qrytra) or die(mysql_error($db));
    $assign_to_search = '';
    while ($rst = mysql_fetch_assoc($rstr)) {
        $assign_to_search .= '<option value="' . $rst['assign_to'] . '">' . $rst['assign_to'] . '</option>';
    }

	

    $qrytra = "select distinct product from lead_info where company='" . $_SESSION['company'] . "' and product <>'' $sqlQlfed $sqlQlfed1 order by product";
    $rstr   = mysql_query($qrytra) or die(mysql_error($db));
    $product = '';
    while ($rst = mysql_fetch_assoc($rstr)) {
        $product .= '<option value="' . $rst['product'] . '">' . $rst['product'] . '</option>';
    }

    $qry_source = "SELECT * FROM lead_info where company='" . $_SESSION['company'] . "' $sqlQlfed $sqlQlfed1 group by source order by sno";
    $rs_source  = mysql_query($qry_source);
    $source     = '';
    while ($row_source = mysql_fetch_array($rs_source)) {
        $source .= '<option value="' . $row_source['source'] . '">' . $row_source['source'] . '</option>';
    }

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /* ------------- */include_once "head.php"; /* ---------- */
    /* ------------- */include_once "header.php"; /* ---------- */
    /* ------------- */include_once "sidebar.php"; /* ---------- */
    //==============================================================//
    $s_date = date('Y-m-d', strtotime($_GET['s_date']));

    if (isset($_GET['e_date'])) {
        $e_date = date('Y-m-d', strtotime($_GET['e_date']));
    } else {
        $e_date = date('Y-m-d');
    }

    /**********************************
     * BEGIN Data form excel download form
     * ******************************** */
    if (isset($_GET['L_id'])) {
        $excel_l_id = $_GET['L_id'];
    } else {
        $excel_l_id = '';
    }

    if (isset($_GET['lead_company'])) {
        $excel_lead_company = $_GET['lead_company'];
    } else {
        $excel_lead_company = '%%';
    }

    if (isset($_GET['product'])) {                                                                           
        $excel_product = $_GET['product'];
    } else {
        $excel_product = '%%';
    }

    if (isset($_GET['status'])) {
        $excel_status = $_GET['status'];
    } else {
        $excel_status = '%%';
    }

    if (isset($_GET['s_date'])) {
        $excel_s_date = $s_date;
    } else {
        $excel_s_date = $s_date; //'';
    }

    if (isset($_GET['e_date'])) {
        $excel_e_date = $e_date;
    } else {
        $excel_e_date = date("Y-m-d");
    }

    /*     * ********************************
     * END Data form excel download form
     * ******************************** */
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
		<section class="content-bar">
			<ol class="breadcrumb">

			<?php
				if ($_SESSION['product_type'] == 'ERP') {
				        ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
												<li><a href="index.php">Marketing & Sales</a></li>                                                       
																<li><a href="lead.php?p=1">Manage All Leads</a></li>
												<li class="active">Pending Follow ups</li><?php
				} else {
				        ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
												<li><a href="lead.php?p=1">Manage All Leads</a></li>
												<li class="active">Pending Follow ups</li><?php
				}
    		?>


			</ol>
		</section>
		<section class="content-header">
			<h1>Facebook Posts, Comments, and Leads</h1>
			

		</section>
		<!-- BEGIN TAB SECTION-->

	<!--
		<section class="tab-sec">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
						<ul class="nav nav-tabs">
							<li class="active">
								<a href="lead.php?p=1">View All Lead</a>
							</li>
							<li class="">
								<a href="lead_mis.php?p=1">View Miss Call Lead</a>
							</li>
							<li class="">
								<a href="lead_add.php">Add New Lead</a>
							</li>
							<li class="">
								<a href="lead_assign.php?p=1">Assign Lead</a>
							</li>
							<li class="">
								<a href="quotation_list.php?p=1">View Quotation</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</section>
		<! --END TAB SECTION-->


		<!-- BEGIN TAB INFO-->
		<section class="tab-info">
			<div class="container-fluid">


    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .section {
            margin-bottom: 20px;
        }
        .comment, .lead {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    
    <div class="section">
        <h2>Get Posts</h2>
        <div>
            <label for="pageId">Page ID:</label>
            <input type="text" value="422974908075161" id="pageId">
        </div>
        <button onclick="getPosts()">Get Posts</button>
        <div id="posts"></div>
    </div>
    
    <div class="section">
        <h2>Get Comments</h2>
        <div>
            <label for="postId">Post ID:</label>
            <select id="postId"></select>
        </div>
        <button onclick="getComments()">Get Comments</button>
        <div id="comments"></div>
    </div>

  

    <script>
        async function getPosts() {                    
            const accessToken = 'EAAQ5Qp5y1UQBO9VIrUwMrWvyeSJv9HiugijZB3wo9r21VLdIdm5yDgXFBDvmePuBsWRjgfvMIhcSkc8iGYU6iBenW8ibWECfqUmk5L7QAzjtNPLgAn1ZBT6JHZBIncBZAHLVkzOTUJlVeXbHWZAl0LlX6qvT2QVW3LFnBR6ZAen5LDJIyGSasu4qJdCnTOZA4gKMM4UnbAnWIH0aBoXbfl6f3aLUAZDZD'; // Replace with your actual access token
            // const accessToken = 'EAAznV1KNvesBOz3OTfPjZCrqaVtdMzfejm6yEf9zcbjWnJLBw9nxa28Kl4Kg3O2g5KQBdWZBurQREUaE85kGRLJ8aMeY8ZAZBUAjZCd8ZAFte7mu0kTKQlB54aH1vzemKhcnIjVvNmFcazZBNQQNPrXC1J2ZABZAnqlbjQZAqihiFCTbhh1Qxikks5ndF7wJUYi8iZBpSSMWSy2Yo0BMswd'; // Replace with your actual access token
            const pageId = document.getElementById('pageId').value;
            const url = `https://graph.facebook.com/v12.0/${pageId}/posts?access_token=${accessToken}`;

            try {
                const response = await fetch(url);     
                const data = await response.json();   

                const postsContainer = document.getElementById('posts');
                postsContainer.innerHTML = ''; // Clear previous posts
                const postIdSelect = document.getElementById('postId'); 
                postIdSelect.innerHTML = ''; // Clear previous post IDs

                if (data.data && data.data.length > 0) {
                    data.data.forEach(post => {
                        const postDiv = document.createElement('div');
                        postDiv.className = 'post';
                        postDiv.innerHTML = `
                            <p><strong>Post ID:</strong> ${post.id}</p>
                            <p><strong>Post Message:</strong> ${post.message || 'No message'}</p> 
                        `;
                        postsContainer.appendChild(postDiv);

                        const option = document.createElement('option');
                        option.value = post.id;
                        option.text = post.id;
                        postIdSelect.appendChild(option);
                    });
                } else {
                    postsContainer.innerHTML = '<p>No posts found.</p>';   
                }
            } catch (error) {  
                console.error('Error fetching posts:', error);
                document.getElementById('posts').innerHTML = '<p>Error fetching posts. Check console for details.</p>';
            }
        }

        async function getComments() {
            const accessToken = 'EAAQ5Qp5y1UQBO9VIrUwMrWvyeSJv9HiugijZB3wo9r21VLdIdm5yDgXFBDvmePuBsWRjgfvMIhcSkc8iGYU6iBenW8ibWECfqUmk5L7QAzjtNPLgAn1ZBT6JHZBIncBZAHLVkzOTUJlVeXbHWZAl0LlX6qvT2QVW3LFnBR6ZAen5LDJIyGSasu4qJdCnTOZA4gKMM4UnbAnWIH0aBoXbfl6f3aLUAZDZD'; // Replace with your actual access token
            const postId = document.getElementById('postId').value;
            const url = `https://graph.facebook.com/v12.0/${postId}/comments?access_token=${accessToken}`;

            try {
                const response = await fetch(url); 
                const data = await response.json();


                console.log("comment",data);

                const commentsContainer = document.getElementById('comments');
                commentsContainer.innerHTML = ''; // Clear previous comments

                if (data.data && data.data.length > 0) { 
                    data.data.forEach(comment => {
                        const commentDiv = document.createElement('div');
                        commentDiv.className = 'comment';
                        commentDiv.innerHTML = `
                            <p><strong>Comment ID:</strong> ${comment.id}</p>
                            <p><strong>Comment Message:</strong> ${comment.message}</p>
                        `;
                        commentsContainer.appendChild(commentDiv);
                    });
                } else {
                    commentsContainer.innerHTML = '<p>No comments found.</p>';
                }
            } catch (error) {
                console.error('Error fetching comments:', error);
                document.getElementById('comments').innerHTML = '<p>Error fetching comments. Check console for details.</p>';
            }
        }

        async function getLeads() {
            const accessToken = 'EAAQ5Qp5y1UQBO9VIrUwMrWvyeSJv9HiugijZB3wo9r21VLdIdm5yDgXFBDvmePuBsWRjgfvMIhcSkc8iGYU6iBenW8ibWECfqUmk5L7QAzjtNPLgAn1ZBT6JHZBIncBZAHLVkzOTUJlVeXbHWZAl0LlX6qvT2QVW3LFnBR6ZAen5LDJIyGSasu4qJdCnTOZA4gKMM4UnbAnWIH0aBoXbfl6f3aLUAZDZD'; // Replace with your actual access token
            const formId = document.getElementById('formId').value;
            const url = `https://graph.facebook.com/v12.0/${formId}/leads?access_token=${accessToken}`;

            try {
                const response = await fetch(url);
                const data = await response.json();

                const leadsContainer = document.getElementById('leads');
                leadsContainer.innerHTML = ''; // Clear previous leads

                if (data.data && data.data.length > 0) {
                    data.data.forEach(lead => {
                        const leadDiv = document.createElement('div');
                        leadDiv.className = 'lead';
                        leadDiv.innerHTML = `
                            <p><strong>Lead ID:</strong> ${lead.id}</p>
                            <p><strong>Lead Data:</strong> ${JSON.stringify(lead.field_data)}</p>
                        `;
                        leadsContainer.appendChild(leadDiv);
                    });
                } else {
                    leadsContainer.innerHTML = '<p>No leads found.</p>';
                }
            } catch (error) {
                console.error('Error fetching leads:', error);
                document.getElementById('leads').innerHTML = '<p>Error fetching leads. Check console for details.</p>';
            }
        }
    </script>
</body>
</html>

			

		</section>
		<!--END TAB INFO-->

	</div>
	<!-- End : Your page Content -->
	<?php include_once "footer.php";?>
	<script src="js/leadScript.js"></script>  <!------------View All Leads Page Script ------------>

	<script>

	//Script for selecting one check box at a time
		$(document).ready(function () {
			$('input.example').on('change', function () {
				$('input.example').not(this).prop('checked', false);
			});
		});
	</script>

<!--    <script type="text/javascript">
		window.onload = function ()
		{
			// The plain javascript api is very similar to the jquery version with some exceptions.
			// There is no chaining like in the jquery api. So when you create a instance it
			// will return all methods and properties.
			//
			var $scrollbar = document.getElementById("scrollbar1")
					, scrollbar = tinyscrollbar($scrollbar)
					;

			// You can now call methods liks scrollbar.update() or scrollbar.contentPosition

			// Here is a example how you can bind the move event to the scrollbar container.
			//
			$scrollbar.addEventListener("move", function ()
			{
				console.log(scrollbar.contentPosition);
			}, false);
		}
	</script>-->
	<?php
} //end of check login if condition
?>


<script type="text/javascript">
    function click_to_call(caller_no, calling_no){
        $.ajax({
        url: "https://app.callerdesk.io/api/click_to_call_v2?calling_party_a="+caller_no+"&calling_party_b="+calling_no+"&deskphone=<?=$deskphone;?>&authcode=<?=$authcode;?>&call_from_did=1",
        type: "GET",
        success: function (response) {
            alert(response);
        },
      });
    }
</script>