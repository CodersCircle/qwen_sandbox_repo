if ("https:" == location.protocol)
	var protocolPath  = 'https://';
else
	var protocolPath  = 'http://';

if (window.location.hostname == 'localhost') {
	var  path = protocolPath + 'localhost/complaint/';
	var actionPath	= protocolPath + 'localhost/complaint/';
}
else if(window.location.hostname == '192.168.1.6')
{
	var  path = protocolPath + '192.168.1.6/complaint/';
	var actionPath	= protocolPath + '192.168.1.6/complaint/';
}
else {
var  path = protocolPath + window.location.hostname +'/';
	var actionPath	= protocolPath + window.location.hostname + '/';
	}
rnd=Math.random();
//Begin:use name  checking
function checkMobileNumberExist(getmobile_no)
{
		$("#mobile_error").html('');
	$.ajax({
		type: "POST",
		url : actionPath+"AjaxActions.php",
		data: "action=CHECKMOBILENUMBEREXITING&getmobile_no=" + getmobile_no,
		success: function(res){
			if(res==0)
				{
					//$("#opt_div").show();
					//var getdatas	=	res.split('###');
					//$("#check_opt_number").val(getdatas[1]);
				}
			else if(res==0)
				{
					$("#mobile_error").html("Entered mobile number not registered.");
				}
			/*if(res==0)
				{
					$("#mobile_error").html("Entered mobile number not registered.");
					$("#group_name").removeAttr("disabled",true);
					$("#complaint_name").removeAttr("disabled",true);
					$("#remarks").removeAttr("disabled",true);
				}
			else
				{
					var getdatas	=	res.split('###');
					$("#location_val").val(getdatas[0]);
					$("#quarter_val").val(getdatas[1]);
					$("#rank_val").val(getdatas[2]);
					$("#cust_name").val(getdatas[3]);
					
					$("#group_name").removeAttr("disabled",false);
					$("#complaint_name").removeAttr("disabled",false);
					$("#remarks").removeAttr("disabled",false);
				}*/
		}
	});
	return false;
}
function checkMobileNumberExistEdit(getmobile_no)
{
	$("#mobile_error").html('');
	$.ajax({
		type: "POST",
		url : actionPath+"AjaxActions.php",
		data: "action=CHECKMOBILENUMBEREXITINGEDIT&getmobile_no=" + getmobile_no,
		success: function(res){
			if(res!=0)
				{
					$("#opt_div").show();
					var getdatas	=	res.split('###');
					$("#check_opt_number").val(getdatas[1]);
				}
			else if(res==0)
				{
					$("#mobile_error").html("Entered mobile number not registered.");
				}
			
		}
	});
	return false;
}
function checkBookingOTPNumber(getoptnumber)
{
	$("#mobile_error").html('');
	var check_otp_number	=	$("#check_opt_number").val();
	var mobile_number	=	$("#mobile").val()
	if(getoptnumber == check_otp_number)
		{
			$.ajax({
				type: "POST",
				url : actionPath+"AjaxActions.php",
				data: "action=CHECKBOOKINGOPTNUMBER&getmobile_no=" + mobile_number,
				success: function(res){
					
						{
							var getdatas	=	res.split('###');
							$("#location_val").val(getdatas[0]);
							$("#quarter_val").val(getdatas[1]);
							$("#rank_val").val(getdatas[2]);
							$("#cust_name").val(getdatas[3]);
							
							$("#group_name").removeAttr("disabled",false);
							$("#complaint_name").removeAttr("disabled",false);
							$("#remarks").removeAttr("disabled",false);
						}
				}
				});
			 }  else {
			  $("#mobile_error").html("Entered OTP number is invalid.");
		 }
	return false;
}
function checkBookingOTPNumberEdit(getoptnumber)
{
	$("#mobile_error").html('');
	var check_otp_number	=	$("#check_opt_number").val();
	var mobile_number	=	$("#mobile").val()
	if(getoptnumber == check_otp_number)
		{
			$.ajax({
				type: "POST",
				url : actionPath+"AjaxActions.php",
				data: "action=CHECKBOOKINGOPTNUMBEREDIT&getmobile_no=" + mobile_number,
				success: function(res){
					if(res!=0)
						{
							location.href	=	'edit_registration.php?editid='+res;
						}
				}
				});
			 }  else {
			  $("#mobile_error").html("Entered OTP number is invalid.");
		 }
	return false;
}
function loadGroupComplaints(getid,selectedval)
{
	$.ajax({
		type: "POST",
		url : actionPath+"AjaxActions.php",
		data: "action=GETGROUPCOMPLAINTS&groupid=" + getid+"&selectedval="+selectedval,
		success: function(res){
			$("#complaint_name").html(res);
		}
	});
	return false;
}

