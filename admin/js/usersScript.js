
//############################### start: Add Service function formValidJson() ##########################
//************************************
function isValidEmail(emailText) {
    var pattern = new RegExp(/^((([a-z]|\d|[!#\$%&'\*\+\-\/=\?\^_`{\|}~]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])+(\.([a-z]|\d|[!#\$%&'\*\+\-\/=\?\^_`{\|}~]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])+)*)|((\x22)((((\x20|\x09)*(\x0d\x0a))?(\x20|\x09)+)?(([\x01-\x08\x0b\x0c\x0e-\x1f\x7f]|\x21|[\x23-\x5b]|[\x5d-\x7e]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(\\([\x01-\x09\x0b\x0c\x0d-\x7f]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]))))*(((\x20|\x09)*(\x0d\x0a))?(\x20|\x09)+)?(\x22)))@((([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.)+(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.?$/i);
    return pattern.test(emailText);
};

function isValidMobile(mobileText) {
    var pattern = new RegExp(/^(?:(?:\+|0{0,2})91(\s*[\-]\s*)?|[0]?)?[789]\d{9}$/); //new RegExp(/^[789]\d{9}$/); 
    return pattern.test(mobileText);
};
//************************************


//________________________________________________________________________________
//____________________________End : Add Service function formValidJson()__________




//############################### start: Add Service function formValidJson() ##########################

var url = 'getAjax_users.php';  // universal usr being called for ADD/UPDATE/DELETE
function formValidJson(){
	// username			span_username
	// contact			span_contact 
	// userid			span_userid 
	// useremail		span_email 
	// manager_level	span_level 
	// manager			span_manager 
	// newpsw			span_newpsw
	
	var formName = "form#addUser";
		
	 
			//---Capturing Form Data ---------------------
			rem_username          = $("#username").val(); // --- customer id 
			rem_contact           = $("#contact").val();
			rem_userid            = $("#userid").val();
			rem_useremail         = $("#useremail").val();
			rem_manager_level     = $("select#manager_level").val();
			rem_manager           = $("select#manager").val();
			rem_newpsw            = $("#newpsw").val();
			rem_department           = $("#department").val();
			//alert(rem_manager_level);
			
			var error = new Array();			
			//-------------------------- usermail validation
			if(rem_username == ""  )
			{						
				$('#span_username').show().html("Required !");		error['username'] = true;
			}
			else{
				$('#span_username').html("");
				$('#span_username').hide();							error['username'] = false;
			}
			//-------------------------- contact validation	
			if(rem_contact == ""  )
			{					
				$('#span_contact').show().html("Required !");		error['contact'] = true;
			}
			else if(rem_contact != ""){
				if(!isValidMobile(rem_contact)){
					$('#span_contact').html("");
					$('#span_contact').show().html("Invalid Mobile");			error['contact'] = true;
				}
				else{
					$('#span_contact').html("");
					$('#span_contact').hide();					error['contact'] = false;
				}
			}
			//-------------------------- userid validation
			if(rem_userid == ""  )
			{						
				$('#span_userid').show().html("Required !");		error['userid'] = true;
			}
			else{
				$('#span_userid').html("");
				$('#span_userid').hide();							error['userid'] = false;
			}
			//-------------------------- useremail validation
			if(rem_useremail == "")
			{						
				$('#span_email').show().html("Required !");			error['email'] = true;
			}
			else if(rem_useremail != ""){
				if(!isValidEmail(rem_useremail)){
					$('#span_email').show().html("Invalid email");			error['email'] = true;
				}
				else{
					$('#span_email').html("");
					$('#span_email').hide();					error['email'] = false;
				}
			}
			
			//-------------------------- Manager Level validation
			if(rem_manager_level == ""  )
			{						///-------------------------- Manager Level validation
			
				$('#span_level').show().html("Required !");		  error['level']  = true;
			}
			else{
			
				$('#span_level').html("");
				$('#span_level').hide();						  error['level'] = false;
			}
			//-------------------------- manager validation
			if(rem_manager == ""  )
			{						
				$('#span_manager').show().html("Required !");		error['manager'] = true;
			}
			else{
				$('#span_manager').html("");
				$('#span_manager').hide();							error['manager'] = false;
			}
			//-------------------------- Department  validation
			if(rem_department == ""  )
			{						
				$('#span_department').show().html("Required !");		error['department'] = true;
			}
			else{
				$('#span_department').html("");
				$('#span_department').hide();							
                                error['department'] = false;
			}
			//-------------------------- password validation
			if(rem_newpsw == "")
			{				    	
				$('#span_newpsw').show().html("Required !");		error['password'] = true;
			}
			else if(rem_newpsw != ""){
				psw_length = rem_newpsw.length;  //--Password Length
				if(psw_length < 4){
					$('#span_newpsw').show().html("Atleast 4 characters !"); error['password'] = true;
				}
				else{
				$('#span_newpsw').html("");
				$('#span_newpsw').hide();							error['password'] = false;
				}
			}
			
			if(error['username'] != true && error['contact'] != true && error['userid'] != true && error['email'] != true && error['level'] != true && error['manager'] != true && error['password'] != true  ){
//			alert("|| All right ||");
			
				$.ajax({
				   type: "POST",
				   url: url,
				   async: false,
				   data: {datafor:'userInsert',username : rem_username, department : rem_department, contact : rem_contact, userid: rem_userid, email : rem_useremail, level : rem_manager_level , manager: rem_manager , psw: rem_newpsw, },                     
				   dataType: "json",
				   success: function(mdata)
				    {             
//						alert(mdata.length+''+rem_department);
//						alert("query"+mdata);
						
						// form userid validation---------------------
						
						if(mdata[0] == 1){		
							$('#span_userid').show().html("User ID already exists !");							
						}
						//---- FORM SUBMISSION----------------					
						if( mdata[0] == 2) {
							$('#span_userid').html("");
							$('#span_userid').hide();
							$('reset').click(); 
							alert("User ("+ rem_username +") successfully added.")
							//$('reset').click(); 
							formName = "form#addUser"; 
							window.location = "users.php?p=1"; 
							
						}
						
						
						
				    }
				}); 
			}
			
	

}
//_______________________________________________________________________________
//____________________________End : Add Service function formValidJson()__________






//############################### start: Add Service function validateReg() ##########################
//----here idzzz : cusRes;cmpny_name;cmpny_userid;cmpny_contact;cmpny_email;cmpny_address;
function validateReg()
    {   
	  //------------------- All idz ---------------  
	  formName = "form#cusRes"; name = "input#cmpny_name";userid = "input#cmpny_userid";
	  contact = "input#cmpny_name";email = "input#cmpny_email";address = "input#cmpny_address";
	  //--------------------------------------
			//---Capturing Edited Data ---------------------
			rem_name    = $(name).val(); // --- customer id 
			  rem_userid   = $(userid).val();
				rem_contact = $(contact).val();
			   rem_email   = $(email).val();
		    rem_address    = $(address).val();
		 //-------End ----------------------------
		alert(rem_name);
		 //-------- AJAX CALL TO UPDATE DADTABASE ----------------------------

			$.ajax({
			  url: url,
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'cusAdd',name : rem_name,userid:rem_userid, contact: rem_contact, email: rem_email,address :  rem_address, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				if(data)
				{
					//row.remove();  // -------Row delete
					alert(data);
				}
				
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   }); 

		 //----------------End -------------------------------
	}
//________________________________________________________________________________
//____________________________End : Add Service function validateReg()__________



//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++	
//+++++++++++++++++++++++++++++++++++ Editable FUNCTION ++++++++++++++++++++++++++++++++++++++++++++++++++	
	
	rem_name    = "";   rem_userid   = "";rem_contact =""; rem_email   = "";  rem_address    = "";
//---Row Started for 1. // S No. // username // right** //  reporting manger** // userid // password** // contact** // email** // depart // status // delete / 
var rem_value = "";
//------------ function "editable()" starts here -------------------- cust_id // userid // mobile //email
 function editable(rowid,btnName) {
  colid = rowid;
  rowid = "row"+ rowid ;  //----- proper row id
  row = $("#"+rowid);
  cancelBtn = "#cancel"+ colid ;  //----- cancel button name
  deleteBtn = "#delbtn"+ colid ;  //----- delete button name
  
    proper_colname1  =  "#usersno"+colid;    //----- user sno  --
    proper_colname2  =  "input#"+"rights"+colid ;    //----- user right --
    proper_colname3  =  "input#"+"manager"+colid ;   //----- user manager --
    proper_colname4  =  "td#userid"+colid ;  //----- user userid --
    proper_colname5  =  "input#"+"password"+colid ;  //----- user password --
    proper_colname6  =  "input#"+"mobile"+colid ;    //----- user contact --
    proper_colname7  =  "input#"+"email"+colid ;    //----- user email --
     //**************** saving Data in to variables *****************
	
    //rem_serviceid = row.children(proper_colname1).text();   //---- service id : it is used for td value
   // rem_service   = row.children(proper_colname2).text();   //---- service name
    rem_usersno  = $(proper_colname1).html();  				 //---- user usersno not to be edited
    rem_rights   = $(proper_colname2).val();   				 //---- user rights** not to be edited  **
    rem_manager  = $(proper_colname3).val();   				 //---- user manager** not to be edited  **
    rem_userid  = row.children(proper_colname4).text();		 //---- user userid not to be edited  
    rem_password = $(proper_colname5).val();   				 //---- user password** not to be edited **
    rem_mobile   = $(proper_colname6).val();   				 //---- user mobile** not to be edited  **
    rem_email    = $(proper_colname7).val();   				 //---- user email** not to be edited  **

    var btnavlue = $( "#"+btnName).val();
    if(btnavlue == "Edit") //-------------- Checking Edit Button exists
    {
      var row = $("#"+rowid);
      row.find('input:text').removeAttr('readonly');
      $("#"+btnName).attr('value','Save');
      $("#"+btnName).html('<i class="fa fa-save"></i>');
      row.find('input:text').css("color","#555").css("background-color", "#fff").css("height", "29px").css("border","1px solid rgb(0,0,0,0.15)").css("outline","grey dashed thin");
      row.find(deleteBtn).hide();
      row.find(cancelBtn).show();
    }
    else				  
    {
		//-------------- IF SAVE BUTTON IS CLICKED ... again capturing the last edited value
		//------- UPDATING DATA AFTER CLICK ON SAVE BUTTON----------userid // password /mobile //email
			usersno  = $(proper_colname1).html();  				 //---- user usersno not to be edited
		    rights   = $(proper_colname2).val();   				 //---- user rights** not to be edited  **
			manager  = $(proper_colname3).val();   				 //---- user manager** not to be edited  **
			userid   = row.children(proper_colname4).text();		 //---- user userid not to be edited  
			psw		 = $(proper_colname5).val();   				 //---- user password** not to be edited **
			mobile   = $(proper_colname6).val();   				 //---- user mobile** not to be edited  **
			email    = $(proper_colname7).val();   				 //---- user email** not to be edited  **
			
				if( rights =='User')    //---if right is user => showing "User"
				{
					verifying_rights='user';
				}
				else if (rights =='Admin')  //---if right is admin_right => showing "Admin"
				{
					verifying_rights='admin_right';
				}
		//-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
			alert(usersno,"you should provide select option for rights,level and reporting manager");
			$.ajax({
			  url: url,
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'rowupdate',usersno : usersno, rights : verifying_rights, manager : manager , userid: userid, psw: psw,mobile: mobile,email: email, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				alert(data);
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   });  
		//-------------------------------------------------------
	  //--------IF CANCEL BUTTON BEING CLICKED	
      var row = $("#"+rowid);
      row.find('input:text').attr( "readonly", "readonly" );
      $("#"+btnName).attr('value','Edit');
      $("#"+btnName).html('<i class="fa fa-pencil"></i>');
      row.find('input:text').css("border","0px").css("color","Black").css("padding","0px").css("outline","");
      row.find(cancelBtn).hide();
	  row.find(deleteBtn).show();
      //$(proper_colname4).val("===============");
    }

}

//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
	  //--------IF CANCEL BUTTON BEING CLICKED	
function rowCancel(rowid,btnName)
    {   //-------------- for cancel Button
      colid = rowid;
      rowid = "row"+ rowid ;
      var row = $("#"+rowid);
      row.find('input:text').removeAttr('readonly');
      row.find('input:text').attr( "readonly", "readonly" );
      $("#"+btnName).attr('value','Edit');
      $("#"+btnName).html('<i class="fa fa-pencil"></i>');
      row.find('input:text').css("border","0px").css("color","Black").css("padding","0px").css("outline","");
      row.find(cancelBtn).hide();
      row.find(deleteBtn).show();
      //------ AFTER PRESSING CANCEL  : EXISTED REMARK
	  $(proper_colname2).val(rem_rights);
        $(proper_colname3).val(rem_manager);
         $(proper_colname5).val(rem_password);
          $(proper_colname6).val(rem_mobile);
           $(proper_colname7).val(rem_email);
   
    }
	//------------ function "delbtn()" starts here --------------------userid // password /mobile //email
function delbtn(rowid,btnName)
    {   //-------------- for cancel Button
		colid = rowid;
		rowid = "row"+ rowid ;  //----- proper row id
		row = $("#"+rowid);
		//alert("row No "+colid+" is to deleted ");
		//cancelBtn = "#cancel"+ colid ;  //----- cancel button name
		deleteBtn = "#delbtn"+ colid ;  //----- delete button name

		proper_colname1  =  "#usersno"+colid;    //----- user sno  --
		proper_colname2  =  "input#"+"rights"+colid ;    //----- user right --
		proper_colname3  =  "input#"+"manager"+colid ;   //----- user manager --
		proper_colname4  =  "td#userid"+colid ;  //----- user userid --
		proper_colname5  =  "input#"+"password"+colid ;  //----- user password --
		proper_colname6  =  "input#"+"mobile"+colid ;    //----- user contact --
		proper_colname7  =  "input#"+"email"+colid ;    //----- user email --
		  
	    var yesnoRes = confirm("are you sure to delete");
	    if(yesnoRes)
	    {
		  //alert(" You Choosed to delete : " + yesnoRes);
			 //**************** saving Data in to variables *****************
			
			usersno  = $(proper_colname1).html();  				 //---- user usersno not to be edited
			rights   = $(proper_colname2).val();   				 //---- user rights** not to be edited  **
			manager  = $(proper_colname3).val();   				 //---- user manager** not to be edited  **
			userid   =  row.children(proper_colname4).text();		 //---- user userid not to be edited  
			psw 	 = $(proper_colname5).val();   				 //---- user password** not to be edited **
			mobile   = $(proper_colname6).val();   				 //---- user mobile** not to be edited  **
			email    = $(proper_colname7).val();   				 //---- user email** not to be edited  **
			//alert("user sno is "+usersno);
			
			    if( rights =='User')    //---if right is user => showing "User"
				{
					verifying_rights='user';
				}
				else if (rights =='Admin')  //---if right is admin_right => showing "Admin"
				{
					verifying_rights='admin_right';
				} 
		    //-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
		
			$.ajax({
			  url: url,
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'rowdelete',usersno : usersno, rights : verifying_rights, manager : manager , userid: userid, psw: psw,mobile: mobile,email: email, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				if(data)
				{
					row.remove();  // -------Row delete
					alert(data);
				}
				
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   }); 
			
		 //----------------End -------------------------------
	    }


    }
