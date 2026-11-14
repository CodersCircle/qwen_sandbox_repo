   
 	
<!DOCTYPE html>
<html>
<head> 
<meta charset="utf-8" />
<meta content="ie=edge, chrome=1" http-equiv="x-ua-compatible" />
<meta http-equiv="ImageToolbar" content="false" />
<meta name="viewport" content="width=device-width" />
<link rel="shortcut icon" href="images/favicon.html" />
<title>Complaint Handling System</title>
<link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,700' rel='stylesheet' type='text/css'>
<link rel="stylesheet" href="css/font-awesome.css">
<link rel="stylesheet" href="css/animate-custom.css" type='text/css'>
<link rel="stylesheet" href="css/custom.css" type='text/css'>
<link rel="stylesheet" href="css/everslider.css" type='text/css'>
<link rel="stylesheet" href="css/vendor/component.css" type='text/css'>

<link rel="stylesheet" href="css/bootstrap.min.css">
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>

<script src="https://use.fontawesome.com/0ba014576e.js"></script>
<!--[if lt IE 9]>
		<script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
		<![endif]-->
<script language="javascript" type="text/javascript">
	function reloadPage(getnum)
		{
			if(getnum!='') { document.getElementById('validate_num').click(); }
		}
	</script>
</head>
<body class="html front not-logged-in no-sidebars page-node lang-en" >

 <section class="header-bottom">
	  <div class="container">
		<div class="row">
			<div class="widget-wrapper-container col-md-8">
				<div class="logo-container">
					<div class="logo-inner-wrapper">
					   <a href="index.php" title="Military Engineer Services, Providing infrastructure to the armed forces since 1851">
						  <span id="logoimg"><img src="home-logo.png" alt=""></span>
						  <div class="site"><h1 id="sitename">Military Engineer Services</h1>
						  <p id="siteslogan">Command Hospital - Airforce Bangalore</p></div></a> 
					</div>
				</div>				 				
			</div>
			<div class="col-md-4 search-container flag-img"><img src="images/ind-flag.gif" alt=""/></div>
	    </div>	
	   </div>
	</section>
	
	  <div class="main-menus">
		<nav class="navbar navbar-inverse">
		  <div class="container">
			<div class="navbar-header">
			  <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span> 
			  </button>
			</div>
			<div class="collapse navbar-collapse" id="myNavbar">
			  <ul class="nav navbar-nav">
				<li class=""><a href="index.php">Home</a></li>
				<li><a href="cwe.php">GE</a></li>
				<li><a href="about-us.php">About Us</a></li>
				<li><a href="user_manual.php" target="blank">User Manual</a></li>
				 
				
			  </ul>
			</div>
		  </div>
		 </nav>
	   </div>

  <!--/.l-header --> 
    
 <style>
  /* Customize the label (the container) */
.container-inner {
  display: block;
  position: relative;
  padding-left: 35px;
  margin-bottom: 12px;
  cursor: pointer;
  font-size: 22px;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}

/* Hide the browser's default checkbox */
.container-inner input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
  height: 0;
  width: 0;
}

/* Create a custom checkbox */
.checkmark {
  position: absolute;
  top: 0;
  left: 0;
  height: 25px;
  width: 25px;
  background-color: #dadada;
  border:2px solid #ff780a;
}

/* On mouse-over, add a grey background color */
.container-inner:hover input ~ .checkmark {
  background-color: #ccc;
}

/* When the checkbox is checked, add a blue background */
.container-inner input:checked ~ .checkmark {
  background-color: #2196F3;
}

/* Create the checkmark/indicator (hidden when not checked) */
.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}

/* Show the checkmark when checked */
.container-inner input:checked ~ .checkmark:after {
  display: block;
}

