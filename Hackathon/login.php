<?php
include("inc/Functions.php");
htmlHead("Log in");
?>
<div class="loginPage">
    <form action="subsidyRequest.php" method="post">
        <div>
            <div>
                <label for="">E-Mail</label> 
                <input type="email" name="email_login">
            </div>
            <div>
                <label for="">Password</label>
                <input type="password" name="password_login">
                <br />
                <input type="submit" name="login_submit" id="loginPage_Submit">
            </div>
            <div>
                <p>Don't have an account?<br /><a class="links" href="register.php">Request one here!</a></p>
            </div>
        </div>    
    </form>
</div>
<?php
    htmlFoot();
?>