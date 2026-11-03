<?php
include("template.php");
head("Movieclick - Rep Tracking Report");
main_nav();
$dtarr=explode("to",$_GET["txtDate"]);
$tdt=$dtarr[1]?$dtarr[1]:date('d-m-Y');
$fdt = $dtarr[0]?$dtarr[0]:date("d-m-Y",strtotime("-7 day". $tdt));
$fdt_cnvt = date('Y-m-d', strtotime($fdt));
$tdt_cnvt = date('Y-m-d', strtotime($tdt));
?>
<style type="text/css">
.table-bordered thead {
  background-color: #c3000114 !important;
  color: #b62a2b !important;
}
.dropleft{right: 100%!important;left: auto!important;top: -10px!important;}
.modal {
    overflow-y: auto !important;
}
</style>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>

<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.min.css">
<script src="<?php echo ROOT?>js/flatpickr.min.js"></script>
<script>
$(document).ready(function(){
 
// EXCEL FOR DISTRICT REPORT

$(document).on("click", "#btnExcel", function () {

    var uri = 'data:application/vnd.ms-excel;base64,';

    var template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" ' +'xmlns:x="urn:schemas-microsoft-com:office:excel" ' +'xmlns="http://www.w3.org/TR/REC-html40">' +'<head><!--[if gte mso 9]><xml>' +'<x:ExcelWorkbook><x:ExcelWorksheets>' +'<x:ExcelWorksheet><x:Name>{worksheet}</x:Name>' +'<x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions>' +'</x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook>' +'</xml><![endif]--></head><body>' +'<table>{table}</table>' +'<div style="text-align:center"><h4>Solution by ' +'<span style="color:red;">MovieClicks</span></h4></div>' +'<div style="text-align:center"><small>' +'Powered by Integrated Redcherry Solutions</small></div>' +'</body></html>';
    var base64 = function (s) {
        return window.btoa(unescape(encodeURIComponent(s)));
    };
    var format = function (s, c) {
        return s.replace(/{(\w+)}/g, function (m, p) {
            return c[p];
        });
    };
    var table = document.getElementById("tblreptracking");
    if (!table) {
        alert("Table not found!");
        return;
    }
    var ctx = {
        worksheet: 'rep-tracking-report',
        table: table.innerHTML
    };

    var excelContent = format(template, ctx);

    var link = document.createElement("a");
    link.href = uri + base64(excelContent);
    link.download = "rep-tracking-report.xls";

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

});


// EXCEL FOR DISTRICT THEATRES

$('#tblreptracking').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false,
"pageLength": 100,
"aaSorting": [],

});    
// Date Range Selector

fdt="<?php echo $fdt?>";
tdt="<?php echo $tdt?>";
flatpickr("#txtdt", { mode: "range",
maxDate: "today",
dateFormat: "d-m-Y",
defaultDate: [fdt, tdt],
// defaultDate: "today",

onChange: function(selectedDates, dateStr, instance){
var fdt=selectedDates[0]?convert(selectedDates[0]):"";
var tdt=selectedDates[1]?convert(selectedDates[1]):"";
if(fdt && tdt){
location.href = '<?php echo ADMINROOT ?>rep-tracking-report?txtDate=' + encodeURIComponent(fdt + 'to' + tdt);
}
},
});
function convert(str) {
var date = new Date(str),
mnth = ("0" + (date.getMonth()+1)).slice(-2),
day  = ("0" + date.getDate()).slice(-2);
// console.log( [ date.getFullYear(), mnth,day  ].join("-"));
return [ day, mnth, date.getFullYear()  ].join("-");
}

