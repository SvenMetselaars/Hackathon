<?php
include("inc/Functions.php");
htmlHead("Register");
?>
<div class="registerPage">
    <form action="register.php" method="post">
        <div class="registerPage_form">
            <p>Company information</p>
            <div>
                <label>Name ganeral practice*</label>
                <input class="registerpage_inputs" type="text" name="registerPage_formGeneralPractice" />
            </div>
            <div>
                <label>Visit address*</label>
                <input class="registerpage_inputs" type="text" name="registerPage_formVisitAddress" />
            </div>
            <div>
                <div>
                    <label>House number*</label>
                    <input class="registerpage_inputs" type="number" name="registerPage_formHouseNumber" />
                </div>
                <div>
                    <label>Postal code*<label>
                    <input class="registerpage_inputs" type="text" name="registerPage_formPostalCode" > 
                </div>
                <div>
                    <label>City/Village*</label>
                    <input class="registerpage_inputs" type="text" name="registerPage_formCity_Village"/>
                </div>
            </div>
            <div>
                <label>Practice Manager*</label>
                <input class="registerpage_inputs" type="text" name="registerPage_formPracticeManager" >
            </div>
            <div>
                <div>
                    <label>Email Practice Manager*</label>
                    <input class="registerpage_inputs" type="email" name="registerPage_formEmailPracticeManager" />
                </div>
                </iv>
                    <label>Phone Number Practice Manager*</label>
                    <input class="registerpage_inputs" type="tel" name="registerPage_formPhonePracticeManager" />
                </div>
            </div>
            <div>
                <label>I-Ban*</label>
                <input class="registerpage_inputs" type="text" name="registerPage_formI_Ban" />
            </div>
            <div>
                <label>Registration of the practice owner*</label>
                <input class="registerpage_inputs" type="text" name="registerPage_formPracticeManagerRegistration" />
            </div>
            <p>Info person of contact</p>
            <div>
                <div>
                    <label>First name*</label>
                    <input class="registerpage_inputs" type="text" name="registerPage_formFirstName" />
                </div>
                <div>
                    <label>Surname*</label>
                    <input class="registerpage_inputs" type="text" name="registerPage_formSurname" />
                </div>
            </div>
            <div>
                <div>
                    <label>Email*</label>
                    <input class="registerpage_inputs" type="email" name="registerPage_formEmail" />
                </div>
                <div>
                    <label>Phone number*</label>
                    <input class="registerpage_inputs" type="tel" name="registerPage_formPhone" />
                </div>
            </div>
            <p>Documents</p>
            <div>
                <label>Copy of creditcard*</label>
                <input type="file" name="register_creditcard"/>
            </div>
            <?php
            registerResult();
            ?>
            <input type="submit" value="Submit" name="contactPage_formSubmit" >
            <input type="submit" value="Reset" name="contactPage_formReset">
        </div>    
    </form>
</div>
<?php
    htmlFoot();
?>