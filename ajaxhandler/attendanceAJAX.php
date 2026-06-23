<?php 
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendence app/database/database.php";
require_once $path."/attendence app/database/sessionDetails.php";
require_once $path."/attendence app/database/facultydetails.php";
require_once $path."/attendence app/database/courseRegistrationDetails.php";
require_once $path."/attendence app/database/attendanceDetails.php";
function createCSVReport($list,$filename)
{
    $error=0;
    $path=$_SERVER['DOCUMENT_ROOT'];
    $finalFileName=$path.$filename;
    try{
        $fp=fopen($finalFileName,"w");
        foreach($list as $line)
            {
                fputcsv($fp,$line);
            }
    }
    catch(Exception $e){
        $error=1;

    }
}

if(isset($_REQUEST['action']))
    {
        $action=$_REQUEST['action'];
        if($action=="getSession")
            {
                $dbo=new Database();
                $sobj=new SessionDetails();
                $rv=$sobj->getSessions($dbo);
               // $rv=["2025 Even Semester","2025 Odd Semester","2025 Even Semester"];
                echo json_encode($rv);
            }
        if($action=="getFacultyCourses")

                {
                    $facId=$_POST['facId'];
                    $sessionid=$_POST['sessionid'];
                    $dbo=new Database();
                    $fo=new faculty_details();
                    $rv=$fo->getCoursesInASession($dbo,$sessionid,$facId);
                    //$rv=[];
                    echo json_encode($rv);
                }
       if($action=="getStudentList")

                {
                    $classid=$_POST['classid'];
                    $sessionid=$_POST['sessionid'];
                    $facid=$_POST['facid'];
                    $ondate=$_POST['ondate'];
                    $dbo=new Database();
                    $crgo=new courseRegistrationDetails();
                    $allstudents=$crgo->getRegisteredStudents($dbo,$classid,$sessionid);
                    $ado=new attendanceDetails();
                    $presentStudents=$ado->getPresentListOfAClassByAFacOnADate($dbo,$sessionid,$classid,$facid,$ondate);
                    for ($i=0;$i<count($allstudents);$i++)
                        {
                            $allstudents[$i]['isPresent']='NO';
                            for ($j=0;$j<count($presentStudents);$j++)
                            {
                                if($allstudents[$i]['id']==$presentStudents[$j]['student_id'])
                                    {
                                        $allstudents[$i]['isPresent']='YES';
                                        break;
                                    }
                    //$rv=[];
                            }
                        }
                    echo json_encode($allstudents);
                }
            if($action=="saveattendance")
              {
                    $studentid=$_POST['studentid'];
                    $courseid=$_POST['courseid'];
                    $facultyid=$_POST['facultyid'];
                    $sessionid=$_POST['sessionid'];
                    $ondate=$_POST['ondate'];
                    $status=$_POST['ispresent'];
                    $dbo=new Database();
                    $ado=new attendanceDetails(); 
                    $rv=$ado->saveattendance($dbo,$sessionid,$courseid,$facultyid,$studentid,$ondate, $status);
                    echo json_encode($rv);
                } 
              if($action=="downloadReport")
              {
                    $courseid=$_POST['classid'];
                    $facultyid=$_POST['facid'];
                    $sessionid=$_POST['sessionid'];
                    
                    $dbo=new Database();
                    $ado=new attendanceDetails(); 
                    //$rv=$ado->saveattendance($dbo,$sessionid,$courseid,$facultyid,$studentid,$ondate, $status);
                    $list=[[1,"csb201",20.00],
                    [1,"csb201",20.00],
                    [1,"csb201",20.00]];
                    $filename="/ATTENDENCE APP/REPORT.csv";
                    $rv=["filename"=>$filename];
                    createCSVReport($list,$filename);
                    echo json_encode($rv);
                } 
    }

?>