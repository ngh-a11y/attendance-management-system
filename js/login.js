function tryLogin()
{
	let un=$("#txtUsername").val();
	let  pw=$("#txtPassword").val();
	if(un.trim()!=="" && pw.trim()!=="")
	{
		$.ajax({
			url:"ajaxhandler/loginAjax.php",
			type:"POST",
			dataType:"json",
			data:{user_name:un,password:pw, action:"verifyUser"},
			beforeSend:function(){
				//alert("about to make an ajax call");
				$("#diverror").removeClass("applyerrordiv");
				$("#lockscreen").addClass("applylockscreen");

				//$("#errormessage").text("");

			},
			
			success:function(rv){
			//alert(JSON.stringify(rv));
			$("#lockscreen").removeClass("applylockscreen");
			if(rv['status']=="ALL OK")
			{
				document.location.replace("attendance.php");

			}
			else 
			{
				//alert(rv['status']); 
				$("#diverror").addClass("applyerrordiv");
				$("#errormessage").text(rv['status']);
			}
			},
			error:function(){
				alert("oops something went wrong");
			}
		})
	};
}

$(function(e){
	$(document).on("keyup", "input", function (e){
		$("#diverror").removeClass("applyerrordiv");
		$("#errormessage").text(rv['status']);
		let un=$("#txtUsername").val();
		let pw=$("#txtPassword").val();
		if(un.trim()!==""&& pw.trim()!=="")
		{
			$("#btnlogin").removeClass("inactivecolor");
			$("#btnlogin").addClass("activecolor");
		}
		else{
			$("#btnlogin").removeClass("activecolor");
			$("#btnlogin").addClass("inactivecolor");
		}
	});
	$(document).on("click","#btnlogin", function(e){
		tryLogin();
	});
});