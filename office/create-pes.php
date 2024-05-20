<?php
include("includes/config.php");
include("template.php");
head("Movieclick Ticketting System - Generate Picture Ending Statement");
ini_set("display_errors",1);
main_nav();
$mvid=$_GET["movie"];
$picobj=new MysqliDb(HOST,USER,PWD,DB); 
$picobj->where("mv.mv_status",0);
$picobj->where("mv.mv_id",$mvid);
$picobj->groupBy("dm.dm_date,dm.dm_percent");
$picobj->join("mv_movie mv","dm.mv_id=mv.mv_id");
$peres=$picobj->get("mv_dcrmaster dm",null,"mv.mv_id,mv.mv_title,mv.mv_lang,mv.mv_certificate,mv.mv_3d,0 AS tick,0 AS tot,ROUND(SUM(dm.dm_bata),2) AS rep,0 AS cess,0 AS sc,0 AS tax,DATE_FORMAT(dm.dm_date,'%d-%m-%Y') AS dmdt,ROUND(SUM(dm.dm_kfc),2) AS kfc,0 AS entax,dm.dm_percent");
$len=sizeof($peres);
$single["fdt"]=$peres[0]["dmdt"];
foreach($peres as $key=>$pe){
$daterates[$pe["dmdt"]][$pe["dm_percent"]]=Array("count"=>$pe["tick"],"tot"=>$pe["tot"],"rep"=>$pe["rep"],"cess"=>$pe["cess"],"sc"=>$pe["sc"],"tax"=>$pe["tax"],"kfc"=>$pe["kfc"],"entax"=>$pe["entax"]);
if($key+1==$len){
$daterates[$pe["dmdt"]][0]=Array("count"=>0,"tot"=>0,"rep"=>0,"cess"=>0,"sc"=>0,"tax"=>0,"kfc"=>0,"entax"=>0);	
$single["tdt"]=$pe["dmdt"];
$single["mv_title"]=$pe["mv_title"];
$single["mv_lang"]=$pe["mv_lang"];
$single["mv_certificate"]=$pe["mv_certificate"];
$single["mv_3d"]=$pe["mv_3d"];
}
$single["tax"]+=$pe["tax"];
$single["kfca"]+=$pe["kfca"];
$single["kfc"]+=$pe["kfc"];
$single["entax"]+=$pe["entax"];
$single["tick"]+=$pe["tick"];
$single["cess"]+=$pe["cess"];
$single["sc"]+=$pe["sc"];
$single["rep"]+=$pe["rep"];
$single["tot"]+=$pe["tot"];
}

