<?php
include("template.php");
head("Movieclick - Daily Collection Report");
main_nav();
$date=$_GET["txtDate"]?$_GET["txtDate"]:date("Y-m-d");
$today=date("Y-m-d");
?>
<style type="text/css">

.dropleft{right: 100%!important;left: auto!important;top: -10px!important;}
</style>
<script src="<?php echo ROOT?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>
$(document).ready(function(){
otable=$('#tblDcm').DataTable({
"paging": true,
"lengthChange": false,
"searching": true,
"ordering": true,
"info": true,
"autoWidth": false,
"pageLength": 100,
"aaSorting": []
});    
var rptdt="<?php echo date("d-m-Y",strtotime($date));?>";
/*DATEPAGINATOR*/
var options = {
highlightToday: true,

selectedDate: '<?php echo $date;?>',
selectedDateFormat:  'YYYY-MM-DD',
"autoclose": true,
endDate:'<?php echo $today;?>',
onSelectedDateChanged: function(event, date) {
var curdate=moment(date).format("YYYY-MM-DD");
$("#txtDate").val(curdate);
//$("#frmDate").submit();
location.href='<?php echo ADMINROOT?>daily-collection/'+encodeURIComponent(curdate);

}
}
$('#dtpage').datepaginator(options);
/*DATEPAGINATOR ENDS*/
$(document).on("click",".modalImage",function(atg){
    atg.preventDefault();
    myimg=$(this).data("image");
    $("#imgWrpr").html("");
    $("<img src='"+myimg+"'>").appendTo("#imgWrpr");
    $("#mdlDcrImg").modal("show");
});
$(document).on("click","#btnPrint",function(){
    var cnt=$("#tblWrpr").clone();
    
    var head="<!DOCTYPE html><html><head><style>.noprint{display:none;}.table{border-collapse:collapse;margin-top:10px; page-break-after:auto}thead { display:table-header-group }th{font-size:10px;}td{font-size:10px;}.table > tbody > tr > td, .table > tbody > tr > th, .table > thead > tr > td, .table > thead > tr > th { padding: 4px;border: solid 1px #d7d7d7;}</style></head><body><div style='text-align: center;'><div style='font-size:15px'>DAILY Collection Report</div></div><div style='' style='font-size:15px;font-weight:bold;'>DATE : "+rptdt+"</div>";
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


/*EXPORT TO EXCEL*/
$(document).on("click","#btnExcel",function(){

exsinum=0;ttlamnt=0;sbttl=0;taxttl=0;grttl=0;pdttl=0;
totsgst=0;totcgst=0;totcess=0;
dtrw=otable.rows();
grttl=sbttl+taxttl;

tmpColDelim = String.fromCharCode(11), 
tmpRowDelim = String.fromCharCode(0),
colDelim = '","',
rowDelim = '"\r\n"';
exrow="";
exrow='"Si.No","Zone","District","Theatre","Audience","Net","Gross","Occupancy","GST","BATA","KFC"\r\n';
dtrw.every( function ( rowIdx, tableLoop, rowLoop ) {
var data = this.data();
/*expdttl=parseFloat(data.sd_qty)*parseFloat(data.kpm_uprice);
extaxable=expdttl-(data.sgst+data.cgst+data.cess);*/
exsinum++;
thname=data[3].replace(/(&amp;|<([^>]+)>)/ig, " ");
audienc=data[7].replace(/(&amp;|<([^>]+)>)/ig, " ");
exrow+='"'+exsinum+'","'+data[1]+'","'+data[2]+'","'+thname+'","'+data[4]+'","'+data[5]+'","'+data[6]+'","'+audienc+'","'+data[8]+'","'+data[9]+'","'+data[10]+'"\r\n';
});
csvData = 'data:application/vnd.ms-excel;charset=utf-8,' + encodeURIComponent(exrow);
var a=$("#exprtTag").attr({"href":csvData,"download":('daily-show-details-on-<?php echo date("d-m-Y",strtotime($date));?>').replace(/ /g, '-') + '.csv'});
$("#exprtTag").get(0).click();

});
/*EXPORT TO EXCEL ENDS*/ 

$(document).on("click",".modlOpener",function(){
dmid=$(this).data("id");    
percent=$(this).data("percent");    
kfc=$(this).data("kfc");
bata=$(this).data("bata");
thid=$(this).data("thid");
mvid=$(this).data("mvid");
dist=$(this).data("dist");
thname=$(this).data("ttl");
console.log(thname);
$("#dmid").val(dmid);  
$("#txtPrcent").val(percent);  
$("#txtBata").val(bata);  
$("#txtKFC").val(kfc);  
$("#mvid").val(mvid);  
$("#distid").val(dist);  
$("#thid").val(thid);  
$("#btnDcr").html("Save").removeAttr("disabled");
$("#dcrMsg").html("");
$("#dcrMdlTitle").html((dmid?"Update DCR":"Create DCR")+ " @ "+thname);
$("#mdlDcr").modal("show");
});
$(document).on("submit","#frmDcr",function(evt){
evt.preventDefault();
frmdata=$(this).serialize();
$("#btnDcr").html("Please wait..").attr("disabled","disabled");
$.ajax({
    url: '<?php echo ROOT?>ajax/theatre-ajax.php',
    type: 'POST',
    data: frmdata,
})
.done(function(response) {
    jsn=$.parseJSON(response);
    if(jsn.status=="done"){
        location.reload();
        $("<div class='alert alert-success'>").html("DCR Saved successfully").appendTo("#dcrMsg");
    }
});

});
$(document).on("click",".goToDcr",function(e){
e.preventDefault();
dmid=$(this).data("id");
mvid=$(this).data("mvid");
thid=$(this).data("thid");
$("#godcrId").val(dmid);
$("#godcrmvid").val(mvid);
$("#godcrThid").val(thid);
$("#frmGoDCR").submit();
});
});  
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<form id="frmDate" method="post" action="">
<input type="hidden" name="txtDate" id="txtDate" value="<?php echo $date;?>" >
</form>
<section class="content-header">
<h1>Daily Collection Report  On <?php echo date("d-m-Y",strtotime($date));?></h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li><a href="#">Daily Revenue</a></li>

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
if($_SESSION['UTYPE']!=8){
    $joinqry=" JOIN mv_usertheatre ut ON ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'";
}
$collrptarr="SELECT mv.mv_title, SUM(cl.cl_count) AS occ, SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS net,SUM(td_cnt*td_total) AS ttl,SUM(td_gst*td_cnt) AS gst,MAX(sh.sh_date)AS sh_date,th.th_sname,th.th_town,th.th_user,ds.dst_name as th_district,MAX(td_id) AS td_id,dm.dm_percent,dm.dm_file,dm.dm_bata,dm.dm_kfc,dm.dm_id,dm.dist_id,th.th_id,mv.mv_id,th.th_zone,mz.zn_name FROM mv_ticket td JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_movie mv ON mv.mv_id=sh.mv_id  JOIN mv_class cl ON cl.cl_id=td.cl_id JOIN mv_theatre th ON th.th_id=td.th_id LEFT JOIN  mv_dcrmaster dm on dm.th_id=th.th_id AND mv.mv_id=dm.mv_id AND dm.dm_date LIKE '$date%' $joinqry JOIN mv_zone mz ON mz.zn_id = th.th_zone JOIN  mv_district ds ON ds.dst_id = th.th_district WHERE  sh.sh_ftime LIKE '$date%'  AND mv.mv_id='$_COOKIE[movieid]' GROUP BY sh.th_id,th.th_zone,th.th_sname,th.th_district,dm.dm_percent,dm.dm_bata,dm.dm_id,th.th_id,mv.mv_id ORDER BY  mz.zn_id,th.th_district ASC";
$dcollrpt=$dcobj->rawQuery($collrptarr);

// echo $collrptarr;
?>
<div class="row">
<div class="col-xs-12">
<div class="box">
<div class="box-body">
<div class=" col-md-4" >
<div id="dtpage"></div>
<br>    
</div>
<?php if($dcobj->count){?>
<div id="tblWrpr" class="table-responsive col-md-12"> 
<table id="tblDcm" class="table table-bordered table-hover">
<thead>
<tr>
<th width="5%" >Si NO</th>
<th width="10%" >Zone</th>
<th width="10%" >District</th>
<th width="10%" >Town</th>

<th width="15%" >Theatre</th>
<!-- <th width="15%" >Movie</th> -->
<th width="10%" >Audience</th>
<!-- <th width="10%" >Actual seat</th> -->


<th width="10%" >Net</th>
<th width="10%" >Gross</th>
<th width="10%" >Occupancy</th>
<th width="10%" >GST</th>

<th width="10%" >Bata</th>
<th width="10%" >KFC</th>
<th width="10%" class='noprint'>Action</th>
</tr>

</thead>
<tbody>
<?php

$editperm=check_access("dcr_edit");
$delperm=check_access("dcr_delete");
$counter=0;$ongttl=0;
$grttl=0; $oftkt=0;$ttlnet=0;$ttlgst=0;
$onttl=0;$ontkt=0;
foreach($dcollrpt as $colrpt):
$counter++;
$occpncy=($colrpt["occ"] == 0) ? "Nil" : (($colrpt["cnt"] / $colrpt["occ"]) * 100);
$bg_color = ($occpncy < 20) ? '#ff4445' : (($occpncy < 25) ? 'orange' : 'white');
// $occpncy=0;
$oftkt+=$colrpt["cnt"];
$ttlnet+=$colrpt["net"];
$ttlgst+=$colrpt["gst"];
$grttl+=$colrpt["ttl"];
?>
<tr>
<td><?php echo $counter?></td>
<td><?php echo $colrpt["zn_name"];?></td>
<td><?php echo $colrpt["th_district"];?></td>
<td><?php echo $colrpt["th_town"];?></td>

<!-- <td><?php echo $colrpt["th_user"];?></td> -->

<td><a href="#" style="color: black;font-weight: 600;text-decoration: underline;text-decoration-color: #c30001;" class='openModal' data-thid=<?php echo $colrpt["th_id"]?> data-mvid=<?php echo $colrpt["mv_id"]?>> <?php echo $colrpt["th_sname"]?> </a></td>
<!-- <td><?php echo $colrpt["th_sname"];?></td> -->

<!-- <td><?php echo $colrpt["mv_title"];?></td> -->
<td><?php echo $colrpt["cnt"];?></td>
 <!-- <td><?php echo $colrpt["occ"];?></td> -->


<td><?php echo number_format($colrpt["net"],2);?></td>
<td><?php echo number_format($colrpt["ttl"],2);?></td> 
<td align="center" style="background-color: <?php echo $bg_color; ?>"><?php echo ($occpncy == "Nil") ? "<div style='color:red;font-weight:bolder;text-align:center;'>Nil</div>" : number_format($occpncy)."%"; ?></td>
<td><?php echo number_format($colrpt["gst"],2);?></td>
<td><?php echo number_format($colrpt["dm_bata"],2);?></td>
<td><?php echo number_format($colrpt["dm_kfc"],2);?></td>
<td class='noprint'>
    <?php echo $colrpt["dm_file"]?"<i class='fa fa-file fa-2x text-success'></i>":""?>
    <div class="btn-group"><a class="dropdown-toggle" href="#"  type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-size:1.5em;padding:10px;"><i class="fa fa-ellipsis-v" aria-hidden="true"></i></a>
  <ul role="menu" class="dropdown-menu dropleft">
      <?php echo $editperm?"<li><a class='text-success modlOpener' data-id='$colrpt[dm_id]' data-thid='$colrpt[th_id]' data-mvid='$colrpt[mv_id]' data-percent='$colrpt[dm_percent]' data-ttl='$colrpt[th_sname]' data-dist='$colrpt[dist_id]' data-kfc='$colrpt[dm_kfc]' data-bata='$colrpt[dm_bata]' >".($colrpt["dm_id"]?"Update":"Create")." DCR</a></li> ":"";

echo $colrpt["dm_id"]?"<li><a class='text-aqua goToDcr' data-thid='$colrpt[th_id]' data-mvid='$colrpt[mv_id]' data-id='".$colrpt["dm_id"]."' >View Details</a></li> ":"";
echo strstr($colrpt["dm_file"],"g")&& $colrpt["dm_file"]?"<li><a href='#' class='text-teal modalImage' data-image='".ROOT."uploads/".$colrpt["dm_file"]."' >View DCR Image</a></li> ":"";
echo $colrpt["dm_file"]?"<li><a href='".ROOT."downloader?file=$colrpt[dm_file]&name=".urlencode($colrpt["th_sname"]." ".$date."-DCR")."' class='text-orange' target='_blank' >Download DCR Attachment</a></li> ":"";
echo $delperm && $colrpt["dm_id"]?"<li><a class='text-maroon' data-type='dcr' data-title='DCR' data-toggle='modal' data-target='#delConDlg' data-delid='".$colrpt["dm_id"]."' >Delete</a></li>":"";
 ?>
</ul></div>
<?php echo $colrpt["dm_percent"]?"<strong>$colrpt[dm_percent] %</strong>":"";?>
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
Oops No Report on <?php echo date("d-m-Y",strtotime($date))?>.
</div><br>
<?php } 
echo $disbtn?"":"<button type='button' id='btnPrint' class='btn btn-success pull-right'><i class='fa fa-print'></i>&nbsp;Print</button><button type='button' id='btnExcel' class='btn btn-success pull-right' style='margin:0Px 10px'>Export to excel</button>";
?>.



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
<div id="mdlDcr" class="modal fade">

    <div class="modal-dialog">

        <div class="modal-content">
            <form name="frmDcr" id="frmDcr">
                    <input type="hidden" value="dcrPercent" name="action">
                    <input type="hidden" value="" name="dmid" id="dmid">
                    <input type="hidden" value="" name="mvid" id="mvid">
                    <input type="hidden" value="" name="thid" id="thid">
                    <input type="hidden" value="<?php echo $date?>" name="dmdate" id="dmdate">

            <div class="modal-header">

                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="dcrMdlTitle">Confirm Payments</h4>
            </div>

            <div class="modal-body">
                
                    <div class="box-body">
                        <?php if($_SESSION['UTYPE']==8){?>
<div class="form-group row">
<label for="distid" class="col-sm-4 control-label">Distributor</label>
<div class="col-sm-8">
<select class="form-control" name="distid" id="distid">
<option value="">Select</option>
<?php 
$dstar=$dcobj->get("mv_distributor",null,"dist_id,dist_name");
foreach ($dstar as $key => $dst) {
    echo "<option value='$dst[dist_id]'>$dst[dist_name]</option>";
}
?>  
</select>
</div>
</div>
<?php }else {echo "<input type='hidden' name='distid' value='".$_SESSION["DIST"]."'>"; }?> 
                    <div class="form-group row">
                    <label for="distid" class="col-sm-4 control-label">Percent</label>
                    <div class="col-sm-8">
                    <input class="form-control numeric" data-msg="Enter the percent" id="txtPrcent" name="txtPrcent" >
                    </div>
                    </div>
                    <div class="form-group row">
                    <label for="distid" class="col-sm-4 control-label">Rep. Bata</label>
                    <div class="col-sm-8">
                    <input class="form-control numeric" data-msg="Enter the Rep. Bata" id="txtBata" name="txtBata" >
                    </div>
                    </div>
                    <div class="form-group row">
                    <label for="txtKFC" class="col-sm-4 control-label">KFC.</label>
                    <div class="col-sm-8">
                    <input class="form-control numeric" data-msg="Enter the KFC" id="txtKFC" name="txtKFC" >
                    </div>
                    </div>
                    </div>
                    <div id="dcrMsg"></div>
                
            </div>

            <div class="modal-footer">
<button type="submit" id="btnDcr" class="btn btn-danger">Save</button>
<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                

            </div>
</form>
        </div>

    </div>

</div>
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



<div class="modal fade " id="mdlShowDetail" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="mdlShowDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left" id="mdlShowDetailLabel"><b>Previous Collection</b></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       
      <table class="table table-bordered table-hover table-striped">
  <thead class="thead-dark">
    <tr style="background-color: #c30001;color: white;">
      <th scope="col">#</th>
      <th scope="col">Date</th>
      <th scope="col">Audience</th>
      <th scope="col">Net</th>
      <th scope="col">Gross</th>
      <!-- <th scope="col">Share</th> -->

    </tr>
  </thead>
  <tbody id="dispWrp">
  </tbody>
 
</table>


<div class="clearfix"></div>

  </div>
  <div id="pageNot"></div>
  <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
      </div>
      
    </div>
  </div>
</div>

<a id="exprtTag" class="hide"></a>

<?php footer();?>
<script>
    $(document).on("click",".openModal",function(evt){
    evt.preventDefault();
    $("#dispWrp").html("");  
    thid=$(this).data("thid");
    mvid=$(this).data("mvid");
   
    
    $.ajax({
      url: '<?php echo ROOT?>ajax/theatre-ajax.php',
      type: 'POST',
      data: {"action": 'get7shdetail',"thid":thid,"mvid":mvid},
    })
    .done(function(response) {
      // console.log(response);
          // clicked=false;
          try{
          jsnresp=$.parseJSON(response);
          if(jsnresp.status=="done"){


           
          $.each(jsnresp.data,function(index,elm){
            date=elm.dmdate;
            cnt=elm.cnt;
            scnt=elm.scnt;
            exp=elm.exp;
            ttl=elm.exp;
            admin=elm.admin;
            net=admin-(exp/scnt);
            net = parseFloat(net).toFixed(2);
            admin = parseFloat(admin).toFixed(2)
            
            tr=$("<tr>").appendTo("#dispWrp");
            $("<td>").html(index+1).appendTo(tr);
            $("<td>").html(date).appendTo(tr);
            $("<td>").html(cnt).appendTo(tr);

            $("<td>").html(net).appendTo(tr);
            $("<td>").html(admin).appendTo(tr);
});
if(jsnresp.data.length){
$("#mdlShowDetail").modal("show");
}

        }else{
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}
          
}catch(exp){
$("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
}      
    }); 
    });
</script>