/* Style the checkmark/indicator */
.container-inner .checkmark:after {
  left: 9px;
  top: 5px;
  width: 5px;
  height: 10px;
  border: solid white;
  border-width: 0 3px 3px 0;
  -webkit-transform: rotate(45deg);
  -ms-transform: rotate(45deg);
  transform: rotate(45deg);
} 
 </style>
      <main class="row l-main" role="main"> 
       
        
        <div class="container main">
            <form method="post" class="user-info-from-cookie contact-form" autocomplete="off"  enctype="multipart/form-data">
			<div class="col-md-6 main columns">
			<h4 >
			<label class="container-inner" style="float:left;">
			<input type="checkbox" style="display:none"  id="isOTMcomplaint" onClick="showOTMOptions();" >
			<span class="checkmark"></span></label>
			<span class="otp-text">&nbsp;Select for OTM Complaint Booking</span>
		</h4>
    			<span style="padding:10px; color:green; "><br /><br /></span>
                <div style="margin-top:20px;">
                    <div class="form-item form-type-textfield form-item-subject">
                       <!-- <label for="edit-subject">Mobile <span class="form-required">*</span></label>-->
                         						   <input type="text" autocomplete="new-password" class="span12 " placeholder="Enter 10 digit mobile number" name="mobile" id="mobile" value="" maxlength="10" onBlur="reloadPage(this.value);" />
						  											  <div class="star" id="mobile_error"></div>
                    </div>
                    <div class="form-item form-type-textfield form-item-name">
                        <!--<label for="edit-name">Location <span class="form-required">*</span></label> -->
                        <select name="location_name" id="location_name" placeholder="Choose Location"  onChange="loadLocationQuaters(this.value,'');"  class="form-control select-type"  >
                              <option value="">Choose Location</option>
                                                            	<option value="54"   >AF Civilian/ NCs Common area </option>
                                                            	<option value="11"   >AIR FORCE CIVILIANS QTRS</option>
                                                            	<option value="37"   >Airmen billet (Billet Nos to be specified in Remarks)</option>
                                                            	<option value="8"   >AIRMEN MAP QTRS</option>
                                                            	<option value="10"   >AIRMEN QTR</option>
                                                            	<option value="45"   >Barrack Store (Furniture yard)</option>
                                                            	<option value="30"   >CHAF HOUSE</option>
                                                            	<option value="53"   >GJC Common Area</option>
                                                            	<option value="39"   >GJC common area</option>
                                                            	<option value="3"   >GJC TMQ QTRS</option>
                                                            	<option value="7"   >MES CIV OFFICERS QTRS</option>
                                                            	<option value="12"   >MES CIVILIANS QTRS</option>
                                                            	<option value="9"   >MES MAP QTRS</option>
                                                            	<option value="6"   >MNS MAP QTRS</option>
                                                            	<option value="32"   >MNS OFFICERS MESS</option>
                                                            	<option value="34"   >MNS OFFICERS MESS</option>
                                                            	<option value="35"   >Nursing Cadets Mess</option>
                                                            	<option value="2"   >OFFICERS GJC MAP QTRS</option>
                                                            	<option value="1"   >OFFICERS QTRS GJC</option>
                                                            	<option value="48"   >PMB billet</option>
                                                            	<option value="49"   >PMB BILLET </option>
                                                            	<option value="41"   >PMB BILLET W1</option>
                                                            	<option value="42"   >PMB BILLET W3</option>
                                                            	<option value="43"   >PMB Billet W3</option>
                                                            	<option value="44"   >PMB Billet W3</option>
                                                            	<option value="52"   >Public Toilets</option>
                                                            	<option value="40"   >Red qtrs common area</option>
                                                            	<option value="50"   >Shopping complex </option>
                                                            	<option value="47"   >Shopping Complex</option>
                                                            	<option value="5"   >SINGLE OFFICER TM MAP</option>
                                                            	<option value="4"   >SINGLE OFFICER TMQ</option>
                                                            	<option value="38"   >SNCO LIVING IN</option>
                                                            	<option value="36"   >Surgical Division </option>
                                                            	<option value="46"   >Upper Medical Ward</option>
                                                        </select>
						  <div class="star" id="location_err"></div>
                    </div>
    
                    <div class="form-item form-type-textfield form-item-mail">
                        <!--<label for="edit-mail">Quarters No <span class="form-required">*</span></label> -->
                       <select id="quaters_no" name="quaters_no"  placeholder="Choose Quarters No"  style="width:100%"  class="form-control select-type" onChange="checkQuarterAllotedAlready(this.value);"  >
							 	<option value="" >Choose Quarters No</option>
							 </select>
                             <div class="star" id="quarters_err"></div>
                    </div>
                    <!--<div class="form-item form-type-textarea form-item-message">
                       
                        <div class="form-textarea-wrapper resizable textarea-processed resizable-textarea">
                            
                             <div class="star" id="name_err"></div>
                           
                        </div>
					-->
					<input style="display:none;" type="text" class="span12 " placeholder="Name"   name="customer_name" id="customer_name" value=""  />
                    </div>
                   <div class="form-item form-type-textfield form-item-subject" id="opt_div" style="display:none">
                         <input type="text" class="span12 " name="otp_number" id="otp_number" value="" maxlength="10"  placeholder="Enter your complaint booking OPT here" onBlur="checkBookingOTPNumber(this.value);"/>
                         <div class="star" id="otp_error"></div>
						 
                    </div> 
                    <div class="form-item form-type-textfield form-item-name">
                        <!--<label for="edit-name">Complaint Group <span class="form-required">*</span></label>-->
                        
						  <select name="group_name" id="group_name" placeholder="Choose Complaint Group" onChange="loadGroupComplaints(this.value,'');" class="form-control select-type" >
                              <option value="">Choose Complaint Group</option>
                                                            	<option value="28"  >B/R COMPLAINT</option>
                                                            	<option value="26"  >E/M COMPLAINT</option>
                                                            
                          </select>
						  <div class="star" id="group_name_err"></div>
                    </div>
    
                    <div class="form-item form-type-textfield form-item-mail">
                        <!--<label for="edit-mail">Complaint Type<span class="form-required">*</span></label>-->
                       
							 <select id="complaint_name" onChange="validateComplaintExisting();" placeholder="Choose Complaint Type" name="complaint_name" style="width:100%" class="form-control select-type" 	>
							 	<option value="" >Choose Complaint Type</option>
							 </select>
							 <div class="star" id="complaint_name_err"></div>
                    </div>
                     <div class="form-item form-type-textfield form-item-mail">
                        <!--<label for="edit-mail">Complaint Type<span class="form-required">*</span></label>-->
                       
							  <select id="pref_time" name="pref_time" style="width:100%" class="form-control select-type" >
							 	<option value="" >Preferrable Time</option>
                                                                <option value="1" >10:30 To 13:00</option>
                                                                <option value="2" >14:00 To 17:00</option>
                                							 </select>
							 <div class="star" id="complaint_name_err"></div>
                    </div>
                   <div class="form-item form-type-textfield form-item-subject">
                          <input type="file" class="span12 " name="com_images"  id="com_images" value=""/>
						  <div class="star" id="remarks_err"></div>
                    </div>
                    <div class="form-item form-type-textfield form-item-subject">
                          <input type="text" class="span12 " name="remarks"  id="remarks" value="" placeholder="Remarks/ Room number/ Sepcific location..." />
						  <div class="star" id="remarks_err"></div>
                    </div>
                   
					 <div class="form-item form-type-textfield form-item-subject" id="otp_block" style="display:none">
                       <!-- <label for="edit-subject">Enter your OTP</label>-->
                        <label for="edit-subject">Enter your OTP</label>
						  <input type="text" class="span12 " name="enter_otp"  id="enter_otp" value=""  />&nbsp;<a href="javascript:void(0); " onClick="resendOTPNumber(); "><img onClick="getCustomerDetails();" src="images/refresh.jpg" class="logo" data-src="images/refresh.jpg" data-src-retina="images/refresh.jpg">&nbsp;Resend OTP</a>
						  <div class="star" id="otp_err"></div>
                    </div>
                  
					<input type="hidden" name="docket_number" id="docket_number" value="" />
                    <input type="hidden" name="docket_date" id="docket_date" value="2026-11-14" />
                    <input type="hidden" name="location_val" id="location_val" value="" />
                    <input type="hidden" name="quarter_val" id="quarter_val" value="" />
                    <input type="hidden" name="rank_val" id="rank_val" value="" />
                    <input type="hidden" name="cust_name" id="cust_name" value="" />
					<input type="hidden" name="edit_id" id="edit_id" value="" />
                    <input type="hidden" name="check_opt_number" id="check_opt_number" value="" />
                    <input type="submit" value="Book Now" name="reg_sub" class="secondary button radius form-submit" onClick="return valComplaint(); ">
					<input type="submit" style="display:none" value="Book Now" name="validate_num"  id="validate_num" class="secondary button radius form-submit" >
                     <a href="index.php"><input type="button" value="Home" name="back" class="secondary button radius form-submit" ></a>
                     <br /><br /><br />
                </div>
           
        </div>
		 </form>
        <!--/.main region -->
    </main>

  <!--.footer-columns --> 
      <footer class="l-footer panel" role="contentinfo">
    <div class="row">
      <div class="copyright large-6 text-right columns"> &copy; 2026 <title>Complaint Handling System</title> All rights reserved. </div>
    </div>
  </footer>
  	
  <!--/.footer--> 
  
