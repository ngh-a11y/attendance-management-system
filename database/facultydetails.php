<?php 
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendence app/database/database.php";
class faculty_details
{
    public function verifyUser($dbo,$un,$pw)
    {
        $rv=["id"=>-1,"status"=>"ERROR"];
        $c="select id,password from faculty_details where user_name=:un";
        $s=$dbo->conn->prepare($c);
        try{
        $s->execute([":un"=>$un]);
        if($s->rowCount()>0)
            {
                $result=$s->fetchAll(PDO::FETCH_ASSOC)[0];
                if($result['password']==$pw)
                {
                    $rv=["id"=>$result['id'],"status"=>"ALL OK"];
                }
            else{
                    $rv=["id"=>$result['id'],"status"=>"WRONG PASSWORD"];
            }
            }
        else{
            $rv=["id"=>-1,"status"=>"username doesnt exist"];
        }
        }
        catch(PDOException $e)
        {

        }
        return $rv;
    }
    public function getCoursesInASession($dbo, $sessionid,$facId)
    {
        $rv=[];
        $c="select cd.id, cd.code, cd.title from course_allotment as ca, course_details as cd where ca.course_id=cd.id and faculty_id=:facId and session_id=:sessionid";
        $s=$dbo->conn->prepare($c);
        try{
        $s->execute([":facId"=>$facId,":sessionid"=>$sessionid]);
        $rv=$s->fetchAll(PDO::FETCH_ASSOC);
        }
        catch(Exception $e){

        }
        return $rv;
    }
}
?>