function checkQuarterAllotedAlready(quarter_no)
	{
		$("#quarters_err").html('');
		var locationval	=	$("#location_name").val();
		$.ajax({
		type: "POST",
		url : actionPath+"AjaxActions.php",
		data: "action=CHECKQUARTERALLOTEDALREADY&locationval=" + locationval+"&quarter_no="+quarter_no,
		success: function(res){
			if(res == 1) {
				$("#quarters_err").html("Selected Location and Quarters already registered.");
				$("#location_name").val('');
				$("#quaters_no").val('');
			} else if(res == 0) {
				$("#quarters_err").html("Selected Location and Quarters already registered. Waiting for approval.");
				$("#location_name").val('');
				$("#quaters_no").val('');
			}
		}
		});
		return false;
	}
function loadLocationQuaters(getid,selectedval)
{
	$('#location_err').html('');
	var otpcomplaint		=	0;
	if(document.getElementById("isOTMcomplaint") && document.getElementById("isOTMcomplaint").checked == true)
		var otpcomplaint		=	1;
	$.ajax({
		type: "POST",
		url : actionPath+"AjaxActions.php",
		data: "action=GETLOCATIONQUATERS&locationid=" + getid+"&selectedval="+selectedval+"&otpcomplaint="+otpcomplaint,
		success: function(res){
			$("#quaters_no").html(res);
		}
	});
	return false;
}
function validateMobileNumber(getmobile)
{
	$("#mobile_err").html('');
	var locationval	=	$("#location_name").val();
	var quaters_no	=	$("#quaters_no").val();
	$.ajax({
		type: "POST",
		url : actionPath+"AjaxActions.php",
		data: "action=VALIDATEMOBILENUMBER&getmobile=" + getmobile+"&locationval="+locationval+"&quaters_no="+quaters_no,
		success: function(res){
			if(res == 0) {
				$("#mobile_err").html("Your details already registered, waiting for approval.");
				$("#contact_number").val('');
			}
			else if(res == 1) {
				$("#mobile_err").html("Your details already registered.");
				$("#contact_number").val('');
			}
		}
	});
	return false;
}
function valComplaint()
	{
		$('#mobile_error').html('');
		$('#otp_error').html('');
		$('#group_name_err').html('');
		$('#complaint_name_err').html('');
		$('#mobile_err').html('');
		
	if(document.getElementById('check_opt_number').value=='')
	{
			if(document.getElementById("isOTMcomplaint").checked == false)
			{
				if(document.getElementById('mobile').value=='')
					{ 
						$('#mobile_error').html('Please enter mobile number');
						document.getElementById('mobile').focus();
						return false
					}
			} else {
				if(document.getElementById('mobileotm').value=='')
					{ 
						$('#mobile_error').html('Please enter mobile number');
						document.getElementById('mobileotm').focus();
						return false
					}
			}
				
				if(document.getElementById('editdata') && document.getElementById('editdata').checked==true)	
					{
						if(document.getElementById('location_name').value=='')
							{ 
								$('#location_err').html('Please select location');
								document.getElementById('location_name').focus();
								return false
							}
						if(document.getElementById('quaters_no').value=='')
							{ 
								$('#quarters_err').html('Please quarters no');
								document.getElementById('quaters_no').focus();
								return false
							}
						if(document.getElementById('customer_name').value=='')
							{ 
								$('#name_err').html('Please enter customer name');
								document.getElementById('customer_name').focus();
								return false
							}
					}
				if(document.getElementById('location_name').value=='')
					{ 
						$('#location_err').html('Please select location');
						document.getElementById('location_name').focus();
						return false
					}
				if(document.getElementById('quaters_no').value=='')
					{ 
						$('#quarters_err').html('Please quarters no');
						document.getElementById('quaters_no').focus();
						return false
					}
				if(document.getElementById('group_name').value=='')
				{ 
					$('#group_name_err').html('Please select complaint group');
					document.getElementById('group_name').focus();
					return false
				}
				if(document.getElementById('complaint_name').value=='')
				{ 
					$('#complaint_name_err').html('Please selected complaint type');
					document.getElementById('complaint_name').focus();
					return false
				}
			if(document.getElementById('remarks').value=='')
				{ 
					$('#remarks_err').html('Please enter remarks');
					document.getElementById('remarks').focus();
					return false
				} 
			if(document.getElementById("isOTMcomplaint").checked == false)
			{
				var getmobile = document.getElementById('mobile').value;
				$.ajax({
					type: "POST",
					url : actionPath+"AjaxActions.php",
					data: "action=COMPLAINTOPTSEND&getmobile=" + getmobile,
					success: function(res){
						if(res!='') {
							$("#check_opt_number").val(res);
							$("#otp_block").show();
						}
					}
				});
				return false;
			} else return true;
		
	} else
	{
		if(document.getElementById('enter_otp').value=='')
			{ 
				$('#otp_err').html('Plese enter complaint OTP');
				document.getElementById('enter_otp').focus();
				return false
			}
		if(document.getElementById('enter_otp').value!=(document.getElementById('check_opt_number').value).trim())
			{ 
				$('#otp_err').html('Entered complaint OTP is invalid');
				document.getElementById('enter_otp').focus();
				return false
			}
		return true;
	}
	return false;
}
function resendOTPNumber()
	{
		var mobile_no	=	$("#mobile").val();
		var resentotpno	=	$("#check_opt_number").val();
		if(mobile_no!='') { 
		var randomnum	=	Math.floor(Math.random() * 1000) + 1;
		$.ajax({
				type: "GET",
				url : actionPath+"AjaxActions.php",
				data: "action=RESENDOTP&resentotp=1&mobile_no="+mobile_no+"&resentotpno="+resentotpno+"rand="+randomnum,
				success: function(res){
					if(res!='') {
						$("#otp_block").show();
					}
				}
			});
		}
	}
