<!DOCTYPE html>
<?php
include_once 'chklogin.php';


//                     $qry_total="select * from lead_info where company='" . $_SESSION['company'] . "'";
//                    $data = mysqli_query($conn, $qry_total);
//                    $total_records = mysqli_num_rows($data);

if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:View All Lead Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    /*********************************
     * BEGIN Company wise leadId
     *********************************/

  
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /* ------------- */include_once "head.php"; /* ---------- */
    /* ------------- */include_once "header.php"; /* ---------- */
    /* ------------- */include_once "sidebar.php"; /* ---------- */
    //==============================================================//
  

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
    


<?php

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://graph.facebook.com/v12.0/422974908075161/posts?access_token=EAAQ5Qp5y1UQBO5ZBfcUZAS3vGXWIiEhD3UH684SscQQNVATIo1i1So64BxumbYchXi7JgCa1jPrXmCa34ta8CjkiK78ZBAbwkzlSpbfzOcjr1HSZAAJMohDZAnA1pNMkZAAmtueRyFa9fPmDflXmWo0YHvZAlFXUS9dxQA3VqVY2uFDOB4XKKxtGql7rf8pqScc',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
    'Cookie: ps_l=1; ps_n=1; sb=jsunZbvv_TTyfCHuoajqLTCb'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
$response = json_decode($response);


$res = $response->data[0];


while ($response = $res) {

    $post_id  = $response->id;

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://graph.facebook.com/v12.0/'.$post_id.'/comments?access_token=EAAQ5Qp5y1UQBO5ZBfcUZAS3vGXWIiEhD3UH684SscQQNVATIo1i1So64BxumbYchXi7JgCa1jPrXmCa34ta8CjkiK78ZBAbwkzlSpbfzOcjr1HSZAAJMohDZAnA1pNMkZAAmtueRyFa9fPmDflXmWo0YHvZAlFXUS9dxQA3VqVY2uFDOB4XKKxtGql7rf8pqScc',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
    'Cookie: ps_l=1; ps_n=1; sb=jsunZbvv_TTyfCHuoajqLTCb'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
$response = json_decode($response);
// echo $post_id;
$get_data = $response->data;


foreach ($get_data as $key => $value) {

    $get_comment = $value->message;
    $comment_id = $value->id;

    // print_r($comment_id);

    
    $select_query = "Select sno from lead_info where fb_comment_id = '".$comment_id."' " ;   
    $result = mysql_query($select_query, $db) or die(mysql_error($db));
    $rowre = mysql_fetch_assoc($result);

    if($rowre == '' ){

    $query_insert = "insert into lead_info set remark = '".$get_comment."', fb_comment_id = '".$comment_id."' ,date = '".date('Y-m-d')."', company = '".$_SESSION['company']."' , source = 'Facebook Comment' ";
      $result = mysql_query($query_insert, $db) or die(mysql_error($db));
  }
    // die;
}
// echo $response;

die;

}






?>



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