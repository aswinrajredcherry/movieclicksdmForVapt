<?php
include("template.php");
head("Movieclick - Share Report");
main_nav();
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
<script>

$(document).ready(function(){
maxcnt=parseInt($("#maxcnt").val());
 //alert(maxcnt);
 shcnt=[];    
 excelhead='';
let rupee = new Intl.NumberFormat('en-IN');
otable=$('#tblCollection').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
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
 
 
            audience = api
                .column( 2,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return rupee.format(intVal(a) + intVal(b));
                }, 0 );
            theatres = api
                .column( 2 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(0);
                }, 0 );
            screens = api
                .column( 3 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(0);
                }, 0 );
            shows = api
                .column( 4 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(0);
                }, 0 ); 
            net = api
                .column( 5 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return  rupee.format(intVal(a?a.replace("L",""):0) + intVal(b?b.replace("L",""):0))+" L";
                }, 0 ); 
            shar = api
                .column( 6 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return rupee.format(intVal(a?a.replace("L",""):0) + intVal(b?b.replace("L",""):0))+" L";
                }, 0 );   
            aud = api
                .column( 4 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(0);

                }, 0 );         

            
            
            
            $( api.column( 2 ).footer()).html(theatres);
            $( api.column( 3 ).footer()).html(screens);
            $( api.column( 4 ).footer()).html(aud);

            // $( api.column( 4 ).footer()).html(shows);
            $( api.column( 5 ).footer()).html(net);
            $( api.column( 6 ).footer()).html(shar);

        }
});    