$(document).on("click",".openThModal",function(evt){
    evt.preventDefault();
    mvids=$(this).data("mvids");
    rpid=$(this).data("rpid");
    rpname=$(this).data("rpname");
    $("#Thtblbdy").html("");  
        $("#mdlShowTheatresLabel").html("Theatres Entered by <b>"+rpname+"</b>");
        $.ajax({
           url: '<?php echo ROOT?>ajax/common-ajax.php',
           type: 'POST',
           data: {"action": 'getRepTheatres',"rpid":rpid,"fdt":"<?php echo $fdt_cnvt ?>","tdt":"<?php echo $tdt_cnvt ?>"}
         })
         .done(function(response) {
        jsnresp=$.parseJSON(response);
        if(jsnresp){
                count=1;
                $.each(jsnresp.result,function(index,itm){
                tr=$("<tr>").appendTo("#Thtblbdy");
                 $("<td>").html(count).appendTo(tr);
                 $("<td>").html(itm.th_sname).appendTo(tr);
                 $("<td>").html(itm.th_town).appendTo(tr);
                 $("<td>").html(itm.shows).appendTo(tr);
                 count++;            
                });    
                $("#mdlShowTheatres").modal("show");
        }else{
            console.log("nothing to fetch")
        }
    });
   }); 

   var VERSIONS = <?php echo json_encode($VERSIONAR); ?>;
   var LANGUAGES = <?php echo json_encode($LANGAR); ?>;
   $(document).on("click",".openMvModal",function(evt){
    evt.preventDefault();
    mvids=$(this).data("mvids");
    rpid=$(this).data("rpid");
    rpname=$(this).data("rpname");
    $("#Mvtblbdy").html("");  
        $("#mdlShowMoviesLabel").html("Movies Entered by <b>"+rpname+"</b>");
        $.ajax({
           url: '<?php echo ROOT?>ajax/common-ajax.php',
           type: 'POST',
           data: {"action": 'getRepMovies',"rpid":rpid,"fdt":"<?php echo $fdt_cnvt ?>","tdt":"<?php echo $tdt_cnvt ?>"}
         })
         .done(function(response) {
        jsnresp=$.parseJSON(response);
        if(jsnresp){
                count=1;
                $.each(jsnresp.result,function(index,itm){
                tr=$("<tr>").appendTo("#Mvtblbdy");
                 $("<td>").html(count).appendTo(tr);
                 $("<td>").html(itm.mv_title).appendTo(tr);
                 $("<td>").html(LANGUAGES[itm.mv_lang] + " " + VERSIONS[itm.mv_3d]).appendTo(tr);
                 $("<td>").html(itm.shows).appendTo(tr);
                 count++;            
                });    
                $("#mdlShowMovies").modal("show");
        }else{
            console.log("nothing to fetch")
        }
    });
   }); 


});   
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<form id="frmDate" method="post" action="">
<input type="hidden" name="txtDate" id="txtDate">
</form>
<section class="content-header">
<h1>Rep Tracking Report</h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="#">Report</a></li>

</ol>
</section>
<!-- Main content -->
<?php // if(!$_COOKIE['movieid']){?>
    <!-- <div  style="width: 400px; margin:auto;">
        <strong>Please Select Movie first</strong>
<div class="mt20">
        <?php $movobj=new MysqliDb(HOST,USER,PWD,DB); 
              $movobj->where("mv.mm_status",0);
              $movobj->orderBy("mv.mm_id");
              if($_SESSION["DIST"]){
              $movobj->where("dst.dist_id",$_SESSION["DIST"]);  
              }
              $movobj->join("mv_mmdistributor dst","dst.mm_id=mv.mm_id");
              
              $mvarray=$movobj->get("mv_moviemaster mv",null,"mv.mm_id,mv.mm_title");?>
        <select class="form-control selCookMov" >
          <option value="">Select Movie</option>
          <?php foreach($mvarray as $mov){
            $selected=$_COOKIE['movieid']==$mov["mm_id"]?'selected="selected"':"";
            echo "<option value='$mov[mm_id]' $selected>$mov[mm_title]</option>";
             }?>
        </select>
      </div>
  </div> -->
<?php //}else{?> 
<section class="content">
<?php
$disbtn=false; 
$rpobj=new MysqliDb(HOST,USER,PWD,DB);
if($_SESSION['UTYPE']!=8){
    $joinqry=" JOIN mv_usertheatre ut ON ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'";
}

// $rpobj->where("mm_id",$_COOKIE["movieid"]);
// $mvidar=$rpobj->getValue("mv_movie","mv_id",null);
// $mvids=implode(",", $mvidar);

