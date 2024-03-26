<?php
include("template.php");
head("Movieclick - Daily Producer Cash Tally");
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
<script>

$(document).ready(function(){
maxcnt=parseInt($("#maxcnt").val());
 //alert(maxcnt);
 shcnt=[];    
 excelhead='';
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
                return i=="Nill"?0: typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
 
 for(i=0;i<=maxcnt;i++){

    curkey=7+i;
    shcnt[curkey]=api
                .column( curkey,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 }
            audience = api
                .column( maxcnt+8,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
            ttgrs = api
                .column( maxcnt+9 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(3);
                }, 0 );
            ttnet = api
                .column( maxcnt+10 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(3);
                }, 0 );
            ttshr = api
                .column( maxcnt+12 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(3);
                }, 0 ); 
            prvnet = api
                .column( maxcnt+13 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(3);
                }, 0 ); 
            prvshr = api
                .column( maxcnt+14 ,{search:'applied', order:'applied'})
                .data()
                .reduce( function (a, b) {
                    return (intVal(a) + intVal(b)).toFixed(3);
                }, 0 );            

            
            
            for(var i in shcnt){
            $( api.column( i ).footer()).html(shcnt[i]);
            }
            $( api.column( maxcnt+8 ).footer()).html(audience);
            $( api.column( maxcnt+9 ).footer()).html(ttgrs);
            $( api.column( maxcnt+10 ).footer()).html(ttnet);
            $( api.column( maxcnt+12 ).footer()).html(ttshr);
            $( api.column( maxcnt+13 ).footer()).html(prvnet);
            $( api.column( maxcnt+14 ).footer()).html(prvshr);
        }
});    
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
location.href='<?php echo ADMINROOT?>daily-producer?txtDate='+encodeURIComponent(curdate);

}
}
$('#dtpage').datepaginator(options);
/*DATEPAGINATOR ENDS*/

$(document).on("click","#btnPrint",function(){
    var cnt=$("#tblWrpr").clone();
    
    var head="<!DOCTYPE html><html><head><style>.no-print{display:none;}.table{border-collapse:collapse;margin-top:10px; page-break-after:auto}thead { display:table-header-group }th{font-size:10px;}td{font-size:10px;}.table > tbody > tr > td, .table > tbody > tr > th, .table > thead > tr > td, .table > thead > tr > th { padding: 4px;border: solid 1px #d7d7d7;}</style></head><body><div style='text-align: center;'><div style='font-size:15px'>DAILY REVENUE REPORT</div></div><div style='' style='font-size:15px;font-weight:bold;'>DATE : "+rptdt+"</div>";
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
//console.log(head+cnt.html()+foot);
//console.log(cnt.html());
ifrm.print(); 
});
clicked=false;


