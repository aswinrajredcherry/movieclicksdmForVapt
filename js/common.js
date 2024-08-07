/*
 * Author: shinith
 * Project :Movie click
 
 **/
 $(document).ready(function(){
  /*$('body').tooltip({
    selector: '[data-toggle="tooltip"]'
});*/
  var delid="";
 var deltype="";
 delfrm="";
    $('#delConDlg').on('show.bs.modal', function(e) {
        //alert($(e.relatedTarget).data('title'))
            deltype=$(e.relatedTarget).data('type');
            $("#delType").html($(e.relatedTarget).data('title'));
            delid=$(e.relatedTarget).data('delid');
            delfrm=$(e.relatedTarget).data('frm')?$(e.relatedTarget).data('frm'):"";
        });
        
        $(document).on("click","#btnDelete",function(){
             
       $.ajax({"url":ROOT+"ajax/delete-ajax.php",type:'post',data:{"action":"del"+deltype,"delid":delid},success:function(returnData){
             console.log(returnData); 
             try{
             resparray=$.parseJSON(returnData)   
             if(resparray.status=="offline"){
  $("<div id='onlinedelErr'>").addClass("callout callout-danger").html("Server is not responding please try again").appendTo("#delErr");  
  }  
             if(resparray.status=="done")
             {
                  if(delfrm){
                    $(delfrm).submit();
                  }
                 else{location.reload();}
             }
             if(resparray.error)
             {
              $("#delErr").html(resparray.error);
             }
             
         }catch(err){}
             
          }
      });
        });
 $(".datepicker").datepicker({format: "dd-mm-yyyy",autoclose: true,todayHighlight: true});

//$('[data-toggle="tooltip"]').tooltip(); 
 url=document.location.href;
 url=url.split("?")[0];
 //alert(url)
 $(".sidebar-menu a").each(function(index,elment){
if($(elment).attr("href").match(url))
{
$(elment).closest(".treeview").attr("class","treeview active");
$(elment).closest(".treeview-menu").attr("class","treeview-menu menu-open");
}
  
 });  
 /*ALLOW ONLY NUMERIC CONTENTS*/    
$(document).on("blur , keyup",".numeric",function(){
    val=this.value.replace("+","").replace(/ /g,'');
   newval=val.replace(/\D/g,'') 
        if(isNaN(val))
        {
            this.value=newval;
        }
        
    });
/*ALLOW ONLY NUMERIC CONTENTS*/    

 });
function pad (str, max) {
  str = str.toString();
  return str.length < max ? pad("0" + str, max) : str;
}
function changeUrl(url) {

            if (typeof (history.pushState) != "undefined") {
                var targetUrl = url,
        targetTitle = document.title;
    window.history.pushState({url: "" + targetUrl + ""}, targetTitle, targetUrl);
    ///setCurrentPage(targetUrl);
            } else {
                console.log("Browser does not support HTML5.");
            }
        }
function prtime () {
  now = new Date();
  year = "" + now.getFullYear();
  month = "" + (now.getMonth() + 1);
  month= month.length == 1?"0"+month:month;
  day = "" + now.getDate(); 
  day=day.length == 1?"0"+day:day;
  hour = "" + now.getHours(); 
  hour=hour.length == 1?"0"+hour:hour;
  minute = "" + now.getMinutes();
  minute=minute.length == 1?"0"+minute:minute;
  second = "" + now.getSeconds(); 
  second=second.length == 1?"0"+second:second;
  return day + "-" +month + "-" + year + " " +  hour + ":" + minute + ":" + second;
}


function fillColor(cnt){
  var r = 255,
  g = Math.floor((255 * (1-cnt))),
  g=g>255?255:g;
  return 'rgb('+r+','+g+',0)';
  //return 'rgb(100,250,60)';
}
function b64toBlob(b64Data, contentType, sliceSize) {
//console.log("contentType :"+contentType + " : sliceSize -->"+sliceSize);
contentType = contentType || '';
sliceSize = sliceSize || 512;
//console.log(" sliceSize 12–>"+sliceSize);
var byteCharacters = atob(b64Data);
var byteArrays = [];
for (var offset = 0; offset < byteCharacters.length; offset += sliceSize) {
var slice = byteCharacters.slice(offset, offset + sliceSize);
var byteNumbers = new Array(slice.length);
for (var i = 0; i < slice.length; i++) {
byteNumbers[i] = slice.charCodeAt(i);
}
var byteArray = new Uint8Array(byteNumbers);
byteArrays.push(byteArray);
}
var blob = new Blob(byteArrays, {type: contentType});
return blob;

} 
