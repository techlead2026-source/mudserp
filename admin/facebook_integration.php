<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val == 1)
{
	if (isset($_POST['delete_facebook_account']))
	{
		$facebook_account_sno = (int)$_POST['facebook_account_sno'];

		if ($facebook_account_sno > 0)
		{
			$qry_delete = "
				DELETE FROM facebook_account_details
				WHERE sno = '".$facebook_account_sno."'
				  AND company_id = '".$_SESSION['company_id']."'
			";
			$rs_delete = mysql_query($qry_delete);

			if ($rs_delete)
			{
				print '<script>alert("Facebook account deleted successfully.");</script>';
			}
			else
			{
				print '<script>alert("Facebook account delete failed.");</script>';
			}
		}

		visited($_SERVER['REMOTE_ADDR'], 'Deleted:Facebook Account Details', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

		echo "<script language='javascript'>window.location = 'facebook_integration.php';</script>";
		exit;
	}

	if (isset($_POST['submit']))
	{
		$page_id = $_POST['page_id'];
		$user_id = $_SESSION['user_sno'];

		$qry_exist = "
			SELECT *
			FROM facebook_account_details
			WHERE page_id = '".$page_id."'
			  AND user_id = '".$user_id."'
		";
		$dataExist = mysql_query($qry_exist);
		$info1 = mysql_fetch_assoc($dataExist);

		if (empty($info1))
		{
			$source_insert = "
				INSERT INTO facebook_account_details
				(
					status,
					user_id,
					page_acces_token,
					client_id,
					client_secret,
					page_id,
					company_id,
					company,
					app_id
				)
				VALUES
				(
					'1',
					'".$_SESSION['user_sno']."',
					'".$_POST['Token']."',
					'".$_POST['client_id']."',
					'".$_POST['app_script_id']."',
					'".$_POST['page_id']."',
					'".$_SESSION['company_id']."',
					'".$_SESSION['company']."',
					'".$_POST['app_id']."'
				)
			";
			$rs_source_insert = mysql_query($source_insert);

			print '<script>alert("Data Added Successfully");</script>';
		}
		else
		{
			print '<script>alert("Data Already Saved !");</script>';
		}

		visited($_SERVER['REMOTE_ADDR'], 'Visited:Facebook Details Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

		echo "<script language='javascript'>window.location = 'facebook_integration.php';</script>";
		exit;
	}

	include_once("head.php");
	include_once("header.php");
	include_once("sidebar.php");
?>

<div style="min-height: 903px;" class="content-wrapper">
	<section class="content-header">
		<h1>Facebook Details</h1>
	</section>

	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="portlet box yellow">
					<div class="portlet-title">
						<div class="caption">
							<i class="fa fa-key"></i>
							Facebook Details
						</div>
					</div>

					<div class="portlet-body form">
						<form class="horizontal-form" action="facebook_integration.php" method="post">
							<div class="form-body">
								<div class="row">
									<div class="col-md-6 col-sm-6 col-xs-12">
										<div class="form-group">
											<label class="control-label">
												App Id
												<a href="https://developers.facebook.com/apps/?show_reminder=true" target="_blank">Click here show page id</a>
											</label>
											<div class="input-group">
												<span class="input-group-addon">
													<i class="fa fa-key"></i>
												</span>
												<input type="text" class="form-control" id="app_id" name="app_id" placeholder="Type Your App Id." autocomplete="off" style="font-weight:normal;font-size:12px;">
											</div>
										</div>
									</div>

									<div class="col-md-6 col-sm-6 col-xs-12">
										<div class="form-group">
											<label class="control-label">App Script ID</label>
											<div class="input-group">
												<span class="input-group-addon">
													<i class="fa fa-key"></i>
												</span>
												<input type="text" class="form-control" name="app_script_id" id="app_script_id" placeholder="Type Your App Script ID Here." autocomplete="off" style="font-weight:normal;font-size:12px;">
											</div>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-md-6 col-sm-6 col-xs-12">
										<div class="form-group">
											<label class="control-label">
												User ID
												<a href="https://developers.facebook.com/tools/explorer/" target="_blank">Click Here Show User id</a>
											</label>
											<div class="input-group">
												<span class="input-group-addon">
													<i class="fa fa-key"></i>
												</span>
												<input type="text" class="form-control" name="client_id" id="client_id" placeholder="Type Your User ID Here." autocomplete="off" style="font-weight:normal;font-size:12px;">
											</div>
										</div>
									</div>

									<div class="col-md-6 col-sm-6 col-xs-12">
										<div class="form-group">
											<label class="control-label">Page ID</label>
											<div class="input-group">
												<span class="input-group-addon">
													<i class="fa fa-key"></i>
												</span>
												<input type="text" class="form-control" name="page_id" id="page_id" placeholder="Type Your Page ID Here." autocomplete="off" style="font-weight:normal;font-size:12px;">
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="form-actions">
								<input type="submit" name="submit" id="submit" class="btn btn-primary" value="Submit">
							</div>
						</form>
					</div>
				</div>
			</div>

			<div class="col-md-12 col-sm-12 col-xs-12">
				<div class="portlet box yellow">
					<div class="portlet-title">
						<div class="caption">
							<i class="fa fa-key"></i>
							Saved Facebook Accounts
						</div>
					</div>

					<div class="portlet-body form">
						<table class="table table-bordered">
							<thead>
								<tr>
									<th>Sno</th>
									<th>App ID</th>
									<th>Script ID</th>
									<th>User ID</th>
									<th>Page ID</th>
									<th>Days Left</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$qry_exist = "
									SELECT *
									FROM facebook_account_details
									WHERE company_id = '".$_SESSION['company_id']."'
									ORDER BY sno DESC
								";
								$dataExist = mysql_query($qry_exist);
								$sno = 0;

								while ($info1 = mysql_fetch_assoc($dataExist))
								{
									$sno++;
								?>
									<tr>
										<td style="width: 50px;"><?php echo $sno; ?></td>
										<td style="width: 50px;"><?php echo $info1['app_id']; ?></td>
										<td style="width: 50px;"><?php echo $info1['client_secret']; ?></td>
										<td style="width: 50px;"><?php echo $info1['client_id']; ?></td>
										<td style="width: 50px;"><?php echo $info1['page_id']; ?></td>

										<?php
										$expire_date = $info1['token_genrate_date'];
										$current_time = date('Y-m-d H:i:s');

										if (!empty($expire_date))
										{
											$date1 = new DateTime($expire_date);
											$date2 = new DateTime($current_time);
											$interval = $date1->diff($date2);
										}

										if (!empty($info1['page_acces_token']) && !empty($expire_date))
										{
										?>
											<td style="width: 50px;"><?php echo $interval->format('%a days'); ?> Left</td>
										<?php
										}
										else
										{
										?>
											<td style="width: 50px;">
												<button
													type="button"
													class="btn btn-primary facebook-login-btn"
													data-page-id="<?php echo htmlspecialchars($info1['page_id'], ENT_QUOTES, 'UTF-8'); ?>"
													data-client-secret="<?php echo htmlspecialchars($info1['client_secret'], ENT_QUOTES, 'UTF-8'); ?>"
													data-app-id="<?php echo htmlspecialchars($info1['app_id'], ENT_QUOTES, 'UTF-8'); ?>"
													data-client-id="<?php echo htmlspecialchars($info1['client_id'], ENT_QUOTES, 'UTF-8'); ?>"
												>
													Login
												</button>
											</td>
										<?php 
										}
										?>

										<td style="width: 50px;">
											<form action="facebook_integration.php" method="post" onsubmit="return confirm('Are you sure you want to delete this Facebook account?');" style="margin:0;">
												<input type="hidden" name="facebook_account_sno" value="<?php echo $info1['sno']; ?>">
												<button type="submit" name="delete_facebook_account" value="1" class="btn btn-danger">
													Delete
												</button>
											</form>
										</td>
									</tr>
								<?php
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
var facebookGraphVersion = 'v26.0';
var facebookSdkLoaded = false;
var activeFacebookAppId = '';

window.fbAsyncInit = function() {
	facebookSdkLoaded = true;
};

(function(d, s, id) {
	var js;
	var fjs = d.getElementsByTagName(s)[0];

	if (d.getElementById(id)) {
		return;
	}

	js = d.createElement(s);
	js.id = id;
	js.async = true;
	js.defer = true;
	js.crossOrigin = 'anonymous';
	js.src = 'https://connect.facebook.net/en_US/sdk.js';
	fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));

function initFacebookApp(appId) {
	if (!appId) {
		alert('App ID missing.');
		return false;
	}

	if (typeof FB === 'undefined') {
		alert('Facebook SDK is still loading. Please try again.');
		return false;
	}

	if (activeFacebookAppId != appId) {
		FB.init({
			appId: appId,
			cookie: true,
			xfbml: false,
			version: facebookGraphVersion
		});

		activeFacebookAppId = appId;
	}

	return true;
}

function runAfterFacebookSdkLoad(callback, retryCount) {
	retryCount = retryCount || 0;

	if (typeof FB !== 'undefined') {
		callback();
		return;
	}

	if (retryCount >= 20) {
		alert('Facebook SDK load nahi hua. Page refresh karke dobara try karo.');
		return;
	}

	setTimeout(function() {
		runAfterFacebookSdkLoad(callback, retryCount + 1);
	}, 300);
}

function myFacebookLogin(account) {
	if (!initFacebookApp(account.app_id)) {
		return;
	}

	if (!account.page_id || !account.client_secret) {
		alert('Page ID or App Secret missing.');
		return;
	}

	FB.login(function(loginResponse) {
		if (!loginResponse || !loginResponse.authResponse) {
			alert('Facebook login cancelled or failed.');
			return;
		}

		var shortLivedToken = loginResponse.authResponse.accessToken;

		FB.api('/oauth/access_token', 'GET', {
			grant_type: 'fb_exchange_token',
			client_id: account.app_id,
			client_secret: account.client_secret,
			fb_exchange_token: shortLivedToken
		}, function(tokenResponse) {
			if (!tokenResponse || tokenResponse.error) {
				console.log(tokenResponse);
				alert('Long-lived token generate nahi hua. App ID / App Secret check karo.');
				return;
			}

			var longLivedToken = tokenResponse.access_token;
			getFacebookPageToken(account, longLivedToken);
		});
	}, {
		scope: 'ads_management,ads_read,business_management,pages_manage_ads,pages_read_engagement,pages_show_list,leads_retrieval',
		return_scopes: true
	});
} 

function getFacebookPageToken(account, longLivedToken) {
	FB.api('/me/accounts', 'GET', {
		fields: 'id,name,access_token',
		access_token: longLivedToken
	}, function(pagesResponse) {
		if (!pagesResponse || pagesResponse.error) {
			console.log(pagesResponse);
			alert('Page list fetch nahi hui. Page permission check karo.');
			return;
		}

		var selectedPage = null;
		var pages = pagesResponse.data || [];

		for (var i = 0; i < pages.length; i++) {
			if (String(pages[i].id) == String(account.page_id)) {
				selectedPage = pages[i];
				break;
			}
		}

		if (!selectedPage) {
			alert('Login successful, but selected Page ID is not available in this Facebook account.');
			return;
		}

		saveFacebookToken(account, longLivedToken, selectedPage.access_token, selectedPage.name);
	});
}

function saveFacebookToken(account, longLivedToken, pageAccessToken, pageName) {
	$.ajax({
		url: 'facebook_login_token_save.php',
		type: 'POST',
		data: {
			longLivedToken: longLivedToken,
			pageAccessToken: pageAccessToken,
			page_id: account.page_id,
			page_name: pageName,
			app_id: account.app_id,
			client_id: account.client_id
		},
		success: function(response) {
			alert('Facebook login/token saved successfully.');
			window.location.reload();
		},
		error: function() {
			alert('Token Not updated.');
		}
	});
}

$(document).on('click', '.facebook-login-btn', function() {
	var account = {
		page_id: $(this).attr('data-page-id'),
		client_secret: $(this).attr('data-client-secret'),
		app_id: $(this).attr('data-app-id'),
		client_id: $(this).attr('data-client-id')
	};

	runAfterFacebookSdkLoad(function() {
		myFacebookLogin(account);
	});
});
</script>

<?php
	include_once("footer.php");
}
?>
