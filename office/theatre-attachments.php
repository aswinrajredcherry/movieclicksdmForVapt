<?php
include("template.php");
head("Movieclick - Theatre Attachments");
main_nav();
?>
<style type="text/css">
.dropleft{right: 100%!important;left: auto!important;top: -10px!important;}
</style>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>
$(document).ready(function(){
$('#tblDcm').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false,
"pageLength": 100,
"aaSorting": []
});    

$(document).on("click",".modalImage",function(atg){
    atg.preventDefault();
    myimg=$(this).data("image");
    $("#imgWrpr").html("");
    $("<img src='"+myimg+"'>").appendTo("#imgWrpr");
    $("#mdlDcrImg").modal("show");
});
$(document).on("click","#btnPrint",function(){
    var cnt=$("#tblWrpr").clone();
    
    var head="<!DOCTYPE html><html><head><style>.noprint{display:none;}.table{border-collapse:collapse;margin-top:10px; page-break-after:auto}thead { display:table-header-group }th{font-size:10px;}td{font-size:10px;}.table > tbody > tr > td, .table > tbody > tr > th, .table > thead > tr > td, .table > thead > tr > th { padding: 4px;border: solid 1px #d7d7d7;}</style></head><body><div style='text-align: center;'><div style='font-size:15px'>Attachments</div></div><div style='' style='font-size:15px;font-weight:bold;'>DATE : "+rptdt+"</div>";
var foot="</body></html>";
var ifrm = document.createElement('iframe');
ifrm.width = '0';ifrm.height = '0';
ifrm.src = 'about:blank';
document.body.appendChild(ifrm);
//var ifrm = document.getElementById('prtFrame');
ifrm = (ifrm.contentWindow) ? ifrm.contentWindow : (ifrm.contentDocument.document) ? ifrm.contentDocument.document : ifrm.contentDocument;
ifrm.document.open();
ifrm.document.write(head+cnt.html()+foot);
ifrm.document.close();
ifrm.focus();
console.log(head+cnt.html()+foot);
//console.log(cnt.html());
ifrm.print(); 
});

});  
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->

<section class="content-header">
<h1>Theatre Attachments (Picture Ending Statements)</h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="#">Attachements</a></li>