$reptrackqry="SELECT rp.r_name,rp.r_mobile,rp.r_id,COUNT(sh.sh_id) AS cnt,COUNT(DISTINCT sh.th_id) as thcnt FROM mv_rep rp JOIN mv_show sh ON sh.r_id=rp.r_id WHERE sh.sh_date >= '$fdt_cnvt' AND sh.sh_date <= '$tdt_cnvt' $joinqry GROUP BY rp.r_id ORDER BY cnt DESC";
// echo $reptrackqry;exit;
$reptrackdata=$rpobj->rawQuery($reptrackqry);

  ?>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<div class=" col-md-4" >
<div id="dtpage"><input type="text" class="form-control" name="txtdt" id="txtdt"></div>
<br>    
</div>

<!-- <div id="dtpage"></div> -->
<br>    

<?php if($rpobj->count){?>
<div class="table-responsive col-md-12"> 
<table id="tblreptracking" class="table table-bordered table-hover">
<thead>
<tr>
<th width="3%" >Si NO</th>
<th width="15%" >Rep Nmae</th>
<th width="15%" >Rep Mobile</th>
<th width="10%">Shows</th>
<th width="10%">Theatres</th>
</tr>
</thead>
<tbody>
<?php
$counter=0;

foreach($reptrackdata as $rp):
$counter++;?>
<tr>
<td><?php echo $counter?></td>
<td ><?php echo $rp["r_name"];?></td>
<td ><?php echo $rp["r_mobile"];?></td>
<td><a href="#" style="text-align: center;color: black;font-weight: 600;text-decoration: underline;text-decoration-color: #c30001;" class='openMvModal' data-rpid='<?php echo $rp["r_id"]?>' data-rpname='<?php echo $rp["r_name"]?>'><?php echo $rp["cnt"]?> </a></td>
<td><a href="#" style="text-align: center;color: black;font-weight: 600;text-decoration: underline;text-decoration-color: #c30001;" class='openThModal'  data-rpid='<?php echo $rp["r_id"]?>' data-rpname='<?php echo $rp["r_name"]?>'><?php echo $rp["thcnt"]?> </a></td>

<!-- <td ><a class="btn btn-sm btn-info">View Theatres</a></td> -->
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
Oops No Report on <?php echo $fdt ." to ". $tdt?>
</div><br>
<?php } 
echo $disbtn?"":"<button type='button' id='btnExcel' class='btn btn-success pull-right'>Export to Excel</button>";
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
<?php //}?>
</div>
<!-- /.content-wrapper -->


<!-- MODAL THEATRES  -->


<div class="modal fade " id="mdlShowTheatres" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="mdlShowTheatresLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left" id="mdlShowTheatresLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="overflow-y: auto;">
      <table class="table table-bordered table-hover table-striped">
  <thead class="thead-dark">
    <tr style="background-color: #c30001;color: white;">
      <th scope="col">#</th>
      <th scope="col">Theatre</th>
      <th scope="col">Town</th>
      <th scope="col">Shows</th>
    </tr>
  </thead>
  <tbody id="Thtblbdy">
  </tbody>
 
</table>
<div class="clearfix"></div>
  </div>
  <div class="modal-footer">
  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
</div>

<!-- END MODAL THEATRES  -->


<!-- MODAL MOVIES  -->


<div class="modal fade " id="mdlShowMovies" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="mdlShowMoviesLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left" id="mdlShowMoviesLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="overflow-y: auto;">
      <table class="table table-bordered table-hover table-striped">
  <thead class="thead-dark">
    <tr style="background-color: #c30001;color: white;">
      <th scope="col">#</th>
      <th scope="col">Movie</th>
      <th scope="col">Versions</th>
      <th scope="col">Shows</th>
    </tr>
  </thead>
  <tbody id="Mvtblbdy">
  </tbody>
 
</table>
<div class="clearfix"></div>
  </div>
  <div class="modal-footer">
  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
</div>

<!-- END MODAL THEATRES IN DISTRICT  -->



<?php footer();?>


