<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/ATTENDENCE APP/database/database.php";
require_once $path."/ATTENDENCE APP/database/facultydetails.php";
$action=$_REQUEST["action"];
if(!empty($action))
    {
        if($action=="verifyUser")
            {
                $un=$_POST["user_name"];
                $pw=$_POST["password"];
               // $rv=["un"=>$un,"pw"=>$pw];
                //echo json_encode($rv);
                $dbo=new Database(); 
                $fdo=new faculty_details();
                $rv=$fdo-> verifyUser($dbo,$un,$pw);
                if($rv['status']=="ALL OK")
               
            {
                session_start();
                $_SESSION['current_user']=$rv['id'];
            }
            for($i=0;$i<100;$i++)
                {
                    for($j=0;$j<100;$j++)
                        {

                        }
                }
             echo json_encode($rv);
            }
    }

?>
