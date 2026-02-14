<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SmartFLOW — Connexion</title>
<link rel="shortcut icon" href="images/favicon.png" type="image/ico" />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<script language="javascript" type="text/javascript" src="styles/js/jquery.js"></script>
<script language="javascript" type="text/javascript" src="styles/js/login.js"></script>
<link href="styles/css/login.css" rel="stylesheet" type="text/css" />
<link href="styles/css/login.min.css" rel="stylesheet" type="text/css" />
</head>
<body>
    <div class="container">
		<div class="row">
			<div class="col-sm-6 col-md-4 col-md-offset-4">
				<div class="panel panel-default">
					<div class="panel-heading">
						<strong>Connectez-vous</strong>
					</div>
					<div class="panel-body">
						<form name="monForm" id="monForm" method="post">
							<fieldset>
							  <div class="row">
								  <div class="col-sm-12 col-md-10 col-md-offset-1">
									  
                                  		<div class="form-group" style="text-align:center">
    										<img src="images/tete.png" style="width: 100%">
										</div>
									  
										<div class="form-group">
											<div class="input-group">
												<span class="input-group-addon">
													<img src="images/user.png" width="20" height="20">
												</span> 
               
		<input autofocus placeholder="Login"  class="form-control" name="login" type="text" id="login" value="<?=$_COOKIE['util_gda_con'];?>"/>
											</div>
										</div>
										<div class="form-group">
											<div class="input-group">
												<span class="input-group-addon">
													<img src="images/lock.png" width="20" height="20">
												</span>
        <input class="form-control" placeholder="Mot de passe" name="pass" type="password" id="pass" value="<?=$_COOKIE['util_gda_pass'];?>"/>
											</div>
										</div>
										<div class="form-group">
											<input type="submit" class="btn btn-lg btn-primary btn-block" value="Connexion">
										</div>
									</div>
								</div>
							</fieldset>
						</form>
					</div>
					<div class="panel-footer">
						<span id="msg" class="anim">&nbsp;</span>
					</div>
                </div>
			</div>
		</div>
	</div>
</body>
</html>
