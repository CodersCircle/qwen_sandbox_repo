 <!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<meta content="ie=edge, chrome=1" http-equiv="x-ua-compatible" />
<meta http-equiv="ImageToolbar" content="false" />
<meta name="viewport" content="width=device-width" />
<link rel="shortcut icon" href="images/favicon.html" />
<title>Complaint Handling System</title>
<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,300,700' rel='stylesheet' type='text/css'>
<link rel="stylesheet" href="css/font-awesome.css">
<link rel="stylesheet" href="css/animate-custom.css" type='text/css'>
<link rel="stylesheet" href="css/custom.css" type='text/css'>
<link rel="stylesheet" href="css/everslider.css" type='text/css'>
<link rel="stylesheet" href="css/vendor/component.css" type='text/css'>
 <link href="select2.css" rel="stylesheet"/>

<!--[if lt IE 9]>
		<script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
		<![endif]-->

</head>
<body class="html front not-logged-in no-sidebars page-node lang-en" >
<!-- Preloader -->


<!--.page -->
<div role="document" class="page"> 
  
  <!--.l-header region -->
 	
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
    <!--/.l-header --> 
  
  
      <main class="row l-main" role="main">
       
        
        <div class="container">
		<div class="col-md-6">
    <h4>New User Registration</h4>
		            <form method="post" class="user-info-from-cookie contact-form"	>
                <div>
                    <div class="form-item form-type-textfield form-item-name">
                        <label for="edit-name">Location <span class="form-required">*</span></label>
                        <select name="location_name" id="location_name" onChange="loadLocationQuaters(this.value,'');"  class="form-control select-type">
                              <option value="">Choose</option>
                                                            	<option value="54"  >AF Civilian/ NCs Common area </option>
                                                            	<option value="11"  >AIR FORCE CIVILIANS QTRS</option>
                                                            	<option value="37"  >Airmen billet (Billet Nos to be specified in Remarks)</option>
                                                            	<option value="8"  >AIRMEN MAP QTRS</option>
                                                            	<option value="10"  >AIRMEN QTR</option>
                                                            	<option value="45"  >Barrack Store (Furniture yard)</option>
                                                            	<option value="30"  >CHAF HOUSE</option>
                                                            	<option value="53"  >GJC Common Area</option>
                                                            	<option value="39"  >GJC common area</option>
                                                            	<option value="3"  >GJC TMQ QTRS</option>
                                                            	<option value="7"  >MES CIV OFFICERS QTRS</option>
                                                            	<option value="12"  >MES CIVILIANS QTRS</option>
                                                            	<option value="9"  >MES MAP QTRS</option>
                                                            	<option value="6"  >MNS MAP QTRS</option>
                                                            	<option value="32"  >MNS OFFICERS MESS</option>
                                                            	<option value="34"  >MNS OFFICERS MESS</option>
                                                            	<option value="35"  >Nursing Cadets Mess</option>
                                                            	<option value="2"  >OFFICERS GJC MAP QTRS</option>
                                                            	<option value="1"  >OFFICERS QTRS GJC</option>
                                                            	<option value="48"  >PMB billet</option>
                                                            	<option value="49"  >PMB BILLET </option>
                                                            	<option value="41"  >PMB BILLET W1</option>
                                                            	<option value="42"  >PMB BILLET W3</option>
                                                            	<option value="43"  >PMB Billet W3</option>
                                                            	<option value="44"  >PMB Billet W3</option>
                                                            	<option value="52"  >Public Toilets</option>
                                                            	<option value="40"  >Red qtrs common area</option>
                                                            	<option value="50"  >Shopping complex </option>
                                                            	<option value="47"  >Shopping Complex</option>
                                                            	<option value="5"  >SINGLE OFFICER TM MAP</option>
                                                            	<option value="4"  >SINGLE OFFICER TMQ</option>
                                                            	<option value="38"  >SNCO LIVING IN</option>
                                                            	<option value="36"  >Surgical Division </option>
                                                            	<option value="46"  >Upper Medical Ward</option>
                                                        </select>
						  <div class="star" id="location_err"></div>
                    </div>
    
                    <div class="form-item form-type-textfield form-item-mail">
                        <label for="edit-mail">Quarters No <span class="form-required">*</span></label>
                       <select id="quaters_no" name="quaters_no" style="width:100%"  class=" select-type" onChange="checkQuarterAllotedAlready(this.value);">
							 	<option value="" >Choose</option>
							 </select>
                             <div class="star" id="quarters_err"></div>
                    </div>
                
                    <div class="form-item form-type-textarea form-item-message">
                        <label for="edit-message">Name (without Rank)<span class="form-required">*</span></label>
                        <div class="form-textarea-wrapper resizable textarea-processed resizable-textarea">
                            <input type="text" class="span12 "  name="customer_name" id="customer_name" value=""  />
                             <div class="star" id="name_err"></div>
                           
                        </div>
                    </div>
                    <div class="form-item form-type-textarea form-item-message">
                        <label for="edit-message">Mobile No <span class="form-required">*</span></label>
                        <div class="form-textarea-wrapper resizable textarea-processed resizable-textarea">
                       <input  onkeypress="return isNumber(event)"  type="text" class="span12 "  name="contact_number" id="contact_number" value="" onBlur="validateMobileNumber(this.value)" maxlength="10"minlength="10"/>
                        <div class="star" id="mobile_err"></div>
                        </div>
                    </div>
                     
                    
                    <br>
                    <br>

                    <button onClick="return regValidation()" type="submit" value="Send message" name="reg_sub" class="secondary button radius form-submit">
                        Submit
                    </button>
					 <a href="index.php"><input type="button" value="Home" name="back" class="secondary button radius form-submit" ></a>
                </div>
            </form>
	</div>
        </div>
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
<script>
function isNumber(evt) {
	evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 46 || charCode > 57)) {
        return false;
    }
	return true;
	
}
</script>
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
<script src="select2.js"></script>
<script>
        $(document).ready(function() {
            $("#quaters_no").select2();   
        });
</script>
</body>
</html>
