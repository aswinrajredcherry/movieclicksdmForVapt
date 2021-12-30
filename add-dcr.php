<?php
include("template.php");
if(!$_SESSION["THUSER"]){
header("location:".ROOT);
}
head();
?>

<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.css"/>
<div class="wrapper">


<div  class="container" >
<div class="row">

<form name="frmdcr" id="frmdcr" method="post" >
<input type="hidden" name="action" value="dcrimges">
<div class="col-xs-12 text-left ">
<div class="form-group" style="padding-top: 0px;">

<div class="row">
<div class="col-xs-12 nopad">
<div class="col-xs-6 padr5" >
<select name="selMovie" id="selMovie" class="form-control inputsty fontw">

<?php $thobj=new MysqliDb(HOST,USER,PWD,DB);
$thobj->where("mv_date",date("Y-m-d"),"<=");
$thobj->where("mv.mv_status",9,"!=");
$thobj->where("mt.th_id",$_SESSION["THUSER"]);
$thobj->join("mv_mvtheatre mt","mt.mv_id=mv.mv_id");
$thobj->orderBy("mt.mt_id","DESC");
$movies=$thobj->get("mv_movie mv",null,"mv.mv_id,mv.mv_title,mt.dist_id");
echo $thobj->count>1?"<option value=''>Select Movie</option>":"";
foreach($movies as $mov){
echo "<option value='$mov[mv_id]'>$mov[mv_title]</option>";
}
?>
</select>
</div>
  
<div class="col-xs-6 padr5" style="font-size: 14px;"><input type="text" name="txtdt" id="txtdt" class="inputsty form-control dp" placeholder="Show Date"></div>
<div class="col-xs-12"> 
<div class="col-xs-2" style="padding-left: 10px">
<a href="javascript:void(0);" id="call_file_upload" class="btn btn-sm btn-primary " >Add DCR&nbsp; <i class="fa fa-image"></i>  </a></div>
</div>
<div class="col-xs-12 " style="padding-top:10px">
<div class="uploaded-img-wrap ">
<div id="image_preview"></div>

<div class="clearfix"></div>                      

</div>

</div>

</div>
</div>
<div class="row">
<input type="file" name="userfile" id="userfile" onchange="preview_image();" style="display:none;" capture="user" accept="image/*" >



<div style="clear: both;"></div>



</div>



<div class="col-xs-12 text-center mt-10">
<button class="btn btn-lg btn-danger okbtn" id="btnSave" type="button">SUBMIT</button> </div>
<div id="pageNot"></div>

<div class="clearfix"></div>
</form>

</div>
</div>
</div>
<a class="float-btn" href="<?php echo ROOT?>dashboard"><i class="fa fa-chevron-left"></i></a>
<?php footer();?>
<script src="<?php echo ROOT?>js/flatpickr.js"></script>
<script type="text/javascript">
  function preview_image() 
{$('#image_preview').html("");
 var total_file=document.getElementById("userfile").files.length;
    $("#pageNot").html("");
  $('#image_preview').append("<img class='center' src='"+URL.createObjectURL(event.target.files[0])+"' width='75%'>&nbsp;");
$("#btnSave").removeClass("hide");
 
}
jQuery(document).ready(function($) {
  $("#pageNot").html("");
  $(".dp").flatpickr({defaultDate:"<?php echo date("Y-m-d")?>",dateFormat: "Y-m-d",maxDate:"today"});
imgarr=[];
$("#btnSave").addClass("hide");
$(document).on("click", "#call_file_upload", function () {
$("#userfile").trigger('click');
});


$(document).on("click", "#btnSave", function () {
  $("#pageNot").html("");
 
formData = new FormData(document.querySelector("form"));
$.ajax({
url: '<?php echo ROOT?>ajax/file-ajax.php',
type: 'POST',
data: formData,
cache: false,
contentType: false,
processData: false,
dataType: 'json',
success: function (data) {
console.log(data)
if (data.status == "01") {
$('#image_preview').html("");
$("<span class='text-success'>"+data.msg+"</span>").appendTo("#pageNot");
 setTimeout(function(){$("#pageNot").html("")},3000);
$("#btnSave").addClass("hide");

} 
  else{
$("<span class='text-danger'>"+data.msg+"</span>").appendTo("#pageNot");
}
}
});

});
});
</script>

</body>
</html>