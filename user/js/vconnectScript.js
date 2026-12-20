
	
	
//#########################################  USABLE FUNCTION ###################################################################


	function validateLevel(leadstatus){
		statusid    = $("select#"+leadstatus);
		statusValue = $("select#"+leadstatus).val();
		//----- CHECKING IF NO ONE CKECKBOX IS SELECED ---------------
		var errorXY = "";
		
		var checked = $('#leveltable tbody tr input:checked').length > 0;
		if (!checked){
				$('#span_leadcheck').show("3000"); errorXY = true;
		}
		else
		{
			$('#span_leadcheck').hide("6000");   errorXY = false;
		
			if(statusValue){
				$('#span_leadlevel').hide("6000");
				var tableId = "table#tableName tr td ";
				var favorite = [];
				$.each($("input[name='leadlevel']:checked"), function(){            
					favorite.push($(this).val());
				});
				countbox = favorite.length;
				var i = 1;
				var occurs = [];
				while(i <= countbox)
				{
					var j = i;
					occurs[i] = favorite[j-1];
					i++;
				}
				//**************AJAX CALL---------------------------
				//alert(occurs[1]);
				 $.ajax({
				  url: url,
				  type : 'POST', //the way you want to send datas to your URL
				  data: {datafor:'leadUpdate',usersno :occurs, user_type : statusValue, },                     
				  success : function(leveldata)
				  {                  
					if(leveldata)
					{
						alert(leveldata);
						window.location = "user_security.php?p=1&tab=2"; 
						//$("a#leadmanagerTab").click();
					}
				  }
				}); 
			
			}
			else{
				$('#span_leadlevel').show("3000");
				statusid.focus() ;
			}
		}
		
	}

	
	
	//________________________________________START___________________________________
	//____________________________ COMMON FUNCTION & VARIABLES________________________
	var url = 'getAjax_vconnect.php';  // universal usr being called for ADD/UPDATE/DELETE
	
	function isValidEmail(emailText) { //-- email verification function
    var pattern = new RegExp(/^((([a-z]|\d|[!#\$%&'\*\+\-\/=\?\^_`{\|}~]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])+(\.([a-z]|\d|[!#\$%&'\*\+\-\/=\?\^_`{\|}~]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])+)*)|((\x22)((((\x20|\x09)*(\x0d\x0a))?(\x20|\x09)+)?(([\x01-\x08\x0b\x0c\x0e-\x1f\x7f]|\x21|[\x23-\x5b]|[\x5d-\x7e]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(\\([\x01-\x09\x0b\x0c\x0d-\x7f]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]))))*(((\x20|\x09)*(\x0d\x0a))?(\x20|\x09)+)?(\x22)))@((([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.)+(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.?$/i);
    return pattern.test(emailText);
	};

	function isValidMobile(mobileText) {//-- Mobile verification function
    var pattern = new RegExp(/^(?:(?:\+|0{0,2})91(\s*[\-]\s*)?|[0]?)?[789]\d{9}$/); //new RegExp(/^[789]\d{9}$/); 
    return pattern.test(mobileText);
	};
	//________________________________________________________________________________
	//____________________________End : Add Service function formValidJson()__________
		
	
		
		
	//*******************************************************************************************
	//####################################### SEND EMAIL PAGE ###################################
	//*******************************************************************************************
		
	//****************************************
	//	function for update user security    *
	//****************************************
	
	function sendEmail(){
		//emailCustomers //emailEmail //emailSubject //emailmessage
		cusid     	   = $("select#emailCustomers");
		cusValue       = cusid.val();				// Customer
		emailid        = $("input#emailEmail");
		emailValue 	   = emailid.val();				// Email
		subjectid      = $("input#emailSubject");
		subjectValue   = subjectid.val();			// Subject
		messageid      = $("#emailmessage");
		messageValue = CKEDITOR.instances.emailmessage.getData(); // Message
		
		//alert(cusValue+" "+emailValue+" "+subjectValue+" "+messageValue);
		var seterror = new Array();
		//-- Customer Validation
		if(!cusValue){
			$('#span_email_customer').show().text("Required !");	   seterror[1] = true;
		}
		else{
			$('#span_email_customer').text("").hide();            	   seterror[1] = false;
		}
		
		//-- Email Validation
		if(emailValue == "")
		{						
			$('#span_email_email').show().html("Required !");			seterror[2] = true;
		}
		else if(emailValue != ""){
			if(!isValidEmail(emailValue)){
				$('#span_email_email').show().html("Invalid email");	seterror[2] = true;
			}
			else{
				$('#span_email_email').html("").hide();				    seterror[2] = false; 
			}
		}
		
		//-- Subject Validation
		if(!subjectValue || subjectValue == " "){
			$('#span_email_subject').show().text("Required !");	        seterror[3] = true;
		}
		else{
			$('#span_email_subject').text("").hide();            		 seterror[3] = false;
		}
		
		//-- Message Validation
		if(!messageValue){
			$('#span_email_message').show().text("Required !");	        seterror[4] = true;
		}
		else{
			$('#span_email_message').text("").hide();            		seterror[4] = false;
		}
		
		//---- AJAX CALLING ----
		if(seterror['1'] != true && seterror['2'] != true && seterror['3'] != true && seterror['4'] != true ) {
			//alert("All Right !");
			
			//-------- AJAX CALL TO SEND EMAIL  ----------------------------
			    
				$.ajax({
				   type: "POST",
				   url: url,
				   async: true,
				   data: {datafor:'send_email',customer :cusValue, email :emailValue, subject :subjectValue, emailMsg :messageValue, },                     
				   dataType: "json",
				   success: function(sedata)
				    {             
						//alert(sedata.length);
						
						if(sedata[0] == 1){		
							alert("Your Email Setting for vconnect is Deactivated, Please contact USM Support.");							
						}
					
						if(sedata[0] == 2){		
							alert("Your Email Setting for vconnect is Deactivated, Please activate it first then try again.");							
							window.location = "edit_profile.php"; 
						}
						
						//---- FORM SUBMISSION----------------					
						if( sedata[0] == 3) {
							alert("Your Email sent successfully."); 
							window.location = "vconnect.php"; 
						}
					
				    }
				});
		 //----------------End -------------------------------
			
			
		}
	
	}
	
	function paymentAlert(){
		//paymentCustomers //paymentServices
		payCusid     	   = $("select#paymentCustomers");
		payCusValue           = payCusid.val();				// Customer
		serviceid          = $("select#paymentServices");
		serviceValue       = serviceid.val();			// Services
		//messageValue = CKEDITOR.instances.emailmessage.getData(); // Message
		
		//alert(payCusValue+" "+serviceValue);
		var seterror = new Array();
		//-- Customer Validation
		if(!payCusValue){
			$('#span_paymentCustomers').show().text("Required !");	       seterror[9] = true;
		}
		else{
			$('#span_paymentCustomers').text("").hide();            	   seterror[9] = false;
		}
		
		//-- Services Validation
		if(!serviceValue){
			$('#span_paymentServices').show().text("Required !");	       seterror[10] = true;
		}
		else{
			$('#span_paymentServices').text("").hide();            		   seterror[10] = false;
		}
		
		//---- AJAX CALLING ----
		if(seterror['9'] != true && seterror['10'] != true ) {
			//alert("All Right !");
			
			//-------- AJAX CALL TO SEND EMAIL  ----------------------------payCusValue serviceValue
			   
				$.ajax({
				   type: "POST",
				   url: url,
				   async: true,
				   data: {datafor:'payment_alert',customer :payCusValue, services :serviceValue, },                     
				   dataType: "json",
				   success: function(padata)
				    {             
						//alert(sedata.length);						
						if(padata[0] == 1){		
							alert("Your SMS Setting for vconnect is Deactivated, Please contact USM Support.");							
						}
					
						if(padata[0] == 2){		
							alert("Your SMS Setting for vconnect is Deactivated, Please activate it first then try again.");							
							window.location = "edit_profile.php"; 
						}
						
						//---- FORM SUBMISSION----------------					
						if( padata[0] == 3) {
							alert("Your SMS sent successfully."); 
							window.location = "vconnect.php"; 
						}
					
				    }
				});
			//----------------End -------------------------------
			
			
		}
	
	}
	
	function othersms(){
		//osCustomers : span_osCustomers  //osMessage:span_osMessage
		osCusid     	   = $("select#osCustomers");
		osCusValue           = osCusid.val();				// Customer
		//serviceid          = $("select#paymentServices");
		//serviceValue       = serviceid.val();			// Services
		osMsgValue = CKEDITOR.instances.osMessage.getData(); // Message
		
		//alert(payCusValue+" "+serviceValue);
		var seterror = new Array();
		//-- Customer Validation
		if(!osCusValue){
			$('#span_osCustomers').show().text("Required !");	       seterror[55] = true;
		}
		else{
			$('#span_osCustomers').text("").hide();            	       seterror[55] = false;
		}
		
		//-- Services Validation
		if(!osMsgValue){
			$('#span_osMessage').show().text("Required !");	           seterror[56] = true;
		}
		else{
			$('#span_osMessage').text("").hide();            		   seterror[56] = false;
		}
		
		//---- AJAX CALLING ----
		if(seterror['55'] != true && seterror['56'] != true ) {
			alert("All Right !");
			
			//-------- AJAX CALL TO SEND EMAIL  ----------------------------osCustomers osMessage
			  
				$.ajax({
				   type: "POST",
				   url: 'getAjax_vconnect.php',
				   async: false,
				   data: {datafor:'other_sms',customer :osCustomers, message :osMessage, },                     
				   dataType: "json",
				   success: function(padata)
				    {             
						//alert(sedata.length);						
						if(padata[0] == 1){		
							alert("Your SMS Setting for vconnect is Deactivated, Please contact USM Support.");							
						}
					
						if(padata[0] == 2){		
							alert("Your SMS Setting for vconnect is Deactivated, Please activate it first then try again.");							
							window.location = "edit_profile.php"; 
						}
						
						//---- FORM SUBMISSION----------------					
						if( padata[0] == 3) {
							alert("Your SMS sent successfully."); 
							window.location = "vconnect.php"; 
						}
					
				    }
				});
				
			//----------------End -------------------------------
			
			
		}
	
	}
	
	
	