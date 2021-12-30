<?php
include("template.php");
if(!$_SESSION["THUSER"]){
header("location:".ROOT);
}
head();
?>

<div class="wrapper">


<div  class="container" >
<div class="row">

<form name="frmshwdet" id="frmshwdet" method="post" >
<input type="hidden" name="action" value="inputData">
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
<div class="col-xs-6 " style="padding-top:10px">

<a href="javascript:void(0);" id="call_file_upload" class="btn btn-primary" ><i class="fa fa-plus"></i>&nbsp;Images&nbsp;<!-- <i class="fa fa-image"></i> -->  </a>
</div>
</div>
</div>
<div class="row">
<form method="post" enctype="multipart/form-data" action="upload.php" id="form_image" name="form_image" onsubmit="return false">
<div >
<input type="file" name="userfile" id="userfile" style="display:none;" capture="user" accept="image/*" >

</div>
<div class="uploaded-img-wrap">
<div class="col-xs-12 img-box"></div>
</div>
<div class="clearfix"></div>                      
</form>
</div>
<div style="clear: both;"></div>
<div id="clsWrpr"></div>




</div>



<div class="col-xs-12 text-center mt-10">
<button class="btn btn-lg btn-danger okbtn" id="btnSave" type="button">SUBMIT</button> </div>
<div class="clearfix"></div>
<div id="pageNot"></div>
</form>

</div>
</div>
</div>
<a class="float-btn" href="<?php echo ROOT?>dashboard"><i class="fa fa-chevron-left"></i></a>
<?php footer();?>
<script type="text/javascript">
jQuery(document).ready(function($) {
imgarr=[];
$("#btnSave").addClass("hide");
$(document).on("click", "#call_file_upload", function () {
$("#userfile").trigger('click');
});
$(document).on('click', '.btnremove', function(event) {
  event.preventDefault();
  remimg=$(this).data("img")
  imgarr.splice(imgarr.indexOf(remimg), 1);
  $.ajax({
    url: '<?php echo ROOT?>ajax/file-ajax.php',
    type: 'POST',
    data: {"action": "removeimg","img":remimg},
  })
  .done(function(data) {
    console.log(data);
  });
    $(this).closest('.imgwrp').remove();
  if(imgarr[0]){
$("#btnSave").removeClass("hide");
 } else{
$("#btnSave").addClass("hide");
 }
});
$(document).on('click', '#btnSave', function(event) {
  event.preventDefault();
  $.ajax({
    url: '<?php echo ROOT?>ajax/file-ajax.php',
    type: 'POST',
    data: {"action": 'addFiles',"movid":$("#selMovie").val(),"imgarr":imgarr},
    success:function(resposne){
console.log(resposne);
jsnres=$.parseJSON(resposne);
if(jsnres.status=="01"){
imgarr=[];$(".img-box").html("");
 $("#btnSave").addClass("hide");

}
    }
  })
  .done(function() {
    console.log("success");
  });
  
});
$(document).on("change", "#userfile", function () {
 
formData = new FormData(document.querySelector("form"));
$.ajax({
url: 'upload.php',
type: 'POST',
data: formData,
cache: false,
contentType: false,
processData: false,
dataType: 'json',
success: function (data) {
if (data.result == "success") {
$('<div class="col-xs-12 mb-20 imgwrp"><div class="col-xs-6"><img class="multi-img img-responsive" src="'+data.imgs+'" width="200" height="150"></div><div class="col-xs-6" style="padding-top: 30px;"><button class="btn btn-sm btn-warning btnremove" data-img="'+data.imgname+'">Remove<i class="fa fa-close"></i></button></div></div>').appendTo(".img-box");
imgarr.push(data.imgname);
console.log(imgarr)
if(imgarr[0]){
$("#btnSave").removeClass("hide");
 } else{
$("#btnSave").addClass("hide");

 }
} else{
console.log(data.msg);
}
}
});

});
});
</script>

</body>
</html>