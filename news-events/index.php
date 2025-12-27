<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>News and Events of <?php echo $site_name; ?></title>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="<?php echo $site_keywords; ?>" />
	<meta name="description" content="<?php echo $site_description; ?>" />
	<meta name="author" content="<?php echo $site_author; ?>" />
	<link rel="shortcut icon" href="<?php echo $site_favicon; ?>" type="image/x-icon" />
	<link type="text/css" rel="Stylesheet" href="/assets/styles/<?php echo $site_key; ?>.css" />
    <script defer="defer" type="text/javascript" src="/scripts/pngfix.js"></script>
</head>
<body>
<div id="container">
    <?php include "header.php" ?>
  	<div id="content">
    	<div id="left">
      		<h1>News and Upcoming Events </h1>
 <?php
foreach ($events as $event){
	echo("<h3>".$event["title"]."</h3>");
	echo("<p>".$event["description"]."</p>");
}
?>   
<!--        
          <h3>Guys Night Out</h3>
          <p>NFL Monday Night Fall Kick Off<br />Come kick off the Monday night season with the Carolina Panthers vs. Dallas Cowboys. Kickoff is at 7:00pm<br />Email <a href="mailto:randy@mychosenones.org">randy@mychosenones.org</a></p>
           
      		<h3>Waiting Families Support Group</h3>
      		<p>Waiting Families Support Group meets the 2nd Monday of each month at 7:00 pm, at Gateway Church Administration Ofices 540 South Nolen Drive Southlake, TX.<br />
      			Future meetings December 8 Childcare provided at Southlake Campus with advanced reservation.<br />
      			For more information contact: <a href="mailto:chosenones@gatewaypeople.com">chosenones@gatewaypeople.com</a></p>
      
      		<h3>Adoption &amp; Foster Care Information Meeting</h3>
      		<p>Sept. 27th at 12:00 pm. in Room 204 at Gateway Church, Southlake </p>
<h3>Considering Adoption Life Group</h3>
-->
<hr />
			<p>For more information about upcoming events, contact Randy or Vickie Akins at (817) 741-7845</p>
			<p>Consider attending an Adoption Life Group. It is a five week small group study in a host home designed to help you and your spouse to make a decision 	   about adoption.  Adoption can fell like an overwhelming process and Christians often stop because they are never able to have their      		questions, fears and uncertainties addressed adequately from a biblical perspective.  </p>
	
			<p>Adoption may raise many questions to consider:</p>
			<ul> 
				<li>How do I begin?</li>
				<li>How can we afford it?</li>
				<li>How will our extended family react?</li>
				<li>How will it impact the children we already have?</li>
				<li>Can I love an adopted child the same as a biological child?</li>
				<li>And most importantly, is adoption what God wants for our lives?</li>
			</ul>
			<p>If any of these questions describe your feelings about adoption you are not alone.  In fact, almost all people who consider adoption ask some, if not all, of these same questions.    To learn the answers to these questions plan on attending a Considering Adoption Life Group today.  For more information proceed to the contact us tab in inquire about the next group.</p>  
      		<div id="photos">
      		</div>     
    	</div>
    	<div id="right">
      		<img src="/assets/images/upcoming events.jpg" alt="arrow" width="199" height="267" />
        </div>
    	<div id="footerline">
        </div>
  	</div>
  	<?php include "footer.php" ?>
</div>
</body>
</html>
