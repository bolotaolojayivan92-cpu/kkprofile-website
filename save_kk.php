<?php
$conn = mysqli_connect("localhost","root","jesusandmary","kkprofile");

if(!$conn){
    die("DB Error");
}

$sql = "INSERT INTO kkprofile (
    last_name, first_name, middle_name, suffix,
    purok_zone, barangay, city, province, region,
    sex, age, birthday, email, contact,
    civil_status, youth_classification, youth_age_group,
    work_status, educational_background,
    registered_sk, voted_last_sk, vote_times,
    registered_national, attended_kk, not_attended_reason
) VALUES (
    '$_POST[last_name]','$_POST[first_name]','$_POST[middle_name]','$_POST[suffix]',
    '$_POST[purok_zone]','$_POST[barangay]','$_POST[city]','$_POST[province]','$_POST[region]',
    '$_POST[sex]','$_POST[age]','$_POST[birthday]','$_POST[email]','$_POST[contact]',
    '$_POST[civil_status]','$_POST[youth_classification]','$_POST[youth_age_group]',
    '$_POST[work_status]','$_POST[educational_background]',
    '$_POST[registered_sk]','$_POST[voted_last_sk]','$_POST[vote_times]',
    '$_POST[registered_national]','$_POST[attended_kk]','$_POST[not_attended_reason]'
)";

mysqli_query($conn,$sql);

header("Location: success.php");
