<!DOCTYPE html>
<html lang="en">
<head>
    <title>Contact Us</title>
</head>
<?php 
    session_start();
    if(isset($_SESSION['username']))
        include "template/header-name.php";
    else
        include "template/header.php";
?>

<div style="margin-top:150px;">
    <form style="padding:50px;">
        <h3>Abhinav Kumar</h3><br>
        <a href="https://www.linkedin.com/in/abhinav-kumar-8446bb251" class="register"><i class="fab fa-linkedin pr-1"></i>Linkedin</a>
        <a href="https://myaccount.google.com/?hl=en_GB&utm_source=OGB&utm_medium=act&gar=WzEyMF0&pli=1" class="register"><i class="fab fa-google pr-1"></i> Gmail</a>
        <a href="https://github.com/Abhinavkumar20026" class="register"><i class="fab fa-github pr-1"></i> Github</a>
        <br><br><br>
        <a href="index.php" class="register">Back</a>
    </form>
</div>

<?php include "template/footer.php" ?>

</html>