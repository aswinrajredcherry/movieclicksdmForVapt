<?php
include("template.php");

head("Movieclick - Day Wise District Report");
main_nav();
ini_set("display_errors",0);

$dtarr=explode("to",$_GET["txtDate"]);
// print_r($dtarr);

$tdt=$dtarr[1]?$dtarr[1]:date('d-m-Y');
$fdt = $dtarr[0]?$dtarr[0]:date("d-m-Y",strtotime("-7 day". $tdt));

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

// EXCEL FOR DISTRICT REPORT
$(document).on("click","#btnExcel",function () { });
var exportThis = (function () {  
            var uri = 'data:application/vnd.ms-excel;base64,',  
                template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"  xmlns="http://www.w3.org/TR/REC-html40"><head> <!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets> <x:ExcelWorksheet><x:Name>{worksheet}</x:Name> <x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions> </x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook> </xml><![endif]--></head><body> <table>{table}</table><div style="text-align:center"><h4>Solution by <span style="color:red;"> MovieClicks</span></h4></div><div style="text-align:center"><small>Powered by Integrated Redcherry Solutions</small></div></body></html>',  
                base64 = function (s) {  
                    return window.btoa(unescape(encodeURIComponent(s)))  
                },  
                format = function (s, c) {  
                    return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; })  
                }  
            return function () {  
                var ctx = { worksheet:'district-report'|| 'Worksheet', table: document.getElementById("tblDcm").innerHTML }  
                window.location.href = uri + base64(format(template, ctx))  
            }  
        })();

// EXCEL FOR DISTRICT THEATRES

$(document).on("click","#btnDist",function () { });
var exportThis = (function () {  
            var uri = 'data:application/vnd.ms-excel;base64,',  
                template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"  xmlns="http://www.w3.org/TR/REC-html40"><head> <!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets> <x:ExcelWorksheet><x:Name>{worksheet}</x:Name> <x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions> </x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook> </xml><![endif]--></head><body> <table>{table}</table><div style="text-align:center"><h4>Solution by <span style="color:red;"> MovieClicks</span></h4></div><div style="text-align:center"><small>Powered by Integrated Redcherry Solutions</small></div></body></html>',  
                base64 = function (s) {  
                    return window.btoa(unescape(encodeURIComponent(s)))  
                },  
                format = function (s, c) {  
                    return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; })  
                }  
            return function () {  
                var ctx = { worksheet:'district-theatres-report'|| 'Worksheet', table: document.getElementById("DstTheatres").innerHTML }  
                window.location.href = uri + base64(format(template, ctx))  
            }  
        })();
$(document).ready(function(){
  let rupee = new Intl.NumberFormat('en-IN');

$('#tblDcm').DataTable({
"paging": true,
"lengthChange": false,
"searching": false,
"ordering": true,
"info": true,
"autoWidth": false,
"pageLength": 100,
"aaSorting": [],
"footerCallback": function ( row, data, start, end, display ) {
            var api = this.api(), data;
            // Remove the formatting to get integer data for summation
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
           
            gross = api
            .column( 6,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                  return rupee.format(intVal(a) + intVal(b));

               
                }, 0 ); 
            thr = api
            .column( 2,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                  return (intVal(a) + intVal(b)).toFixed(0);
               
                }, 0 );
            shws = api
            .column( 3,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                  return (intVal(a) + intVal(b)).toFixed(0);
               
                }, 0 );
            aud = api
            .column( 4,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                  return rupee.format(intVal(a) + intVal(b));

               
                }, 0 );
            net = api
            .column( 5,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                  
                  return rupee.format(intVal(a) + intVal(b));

               
                }, 0 );

                $( api.column(6).footer()).html(gross);
                $( api.column(2).footer()).html(thr);
                $( api.column(3).footer()).html(shws);
                $( api.column(4).footer()).html(aud);
                $( api.column(5).footer()).html(net);   
            
            }
});    
// Date Range Selector

var rptdt="<?php echo date("d-m-Y",strtotime($date));?>";
wekdt="<?php echo $wekdt?>";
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