$shdtrmrksql="SELECT GROUP_CONCAT(txt.mv) AS rmrk FROM (SELECT CONCAT(sc.sc_name,' From ',DATE_FORMAT(MIN(sh_date),'%d %M %Y'),' to ',DATE_FORMAT(MAX(sh_date),'%d %M %Y')) AS mv FROM mv_show sh JOIN mv_screen sc ON sc.sc_id=sh.sc_id WHERE mv_id=$mvid GROUP BY sh.sc_id) txt;";
echo $shdtrmrksql;exit();
$rmrk=$picobj->rawQuery($shdtrmrksql);
$net=$single["tot"]-($single["rep"]+$single["kfc"]);
//echo $picobj->getLastQuery();
$ftime=strtotime($single["fdt"]);
$ttime=strtotime($single["tdt"]);
?>
<link rel="stylesheet" href="<?php echo ROOT?>css/flatpickr.min.css">
<script src="<?php echo ROOT?>js/flatpickr.min.js"></script>
<script>
jQuery(document).ready(function($) {
delpayid=null,deltxt="";	
extonDate=0;
flatpickr(".txtExtDt", { mode: "range",
minDate: new Date("<?php echo date("m/d/Y",$ftime)?>"),
maxDate: new Date("<?php echo date("m/d/Y",$ttime)?>"),
dateFormat: "d-m-Y",
defaultDate: ["<?php echo date("d-m-Y",$ftime)?>","<?php echo date("d-m-Y",$ttime)?>"],
onClose: fldChanged
});	
function fldChanged(selectedDates, dateStr, instance){
if(!dateStr){
return false;	
}
mytr=$(instance.input).closest("tr");
fld=$(mytr).find(".txtExtName");
fld.val(fld.data("title")+" ("+dateStr+")")
$.ajax({"url":"<?php echo ROOT?>ajax/dcr-ajax.php","method":"POST",data:{"action":"getPubAmt","period":dateStr,"mvid":"<?php echo $mvid?>"}}).done(function(response){
	try{
		jsn=$.parseJSON(response);
		extonDate=jsn.ext;
calcFld(false,extonDate);
	}
	catch(exp){console.log(exp)}
});	
}
function initFlat(caller,mindt)	
{
flatpickr(caller, { mode: "range",
minDate: new Date(mindt),
maxDate: new Date("<?php echo date("m/d/Y",$ttime)?>"),
dateFormat: "d-m-Y",
//defaultDate: ["<?php echo date("d-m-Y",$ftime)?>","<?php echo date("d-m-Y",$ttime)?>"],
onChange: dateChanged
});	
}
initFlat(".fp","<?php echo date("m/d/Y",$ftime)?>");
function dateChanged(selectedDates, dateStr, instance){
datear=dateStr.split(" to ");
inpt=instance.input;
curtr=$(inpt).closest('tr');
curindex=curtr.index();

if(datear.length==2){
$("#tbdy").find("tr:gt("+curindex+")").remove();
$.ajax({
	url: '<?php echo ROOT?>ajax/dcr-ajax.php',
	type: 'POST',
	data: {"action": 'getPePart',"period":datear,"movie":"<?php echo $mvid?>","ftime":"<?php echo $ftime?>","ttime":"<?php echo $ttime?>"},
})
.done(function(resp) {
	try{
//console.log(resp)
	jsnresp=$.parseJSON(resp);
	if(jsnresp.current){
	$(curtr).find(".txtTick").val(jsnresp.current.tick)	
	$(curtr).find(".txtNet").val(jsnresp.current.nett)	
	}
	if(jsnresp.next.tick!=null){
cln=$("#trclone").clone();
$(cln).removeAttr('id');
$(cln).find('.txtTick').val(jsnresp.next.tick);
$(cln).find(".txtNet").val(jsnresp.next.nett);
$(cln).find(".fp").val(jsnresp.datestr);
fp=$(cln).find('.fp');
$(cln).appendTo('#tbdy');
initFlat(fp[0],jsnresp.fdt);
calcShare();
	}

}catch(exp){}
	//console.log(resp);

});

}

}
$(document).on("blur , keyup",".txtpercent",function(){
mytr=$(this).closest('tr');	
//txtpercent txtNet txtExt txtDist	
val=this.value.replace("+","").replace(/ /g,'');
newval=val.replace(/\D/g,'');
if(isNaN(val))
{
this.value=newval;
}
calcShare(mytr);
});

function calcShare(obj){
$("#pesNot").html("");	
$("#tbdy td").removeClass('has-error');	
if(typeof(obj)=="undefined"){
$("#tbdy tr").each(function(key,tr){	
myval=parseFloat($(tr).find(".txtpercent").val());	
myval=myval?myval:0;
mynet=parseFloat($(tr).find(".txtNet").val());
mydist=mynet*(myval/100);
$(tr).find(".txtDist").val(mydist.toFixed(2));
$(tr).find(".txtExt").val((mynet-mydist).toFixed(2));	
});	
}else	
{
myval=parseFloat($(obj).find(".txtpercent").val());	
myval=myval?myval:0;
mynet=parseFloat($(obj).find(".txtNet").val());
mydist=mynet*(myval/100);
$(obj).find(".txtDist").val(mydist.toFixed(2));
$(obj).find(".txtExt").val((mynet-mydist).toFixed(2));}
}

calcFld();
$(document).on("submit","#frmPes",function(evt){
evt.preventDefault();
tickcnt=0;
empty=0;
pesvalid=true;
$("#frmPes .has-error").removeClass("has-error");
tottick=parseFloat($("#mtick").val());
$("#tbdy input").each(function(key,tr){
if($(this).hasClass('txtTick'))	
{
myval=parseFloat($(this).val());
myval=myval?myval:0;	
tickcnt+=myval;
}
if($(this).val().length<=0){
empty++;
$(this).parent().addClass('has-error');
}
});	

$(".fldItem").each(function(key,itm){
if(!$(this).val()){empty++;
$(this).parent().addClass('has-error');}
});
if(empty>0){
$("#pesNot").html("<span class='text-danger'>"+empty+" field(s) Empty</span>");	
pesvalid=false;
}
if(tottick!=tickcnt){
$("#pesNot").html("<span class='text-danger'>Computed ticket count not match with the total tickets.Please double check you didn't miss the dates</span>");	
pesvalid=false;	
}
if(pesvalid){
$("#btnPes").html("Processing <i class='fa fa-circle-o-notch fa-spin'></i>").prop("disabled","disabled");
frmdata=$("#frmPes").serialize();
$.ajax({
	url: '<?php echo ROOT?>ajax/dcr-ajax.php',
	type: 'POST',
	data: frmdata,
})
.done(function(response) {
	console.log(response);
	try{
	jsn=$.parseJSON(response);	
	if(jsn.status=="done"){
	$("#pesNot").html("<span class='text-success'>Picture Ending Statement Created Successfully</span>");
	setTimeout(function(){location.href="<?php echo ROOT?>picture-ending-statement"},2000)		
	}
	}
	catch(exp){}
});
	
}
});
$(document).on("click","#btnAddCr",function(){
extr=$("<tr>").appendTo('#exFoot');
ftd=$("<td colspan='3'>").appendTo(extr);
$("<input type='text' name='txtExtName[]' class='form-control'>").appendTo(ftd);
amtd=$("<td colspan='2'>").appendTo(extr);
amtd.html('<div class="col-xs-8 no-padding"><div class="input-group"> <a class="input-group-addon changeCr bg-green"  href="#"><span class="fa fa-minus"></span></a> <input type="hidden" name="hidExid[]" value="NULL" ><input type="hidden" name="hidcType[]" class="hidcType" value="-"> <input type="text" name="txtExtAmt[]" class="form-control numeric"> </div> </div>');
btntd=$("<td colspan='1' align='right'>").html('<button type="button" class="btn btn-danger btn-sm delExtra" data-id=""><i class="fa fa-trash-o"></i></button>').appendTo(extr);

});
$(document).on("click",".changeCr",function(evt){
evt.preventDefault();
tr=$(this).closest('tr');
if($(this).hasClass('bg-green')){
$(this).removeClass('bg-green');
$(this).html("<i class='fa fa-plus'>").addClass('bg-maroon');
tr.find(".hidcType").val("+");
}else{
$(this).removeClass('bg-maroon');
$(this).html("<i class='fa fa-minus'>").addClass('bg-green');
tr.find(".hidcType").val("-");
}
});
$(document).on("click",".delExtra",function(){
if($(this).data("id")){
$("<input type='hidden' name='delExtra[]'>").val($(this).data("id")).appendTo('#frmPes');	
}
$(this).closest("tr").remove();
});
$(document).on("click","#btnPay",function(){
$("#txtPayDt, #txtPayAmt, #txtPayRmrk").val("");
$("#payNot").html("");	
$("#txtPayDt").datepicker("setDate", "today");
$("#payModal").modal("show");
});
$(document).on("submit","#frmPay",function(frm){
frm.preventDefault();
var payvalid=true;
paymsg="";
paybtn=$("#btnMvPayUpdate");
$("#frmPay .has-error").removeClass("has-error");
if(!$("#txtPayDt").val()){
$("#txtPayDt").parent().parent().addClass("has-error");	
paymsg+="Enter the date<br>";
payvalid=false;}
if(!$("#txtPayAmt").val()){
$("#txtPayAmt").parent().parent().addClass("has-error");	
paymsg+="Enter the amount<br>";
payvalid=false;}
if(!$("#txtPayRmrk").val()){
$("#txtPayRmrk").parent().parent().addClass("has-error");	
paymsg+="Remark cannot be empty<br>";
payvalid=false;}
paydata=$(this).serialize();
if(payvalid){
paybtn.prop("disabled","disabled").html("Please wait..");
$.ajax({
	url: '<?php echo ROOT?>ajax/dcr-ajax.php',
	method:"POST",
	data: paydata,
})
.done(function(response) {
	try{
jsnresp=$.parseJSON(response);
if(jsnresp.status=="done"){
$("#payNot").html("<span class='text-success'>"+jsnresp.msg+"</span>");	
fetchPay();
setTimeout(function(){
paybtn.removeProp("disabled").removeAttr("disabled").html("Add Payment");
$("#payModal").modal("hide");
},2000);
}else{
$("#payNot").html("<span class='text-danger'>Something went wrong</span>");	
}
}catch(exp){
$("#payNot").html("<span class='text-danger'>Something went wrong</span>");	

}

});

}else{
$("#payNot").html("<span class='text-danger'>"+paymsg+"</span>");	
}
});
fetchPay();
$(document).on("click",".delPay",function(){
delpayid=$(this).data("id");
deltxt=$(this).data("txt");
$("#delPayMsg").html(deltxt);
$("#delNot").html("");
$("#delpayModal").modal("show");
});
$(document).on("click","#btndelPay",function(){
btndelPay=$(this);	
btndelPay.prop("disabled","disabled").html("Please wait..");
$.ajax({
		url: '<?php echo ROOT?>ajax/dcr-ajax.php',
		type: 'POST',
		data: {"action": 'delPayment',"mpId":delpayid},
	})
	.done(function(response) {
btndelPay.removeProp("disabled").removeAttr("disabled").html("Yes Delete");
try{
jsnpay=$.parseJSON(response);
if(jsnpay.status=="done"){
fetchPay();
$("#delNot").html("<div class='text-success'>Payment deleted successfully</div>");
setTimeout(function(){
$("#delpayModal").modal("hide");
},2000);
}else{
$("#delNot").html("<div class='text-danger'>Something went wrong</div>");
}
}catch(exp){
	console.log(exp);
}	
});
});
});
function fetchPay(){
	$("#payTfoot").find("tr:gt(1)").remove();
	$.ajax({
		url: '<?php echo ROOT?>ajax/dcr-ajax.php',
		type: 'POST',
		data: {"action": 'fetchPayment',"mvId":"<?php echo $mvid?>"},
	})
	.done(function(response) {
try{
jsnpay=$.parseJSON(response);
if(jsnpay.length>0){
$(jsnpay).each(function(key,pay){
tr=$("<tr>").appendTo("#payTfoot");	
$("<td colspan='1'>").html(pay.dt).appendTo(tr);	
$("<td colspan='2'>").html(pay.mp_remark).appendTo(tr);	
$("<td colspan='1'>").html(parseFloat(pay.mp_amount).toFixed(2)).appendTo(tr);	
deltd=$("<td colspan='2'>").appendTo(tr);
$("<button type='button' class='btn btn-sm btn-danger delPay'>").data({"id":pay.mp_id,"txt":"Payment Dated : "+pay.dt+" Amount : "+pay.mp_amount}).html('<i class="fa fa-trash-o"></i>').appendTo(deltd);

});	
}
else{
tr=$("<tr>").appendTo("#payTfoot");	
td=$("<td colspan='6'>").appendTo(tr);
$("<div class='text-danger'>").html("No previous payments for this movie").appendTo(td);
}

}catch(exp){
	console.warn(exp)
}		
	});
	
}
function calcFld(fld,myext){
ext=0,dst=0,pub=0,pubfrgt=0;
$(".txtDist").each(function(index, elem) {
	dst+=parseFloat($(elem).val());
});
dst=dst.toFixed(2);
if(myext){
ext=parseFloat(myext).toFixed(2);
}
else{
$(".txtExt").each(function(index, elem) {
	ext+=parseFloat($(elem).val());
});
ext=ext.toFixed(2);}
console.log(ext,myext)
pub=parseFloat($(".fldKey3").val()||0);
pubfrgt=parseFloat($(".fldKey5").val()||0);
fldobj={"-2":dst,"-1":ext,"3":pub,"5":pubfrgt}
curitem=".fldItem";
if(fld){
curitem=$('.fldItem[data-target="5"]')||"";
}
if(curitem){
$(curitem).each(function(key,fld){
myid=$(this).data("id");	
mytrg=$(this).data("target");
myfact=parseFloat($(this).data("val"));
ispercent=$(this).data("percent");
if(ispercent){ 
myval=(fldobj[mytrg]*myfact/100)||0;
$(this).val(myval.toFixed(2));
fldobj[myid]=myval;
}
});
}
}
</script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Content Header (Page header) -->
<section class="content-header">
<h1>Generate Picture Ending Statement</h1>
<ol class="breadcrumb">
<li><a href="<?php echo ROOT?>"><i class="fa fa-dashboard"></i> Home</a></li>
<li class="active">Picture Ending Statements</li>
</ol>
</section>