</ol>
</section>
<!-- Main content -->
<?php if(!$_COOKIE['movieid']){?>
    <div  style="width: 400px; margin:auto;">
        <strong>Please Select Movie first</strong>
<div class="mt20">
        <?php $movobj=new MysqliDb(HOST,USER,PWD,DB); 
              $movobj->where("mv.mv_status",0);
              $movobj->orderBy("mv.mv_id");
              if($_SESSION["DIST"]){
              $movobj->where("dst.dist_id",$_SESSION["DIST"]);  
              }
              $movobj->join("mv_distributor dst","dst.dist_id=mv.dist_id");
              $mvarray=$movobj->get("mv_movie mv",null,"mv.mv_id,mv.mv_title");?>
        <select class="form-control selCookMov" >
          <option value="">Select Movie</option>
          <?php foreach($mvarray as $mov){
            $selected=$_COOKIE['movieid']==$mov["mv_id"]?'selected="selected"':"";
            echo "<option value='$mov[mv_id]' $selected>$mov[mv_title]</option>";
             }?>
        </select>
      </div>
  </div>
<?php }else{?> 
<section class="content">
<?php
$disbtn=false; 
$attachobj=new MysqliDb(HOST,USER,PWD,DB);
$distqry=$_SESSION['DIST']?" AND td.dist_id =$_SESSION[DIST]":"";
if($_SESSION['DIST']){
 $attachobj->where("mf.dist_id",$_SESSION["DIST"]);   
}
$attachobj->orderBy("mf.mf_id","DESC");
$attachobj->where("mf.mv_id",$_COOKIE["movieid"]);   
$attachobj->join("mv_movie mv","mv.mv_id=mf.mv_id");
$attachobj->join("mv_theatre th","th.th_id=mf.th_id");
$attachobj->join("mv_zone mz","mz.zn_id = th.th_zone");
$attachobj->join("mv_district ds","ds.dst_id = th.th_district");
$attachar=$attachobj->get("mv_files mf",null,"mf.mf_id,mf.mf_file,mf.mf_docname,DATE_FORMAT(mf.mf_date,'%d %b, %Y %h:%i %p') AS mf_date,mv.mv_title,th.th_sname,ds.dst_name as th_district,th.th_town");

?>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<div class=" col-md-4" >
<div id="dtpage"></div>
<br>    
</div>
<?php if($attachobj->count){?>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblDcm" class="table table-bordered table-hover">
<thead>
<tr>
<th width="8%" >Si NO</th>
<th width="10%" >District</th>
<th width="10%" >Town</th>
<th width="15%" >Theatre</th>
<th width="15%" >Movie</th>
<th width="10%" >Document Name</th>
<th width="10%" >Updated On</th>
<th width="15%" >File</th>
</tr>

</thead>
<tbody>
<?php
$delperm=check_access("attach_delete");

foreach($attachar as $attach):
$counter++;

?>
<tr>
<td><?php echo $counter?></td>
<td><?php echo $attach["th_district"];?></td>
<td><?php echo $attach["th_town"];?></td>
<td><?php echo $attach["th_sname"];?></td>
<td><?php echo $attach["mv_title"];?></td>
<td><?php echo $attach["mf_docname"];?></td>
<td><?php echo $attach["mf_date"];?></td>
<td class='noprint'>
    <div class="btn-group"><a class="dropdown-toggle" href="#"  type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-size:1.5em;padding:10px;"><i class="fa fa-ellipsis-v" aria-hidden="true"></i></a>
  <ul role="menu" class="dropdown-menu dropleft">
      <?php 
echo strstr($attach["mf_file"],"g")&& $attach["mf_file"]?"<li><a href='#' class='text-teal modalImage' data-image='".ROOT."uploads/".$attach["mf_file"]."' >View Attachment</a></li> ":"";
echo $attach["mf_file"]?"<li><a href='".ROOT."downloader?file=$attach[mf_file]&name=".urlencode($attach["mf_docname"])."' class='text-orange' target='_blank' >Download Attachment</a></li> ":"";
echo $delperm && $attach["mf_id"]?"<li><a href='javascript:void(0)' class='text-maroon' data-type='attachment' data-title='Attachment' data-toggle='modal' data-target='#delConDlg' data-delid='".$attach["mf_id"]."' >Delete</a></li>":"";
 ?>
</ul></div>
<?php echo $attach["dm_percent"]?"<strong>$attach[dm_percent] %</strong>":"";?>
</td>
</tr>
<?php endforeach;?>

</tbody>

</table>
</div>
<?php }  else { 
$disbtn=true; 
?>
<div class="clearfix"></div>
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
No attachments to show.
</div><br>
<?php } 
echo $disbtn?"":"<button type='button' id='btnPrint' class='btn btn-success pull-right'><i class='fa fa-print'></i>&nbsp;Print</button>";
?>


</div>
<!-- /.box-body -->

</div>
<!-- /.box -->
</div>
<!-- /.col -->
</div>
<!-- /.row -->
</section>
<!-- /.content -->
<?php }?>
</div>
<!-- /.content-wrapper -->

<!-- IMAGE MODAL -->
<div id="mdlDcrImg" class="modal fade">

<div class="modal-dialog" style="width:auto;">

<div class="modal-content">
<div class="modal-header">

<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
<h4 class="modal-title" >Uploaded DCR</h4>
</div>

<div class="modal-body">

<div class="box-body" id="imgWrpr">

</div>
</div>
</div>
</div>
</div>
<!-- IMAGE MODAL ENDS -->
<form name="frmGoDCR" id="frmGoDCR" target="_blank" method="post" action="<?php echo ADMINROOT?>dcr-detail" style="display:none;">
    <input type="hidden" name="godcrId" id="godcrId">
    <input type="hidden" name="godcrThid" id="godcrThid">
    <input type="hidden" name="godcrmvid" id="godcrmvid">
</form>
<?php footer();