$(document).on("click",".openModal",function(evt){
    evt.preventDefault();
    if(clicked){
      return false;
    }
    clicked=true;
    $("#dispWrp,#pageNot,#shdat,#shtime,#scname").html("");
    $("#btnUpdateDetail").hide();
    isedit=false;
    row="";
    shid=$(this).data("id");
    thname=$(this).data("th");
    scname=$(this).data("screen");
    mvnm=$(this).data("movie");
    shtm=$(this).data("shtm");
    tmar=shtm.split(" ");
    var isedit=$(this).data("edit")?true:false;
    if(isedit){
    $("#btnUpdateDetail").show().removeAttr("disabled").html("Save");
    }
    $("#mdlShowDetailLabel").html("Show details at "+thname);
    $("#shDetailId").val(shid);
    $("#scname").html(scname);
    $("#shdat").html(tmar[0]+" "+tmar[1]);
    $("#shtime").html(tmar[2]+" "+tmar[3]);
    $("#mvname").html(mvnm);
    $.ajax({
      url: '<?php echo ROOT?>ajax/theatre-ajax.php',
      type: 'POST',
      data: {"action": 'getShowdetail',"shid":shid},
    })
    .done(function(response) {
          clicked=false;
          try{
          jsnresp=$.parseJSON(response);
          if(jsnresp.status=="done"){
           $("#mdlShowDetail").modal("show");
          $.each(jsnresp.data,function(index,elm){
clsnm=elm.cl_name;
adm=elm.td_admin;
adm=adm?parseFloat(adm):0;
gst=elm.td_gst;
gst=gst?parseFloat(gst):0;
sld=elm.td_cnt;
sld=sld?parseFloat(sld):0;
tmccess=5;
sglert=elm.td_total;
net=adm*sld;
totgst=sld*gst;
grs=sglert*sld;
if(isedit){
row+="<div class='col-xs-12 pt10'> <div class='col-xs-12 pt10 padlr5 '><div> <span class='colred'> <i class='fa fa-circle' aria-hidden='true'></i> </span>  <span class=''> "+(clsnm)+" </span> </div><div class='form-group row'> <label for='inptSold' class='col-sm-2 col-md-2'>Sold</label> <div class='col-sm-4 col-md-4'> <input class='inptCls' type='hidden' name='inptCls[]' value='"+elm.cl_id+"'> <input class='form-control numeric' id='inptSold' name='inptSold[]'  placeholder='Tickets Sold' value='"+sld+"'>  </div> <label for='inptGross' class='col-sm-2 col-md-2'>Ticket Charge</label> <div class='col-sm-4 col-md-4'> <input class='form-control'  name='inptGross[]' placeholder='Ticket Charge' value='"+sglert.toFixed(3)+"'></div> </div><div class='form-group row'> <label for='inptNet' class='col-sm-2 col-md-2'>Net. Charge</label> <div class='col-sm-4 col-md-4'> <input class='form-control numeric'  name='inptNet[]'  placeholder='Net. Charge' value='"+adm.toFixed(3)+"'>  </div> <label for='inptGst' class='col-sm-2 col-md-2'>GST</label> <div class='col-sm-4 col-md-4'> <input class='form-control numeric' id='inptGst' name='inptGst[]' placeholder='GST' value='"+gst.toFixed(3)+"'></div> </div></div></div>";
}else{
row+="<div class='col-xs-12 pt10'> <div class='col-xs-12 pt10 padlr5 '><div> <span class='colred'> <i class='fa fa-circle' aria-hidden='true'></i> </span>  <span class=''> "+(clsnm)+" (Ticket Rate - "+sglert+" Rs) </span> </div><div class='padbt5 col-xs-6 padlr5'><span class='fontw'> Sold  :  </span> <span class=''> "+sld+" </span></div><div class='col-xs-6 padlr5 '><div><span class='fontw'> Gross  :  </span> <span class='colred'> "+grs.toFixed(3)+" </span></div></div><div  class='col-xs-12 nopad '><div class='col-xs-6 padlr5 '><div><span class='fontw'> Net   :  </span> <span class=''> "+net.toFixed(3)+" </span></div></div>  <div class='col-xs-6 padlr5 '><div><span class='fontw'> G.S.T  :  </span> <span class=''> "+totgst.toFixed(3)+" </span></div></div></div></div></div><hr>";
}

});
$("#dispWrp").html(row);  
        }else{
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}
          
}catch(exp){
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}
          

    });
    
  });
