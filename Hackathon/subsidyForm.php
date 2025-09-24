<?php
include("inc/Functions.php");
checkPathCourse("index.php");
htmlHead("Subsidy Form");
?>
<div class="subsidyFormPage_form">
    <form action="subsidyFormProcess.php" method="POST">
            <?php
                subsidyPathCourse();
            ?>
        <div class="form_gegevens">
            <h2>Information about education</h2>
            <div>
                <label>Educator:</label>
                <input type="text" name="opleider"></input>
            </div>
            <div id="subsidyForm_date">
                <div class="subsidyForm_dateInput">
                    <label>start date education</label>
                    <input type="date" name="startDatum"></input>
                </div>
                <div class="subsidyForm_dateInput">
                    <label>End date education</label>
                    <input type="date" name="eindDatum"></input>
                </div>  
                <div class="subsidyForm_dateInput">
                    <label>Hours a week</label>
                    <input type="number" name="stageUren" min="0" max="60"></input>
                </div>
            </div>
            <div>
                <label>Proof of education registration</label> <br />
                <input type="file" name="stageOvereenkomst"></input>
            </div>
        </div>
        <div class="form_gegevens">
            <h2>Information supervisor</h2>
            <div>
                <div>
                    <label>First name<label>
                    <input type="text" name="firstNameSupervisor"></input>
                </div>
                <div>
                    <label>Last name<label>
                    <input type="text" name="lastNameSupervisor"></input>
                </div>
                <div>
                    <label>Gender<label>
                    <select name="genderSupervisor">
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>
            </div>
            <div>
                <label>E-mail<label>
                <input type="email" name="emailSupervisor"></input>
            </div>
        </div>
        <div class="form_gegevens">
            <h2>Information Student</h2>
            <div>
                <div>
                    <label>First name</label>
                    <input type="text" name="firstNameStudent"></input>
                </div>
                <div>
                    <label>Last name</label>
                    <input type="text" name="lastNameStudent"></input>
                </div>
                <div>
                    <label>Gender</label>
                    <select name="genderStudent">
                        <option></option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>
            </div>
            <div>
                <label>Date of birth</label>
                <input type="date" name="dateOfBirthStudent"></input>
            </div>
            <div>
                <div>
                    <label>E-mail</label>
                    <input type="email" name="emailStudent"></input>
                </div>
                <div>
                    <label>Phone number</label>
                    <input type="tel" name="phoneNumberStudent"></input>
                </div>
            </div>
        </div>
        <?php
            subsidyResult();
        ?>
        <div>
            <input type="submit" name="register" value="Register"></input>
            <input type="button" name="reset" onclick='window.location.href="form.php"' value="Reset"></input>
        </div>
    </form>
</div>
<?php
    htmlFoot();
?>