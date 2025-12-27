<?php 
	set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); 
	include "global.php";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>Contact <?php echo $site_name; ?></title>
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
    		<br />
    		<h1>Contact Chosen Ones</h1>
     
			<form action="MAILTO:info@mychosenones.org " method="post" enctype="text/plain">
				Name:<br />
				<input type="text" name="name"
 					size="20" />
					<br />
				Phone #:<br />
				<input type="text" name="phone"
 					size="20" />
					<br />
				E-Mail:<br />
				<input type="text" name="mail"
 					size="20" />
					<br />
				Comment or Questions:<br />
				<input type="text" name="comment"
 					size="40" />
					<br />
                    <br />
				
                <h3>Request Information About:</h3>
				<input type="checkbox" name="adoption" id="adoption" value="Adoption"  />
				<label for="adoption">Adoption</label>
				<br />
                <input type="checkbox" id="fostercare" name="fostercare" value="Foster Care" />
                <label for="fostercare">Foster Care</label>
                <br />
                <input type="checkbox" id="respitecare" name="respitecare" value="Respite Care" />
                <label for="respitecare">Respite Care</label> 
                <br />
                <input type="checkbox" id="curious" name="curious" value="curious" />
                <label for="curious">Gathering Information</label>
                <br /><br />
                <input type="submit" value="Send" />
                <input type="reset" value="Reset" />
            </form>
      		<div id="photos">
      		</div>     
    	</div>
        <div id="right">
            <br />
            <br />
            <br />
            <br />
            <br />
            <br />
            <br />
            <br />
            <br />
            <br />
            <br />
            <br />
            <img src="/assets/images/kidscanphone.png" height="132" alt="kidscanphone" />
        </div>
    	<div id="footerline">
        </div>
  	</div>
    <?php include "footer.php" ?>
</div>
</body>
</html>