$(document).on("submit","#frmshowDetail",function(evt){
     //btnUpdateDetail  shDetailId
     evt.preventDefault();
     frmdata=$(this).serialize();
     $("#btnUpdateDetail").html("Please wait..").attr("disabled","disabled");
     $.ajax({
         url: '<?php echo ROOT?>ajax/theatre-ajax.php',
         type: 'POST',
         data: frmdata,
     })
     .done(function(response) {
         jsnresp=$.parseJSON(response);
         if(jsnresp.status=="done"){
            location.reload();
         }
     });
     
});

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
exrow='"Si.No","Zone","District","Town","Theatre","Screen","Movie",'+excelhead+'"Audience","Gross","Net","Term","Share","Upto date Net","Upto date Share"\r\n';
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
<h1>Daily Producer Cash Tally  On <?php echo date("d-m-Y",strtotime($date));?></h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="#">Daily Show Report</a></li>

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
$dcobj=new MysqliDb(HOST,USER,PWD,DB);
$dcobj->where("sh.sh_date",$date,"LIKE");
$dcobj->join("mv_movie mv","mv.mv_id=sh.mv_id");
$dcobj->join("mv_ticket td","sh.sh_id=td.sh_id");
$dcobj->groupBy("sh.sc_id");
$dcobj->orderBy("cnt","DESC");
if($_SESSION['DIST']){
 $dcobj->where("td.dist_id",$_SESSION['DIST']);   
}
$maxshows=$dcobj->getOne("mv_show sh","COUNT(DISTINCT(sh.sh_id)) AS cnt");
$maxcnt=$maxshows["cnt"];
if($_SESSION['UTYPE']!=8){
    $joinqry=" JOIN mv_usertheatre ut ON ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'";
}
$collrptarr="SELECT mv.mv_id,mv.mv_title,sh.sh_ftime, SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS net,SUM(td_cnt*td_total) AS ttl,SUM(td_gst*td_cnt) AS gst,sc.sc_id,sc.sc_name,sh.sh_date,th.th_id,th.th_sname,th.th_district,th.th_town,th.th_zone,MAX(td_id) AS td_id,sh.sh_id,DATE_FORMAT(sh.sh_ftime,'%b %d,%Y %h:%i %p') as shtime FROM mv_ticket td JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_movie mv ON mv.mv_id=sh.mv_id JOIN mv_screen sc ON sc.sc_id=sh.sc_id JOIN mv_theatre th ON th.th_id=sc.th_id $joinqry WHERE  sh.sh_date LIKE '$date' AND mv.mv_id='$_COOKIE[movieid]'  GROUP BY sh.sh_id ORDER BY sh.sh_ftime ASC";
$dcollrpt=$dcobj->rawQuery($collrptarr);
foreach($dcollrpt as $tdcl){
$scar[$tdcl["sc_id"]]=1;    
$curdayar[$tdcl["sc_id"]]=Array("th"=>$tdcl["th_id"],"thname"=>$tdcl["th_sname"],"town"=>$tdcl["th_town"],"dist"=>$tdcl["th_district"],"zone"=>$tdcl["th_zone"],"screen"=>$tdcl["sc_name"],"movie"=>$tdcl["mv_title"],"mvid"=>$tdcl["mv_id"]);
$grossar[$tdcl["sc_id"]]+=$tdcl["ttl"];
$netar[$tdcl["sc_id"]]+=$tdcl["net"];
$cntar[$tdcl["sc_id"]]+=$tdcl["cnt"];
$tdyshows[$tdcl["sc_id"]][]=Array("cnt"=>$tdcl["cnt"],"net"=>$tdcl["net"],"ttl"=>$tdcl["ttl"]);
}
if($_SESSION["DIST"]){
$dcobj->where("dm.dist_id",$_SESSION["DIST"]);  
} 
$dcobj->where("dm.mv_id",$_COOKIE['movieid']);
$dcobj->where("dm.dm_date",$date,"LIKE");
$dmar=$dcobj->get("mv_dcrmaster dm",null,"dm.dm_percent,dm.th_id,dm.mv_id,dm.dm_bata");
foreach($dmar as $dm){
$curdcr[$dm["th_id"]][$dm["mv_id"]]=Array("percent"=>$dm["dm_percent"],"bata"=>$dm["dm_bata"]);
}

