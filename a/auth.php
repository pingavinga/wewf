<!DOCTYPE html><html lang="ru"><head>
<link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

<form method="post" action="index.php">
<input type="hidden" name="notind" value="<?php 
    if( isset( $_REQUEST['notind'] ) ) echo 1;
?>">
<div class="regcont">
    <div class="reg">
        <div class="err">
            <legend>
                <?php 
                if( isset($err_msg) ) { echo( $err_msg ); }
                ?> </legend>
        </div>
        <div class="el">
            <legend />логин</legend>
            <input type="text" name="login" value="<?php if( isset( $_POST['login'] ) ) { echo( $_POST['login'] ); } ?>">
        </div>
        <div class="el">
            <legend />пароль</legend>
            <input type="text" name="password" value="<?php if( isset( $_POST['password'] ) ) { echo( $_POST['password'] ); } ?>"/>        
        </div>
        <div class="el">
            <input type="submit" name="regsend" value="Войти" />
        </div>
    </div>
</div>

</form>



</body>