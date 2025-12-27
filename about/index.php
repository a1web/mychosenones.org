<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>About <?php echo $site_name; ?></title>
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
      		<h1>What We Are </h1>
      		<p>Chosen Ones is an Adoptive and Foster Family ministry dedicated to people like you and me who are connected in some way or another by the common bond of fostering and/or adoption.  For some the connection is because they are thinking about fostering or adoption as a way to welcome a child into their hearts and home.  For others it is because they have started down the path of adoption and are looking for help, support, and encouragement.  And yet still others, it is because they have been touched by the miracle of adoption and have discovered that a community such as this is always helpful and often necessary in order to celebrate the joys and challenges along this journey.</p>
      		
            <h4>Encouraging</h4>
      		<p>Chosen Ones seeks to encourage and inform those who are called to adoption and foster care.  Whether you are just beginning your journey or have traveled this path for some time.  Chosen Ones is a place for you to connect with other parents to discuss the joys and challenges adoption and foster families face.</p>
      		
            <h4>Educating</h4>
      		<p>Chosen Ones offers quality, objective information regarding adoption and foster care.  We also seek to provide educational resources as well as valuable training opportunities for families along their journey.  </p>
      		
            <h4>Supporting</h4>
      		<p>Chosen Ones seek to provide a loving community that will support families along their foster and adoptive journey.  For those families we offer prayer, friendship, collective wisdom and insight of those who have already traveled the path before you.</p>
      		<div id="photos">
      		</div>     
    	</div>
    	<div id="right">
        </div>
   		<div id="footerline">
        </div>
	</div>
  	<?php include "footer.php" ?>
</div>
</body>
</html>