<!-- Main content -->
<section class="content">

<div class="row">
<div class="col-xs-12">
<div class="box">

<div class="box-body">
<form name="frmPes" id="frmPes">
<input type="hidden" name="action" value="savePES">	
<input type="hidden" name="mftime" value="<?php echo $ftime?>">	
<input type="hidden" name="mttime" value="<?php echo $ttime?>">	
<input type="hidden" name="mgst" value="<?php echo $single["tax"]?>">	
<input type="hidden" name="mkfca" value="<?php echo $single["kfca"]?>">	
<input type="hidden" name="mkfc" value="<?php echo $single["kfc"]?>">	
<input type="hidden" name="mentax" value="<?php echo $single["entax"]?>">	
<input type="hidden" id="mtick" name="mtick" value="<?php echo $single["tick"]?>">	
<input type="hidden" name="mcess" value="<?php echo $single["cess"]?>">	
<input type="hidden" name="msc" value="<?php echo $single["sc"]?>">	
<input type="hidden" name="mvid" value="<?php echo $mvid?>">	
<input type="hidden" name="mtot" value="<?php echo $net?>">	
<input type="hidden" name="mrep" value="<?php echo $single["rep"]?>">	
<div class='text-center'>
<h3><?php echo THNAME;?></h3>
<h4>PICTURE ENDING STATEMENT</h4>
 </div>