</div>
<!--/.page --> 
<script src="js/jquery.min.js"></script> 
<script src="ajax_directory.js"   type="text/javascript"></script>
<script src="js/lightbox.js"></script> 
<script src="js/jquery.touchwipe.js"></script> 
<script src="js/modernizr.js"></script> 
<script src="js/jquery.easing.js"></script> 
<script src="js/vendor/custom.modernizr.js"></script> 
<script src="js/foundation.min.js"></script> 
<script src="js/jquery.easing.1.3.min.js"></script> 
<script src="js/jquery.wipetouch.min.js"></script> 
<script src="js/jquery.everslider.min.js"></script> 
<script src="js/jquery.appear.js"></script> 
<script src="js/jquery.flexslider-min.js"></script> 
<script src="js/scripts.js"></script>
<script src="js/validate.js"></script>

<script>
function disaleInputs()
		{
			if(document.getElementById('editdata').checked==true)	
				{
					document.getElementById('location_name').disabled	=	false;
					document.getElementById('quaters_no').disabled	=	false;
					document.getElementById('customer_name').disabled	=	false;
				}
			else {
				document.getElementById('location_name').disabled	=	true;
					document.getElementById('quaters_no').disabled	=	true;
					document.getElementById('customer_name').disabled	=	true;
			}
		}
function showOTMOptions() 
	{
		$("#location_name").val('');
		$("#quaters_no").html('<option value="">Choose Quarters No</option>');
		if(document.getElementById("isOTMcomplaint").checked == true)
		{
			$("#mobileotm").show();
			$("#mobile").hide();
		} else {
			$("#mobileotm").hide();
			$("#mobile").show();
		}
		if (document.getElementById("isOTMcomplaint").checked	==	true) 
		{
			location.href	=	'complaint.php?otm=1';
		}
		else  { 
			location.href	=	'complaint.php';
		}
	}
</script>
</body>
</html>
