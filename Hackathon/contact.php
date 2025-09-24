<?php
include("inc/Functions.php");
htmlHead("Contact");
?>
<div class="contactPage_form">
    <form action="contact.php" method="post">
        <div class="contactPage_formHalf">
            <div>
                <label>First Name*</label>
                <input type="text" name="contactPage_formFirstName" />
            </div>
            <div>
                <label>Surname*</label>
    	        <input type="text" name="contactPage_formSurname" />
            </div>
        </div>

        <div class="contactPage_formHalf">
            <div>
                <label>Email*</label>    
                <input type="email" name="contactPage_formEmail" />
            </div>
            <div>
                <label>Phone number*</label>
                <input type="tel" name="contactPage_formPhone" />
            </div>
        </div>

        <div>
            <label>Company/Organisation</label>
            <input type="text" name="contactPage_formCompany" />
        </div>

        <div>
            <label>Message*</label>
            <textarea name="contactPage_formMessage" rows="5" cols="75"></textarea>
        </div>

        <div class="contactPage_formHalf">
            <div>
                <input type="submit" value="Submit" name="contactPage_formSubmit" />
            </div>
            <div>
                <input type="button" value="Reset" onclick="window.location.href='contact.php'" name="contactPage_formReset" />
            </div>
        </div>
        <?php
            contactResult();
        ?>
    </form>
</div>
<?php
    htmlFoot();
?>