<div class="col-md-3">
	<div>FROM : <?php
	 echo date("d-m-Y",$ftime)?></div>
	<div>TILL&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo date("d-m-Y",$ttime)?></div>
	<div>DAYS&nbsp;&nbsp;: <?php echo round(($ttime-$ftime) / (86400));?></div>
	</div>
<div class="col-md-6 text-center">

<h5><?php 
 echo $single["mv_title"]." [".$LANGAR[$single["mv_lang"]]."][".$single["mv_certificate"]."]".($single["mv_3d"]?"[3D]":""); ?></h5>
</div>
<div class="col-md-3">
	<div>GST&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo number_format($single["tax"],2); ?></div>
	<div>Ent. Tax&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo number_format($single["entax"],2); ?></div>
	<!-- <div>KFC-A&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo number_format($single["kfca"],2); ?></div> -->
	<div>KFC&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo number_format($single["kfc"],2); ?></div>
	<div>CESS&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo number_format($single["cess"],2); ?></div>
	<div>SC&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo number_format($single["sc"],2); ?></div>
	<div>GROSS&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo number_format(($single["tot"]+$single["tax"]+$single["entax"]+$single["cess"]+$single["sc"]),2); ?></div>
	<div>ALLOWANCE&nbsp;&nbsp;&nbsp;: <?php echo number_format($single["rep"],2); ?></div>
	<div>NETT&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo number_format($net,2); ?></div>
