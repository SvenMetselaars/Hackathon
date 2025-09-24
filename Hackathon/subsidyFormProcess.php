<?php
include("inc/functions.php");

$opleider = $_POST["opleider"];
$startDatum = $_POST["startDatum"];
$eindDatum = $_POST["eindDatum"];
$stageUren = $_POST["stageUren"];
$firstNameSupervisor = $_POST["firstNameSupervisor"];
$lastNameSupervisor = $_POST["lastNameSupervisor"];
$genderSupervisor = $_POST["genderSupervisor"];
$emailSupervisor = $_POST["emailSupervisor"];
$firstNameStudent = $_POST["firstNameStudent"];
$lastNameStudent = $_POST["lastNameStudent"];
$dateOfBirthStudent = $_POST["dateOfBirthStudent"];
$genderStudent = $_POST["genderStudent"];
$emailStudent = $_POST["emailStudent"];
$phoneNumberStudent = $_POST["phoneNumberStudent"];

$host = "localhost";
$dbname = "form_hackathon";
$username = "root";
$password = "";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (mysqli_connect_errno())
{
    die("Connection error: " . mysqli_connect_error());
}

$sql = "INSERT INTO subsidie_aanvraag (opleider, startdatum, einddatum, stageUren, stageOvereenkomst, firstNameSupervisor, lastNameSupervisor, genderSupervisor, emailSupervisor, firstNameStudent, lastNameStudent, dateOfBirthStudent, genderStudent, emailStudent, phoneNumberStudent)
        VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_stmt_init($conn);

if (! mysqli_stmt_prepare($stmt, $sql))
{
    die(mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "sssibsssssssssi",
$opleider,
$startDatum,
$eindDatum,
$stageUren,
$stageOvereenkomst,
$firstNameSupervisor,
$lastNameSupervisor,
$genderSupervisor,
$emailSupervisor,
$firstNameStudent,
$lastNameStudent,
$dateOfBirthStudent,
$genderStudent,
$emailStudent,
$phoneNumberStudent);

mysqli_stmt_execute($stmt);

echo "request submitted.<br />";
echo "<a href='index.php'>Back to homepage</a>"
?>