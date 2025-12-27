<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title><?php echo $site_name; ?> - Adoption Assistance Service - Adoptive &amp; Foster Family Ministry </title>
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
      		<h1>Welcome to Our Family</h1>
      		<p>Chosen Ones is an adoptive and foster care ministry dedicated to people like you and me<a href="/about/">...</a></p>
				
          <h2>Thinking About Adoption?</h2>
					<p>Pure and lasting religion in the sight of our God our Father means that we must care for orphans and widows in their troubles… James 1:27</p>
					<p>We are so happy that you are considering the miracle of Adoption.  Just as God the Father has adopted us as His children into His family, you will soon have the opportunity to place a child in need into your family.</p>
      		
          <h2>Quick Facts</h2>
      		<ul>
        		<li>143 million orphans worldwide.</li>
        		<li>In 2001 127,000 children were adopted in the United States</li>
        		<li>In Texas 2006 17,536 children were removed from their parents/caregivers.</li>
        		<li>Region 3 N. Texas 19 counties 50,293 reports of neglect or abuse. 4,131 children in foster care and 3,376 children were adopted.</li>
        		<li>There are over 5,000 children waiting for families now.</li>
        		<li>Texas leads the nation in teenage pregnancies in which 25% were 2nd and 3rd births.</li>
      		</ul>
      		<br />
      		<br />
      		<br />
      		<div id="photos">
        		<img src="/assets/images/images-1.jpg" alt="Lena Pope Home" width="104" height="89" />
                <img src="/assets/images/images.jpg" alt="lenapopehome" width="105" height="89" /> 
                <img src="/assets/images/images-3.jpg" alt="ccdofw" width="104" height="89" /> 
                <img src="/assets/images/images-2.jpg" alt="arrow" width="87" height="89" />
      		</div>
   		</div>
    	<div id="right">
        	<div id="right_content">
<h2>Want to Help a Child?</h2>
<p>You can donate car seats, strollers, and other baby items by
<a href="http://meettheneed.org/searchpage.php?orgtemp=1842&nid=2&servid=3&catid=%25&scatid=%25&country=USA&city=%25&zip=76244&distance=25&kw=My+Chosen+Ones&option=p&drs=&dre=&pi=1&lockid=1103">clicking here</a>.
</p>

<p>
You can also donate Target, Wal-mart, and Baby's R Us gift cards that we can make purchases as needs arise.
<a href="http://meettheneed.org/searchpage.php?orgtemp=1842&nid=2&servid=3&catid=%25&scatid=%25&country=USA&city=%25&zip=76244&distance=25&kw=My+Chosen+Ones&option=p&drs=&dre=&pi=1&lockid=1103">Click here to donate gift cards</a>.
</p>

<p>
<a href="http://meettheneed.org/searchpage.php?orgtemp=1842&nid=2&servid=3&catid=%25&scatid=%25&country=USA&city=%25&zip=76244&distance=25&kw=My+Chosen+Ones&option=p&drs=&dre=&pi=1&lockid=1103">See a list of our needs</a>
</p>

<br />


      			<h2>News and Upcoming Events</h2>
   <!--   		
            	<h3><a href="/news-events/">Waiting Families Support Group</a></h3>
      			<p>Waiting Families Support Group is the 2nd Monday of every month at 7:00 pm.<br />For more information contact:<br /><a href="mailto:chosenones@gatewaypeople.com">chosenones@gatewaypeople.com</a></p>
                    
                <h3><a href="/news-events/">Guys Night Out</a></h3>
                <p>NFL Monday Night Fall Kick Off<br />Come kick off the Monday night season with the Carolina Panthers vs. Dallas Cowboys. Kickoff is September 28th at 7:00pm<br />Email <a href="mailto:randy@mychosenones.org ">randy@mychosenones.org</a> for location information.</p>
 -->
 <?php
for ($row = 0; $row < 3; $row++){
	echo("<h3><a href='/news-events/'>".$events[$row]["title"]."</a></h3>");
	echo("<p>".$events[$row]["synopsis"]."...</p>");
}
?>
				<p><a href="/news-events/">more Chosen Ones events</a></p>
      		 </div>
           <div id="icon"><img src="/assets/images/icon.png" alt="icon" width="144" height="134" /></div>
        </div>
    	<div id="footerline"></div>
  	</div>
  	<?php include "footer.php" ?>
</div>
</body>
</html>