$collrptarr="SELECT td.mv_id, SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS net,SUM(td_cnt*td_total) AS ttl,SUM(td_gst*td_cnt) AS gst,td.sc_id,td.th_id,sh.sh_date FROM mv_ticket td JOIN mv_show sh ON sh.sh_id=td.sh_id  WHERE  sh.sh_date <= '$date' AND td.mv_id='$_COOKIE[movieid]' $distqry GROUP BY td.th_id,td.sc_id,sh.sh_date";
$prvcolrpt=$dcobj->rawQuery($collrptarr);
foreach($prvcolrpt as $prvcl){
$prvgrossar[$prvcl["sc_id"]][$prvcl["sh_date"]]+=$prvcl["ttl"];
$prvnetar[$prvcl["sc_id"]][$prvcl["sh_date"]]+=$prvcl["net"];
$prvcntar[$prvcl["sc_id"]][$prvcl["sh_date"]]+=$prvcl["cnt"];
}
if($_SESSION["DIST"]){
$dcobj->where("dm.dist_id",$_SESSION["DIST"]);  
}
$dcobj->where("dm.mv_id",$_COOKIE['movieid']);
$dcobj->where("dm.dm_date",$date,"<=");
$dcobj->join("mv_dcrmaster dm","dm.th_id=sc.th_id");
$prvdmar=$dcobj->get("mv_screen sc",null,"sc.sc_id,dm.dm_percent,dm.dm_date,dm.th_id,dm.mv_id,dm.dm_bata");
foreach($prvdmar as $pvdm){
$scar[$tdcl["sc_id"]]=1;    
$prdcr[$pvdm["sc_id"]][$pvdm["dm_date"]]=Array("percent"=>$pvdm["dm_percent"],"bata"=>$pvdm["dm_bata"]);
}
foreach($prvnetar as $psc=>$pnetar){
    foreach($pnetar as $dt=>$pnet){
        if($prdcr[$psc][$dt]["percent"]){
        $ptotnet[$psc]+= $pnet; 
        $ptotshare[$psc]+= $pnet*($prdcr[$psc][$dt]["percent"]/100); 
        }
        else{
         $emptyprn[$psc] =true;
         continue;  
        }
    }
}
//print_r($prdcr);
?>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<div class=" col-md-4" >
<div id="dtpage"></div>
<br>    
</div>
<?php if($maxcnt>0){
echo "<input type='hidden' name='maxcnt' id='maxcnt' value='".($maxcnt-1)."'>";
    ?>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblCollection" class="table table-bordered table-hover">
<thead>
<tr>
<th width="2%" >Si NO</th>
<th width="10%" >Zone</th>
<th width="10%" >District</th>
<th width="10%" >Town</th>
<th width="15%" >Theatre</th>
<th width="10%" >Screen</th>
<th width="15%" >Movie</th>
<?php for($i=0;$i<$maxcnt;$i++){?>
<th width="10%" >Show <?php echo $i+1;?></th>
<?php }?>
<th width="10%" >Audience</th>
<th width="10%" >Gross</th>
<th width="10%" >Net</th>
<th width="10%" >Term</th>
<th width="5%">Share</th>
<th width="15%">Upto date Net</th>
<th width="15%">Upto date Share</th>
</tr>

</thead>
<tbody>
<?php
$counter=0;$ongttl=0;
$grttl=0; $oftkt=0;$ttlnet=0;$ttlgst=0;
$onttl=0;$ontkt=0;
foreach($curdayar as $index=>$td):
$counter++;
$oftkt+=$colrpt["cnt"];
$ttlnet+=$colrpt["net"];
$ttlgst+=$colrpt["gst"];
$grttl+=$colrpt["ttl"];
?>
<tr>
<td><?php echo $counter?></td>
<td><?php echo $td["zone"];?></td>
<td><?php echo $td["dist"];?></td>
<td><?php echo $td["town"];?></td>
<td><?php echo $td["thname"];?></td>
<td><?php echo $td["screen"];?></td>
<td><?php echo $td["movie"];?></td>
<?php for($i=0;$i<$maxcnt;$i++){?>
<td><?php echo $tdyshows[$index][$i]?$tdyshows[$index][$i]["cnt"]:"0" ;?></td>
<?php }?>
<td><?php echo $cntar[$index];?></td>
<td><?php echo number_format($grossar[$index],3);?></td>
<td><?php echo number_format($netar[$index],3);?></td>
<td><?php echo $curdcr[$td["th"]][$td["mvid"]]?number_format($curdcr[$td["th"]][$td["mvid"]]["percent"],2):"Nill";?></td>
<td><?php echo $netar[$index]>=0 && $curdcr[$td["th"]][$td["mvid"]]?number_format($netar[$index]*($curdcr[$td["th"]][$td["mvid"]]["percent"]/100),3):"Nill";?></td>
<td><?php echo $emptyprn[$index]?"Nill":number_format($ptotnet[$index],3);?></td>
<td><?php echo $emptyprn[$index]?"Nill":number_format($ptotshare[$index],3);?></td>
</tr>
<?php endforeach;?>
</tbody>
<tfoot>
    <th colspan="7">Total</th>
    <?php for($i=0;$i<$maxcnt;$i++){?>
<th></th>
<?php }?>
<th></th>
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
