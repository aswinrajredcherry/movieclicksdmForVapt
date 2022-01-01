<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Test image upload</title>
	<script src="js/jquery-2.1.4.min.js"></script>
	<script type="text/javascript">
		$(document).ready(function() {
var suported=["image/jpg","image/jpeg","image/png","application/pdf"];
var imgtype=["image/jpg","image/jpeg","image/png"];
var canvas;
var dataurl;
    $('#imageFile').change(function(evt) {

        var files = evt.target.files;
        var file = files[0];
        console.log(file.type);
        if (file) {
        	if(suported.includes(file.type)){
        	if(imgtype.includes(file.type))	
        	{var reader = new FileReader();
        	            reader.onload = function(e) {
        	                document.getElementById('preview').src = e.target.result;
        	                ResizeImage();
        	            };
        	reader.readAsDataURL(file);} else {
$("<div class='alert alert-success'>").html(file.name+" file selected").appendTo("#pageNot");
        	            } 
        	}else{
        		$("<div class='alert alert-danger'>").html("Unsupprted file").appendTo("#pageNot");
        	}
            
        }
    });
});

function ResizeImage() {
    if (window.File && window.FileReader && window.FileList && window.Blob) {
        var filesToUploads = document.getElementById('imageFile').files;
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
                var MAX_HEIGHT = 1000;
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
            }
            reader.readAsDataURL(file);

        }

    } else {
        alert('The File APIs are not fully supported in this browser.');
    }
}
function uploadImg(){
alert(dataurl)

}	</script>

</head>
<body>
<input id="imageFile" name="imageFile" type="file" class="imageFile"  accept="image/*,application/pdf"   /> 
<input type="button" value="Resize Image"  onclick="uploadImg()"/> 
<br/>
<img src="" id="preview" style="display:none;" >
<img src="" id="output">
<div id="pageNot"></div>
</body>
</html>