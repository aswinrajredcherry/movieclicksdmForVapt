<?php
include("template.php");
head();
?>

<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.css"/>
<div class="wrapper">


<div  class="container" >
<div class="row">

<form name="frmdcr" id="frmdcr" method="post" >
<input type="hidden" name="action" value="dcrimges">
<div class="col-xs-12 text-left ">
<div class="form-group" >

<div class="row">
<div class="col-xs-12" >
  <select name="selTheatre" id="selTheatre" class="form-control inputsty fontw">
    <?php 
$thobj=new MysqliDb(HOST,USER,PWD,DB);
$thobj->join("mv_mmtheatre mt","th.th_id=mt.th_id");
$thobj->where("th.th_status",0);
$thobj->where("JSON_CONTAINS(mt.mt_rep,'$_SESSION[RPUSER]')");
$theares=$thobj->get("mv_theatre th",null,"th.th_id,th.th_sname");
echo $thobj->count>1?"<option value=''>Select Theatre</option>":"";
foreach($theares as $th){
echo "<option value='$th[th_id]'>$th[th_sname]</option>";
}
    ?>
  </select>
</div>    
<div class="col-xs-12 nopad">
<div class="col-xs-6 padr5" >
<select name="selMovie" id="selMovie" class="form-control inputsty fontw">

</select>
</div>
  
<div class="col-xs-6 padl5" style="font-size: 14px;"><input type="text" name="txtdt" id="txtdt" class="inputsty form-control dp" placeholder="Show Date"></div>
<div class="col-xs-12"> 
<div class="col-xs-12 nopad">
<a href="javascript:void(0);" id="call_file_upload" class="btn btn-sm btn-danger  btn-block" style="font-size: 20px;">Select File <i class="fa fa-file"></i>  </a></div>
</div>
<div class="col-xs-12 " style="padding-top:10px">
<div class="uploaded-img-wrap ">
<div id="image_preview">
<img src="" id="preview" style="display:none;" >
<img src="" id="output" style="display:none;max-width: 100%;">
</div>

<div class="clearfix"></div>                      

</div>

</div>

</div>
</div>
<div class="row">
<input type="file" name="userfile" id="userfile"  style="display:none;" capture="user" accept="image/*,application/pdf" >



<div style="clear: both;"></div>


<div id="pdfName" class="col-md-12"></div>
</div>



<div class="col-xs-12 text-center mt-10">
<button class="btn btn-lg btn-danger okbtn" id="btnSave" style="display:none" type="submit">SUBMIT</button> </div>

<div class="clearfix"></div>
<div id="pageNot" class="mt20"></div>
</form>

