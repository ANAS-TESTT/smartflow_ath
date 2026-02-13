<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>GestiBL :: LOGIN</title>
<link href="styles/css/login.css" rel="stylesheet" type="text/css" />

<link rel="shortcut icon" href="images/favicon.gif" type="image/x-icon" />
<script language="javascript" type="text/javascript" src="styles/js/jquery.js"></script>
<script language="javascript" type="text/javascript" src="styles/js/login.js"></script>
</head>
<body>
<table id="contenu" cellspacing="0" width="100%" height="100%">
<tr>
<td id="header"><img src="images/logo.png"/>
</td>
</tr>
<tr>
<td style="vertical-align:middle;height:%;padding-top:80px" align="center">
       <form name="monForm" id="monForm" method="post">
        <table align="center">
        <tr>
        <td align="center">
        <fieldset class="box">
                                <legend style="padding: 4px;">
                                    <img src="images/stock_person.png" alt=""/>
                                </legend>
        
        <table width="100%">
        <tr>
        <td width="31%" class="label">Utilisateur :</td>
        <td width="69%"><input name="login" type="text" id="pseudo" value="<?=$HTTP_COOKIE_VARS['user_name'];?>"/></td>        
        </tr>
        <tr>
        <td class="label">Mot de passe :</td>
        <td><input name="pass" type="password" id="password" value="<?=$HTTP_COOKIE_VARS['pass_word'];?>"//></td>        
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td><input type="submit" name="identification" id="identification" value="Identification" /></td>
        </tr>
        <tr>
          <td colspan="2" align="center" height="30">
          <span id="msg" class="anim">
          </span>
          <?php
          if(isset($_GET['id']) && $_GET['id']==0) echo 'Session terminée!! Veuillez vous reconnectez S.V.P!!';
		  ?>
          </td>
          </tr>
        </table>
        </fieldset>
        </td>
        </tr>
        </table>
        </form>
     <tr>
     	<td style="text-align:left">
   	    <img src="images/logo_soc.png" width="150" height="70" /></td>
     </tr>

</td>
</tr>
<tr>
  <td style="
    font-size:11px;
              height:50px;
              color:#666;
              font-family:'Trebuchet MS', Arial, Helvetica, sans-serif;
              letter-spacing:2px;
              padding-top:2px;
              text-align:center;
              border-top:1px #666 solid;
  ">
  SI-SMART © 2016 Tous droits réservés </td>
</tr>
</table>
</body>
</html>
