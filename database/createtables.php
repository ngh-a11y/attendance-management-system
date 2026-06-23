<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path."/attendence app/database/database.php";
function clearTable($dbo,$tabname)
{
    $c="delete from :tabname";
    $s=$dbo->conn->prepare($c);
    try{
        $s->execute([":tabname"=>$tabname]);

    }
    catch(PDOException $oo){}

    }

$dbo= new Database();
$c="create table student_details
(id int auto_increment primary key,
roll_no varchar(20) unique,
name varchar(50)
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>student_details created");
}
catch(PDOException $o)
{
echo("<br>student_details not created");
}

$c="create table course_details
(id int auto_increment primary key,
code varchar(20) unique,
title varchar(50),
credit int
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>course_details created");
}
catch(PDOException $o)
{
echo("<br>course_details not created");
}

$c="create table faculty_details
(id int auto_increment primary key,
user_name varchar(20) unique,
name varchar(50),
password varchar(50)
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>faculty_details created");
}
catch(PDOException $o)
{
echo("<br>faculty_details not created");
}

$c="create table session_details
(id int auto_increment primary key,
year int,
term varchar(20),
name varchar(50),
unique(year,term)
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>session_details created");
}
catch(PDOException $o)
{
echo("<br>session_details not created");
}

$c="create table course_registration
(student_id int,
course_id int,
session_id int,
primary key(student_id,course_id,session_id)
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>course_registration created");
}
catch(PDOException $o)
{
echo("<br>course_registration not created");
}

$c="create table course_allotment
(faculty_id int,
course_id int,
session_id int,
primary key(faculty_id,course_id,session_id)
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>course_allotment created");
}
catch(PDOException $o)
{
echo("<br>course_allotment not created");
}
$c="create table attendence_details
(faculty_id int,
course_id int,
session_id int,
student_id int,
on_date date,
status varchar(10),
primary key(faculty_id,course_id,session_id,student_id,on_date)
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>attendence_details created");
}
catch(PDOException $o)
{
echo("<br>attendence_details not created");
}

$c="insert into student_details
(id, roll_no, name)
values
(1,'CS101', 'Aarav Sharma'),
(2,'CS102', 'Priya Singh'),
(3,'CS103', 'Rahul Verma'),
(4,'CS104', 'Sneha Gupta'),
(5,'CS105', 'Aditya Mishra'),
(6,'CS106', 'Neha Joshi'),
(7,'CS107', 'Karan Mehta'),
(8,'CS108', 'Ananya Kapoor')";

$s=$dbo->conn->prepare($c);
try {
    $s->execute();
}
catch(PDOException $o){
    echo("<br>duplicate entry");
}

$c="insert into faculty_details
(id,user_name,password, name)
values
(1, 'rsharma', 'rahul123', 'Rahul Sharma'),
(2, 'psingh', 'priya123', 'Priya Singh'),
(3, 'amitk', 'amit123', 'Amit Kumar'),
(4, 'njoshi', 'neha123', 'Neha Joshi'),
(5, 'vmehta', 'vikas123', 'Vikas Mehta')";


$s=$dbo->conn->prepare($c);
try {
    $s->execute();
}
catch(PDOException $o){
    echo("<br>duplicate entry");
}

$c="insert into session_details
(id,year, term)
values
(1, 2025, ' Odd Semester'),
(2, 2025, ' Even Semester'),
(3, 2026, ' Odd Semester')";

$s=$dbo->conn->prepare($c);
try {
    $s->execute();
}
catch(PDOException $o){
    echo("<br>duplicate entry");
}

$c="insert into course_details
(id, title,code, credit)
values
(1, 'Database Management System', 'CS201', 4),
(2, 'Data Structures', 'CS202', 3),
(3, 'Operating Systems', 'CS203', 4),
(4, 'Computer Networks', 'CS204', 3),
(5, 'Thermodynamics', 'CH201', 4)";

$s=$dbo->conn->prepare($c);
try {
    $s->execute();
}
catch(PDOException $o){
    echo("<br>duplicate entry");
}

clearTable($dbo,"course_registration");
$c="insert into course_registration
(student_id,course_id,session_id)
values 
(:sid,:cid,:sessid)";
$s=$dbo->conn->prepare($c);
//iterate over all 8 students,for each of them choose  max 3 values from 1 to 6?
for($i=1;$i<=8;$i++)
{
    for ($j=0;$j<4;$j++) 
{
    $cid=rand(1,6);
    try{
    $s->execute([":sid"=>$i,":cid"=>$cid,":sessid"=>1]);
    }
    catch(PDOException $pe)
    {

    }
    $cid=rand(1,6);
    try{
        $s->execute([":sid"=>$i,":cid"=>$cid,":sessid"=>2]);
    }
    catch(PDOException $pe)
    {

    }
}
}
clearTable($dbo,"course_allotment");
$c="insert into course_allotment
(faculty_id,course_id,session_id)
values 
(:fid,:cid,:sessid)";
$s=$dbo->conn->prepare($c);
for($i=1;$i<=5;$i++)
{
    for ($j=0;$j<2;$j++) 
{
    $cid=rand(1,6);
    try{
    $s->execute([":fid"=>$i,":cid"=>$cid,":sessid"=>1]);
    }
    catch(PDOException $pe)
    {

    }
    $cid=rand(1,6);
    try{
        $s->execute([":fid"=>$i,":cid"=>$cid,":sessid"=>2]);
    }
    catch(PDOException $pe)
    {

    }
}
}
?>