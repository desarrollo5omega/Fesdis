<div class="cuenta">
<?php echo $this->cuenta;?>
</div>


<?php if($_SESSION['kt_login_id']>0 and $_SESSION['codigo_valido']==1){?>
    <div class="d-none">
        <iframe src="https://creditos.fesdis.com.co/page/login/login?cedula=<?php  echo $_SESSION['kt_login_user']; ?>&autologin=Fesdis.2018"></iframe>
    </div>
<?php } ?>