function validateComplaintExisting()
	{
		if($("#location_name") && $("#location_name").val()!='')
			var location_name	=	$("#location_name").val();
		else if($("#location_val") && $("#location_val").val()!='')
			var location_name	=	$("#location_val").val();
			
		if($("#quaters_no") && $("#quaters_no").val()!='')
			var quaters_no	=	$("#quaters_no").val();
		else if($("#quarter_val") && $("#quarter_val").val()!='')
			var quarter_val	=	$("#quarter_val").val();
		
		var group_name		=	$("#group_name").val();
		var complaint_name	=	$("#complaint_name").val(); 
		if (!$("#isOTMcomplaint").is(":checked")) {
			$.ajax({
					type: "POST",
					url : actionPath+"AjaxActions.php",
					data: "action=CHECKCOMPLAINTEXISTING&location_name="+location_name+"&quaters_no="+quaters_no+"&group_name="+group_name+"&complaint_name="+complaint_name,
					success: function(res){
						if(res!='') {
							var getval	=	res.split("###");
							if(getval[0]==0)
								{
									alert("Complaint already exist. Docket Number is : "+getval[1]);
									$("#group_name").val('');
									$("#complaint_name").val('');
								}
						}
					}
				});
		}
	}
function updateFeedBack(getval,getid)
	{
		$.ajax({
				type: "POST",
				url : actionPath+"AjaxActions.php",
				data: "action=UPDATEFEEDBACK&getval="+getval+"&getid="+getid,
				success: function(res){
								alert("Thanks for you feed back.");
								location.href = 'docket_status.php';								
							}
				});
	}
function confirmCloseOTPComplaint(docketno)
	{
		$("#error_"+docketno).html('');
		$("#error_"+docketno).hide();
		
		var hidOTP		=	$("#hidOTP_"+docketno).val();
		var userOTP		=	$("#userotp_"+docketno).val();
			if($("#userotp_"+docketno).val() == '')
				{
					$("#error_"+docketno).html('OTP is required');
					$("#error_"+docketno).show();
					return false;
				}
			else if(hidOTP.trim()!=userOTP.trim())
				{
					$("#error_"+docketno).html('OTP is invalid. '); //<a href="javascript:void(0)" onclick="resendCloseOTP('+docketno+');">Resend OTP</a>
					$("#error_"+docketno).show();
					return false;
				}
		
		return true;
	}
function resendCloseOTP(docketnumber)
	{
		$.ajax({
				type: "POST",
				url : actionPath+"AjaxActions.php",
				data: "action=SENDCLOSECOMPLAINTOTP&docketnumber="+docketnumber,
				success: function(res){
					//alert("OTP");
				}
				});
	}
function userCloseOTP(docketnumber,mobileNum)
	{
		$.ajax({
				type: "POST",
				url : actionPath+"AjaxActions.php",
				data: "action=SENDUSERCLOSECOMPLAINTOTP&docketnumber="+docketnumber+"&getmobile="+mobileNum,
				success: function(getdata){
					var getval	=	getdata.split("#");
					$("#otp_block_"+getval[1]).show();
					$("#reg_sub_"+getval[1]).show();
					$("#reg_sub_button_"+getval[1]).hide();
					$("#hidOTP_"+getval[1]).val(getval[0]);
				}
				});
	}
function sendRebookOTP(docketnumber,mobileNum)
	{
		$.ajax({
				type: "POST", 
				url : actionPath+"AjaxActions.php",
				data: "action=SENDREBOOKCOMPLAINTOTP&docketnumber="+docketnumber+"&getmobile="+mobileNum,
				success: function(getdata){
					var getval	=	getdata.split("#");
					
					$("#otp_block_"+getval[1]).show();
					$("#rebook_"+getval[1]).show();
					$("#rebookotp_"+getval[1]).hide();
					$("#hidOTP_"+getval[1]).val(getval[0]);
				}
				});
	}