</div>
<?php 
//echo json_encode($daterates);?>
<div class="col-md-12">
	<textarea name="txtRmrkShow" id="txtRmrkShow" class="form-control" placeholder="Show dates as Remarks "><?php echo $rmrk?"Movie Played in ".$rmrk[0]["rmrk"]:""?></textarea>
</div>
<table  class="table">
<thead>
<tr>
<th>Period</th>
<th>Perecent</th>
<th>Tickets</th>
<th>Nett</th>
<th>Exht.</th>
<th>Dist.</th>
</tr>
</thead>
<tbody id="tbdy">
<?php 
//print_r($daterates);
//$daterates[$pe["dmdt"]][$pe["dm_percent"]]=Array("count"=>$pe["tick"],"tot"=>$pe["tot"],"rep"=>$pe["rep"],"cess"=>$pe["cess"],"sc"=>$pe["sc"],"tax"=>$pe["tax"],"kfc"=>$pe["kfc"],"entax"=>$pe["entax"]);
$linebreak=false;
$fdt=null;$tdt=null;
$rate=null;$tcount=0;$prenet=0;$rep=0;$cess=0;$sc=0;$tax=0;$kfc=0;$entax=0;
$lastdate=null;
foreach($daterates as $dt => $dtrt){ 
foreach($dtrt as $rtkey=>$rt){
if($fdt==null && $rate==null){
$fdt=$tdt=$dt;
$rate=$rtkey;
}
$linebreak=$lastdate!=null && (strtotime($lastdate)!=strtotime($dt." - 1 Day"))?true:false;
if(($rate!==$rtkey || $linebreak) && ($fdt!=null && $rate!=null)){
$fnlarray[]=Array("fdt"=>$fdt,"tdt"=>$tdt,"rate"=>$rate,"count"=>$tcount,"prenet"=>$prenet,"rep"=>$rep,"cess"=>$cess,"sc"=>$sc,"tax"=>$tax,"entax"=>$entax,"kfc"=>$kfc);
$tcount=0;$prenet=0;$rep=0;$cess=0;$sc=0;$tax=0;$kfc=0;$entax=0;
$fdt=$dt;
}
$tdt=$dt;
$rate=$rtkey;
$lastdate=$dt;
$tcount+=$rt["count"];
$prenet+=$rt["tot"];$rep+=$rt["rep"];$cess+=$rt["cess"];$sc+=$rt["sc"];$tax+=$rt["tax"];$kfc+=$rt["kfc"];$entax+=$rt["entax"];}
}
$totext=0;$totdst=0;
foreach($fnlarray as $fn){
	$curnet=($fn["prenet"]-$fn["rep"]-$fn["kfc"]);
	$curdshare=$fn["rate"]>0?round($curnet*($fn["rate"]/100),2):$curnet;
	$curexshre=$curnet-$curdshare;
	$totext+=$curexshre;
	$totdst+=$curdshare;
?>
<tr id="trclone">
<td>
	<input type="hidden" name="txtPdid[]" value="NULL" >
	<input type="text" name="txtdate[]" class="form-control" value="<?php echo $fn["fdt"]." to ".$fn["tdt"]?>" readonly="readonly"></td>
<td><input type="text" name="txtpercent[]" class="form-control txtpercent" value="<?php echo $fn["rate"]?>" readonly="readonly"></td>
<td><input type="text" name="txtTick[]" class="form-control txtTick" value="<?php echo $fn["count"]?>" readonly='readonly' ></td>
<td><input type="text" name="txtNet[]" class="form-control txtNet" value="<?php echo $curnet?>" readonly='readonly' ></td>
<td><input type="text" name="txtExt[]" class="form-control txtExt" readonly='readonly' value="<?php echo $curexshre?>"></td>
<td><input type="text" name="txtDist[]" class="form-control txtDist" readonly='readonly' value="<?php echo $curdshare?>"></td>
</tr>
<?php }?>
<tr>
<th colspan="3">Distributor Share</th>	
<th colspan="2"><?php echo $totdst?></th>	
<th colspan="1" style="text-align:right"></th>	
</tr>
<tr>
<th colspan="3">Exhibitor Share</th>	
<th colspan="2"><?php echo $totext; ?></th>	
<th colspan="1" style="text-align:right"></th>	
</tr>