</div>
</div>
</div>
<a class="float-btn" href="<?php echo ROOT?>rep/dashboard"><i class="fa fa-chevron-left"></i></a>
<?php footer();?>
<script src="<?php echo ROOT?>js/flatpickr.js"></script>
<script type="text/javascript">
jQuery(document).ready(function($) {
var suported=["image/jpg","image/jpeg","image/png","application/pdf"];
var imgtype=["image/jpg","image/jpeg","image/png"];
var canvas;
var dataurl;
var isimage=false;
$(document).on("change","#selTheatre",thUpdate);
thUpdate();
function thUpdate(){
$("#btnSave").hide();
$("#clsWrpr").html("");
$("#selScreen").html("");
$("#selMovie").html("");
myth=$("#selTheatre").val();
$.ajax({
  url: '<?php echo ROOT?>ajax/rep-ajax.php',
  type: 'POST',
  data: {"action": 'getScANDMv',"myth":myth},
})
.done(function(resposne) {
  try{
    jsn=$.parseJSON(resposne);
    if(jsn.status=='logout'){
      $("<div style='clear:both' class='alert alert-danger'>").html(jsn.msg).appendTo("#pageNot");
  return false;
    }
    jsclass=jsn.classes;
    if(jsn.movies.length>1){
      $("<option value=''>").html("Select Movie").appendTo("#selMovie");
    }
    $.each(jsn.movies,function(index,mv){
      $("<option value='"+mv.mv_id+"'>").html(mv.mv_title).appendTo("#selMovie");
    });
    
  }catch(exp){}
});
  }

$(document).on("change","#userfile",function(evt)
{
        var files = evt.target.files;
        var file = files[0];
        isimage=false;
        $("#preview,#btnSave,#output").hide();
        $("#pdfName").html("");
        if (file) {
          if(suported.includes(file.type)){
            $("#btnSave").show();
          if(imgtype.includes(file.type)) 
          {var reader = new FileReader();
                      reader.onload = function(e) {
                          document.getElementById('preview').src = e.target.result;
                          ResizeImage();
                      };
                      isimage=true;
          reader.readAsDataURL(file);} else {
$("<div class='alert alert-success'>").html(file.name).appendTo("#pdfName");
                      } 
          }else{
            $("<div class='alert alert-danger'>").html("Unsupprted file").appendTo("#pageNot");
          }
            
        }
});
function ResizeImage() {
    if (window.File && window.FileReader && window.FileList && window.Blob) {
        var filesToUploads = document.getElementById('userfile').files;
        var file = filesToUploads[0];
        if (file) {

            var reader = new FileReader();
            // Set the image once loaded into file reader
            reader.onload = function(e) {

                var img = document.createElement("img");
                img.src = e.target.result;

                canvas = document.createElement("canvas");
                var ctx = canvas.getContext("2d");
                ctx.drawImage(img, 0, 0);

                var MAX_WIDTH = 800;
                var MAX_HEIGHT = 800;
                var width = img.width;
                var height = img.height;

                if (width > height) {
                    if (width > MAX_WIDTH) {
                        height *= MAX_WIDTH / width;
                        width = MAX_WIDTH;
                    }
                } else {
                    if (height > MAX_HEIGHT) {
                        width *= MAX_HEIGHT / height;
                        height = MAX_HEIGHT;
                    }
                }
                canvas.width = width;
                canvas.height = height;
                var ctx = canvas.getContext("2d");
                ctx.drawImage(img, 0, 0, width, height);

                dataurl = canvas.toDataURL(file.type);
                document.getElementById('output').src = dataurl;
                $("#output").show();
            }
            reader.readAsDataURL(file);

        }

    } else {
        alert('The File APIs are not fully supported in this browser.');
    }
}



  $("#pageNot").html("");
  $(".dp").flatpickr({defaultDate:"<?php echo date("Y-m-d")?>",dateFormat: "Y-m-d",maxDate:"today"});
imgarr=[];
$(document).on("click", "#call_file_upload", function () {
$("#userfile").trigger('click');
});


$(document).on("submit", "#frmdcr", function (frm) {
    frm.preventDefault();
  $("#pageNot").html("");
  msg="";
  valid=true;
  if(!$("#selMovie").val())
    {valid=false;
  msg+="Please select Movie<br>";
    }
    if(!$("#txtdt").val())
    {valid=false;
  msg+="Please select Date<br>";
    }
    if(!valid){
        
        $("<div class='alert alert-danger'>").html(msg).appendTo("#pageNot");    
        return false;    
    }

  $("#btnSave").html("Please wait..").attr("disabled","disabled");
  console.log(isimage);
       var $data = new FormData($('#frmdcr')[0]);
        $data.append('isImage',isimage);
 if(isimage){
        $data.append('file',dataurl);
      }
        $.ajax({
            type: 'POST',
            url: '<?php echo ROOT?>ajax/file-ajax.php',
            data: $data,
            dataType: 'json',
            processData:false,
            contentType:false,
            cache: false,
            success: function(response) {
            
$("#btnSave").html("SUBMIT").removeAttr("disabled");
if (response.status == "01") {
$('#output').hide();
$("<div class='alert alert-success'>"+response.msg+"</div>").appendTo("#pageNot");
 setTimeout(function(){$("#pageNot").html("")},3000);
} 
  else{
$("<div class='alert alert-danger'>"+response.msg+"</div>").appendTo("#pageNot");
}
    
            },
            error: function(response) {
                
            },
        });
       


});
});
</script>

</body>
</html>