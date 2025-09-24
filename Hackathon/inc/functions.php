<?php

function contactResult()
{
    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        extract($_POST);

        if (isset($_POST["contactPage_formSubmit"])) 
        {
            // All names become variables
            extract($_POST);

            if($contactPage_formFirstName != "" && $contactPage_formSurname != "")
            {
                $contactPage_formName = $contactPage_formFirstName . " " . $contactPage_formSurname;
            }
            else
            {
                $contactPage_formName = "";
            }

            $errors = array();
            if($contactPage_formName == "")
            {
                $errors[] = "Fill in your (full) name";
            }
            if($contactPage_formEmail == "")
            {
                $errors[] = "Fill in your E-Mail";
            }
            if($contactPage_formPhone == "")
            {
                $errors[] = "Fill in your phone number";
            }
            if($contactPage_formMessage == "")
            {
                $errors[] = "Fill in the message you wish to send";
            }

            // If person hasn't filled in everything, all filled in info becomes empty strings
            if($contactPage_formName == "" || $contactPage_formEmail == "" || $contactPage_formPhone == "" || $contactPage_formMessage == "")
            {
                $contactPage_formName = "";
                $contactPage_formEmail = "";
                $contactPage_formPhone = "";
                $contactPage_formMessage = "";
            }
            if(isset($errors) && count($errors) > 0)
            {
                echo "<h3>Please...</h3>";
                echo "<ul>";
                // Loop through all error messages and print each one of them in a list item
                foreach($errors as $key => $errorMessage)
                {
                    echo "<li>" . $errorMessage . "</li>";
                }
                echo "</ul>";
            }
            else
            {
                echo "<h3 class='contactPage_formMessageSentText'>Contact message is sent!</h3>";
            }
        }
        if(isset($_POST["contactPage_formReset"]))
        {
            header("refresh: 0");
        }
    }
}

function registerResult()
{
    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        extract($_POST);
        if($registerPage_formGeneralPractice == "")
        {
            $errorMessageRegister = "Please fill in the Name of the ganeral practice \n";
        }

        if($registerPage_formVisitAddress == "")
        {
            $errorMessageRegister = $errorMessageRegister . "Please fill in the visit address \n";
        }

        if($registerPage_formHouseNumber == "")
        {
            $errorMessageRegister = $errorMessageRegister . "Please fill in your house number \n";
        }

        if($registerPage_formPostalCode == "") 
        {
            $errorMessageRegister = $errorMessageRegister . "Please fill in your postal code \n";
        }

        if($registerPage_formCity_Village == "")
        {
            $errorMessageRegister = $errorMessageRegister . "please fill in the city/village your in \n";
        }

        if($registerPage_formPracticeManager == "")
        {
            $errorMessageRegister = $errorMessageRegister . "please fill in the practice manager \n";
        }

        if($registerPage_formEmailPracticeManager == "")
        {
            $errorMessageRegister = $errorMessageRegister . "please fill in the email of the practice manager \n";
        }

        if($registerPage_formPhonePracticeManager == "")
        {
            $errorMessageRegister = $errorMessageRegister . "please fill in the phone number of the practice owner \n";
        }

        if($registerPage_formI_Ban == "")
        {
            $errorMessageRegister = $errorMessageRegister . "please fill in a I-Ban \n";
        }

        if($registerPage_formPracticeManagerRegistration == "")
        {
            $errorMessageRegister = $errorMessageRegister . "please fill in the I-Ban Registration \n";
        }

        if($registerPage_formFirstName == "")
        {
            $errorMessageRegister = $errorMessageRegister . "please fill in the first name of the person of contact \n";
        }

        if($registerPage_formSurname == "")
        {
            $errorMessageRegister = $errorMessageRegister . "please fill in the surname of the person of contact \n";
        }

        if($registerPage_formEmail == "")
        {
            $errorMessageRegister = $errorMessageRegister . "please fill in the email of the person of contact \n";
        }

        if($registerPage_formPhone == "")
        {
            $errorMessageRegister = $errorMessageRegister . "please fill in the phone number of the person of contact \n";
        }
        
        if($register_creditcard == "")
        {
            $errorMessageRegister = $errorMessageRegister . "please fill in a copy of your ceditcard \n";
        }
        
        if($errorMessageRegister != "")
        {
            echo nl2br($errorMessageRegister);
        }

    }
}

