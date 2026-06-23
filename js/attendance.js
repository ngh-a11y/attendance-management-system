function getSessionHTML(rv)
{
    let x=``;
        x=`<option value=-1>SELECT ONE</option>`;
        let i=0;
        for(i=0;i<rv.length;i++)
        {
            let cs=rv[i];
            x=x+`<option value=${cs['id']}>${cs['year']+"  "+cs['term']}</option> `;
        }
        return x;


}
function loadSessions()
{
    $.ajax({
        url:"ajaxhandler/attendanceAJAX.php",
        type:"POST",
        dataType:"json",
        data:{action:"getSession"},
        beforeSend: function(e)
        {

        },
        success:function(rv)
        {
           // alert(JSON.stringify(rv));
            let x= getSessionHTML(rv);
            $("#ddlclass").html(x);

        },
        error:function(e)
        {
                alert("OOPS");
                 alert(e.responseText);
        }
    });
}
function getCourseCardHTML(classlist)
{
let x=``;
x=``;
let i=0;
for (i=0;i<classlist.length;i++)
{
    let cc=classlist[i];
    x=x+`<div class="classcard" data-classobject='${JSON.stringify(cc)}'>${cc['code']}</div>`;
}
return x;
}
function fetchFacultyCourses(facId,sessionid)