</tbody>
<tbody id="exFoot">
	<tr>
<th colspan="3">Extra Credit/Debit</th>	
<th colspan="2">Amount</th>	
<th colspan="1" style="text-align:right"><!-- <button type="button" class="btn btn-sm btn-primary" id="btnAddCr"><i class='fa fa-plus'></i> Add new</button> --></th>	
</tr>
<?php 
$fldar=$picobj->get("mv_pes_fields",null,"pf_id,pf_ispercent,pf_type,pf_val,pf_target,pf_title,pf_readonly,pf_dp");
foreach($fldar as $fld){

?>
<tr>
<td colspan='<?php echo $fld["pf_dp"]?2:3;?>'>
<input type='text' name='txtExtName[]' class='form-control txtExtName' data-title="<?php echo $fld["pf_title"]?>" value="<?php echo $fld["pf_title"].($fld["pf_dp"]?" (".$single["fdt"]." to ".$single["tdt"].")":"")?>" readonly="readonly">
<input type='hidden' name='hidPfId[]' value="<?php echo $fld["pf_id"]?>">

</td>
<?php if($fld["pf_dp"]){?>
<td>
<input type='text' name='txtExtDt[]' class='form-control txtExtDt' data-id="<?php echo $fld["pf_id"]?>"  readonly="readonly">

</td>
<?php }?>
<td colspan='2'>
<div class="col-xs-8 no-padding"><div class="input-group"> <a class="input-group-addon <?php echo $fld["pf_type"]==1?"bg-maroon":"bg-green"?>" ><span class="fa fa-minus"></span></a> <input type="hidden" name="hidExid[]" value="NULL" ><input type="hidden" name="hidcType[]" class="hidcType" value="<?php echo $fld["pf_type"]?>"> <input type="text" name="txtExtAmt[]" class="form-control fldItem numeric <?php echo "fldKey$fld[pf_id]"?>" <?php echo $fld["pf_readonly"]?"readonly='readonly'":""?> data-target="<?php echo $fld["pf_target"]?>" data-val="<?php echo $fld["pf_val"]?>" data-percent="<?php echo $fld["pf_ispercent"]?>" data-id="<?php echo $fld["pf_id"]?>" onkeyup="calcFld(<?php echo $fld["pf_id"]?>)"> </div> </div> 
</td>
<td colspan='1' align='right'>
<!-- <button type="button" class="btn btn-danger btn-sm disabled" data-id=""><i class="fa fa-trash-o"></i></button> -->
</td>
</tr>
<?php }?>	
</tbody>
<tfoot id="payTfoot">
<tr><th colspan="5">Payment Details</th>
<th colspan="1" style="text-align:right"><button type="button" class="btn btn-sm btn-primary" id="btnPay"><i class='fa fa-plus'></i>Make Payment</button></th></tr>	
<tr>
<th colspan="1">Date</th>	
<th colspan="2">Remarks</th>	
<th colspan="3">Amount</th>	
</tr>
</tfoot>
</table>
<div class="text-right">
<div id="pesNot"></div>
	<a class="btn btn-primary" ><i class="fa fa-arrow-left"></i> Back to list</a>
	<button class="btn bg-red" id="btnPes"><i class="fa fa-floppy-o"></i> Save Report</button></div>
