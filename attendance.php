<?php
session_start();
if (isset($_SESSION["current_user"]))
    {
        $facId=$_SESSION["current_user"];
    }
else
    {
    header("location:"."/ATTENDENCE APP/login.php");
    die();
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/attendance.css">
        <title>doc</title>
</head>
<body>
   <!-- <h1>Hello</h1>
    <button id="btnlogout">LOGOUT</button>-->
    <div class="page">
        <div class="header-area">
            <div class="logo-area"><h1 class="logo">ATTENDANCE APP</h1></div>
            <div class="logout-area"><button class="btnlogout">LOGOUT</button></div>
        </div>
        <div class="session-area">
            <div class="label-area"><label>SESSION</label></div>
            <div class="dropdown-area">
                <select class="ddlclass" id="ddlclass">
                    <!--<option>SELECT ONE</option>
                    <option>2023 AUTUMN</option>
                    <option>2023 SPRING</option>-->
                </select>
            </div>
        </div>
        <div class="classlist-area" id="classlistarea">
            <!--<div class="classcard">CS101</div>
            <div class="classcard">CS101</div>
            <div class="classcard">CS101</div>
            <div class="classcard">CS101</div>
            <div class="classcard">CS101</div>
            <div class="classcard">CS101</div>
            <div class="classcard">CS101</div> -->

        </div>
        <div class="classdetails-area" id="classdetailsarea">
            <!--<div class="classdetails">
                <div class="code-area">CS101</div>
                <div class="title-area">INTRODUCTION TO SCINTIFIC COMPUTING</div>
                <div class="ondate-area">
                    <input type="date">
                </div>-->
        </div>
        <div class="studentlist-area" id="studentlistarea">
          <!--  <div class="studentlist"> 
            <div class="studentdetails">
                <div class="slno-area">001</div>
                <div class="rollno-area">CSB101</div>
                <div class="name-area">NITYA GUPTA</div>
                <div class="checkbox-area"><input type="checkbox"></div>
            </div>
             <div class="studentdetails">
                <div class="slno-area">001</div>
                <div class="rollno-area">CSB101</div>
                <div class="name-area">NITYA GUPTA</div>
                <div class="checkbox-area"><input type="checkbox"></div>
            </div>
             <div class="studentdetails">
                <div class="slno-area">001</div>
                <div class="rollno-area">CSB101</div>
                <div class="name-area">NITYA GUPTA</div>
                <div class="checkbox-area"><input type="checkbox"></div>
            </div>
             <div class="studentdetails">
                <div class="slno-area">001</div>
                <div class="rollno-area">CSB101</div>
                <div class="name-area">NITYA GUPTA</div>
                <div class="checkbox-area"><input type="checkbox"></div>
            </div>
             <div class="studentdetails">
                <div class="slno-area">001</div>
                <div class="rollno-area">CSB101</div>
                <div class="name-area">NITYA GUPTA</div>
                <div class="checkbox-area"><input type="checkbox"></div>
            </div>-->
            
        </div>
    </div>
    <input type="hidden" id="hiddenFacId" value=<?php echo($facId)?>>
    <input type="hidden" id="hiddenSelectedCourseID" value=-1>
    <script src="js/jquery.js"></script>
    <script src="js/attendance.js"></script>
</body>
</html>
 