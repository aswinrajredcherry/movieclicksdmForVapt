<?php
include("template.php");
head("Movieclick - Pending theatres");
main_nav();
$date=$_GET["txtDate"]?$_GET["txtDate"]:date("Y-m-d");
$today=date("Y-m-d");
?>
<style type="text/css">
    .padbt5{padding-bottom: 5px;
padding-top: 5px;}

.padlr5{padding-left: 5px !important;
padding-right: 5px!important;}
.padl5{padding-left: 5px !important;
}
.pt10{padding-top: 10px!important;}
.padr5{
padding-right: 5px!important;}
.colred{color: #ff2121 !important;}
.fontw{font-weight: 700!important;}
.inputsty{border: 1px solid #858585;box-shadow: none!important;

color: #4a4a4a;margin: 10px 0px;font-size: 12px;
padding-left: 10px;}
.dropleft{right: 100%!important;left: auto!important;top: -10px!important;}
</style>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script type="text/javascript" src="<?php echo ROOT?>plugins/xlsx/xlsx.js"></script>
<script>
function html_table_to_excel(type)
    {
        var data = document.getElementById('tblPending');

        var file = XLSX.utils.table_to_book(data, {sheet: "sheet1"});

        XLSX.write(file, { bookType: type, bookSST: true, type: 'base64' });

        XLSX.writeFile(file, 'pending-theatres.' + type);
    }

    



$(document).ready(function(){
const export_button = document.getElementById('btnExcel');

    export_button.addEventListener('click', () =>  {
        html_table_to_excel('xlsx');
    });  
otable=$('#tblPending').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false,
"pageLength": 150,
"ajax":{
url :"<?php echo ROOT?>ajax/theatre-ajax.php", // json datasource
type: "POST",  // method  , by default get
"data":function(d){
d.action="getPending";
d.dat="<?php echo $date?>";
}
},
"aaSorting": [],
"footerCallback": function ( row, data, start, end, display ) {}
});  

setInterval(function(){otable.ajax.reload()},60000);  
var rptdt="<?php echo date("d-m-Y",strtotime($date));?>";
/*DATEPAGINATOR*/
//endDate:'<?php echo $today;?>',
var options = {
highlightToday: true,
selectedDate: '<?php echo $date;?>',
selectedDateFormat:  'YYYY-MM-DD',
"autoclose": true,
onSelectedDateChanged: function(event, date) {
var curdate=moment(date).format("YYYY-MM-DD");
$("#txtDate").val(curdate);
//$("#frmDate").submit();
location.href='<?php echo ADMINROOT?>pending-theatres?txtDate='+encodeURIComponent(curdate);

}
}
$('#dtpage').datepaginator(options);
/*DATEPAGINATOR ENDS*/
clicked=false;
}); 
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<form id="frmDate" method="post" action="">
<input type="hidden" name="txtDate" id="txtDate" value="<?php echo $date;?>" >
</form>
<section class="content-header">
<h1>Daily Pending Theatres  On <?php echo date("d-m-Y",strtotime($date));?></h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="#">Daily Pending Theatres</a></li>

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

<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<div class=" col-md-4" >
<div id="dtpage"></div>
<br>    
</div>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblPending" class="table table-bordered table-hover">
<thead>
<tr>
<th width="2%" >Si NO</th>
<th width="10%" >Zone</th>
<th width="10%" >District</th>
<th width="15%" >Theatre</th>
<th width="15%" >Movie</th>
<th width="10%" >Shows Updated</th>
</tr>

</thead>


</table>
</div>

<div class="clearfix"></div>
<br>
<button type='button' id='btnExcel'  class='btn btn-success pull-right'>Export to Excel</button>
</div>
<!-- /.box-body -->

</div>
<!-- /.box -->
</div>
<!-- /.col -->
</div>
<!-- /.row -->
</section>
<?php }?>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->

<div class="modal fade " id="mdlShowDetail" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="mdlShowDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left" id="mdlShowDetailLabel">Show details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <form name="frmshowDetail" id="frmshowDetail" action="" method="post">
        <input type="hidden" name="action" value="updateDetails">
        <input type="hidden" name="shDetailId" id="shDetailId" >
      <div class="modal-body">
        <div id="overlay" >
    
<div class="col-xs-12 ">
  <div class="col-xs-6 padlr5 ">

    <div>
     <span class="fontw"> Movie : </span> <span class="colred" id="mvname">  </span>
    </div>
    
  </div>
   <div class="col-xs-6 padlr5 ">

    <div>
     <span class="fontw"> Screen :
 </span> <span class="" id="scname">  </span>
    </div>
    
  </div>
</div>
<div class="col-xs-12 pt10">
 <div class="col-xs-6 padlr5 ">

    <div>
     <span class="fontw"> Date : 
 </span> <span class="" id="shdat">  </span>
    </div>
    
  </div><div class="col-xs-6 padlr5 ">

    <div>
     <span class="fontw"> Show Time :  </span> <span id="shtime">  </span>
    </div>
    
  </div>
  
</div>
<div id="dispWrp"></div>


<hr>
<div class="clearfix"></div>

  </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" id='btnUpdateDetail'>Save</button>
      </div>
  </form>
    </div>
  </div>
</div>

<a id="exprtTag" class="hide"></a>

<?php footer();