function subsidyPathCourse()
{
    $path = $_GET["path"];
    $course = $_GET["course"];

    if ($path == "BOLST")
    {
        $path = "BOL-Student";
    }
    elseif ($path == "ACCBOLST")
    {
        $path = "Accompaniment BOL-Student";
    }
    elseif ($path == "BBLSTPLT")
    {
        $path = "BBL-Student (Pilot)";
    }
    elseif ($path == "ACCBBLST")
    {
        $path = "Accompaniment BBL-Student";
    }
    elseif ($path == "PRACTICLEARNTHRDPATH")
    {
        $path = "Practical Learning Third Path";
    }
    else
    {
        $path = "";
    }

    if ($course == "DOCASS")
    {
        $course = "Doctor's Assistant";
    }
    elseif ($course == "TRGENRSE")
    {
        $course = "Triage Nurse (GP Post)";
    }
    elseif ($course == "PRACTICASS")
    {
        $course = "Practice Assistant In General Practice";
    }
    elseif ($course == "PRACTICNRSE")
    {
        $course = "Practice Nurse In General Practice";
    }
    elseif ($course == "PHYSICASS")
    {
        $course = "Physician Assistant";
    }
    elseif ($course == "NRSESPECIAL")
    {
        $course = "Nursing Specialist";
    }
    else
    {
        $course = "";
    }
    echo "<h1 style='text-align:center;'>" . $path . "<br />" . $course . "</h1>";
}

function checkPathCourse($pageURL)
{
    $path = $_GET["path"];
    $course = $_GET["course"];

    if ($path == "" || $course = "")
    {
        header('Location: '. $pageURL);
    }
}

function subsidyResult()
{
    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        extract($_POST);
        if($opleider == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($startDatum == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($eindDatum == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($stageUren == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($stageOvereenkomst == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($firstNameSupervisor == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($lastNameSupervisor == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($genderSupervisor == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($emailSupervisor == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($firstNameStudent == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($lastNameStudent == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($genderStudent == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($dateOfBirthStudent == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($emailStudent == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($phoneNumberStudent == "")
        {
            $errorMessage = "Please fill in all fields \n";
        }
        if($errorMessage != "")
        {
            echo nl2br($errormessage);
        }
    }
}

function htmlHead($pageTitle)
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="stylesheets/style.css"></link>
        <link rel="icon" href="https://www.considium.nl/wp-content/uploads/2017/04/plus.png"></link>
        <title><?=$pageTitle?> - Hackathon</title>
    </head>
    <body>
    <header class="navBar">
        <nav>
            <ul>
                <?php
                if ($pageTitle == "Start" || $pageTitle == "Courses" || $pageTitle == "Subsidy Form")
                {
                    echo '<li><a id="everyPage_currentPage" href="index.php">Start</a></li>';
                }
                else
                {
                    echo '<li><a href="index.php">Start</a></li>';
                }
                if ($pageTitle == "Contact")
                {
                    echo '<li><a id="everyPage_currentPage" href="contact.php">Contact</a></li>';
                }
                else
                {
                    echo '<li><a href="contact.php">Contact</a></li>';
                }
                if ($pageTitle == "About Us")
                {
                    echo '<li><a id="everyPage_currentPage" href="aboutUs.php">About Us</a></li>';
                }
                else
                {
                    echo '<li><a href="aboutUs.php">About Us</a></li>';
                }
                ?>
            </ul>
            <div>
                <?php
                if ($pageTitle == "Log in" || $pageTitle == "Register")
                {
                    echo '<a id="everyPage_currentPage"href="login.php">Log in</a>';
                }
                else
                {
                    echo '<a href="login.php">Log in</a>';
                }
                ?>
            </div>
        </nav>
    </header>
    <?php
}

function htmlFoot()
{
    ?>
            <div class="htmlFootCss">
                <footer>
                    &copy; The PatSquad | <?php echo date("l, d F Y", time()); ?>
                </footer>
            </div>
        </body>
    </html>
    <?php
}
?>