{
   
     $.ajax(

            {
                url:"ajaxhandler/attendanceAjax.php",
                type:"POST",
                dataType:"json",
                data:{facId:facId, sessionid:sessionid,action:"getFacultyCourses"},
                beforeSend:function(e){
                        
                },
                success:function(rv){
                   // alert(JSON.stringify(rv));
                   let x=getCourseCardHTML(rv);
                   $("#classlistarea").html(x);

                },
                error: function(e){
                   
                }
            }
        );
        
}
function getClassdetailsAreaHTML(classobject)
{
    let dobj=new Date();
    let ondate=`2026-01-01`;
    let year=dobj.getFullYear();
    let month=dobj.getMonth()+1;
    if(month<10)
    {
        month="0"+month;
    }
    let day=dobj.getDate();
      if(day<10)
    {
        day="0"+day;
    }

    ondate=year+"-"+month+"-"+day;
    //alert(ondate);
    let x=`<div class="classdetails">
                <div class="code-area">${classobject['code']}</div>
                <div class="title-area">${classobject['title']}</div>
                <div class="ondate-area">
                    <input type="date" value="${ondate}" id="dtpondate">
                </div></div>`;
    return x;
}
function getStudentListHTML(studentList){
let x=`<div class="studentlist"><label>STUDENT LIST</label></div>`;
let i=0;
for (i=0;i<studentList.length;i++){
    let cs=studentList[i];
    let checkedState=``;
    if (cs['isPresent']=='YES')
    {
        checkedState=`checked`;
    }
               x=x+ `<div class="studentdetails" >
                <div class="slno-area">${(i+1)}</div>
                <div class="rollno-area">${cs['roll_no']}</div>
                <div class="name-area">${cs['name']}</div>
                <div class="checkbox-area" data-studentid=${cs['id']}><input type="checkbox" class="cbpresent" data-studentid=${cs['id']} ${checkedState}></div>
                 </div>`;

        }
       x=x+`<div class="reportsection">
        <button id="btnReport">REPORT</button>
    </div>
    <div id="divReport></div>`;
return x;
}
function fetchStudentList(sessionid,classid,facid,ondate)
{
     $.ajax(
            {
                url:"ajaxhandler/attendanceAjax.php",
                type:"POST",
                dataType:"json",
                data:{facid:facid,ondate:ondate,sessionid:sessionid, classid:classid,action:"getStudentList"},
                beforeSend:function(e){

                },
                success:function(rv){
                    alert(JSON.stringify(rv));
                   let x=getStudentListHTML(rv);
                   $("#studentlistarea").html(x);
                },
                error: function(e){
                    alert("fah");
                }
            }
        );
}
function saveAttendance(studentid,courseid,facultyid,sessionid,ondate,ispresent)
{
    
     $.ajax(

            {
                url:"ajaxhandler/attendanceAJAX.php",
                type:"POST",
                dataType:"json",
                data:{studentid:studentid,courseid:courseid,facultyid:facultyid,sessionid:sessionid,ondate:ondate,action:"saveattendance",ispresent:ispresent},
                beforeSend:function(e){
                        
                },
                success:function(rv){
                 // alert(JSON.stringify(rv));

                },
                error:function(xhr,status,error){
                    alert(xhr.responseText);
                }
            }
        );
}
function downloadCSV(sessionid,classid,facid)
{
     $.ajax(
            {
                url:"ajaxhandler/attendanceAjax.php",
                type:"POST",
                dataType:"json",
                data:{facid:facid,sessionid:sessionid, classid:classid,action:"downloadReport"},
                beforeSend:function(e){

                },
                success:function(rv){
                   // alert(JSON.stringify(rv));
                   let x=`<object data=${rv['filename']} type="text/html" target="_parent"></object>
                   `;
                   $("#divReport").html(x);
                },
                error: function(e){
                    alert("fah2");
                }
            }
        );
}
$(function(e)
{
    $(document).on("click","#btnlogout",function(ee)
    {
        $.ajax(
            {
                url:"ajaxhandler/logoutAjax.php",
                type:"POST",
                dataType:"json",
                data:{id:1},
                beforeSend:function(e){

                },
                success:function(e){
                    document.location.replace("login.php")
                },
                error:function(xhr,status,error){
                    alert("something went wrong");
                }
            }
        );
    });
    loadSessions();
    $(document).on("change","#ddlclass",function(e){
        $("#classlistarea").html(``);
        $("#classdetailsarea").html(``);
        $("#studentlistarea").html(``);


        let si=$("#ddlclass").val();
        if(si!=-1)
        {
            //alert(si)
            let sessionid=si;
            let facId=$("#hiddenFacId").val();
            fetchFacultyCourses(facId,sessionid);
        }
    });
    $(document).on("click",".classcard",function(e)
    {
    let classobject=$(this).data("classobject");
    //alert(JSON.stringify(classobject));
    $("#hiddenSelectedCourseID").val(classobject["id"]);
    let x=getClassdetailsAreaHTML(classobject);
    $("#classdetailsarea").html(x);
    let sessionid=$("#ddlclass").val();
    let classid=classobject['id'];
    let facid=$("#hiddenFacId").val();
    let ondate=$("#dtpondate").val();
    if(sessionid!=-1)
    {
    fetchStudentList(sessionid,classid,facid,ondate);  
    }
    });
    $(document).on("click",".cbpresent",function(e){
            //alert("ok");
            let ispresent=this.checked;
            if(ispresent)
            {
                ispresent="YES";
            }
            else
            {
                ispresent="NO";
            }
           // alert(ispresent);
            let studentid=$(this).data("studentid");
            let courseid=$("#hiddenSelectedCourseID").val();
            let facultyid=$("#hiddenFacId").val();
            let sessionid=$("#ddlclass").val();
           let ondate=$("#dtpondate").val();
        //alert(studentid,+courseid+" "+facultyid+" "+sessionid+""+ondate);
        saveAttendance(studentid,courseid,facultyid,sessionid,ondate,ispresent );
    });
    $(document).on("change","#dtpondate",function(e){
        //alert($("#dtpondate").val());
        let sessionid=$("#ddlclass").val();
        let classid=$("#hiddenSelectedCourseID").val();
        let facid=$("#hiddenFacId").val();
        let ondate=$("#dtpondate").val();
        if(sessionid!=-1)
        {
        fetchStudentList(sessionid,classid,facid,ondate);  
        }
        });
    $(document).on("click","#btnReport",function(e){
        alert("clicked");
            let sessionid=$("#ddlclass").val();
            let classid=$("#hiddenSelectedCourseID").val();
            let facid=$("#hiddenFacId").val();
            downloadCSV(sessionid,classid,facid);

    });
    });