//getreport();
// window.location="<?php echo ROOT?>district-report/"+dateStr.replaceAll(" ",'');
// window.location="<?php echo ROOT?>district-report/"+fdt+"to"+tdt;
location.href = '<?php echo ADMINROOT ?>district-report?txtDate=' + encodeURIComponent(fdt + 'to' + tdt);


}
},
});
function convert(str) {
var date = new Date(str),
mnth = ("0" + (date.getMonth()+1)).slice(-2),
day  = ("0" + date.getDate()).slice(-2);
console.log( [ date.getFullYear(), mnth,day  ].join("-"));
return [ day, mnth, date.getFullYear()  ].join("-");
}


});  
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<form id="frmDate" method="post" action="">
<input type="hidden" name="txtDate" id="txtDate" value="<?php echo $date;?>" >
</form>
<section class="content-header">
<h1>District Wise Report</h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="#">Report</a></li>

</ol>
</section>
<!-- Main content -->
<?php if(!$_COOKIE['movieid']){?>
    <div  style="width: 400px; margin:auto;">
        <strong>Please Select Movie first</strong>
<div class="mt20">
        <?php $movobj=new MysqliDb(HOST,USER,PWD,DB); 
              $movobj->where("mv.mm_status",0);
              $movobj->orderBy("mv.mm_id");
              if($_SESSION["DIST"]){
              $movobj->where("dst.dist_id",$_SESSION["DIST"]);  
              }
              $movobj->join("mv_mvdistributor dst","dst.mv_id=mv.mm_id");
              
              $mvarray=$movobj->get("mv_moviemaster mv",null,"mv.mm_id,mv.mm_title");?>
        <select class="form-control selCookMov" >
          <option value="">Select Movie</option>
          <?php foreach($mvarray as $mov){
            $selected=$_COOKIE['movieid']==$mov["mm_id"]?'selected="selected"':"";
            echo "<option value='$mov[mm_id]' $selected>$mov[mm_title]</option>";
             }?>
        </select>
      </div>
  </div>
<?php }else{?> 
<section class="content">
<?php
$disbtn=false; 
$dcobj=new MysqliDb(HOST,USER,PWD,DB);
if($_SESSION['UTYPE']!=8){
    $joinqry=" JOIN mv_usertheatre ut ON ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'";
}
$fdt_cnvt = date('Y-m-d', strtotime($fdt));
$tdt_cnvt = date('Y-m-d', strtotime($tdt));
$dcobj->where("mm_id",$_COOKIE["movieid"]);
$mvidar=$dcobj->getValue("mv_movie","mv_id",null);
$mvids=implode(",", $mvidar);

$collrptarr="SELECT SUM(td_cnt) AS cnt,td.mv_id,SUM(td_cnt*td_admin) AS admin,td.th_id,SUM(dm.dm_bata+dm.dm_kfc) as exp,COUNT(DISTINCT td.th_id) as thcnt,COUNT(sh.sh_id) as scnt,
COUNT(DISTINCT sh.sh_id) as shcnt,SUM(td_cnt*td_total) AS ttl,MAX(sh.sh_date)AS sh_date,ds.dst_name as th_district,MAX(td_id) AS td_id,ds.dst_id  FROM mv_district ds  JOIN  mv_theatre th ON ds.dst_id = th.th_district 
 JOIN mv_show sh ON sh.th_id=th.th_id AND sh.sh_date  >= '$fdt_cnvt' AND sh.sh_date  <= '$tdt_cnvt' AND sh.mv_id IN($mvids)  JOIN  mv_ticket td  ON th.th_id=td.th_id AND td.sh_id=sh.sh_id 
AND td.mv_id IN($mvids) LEFT JOIN mv_dcrmaster dm on dm.th_id=th.th_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date  
$joinqry  GROUP BY  th.th_district,td.th_id,sh.sh_date,dm.dm_date ORDER BY ds.dst_id ASC";
// echo $collrptarr;
$dcollrpt=$dcobj->rawQuery($collrptarr);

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

<?php if($dcobj->count){?>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblDcm" class="table table-bordered table-hover">
<thead>
<tr>
<th width="8%" style="text-align: right;" >Si NO</th>
<th width="15%" >District</th>
<th width="10%" style="text-align: right;">Theatres</th>
<th width="10%" style="text-align: right;">Shows</th>
<th width="15%" style="text-align: right;">Audience</th>
<th width="15%" style="text-align: right;">Net</th>
<th width="15%" style="text-align: right;">Gross</th>
<th width="10%" style="text-align: right;">%</th>

</tr>

</thead>
<tbody>
<?php
$counter=0;
//print_r($dcollrpt);

foreach($dcollrpt as $colrpt):
$net=$colrpt["admin"]-($colrpt["exp"]/$colrpt["scnt"]);
$countar[$colrpt["dst_id"]]+=$colrpt["cnt"];

$netar[$colrpt["dst_id"]]+=$net;
$grsar[$colrpt["dst_id"]]+=$colrpt["ttl"];
$shcnt[$colrpt["dst_id"]]+=$colrpt["shcnt"];
$thcnt[$colrpt["dst_id"]]+=$colrpt["thcnt"];
$maxthcnt[$colrpt["dst_id"]][$colrpt["sh_date"]]+=$colrpt["thcnt"];
$dist[$colrpt["dst_id"]]=Array("dist"=>$colrpt["th_district"],"distid"=>$colrpt["dst_id"],"mvid"=>$colrpt["mv_id"]);
$grttl+=$colrpt["ttl"];

endforeach;
foreach($dist as $id=>$ds):
$counter++;?>
<tr>
<td style="text-align: right;"><?php echo $counter?></td>
<td><a href="#" style="text-align: center;color: black;font-weight: 600;text-decoration: underline;text-decoration-color: #c30001;" class='openModal' data-mvids="<?php echo $mvids?>" data-id='<?php echo $ds["distid"]?>' data-dstnm='<?php echo $ds["dist"]?>' data-mvid='<?php echo $ds["mvid"]?>'><?php echo $ds["dist"]?> </a></td>
<td style="text-align: right;"><?php echo $maxthcnt[$id]?max(array_values($maxthcnt[$id])):""; ?></td>
<!-- <td style="text-align: right;"><?php echo $thcnt[$id];?></td> -->
<td style="text-align: right;"><?php echo $shcnt[$id];?></td>
<td style="text-align: right;"><?php echo IND_money_format($countar[$id]);?></td>
<td style="text-align: right;"><?php echo IND_money_format($netar[$id]);?></td>
<td style="text-align: right;"><?php echo IND_money_format($grsar[$id]);?></td>
<td style="text-align: right;"><?php echo $grttl?IND_money_format(($grsar[$id]/$grttl)*100):"0.00";?></td>
</tr>
<?php endforeach;?>

</tbody>
<tfoot>
    <th colspan="2" style="text-align: right;">Total</th>
<th style="text-align: right;"></th>
<th style="text-align: right;"></th>
<th style="text-align: right;"></th>
<th style="text-align: right;"></th>
<th style="text-align: right;"></th>
<th></th>


</tfoot>
</table>
</div>
<?php }  else { 
$disbtn=true; 
?>
<div class="clearfix"></div>
<div class="callout callout-danger row">
<h4><i class="icon fa fa-warning"></i> Alert!</h4>
Oops No Report on <?php echo date("d-m-Y",strtotime($date))?>.
</div><br>
<?php } 
echo $disbtn?"":"<button type='button' id='btnExcel' onclick='exportThis()' class='btn btn-success pull-right'>Export to Excel</button>";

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


<!-- MODAL THEATRES IN DISTRICT  -->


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
       
      <table id="DstTheatres" class="table table-bordered table-hover table-striped">
  <thead class="thead-dark">
    <tr style="background-color: #c30001;color: white;">
      <th scope="col">#</th>
      <th scope="col">Theatre</th>
      <th scope="col">Shows</th>
      <th scope="col">Audience</th>
      <th scope="col">Net</th>
      <th scope="col">Gross</th>

    </tr>
  </thead>
  <tbody id="dispWrp">
  </tbody>
 
</table>


<div class="clearfix"></div>

  </div>
  <div id="pageNot"></div>
  <div class="modal-footer">

  <button type='button' id='btnDist' onclick='exportThis()' class='btn btn-success'>Export to Excel</button>
  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>

      </div>
      </div>
      
    </div>
  </div>
</div>

<!-- END MODAL THEATRES IN DISTRICT  -->


<?php footer();?>
<script>
  
  // THEATRES IN DISTRICT
colapsed=[];
$(document).on("click",".openModal",function(evt){
    evt.preventDefault();
    mytr=$(this).closest("tr");
$("#ajaxLoader").modal("show");
    mvids=String($(this).data("mvids"));
    dstid=$(this).data("id");
    dstname=$(this).data("dstnm");
    if(mvids.indexOf(",")!=-1){
        if($.inArray(dstid, colapsed)!=-1){
        $("#ajaxLoader").modal("hide");
        return false;    
        }
        colapsed.push(dstid);
        /*FETCH VERSION TOATAL*/
        $.ajax({
           url: '<?php echo ROOT?>ajax/theatre-ajax.php',
           type: 'POST',
           data: {"action": 'getDistrictTheatresVersion',"dstid":dstid,"mvids":mvids,"fdt":"<?php echo $fdt_cnvt ?>","tdt":"<?php echo $tdt_cnvt ?>"}
         })
         .done(function(response) {
        $("#ajaxLoader").modal("hide");
        jsnresp=$.parseJSON(response);
        if(jsnresp.master){
            headrow=$("<tr style='background-color:#fde1e1;'>").insertAfter(mytr);
           
            $("<th colspan='2'>").html("Version").appendTo(headrow);
            $("<th style='text-align: right;'>").html("Theatres").appendTo(headrow);
            $("<th style='text-align: right;'>").html("Shows").appendTo(headrow);
            $("<th style='text-align: right;'>").html("Audience").appendTo(headrow);
            $("<th style='text-align: right;'>").html("Net").appendTo(headrow);
            $("<th style='text-align: right;'>").html("Gross").appendTo(headrow);
            $("<th style='text-align: right;'>").html("%").appendTo(headrow);
            $.each(jsnresp.master,function(key,ver){
            bdtr=$("<tr style='background-color:#fde1e1;'>").insertAfter(headrow);
            rownet=jsnresp.netar[key].toFixed(2);
            rowgrs=jsnresp.grsar[key].toFixed(2);
            totgrs=jsnresp.totgross.toFixed(2);
            rowprc=totgrs?((rowgrs/totgrs)*100).toFixed(2):"0.00";
           
            atg=$("<a style='text-align: center;color: black;font-weight: 600;text-decoration: underline;text-decoration-color: #c30001;' class='openModal' href='#'>").data({"mvids":key,id:dstid,dstnm:dstname,mvid:key}).html(ver.version)
                $("<td colspan='2'>").append(atg).appendTo(bdtr);
                $("<td style='text-align: right;'>").html(jsnresp.maxthcnt[key]).appendTo(bdtr);
                $("<td style='text-align: right;'>").html(jsnresp.shcnt[key]).appendTo(bdtr);
                $("<td style='text-align: right;'>").html(jsnresp.countar[key]).appendTo(bdtr);
                $("<td style='text-align: right;'>").html(rownet).appendTo(bdtr);
                $("<td style='text-align: right;'>").html(rowgrs).appendTo(bdtr);
                $("<td style='text-align: right;'>").html(rowprc).appendTo(bdtr);
            });
        }else{
            console.log("else")
        }
    });
    }else{
        $("#dispWrp").html("");  
        $("#mdlShowTheatresLabel").html("Theatres in <b>"+dstname+"</b>");
        mvid=$(this).data("mvid");
         $.ajax({
           url: '<?php echo ROOT?>ajax/theatre-ajax.php',
           type: 'POST',
           data: {"action": 'getDistrictTheatres',"dstid":dstid,"mvid":mvid,"fdt":"<?php echo $fdt_cnvt ?>","tdt":"<?php echo $tdt_cnvt ?>"}
         })
         .done(function(response) {
        $("#ajaxLoader").modal("hide");
            // console.log(response);
            try{
    
              jsnresp = $.parseJSON(response);
    
              if(jsnresp.status=="done"){
                count=1;
                arraykeys=jsnresp.keys;
                $.each(arraykeys,function(index,itm){
                 net = parseFloat(jsnresp.data.netar[itm]).toFixed(2);
                 ttl = parseFloat(jsnresp.data.grsar[itm]).toFixed(2)
                
                tr=$("<tr>").appendTo("#dispWrp");
                 $("<td>").html(count).appendTo(tr);
                 $("<td>").html(jsnresp.data.theatres[itm]).appendTo(tr);
                 $("<td>").html(jsnresp.data.shcnt[itm]).appendTo(tr); 
                 $("<td>").html(jsnresp.data.cntar[itm]).appendTo(tr);
                 $("<td>").html(net).appendTo(tr);
                 $("<td>").html(ttl).appendTo(tr);
                 count++;            
                });    
                if(jsnresp.data){
                $("#mdlShowTheatres").modal("show");
                }
    
              }else{
                  $("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
              }      
            }catch(exp){
                $("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
            }      
       }); 
       }
    
   }); 

</script>