clicked=false;




}); 
/*EXPORT TO EXCEL*/
$(document).on("click","#btnExcel",function(){

exsinum=0;ttlamnt=0;sbttl=0;taxttl=0;grttl=0;pdttl=0;
totsgst=0;totcgst=0;totcess=0;
dtrw=otable.rows();
console.log(dtrw);
grttl=sbttl+taxttl;

tmpColDelim = String.fromCharCode(11), 
tmpRowDelim = String.fromCharCode(0),
colDelim = '","',
rowDelim = '"\r\n"';
exrow="";
excelhead='';
exclbdy='';
counter=1;
for(var i in shcnt){
excelhead+='"Show '+counter+'",';
counter++;
 }
exrow='"Si.No","Date","Theatre","Screen","Audience",'+excelhead+'"Audience","Gross","Net","Term","Share","Upto date Net","Upto date Share"\r\n';
dtrw.every( function ( rowIdx, tableLoop, rowLoop ) {
var data = this.data();
exsinum++;
thname=data[4].replace(/(&amp;|<([^>]+)>)/ig, " ");
exclbdy='';
for(var i in shcnt){
exclbdy+='"'+data[i]+'",';
 }
exrow+='"'+exsinum+'","'+data[1]+'","'+data[2]+'","'+data[3]+'","'+thname+'","'+data[5]+'","'+data[6]+'",'+exclbdy+'"'+data[maxcnt+8]+'","'+data[maxcnt+9]+'","'+data[maxcnt+10]+'","'+data[maxcnt+11]+'","'+data[maxcnt+12]+'","'+data[maxcnt+13]+'","'+data[maxcnt+14]+'"\r\n';
});
csvData = 'data:application/vnd.ms-excel;charset=utf-8,' + encodeURIComponent(exrow);
var a=$("#exprtTag").attr({"href":csvData,"download":('producer-cash-tally-on-<?php echo date("d-m-Y",strtotime($date));?>').replace(/ /g, '-') + '.csv'});
$("#exprtTag").get(0).click();

});
/*EXPORT TO EXCEL ENDS*/ 
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<form id="frmDate" method="post" action="">
<input type="hidden" name="txtDate" id="txtDate" value="<?php echo $date;?>" >
</form>
<section class="content-header">
<h1>Share Report</h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="#">Share Report</a></li>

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
$chartobj=new MysqliDb(HOST,USER,PWD,DB);
$chartobj->where("td.mv_id",$_COOKIE["movieid"]);
if($_POST["today"]){
$chartobj->where("sh.sh_date",date("Y-m-d"),"LIKE");
}
if($_SESSION['UTYPE']!=8){
$chartobj->join("mv_usertheatre ut","ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
}
$chartobj->orderBy("dm.dm_date");
$chartobj->groupBy("dm.dm_date,dm.dm_percent,dm.dm_bata");
$chartobj->join("mv_show sh","sh.sh_id = td.sh_id");
$chartobj->join("mv_class cl","cl.cl_id = td.cl_id");

$chartobj->join("mv_dcrmaster dm","dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date AND sh.th_id=dm.th_id");
$shreslt=$chartobj->get("mv_ticket td",null,"COUNT(DISTINCT sh.sh_id) as scnt,COUNT(DISTINCT sh.sc_id) as sccnt,SUM(cl.cl_count) as cnt,COUNT(DISTINCT sh.th_id) as thcnt,SUM(td.td_cnt) AS aud,SUM(td.td_total*td.td_cnt) AS gross,SUM((td.td_admin*td.td_cnt)) AS net,SUM(dm.dm_bata+dm.dm_kfc) AS totot,dm.dm_percent,dm.dm_date");
$out["qry"]=$chartobj->getLastQuery();
//$share=0;
$showocc=true;
foreach($shreslt as $shr){
$net=$shr["net"];
$scnt=$shr["scnt"];
$otamt=$shr["scnt"]?$shr["totot"]/$shr["scnt"]:$shr["totot"];
$prc=$shr["dm_percent"];
$dtsc[$shr["dm_date"]]+=($shr["sccnt"]);
$dtth[$shr["dm_date"]]+=($shr["thcnt"]);
$dtshow[$shr["dm_date"]]+=($shr["scnt"]);
$dtcnt[$shr["dm_date"]]+=($shr["cnt"]);
$dtaud[$shr["dm_date"]]+=($shr["aud"]);
$dtnet[$shr["dm_date"]]+=($net-$otamt);
$share[$shr["dm_date"]]+=(($net-$otamt)*($prc/100));
if($shr["cnt"]<=0){
 $showocc=false;   
}
}

//$share=$share?$share/100000:0;
//$out["share"]=IND_money_format(round($share,2))." L";
?>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<div class=" col-md-4" >
<div id="dtpage" style="font-weight:bold;font-style: italic;color: #c30001;">Data of Theatres that entered the terms only shown below. </div>
<br>    
</div>
<?php if($chartobj->count>0){
    ?>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblCollection" class="table table-bordered table-hover">
<thead>
<tr>
<th width="2%" >Si NO</th>
<th width="10%" >Date</th>
<th width="8%" >Theatres</th>
<th width="8%" >Screens</th>
<th width="10%">Audience</th>
<th width="10%" >Net</th>
<th width="10%">Share</th>
<th width="10%">Occupancy</th>
</tr>

</thead>
<tbody>
<?php
foreach($share as $index=>$sh):
$counter++;
$net=$dtnet[$index]/100000;
$shr=$sh/100000;
?>
<tr>
<td><?php echo $counter?></td>
<td><?php echo date("d-M, Y",strtotime($index))?></td>
<td><?php echo $dtth[$index]?></td>
<td><?php echo $dtsc[$index]?></td>
<td><?php echo $dtaud[$index]?></td>
<td><?php echo IND_money_format(round($net,2))." L";?></td>
<td><?php echo IND_money_format(round($shr,2))." L";?></td>
<td><?php echo  $showocc ?  number_format(($dtaud[$index]/$dtcnt[$index])*100) . " %":"<div style='color:red;font-weight:bolder;text-align:center;'>Nil</div>"; ?></td>
</tr>
<?php endforeach;?>
</tbody>
<tfoot>
    <th colspan="2">Total</th>
<th></th>
<th></th>
<th></th>
<th></th>
<th></th>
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
echo $disbtn?"":"<button type='button' id='btnExcel' class='btn btn-success pull-right'>Export to excel</button>";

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