</form>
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
</div>
<!-- /.content-wrapper -->

<!-- Payment Modal -->
<div class="modal" id="payModal" data-backdrop='static'>
<div class="modal-dialog">
<div class="modal-content">
<form class="form-horizontal" id="frmPay">
<input type="hidden" name="action" value="moviePay">
<input type="hidden" name="mvId" id="mvId" value="<?php echo $mvid?>">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">×</span></button>
<h4 class="modal-title">Payment to Distributor</h4>
</div>
<div class="modal-body">
<div class="box-body">
<div class="form-group">
<label for="txtPayDt" class="col-sm-4 control-label">Date</label>

<div class="col-sm-8">
<input class="form-control datepicker" id="txtPayDt" name="txtPayDt" placeholder="Date" type="text">
</div>
</div>
<div class="form-group">
<label for="txtPayAmt" class="col-sm-4 control-label">Amount</label>

<div class="col-sm-8">
<input class="form-control numeric" id="txtPayAmt" name="txtPayAmt" placeholder="Amount" type="text">
</div>
</div>

<div class="form-group">
<label for="txtPayRmrk" class="col-sm-4 control-label">Remarks</label>
<div class="col-sm-8">
<textarea class="form-control" id="txtPayRmrk" name="txtPayRmrk" placeholder="Remarks" ></textarea> 
</div>
</div>
</div>

</div>
<div class="modal-footer">
<button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
<button type="submit" class="btn btn-primary" id="btnMvPayUpdate">Add Payment</button>
<div id="payNot"></div>
</div>
</form>
</div>
<!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- Payment Modal Ends -->
<!-- Del Payment Modal -->
<div class="modal" id="delpayModal" data-backdrop='static'>
<div class="modal-dialog">
<div class="modal-content">
<input type="hidden" name="action" value="delPayment">
<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">×</span></button>
<h4 class="modal-title">Delete Payment</h4>
</div>
<div class="modal-body">
<div class="box-body">
<div ><strong id="delPayMsg" class="text-danger"></strong><br> will be deleted, Do you really want to continue</div>
</div>

</div>
<div class="modal-footer">
<button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
<button type="button" class="btn btn-danger" id="btndelPay">Yes Delete</button>
<div id="delNot"></div>
</div>
</form>
</div>
<!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- Del Payment Modal Ends -->
<?php footer();