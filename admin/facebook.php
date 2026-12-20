
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js"></script>

<script>


window.fbAsyncInit = function() {
FB.init({
appId      : '1188858195793220',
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



// Only works after FB.init is called
function myFacebookLogin(page_id,client_secret,app_id) {
  console.log(client_secret)
   FB.getLoginStatus(function(response) {
    if (response.status === 'connected') {
      var accessToken = response.authResponse.accessToken;
      console.log('Access Token:', accessToken);
      
            FB.api('/oauth/access_token', 'get', {
              grant_type: 'fb_exchange_token',
              client_id: '1188858195793220',
              client_secret: client_secret,
              fb_exchange_token: accessToken
            }, function(response) {
              if (!response || response.error) {
                console.error('Error exchanging short-lived token for long-lived token:', response.error);
              } else {
                var longLivedToken = response.access_token;
                console.log('Long-lived access token:', longLivedToken);
                var request = $.ajax({
                  url: "facebook_logn_token_save.php",
                  type: "POST",
                  data: {longLivedToken : longLivedToken,page_id:page_id},
                });
              }
            });

    } else {
      console.log('User not logged in.');
    }
  });

   
FB.login(function(response){

console.log('Successfully logged in', response);


    var userAccessToken = response.authResponse.accessToken;
          var authCode = response.authResponse.signedRequest;
          console.log("authCode",authCode)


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
}, {scope: 'pages_manage_ads,pages_read_engagement,pages_show_list,leads_retrieval'});
}
</script>
