<?php

$challenge = $_REQUEST['hub_challenge'];
$verify_token = $_REQUEST['hub_verify_token'];
if ($verify_token === 'abc123') {
echo $challenge;
}

$input = json_decode(file_get_contents('php://input'), true);
error_log(print_r($input, true));

?>
<h2>My Platform</h2>

<script>
window.fbAsyncInit = function() {
FB.init({
appId      : '957645168614406',
xfbml      : true,
version    : 'v2.5'
});
};

(function(d, s, id){
var js, fjs = d.getElementsByTagName(s)[0];
if (d.getElementById(id)) {return;}
js = d.createElement(s); js.id = id;
js.src = "//connect.facebook.net/en_US/sdk.js";
fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));

function subscribeApp(page_id, page_access_token) {
console.log('Subscribing page to app! ' + page_id);
FB.api(
'/' + page_id + '/subscribed_apps',
'post',
{access_token: page_access_token},
function(response) {
console.log('Successfully subscribed page', response);
});
}

// Only works after FB.init is called
function myFacebookLogin() {
FB.login(function(response){
console.log('Successfully logged in', response);


    var userAccessToken = response.authResponse.accessToken;



FB.api('/me/accounts', function(response) {
  if (response && !response.error) {
    // Assuming the user is an admin of at least one page
    var pages = response.data;
    FB.api('/me/permissions', 'get', { access_token: userAccessToken }, function(permissionsResponse) {
  if (permissionsResponse && !permissionsResponse.error) {
    console.log("User Permissions: ", permissionsResponse);
  } else {
    console.error(permissionsResponse.error);
  }
});


    
    if (pages.length > 0) {
      var pageAccessToken = pages[0].access_token; // Using the first page's access token
      var pageId = pages[0].id;

      // Get lead generation forms for the page
      FB.api('/' + pageId + '/leadgen_forms', 'get', { access_token: pageAccessToken }, function(formsResponse) {
        if (formsResponse && !formsResponse.error) {
          // Assuming you want to get leads from the first form
          var formId = formsResponse.data[0].id;

          // Get leads for the specified form
          FB.api('/' + formId + '/leads', 'get', { access_token: pageAccessToken }, function(leadsResponse) {
            console.log("Leads: ", leadsResponse);
          });
        } else {
          console.error(formsResponse.error);
        }
      });
    } else {
      console.log("User is not an admin of any pages.");
    }
  } else {
    console.error(response.error);
  }


console.log('Successfully retrieved pages', response);
var pages = response.data;

console.log(pages)
var ul = document.getElementById('list');
for (var i = 0, len = pages.length; i < len; i++) {
var page = pages[i];
console.log(page)

var li = document.createElement('li');
var a = document.createElement('a');
a.href = "#";
a.onclick = subscribeApp.bind(this, page.id, page.access_token);
a.innerHTML = page.name;
li.appendChild(a);
ul.appendChild(li);
}
});
}, {scope: 'manage_pages,leads_retrieval'});
}
</script>
<button onclick="myFacebookLogin()">Login with Facebook</button>
<ul id="list"></ul>