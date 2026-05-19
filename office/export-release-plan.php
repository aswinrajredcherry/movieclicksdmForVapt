<?php
include("template.php");
$mmid=$_GET["mvid"];
$dist=$_GET["dist"];
$rpid=$_GET["rpid"];
if((!$mmid || !$dist )&& !$rpid){
  header("location:".ADMINROOT."notfound");
}
check_access();

$movobj=new MysqliDb(HOST,USER,PWD,DB); 
if($rpid){
$movobj->where("rp_id",$rpid);
$single=$movobj->getOne("mv_release_plan","rp_name,mm_id");
if($movobj->count<=0){
 header("location:".ADMINROOT."notfound"); 
}
$rpname=$single["rp_name"];
$mmid=$single["mm_id"];
}else{
$movobj->where("mm_id",$mmid);
$moviename=$movobj->getValue("mv_moviemaster","mm_title");

$movobj->where("dist_id",$_SESSION["DIST"]?$_SESSION["DIST"]:$dist);
$distname=$movobj->getValue("mv_distributor","dist_name");
}
$curdist=$_SESSION["DIST"]?$_SESSION["DIST"]:$dist;
head("Movieclick Distribution - Movie Distributions");
main_nav();
?>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<style type="text/css">
  .input-td {
  padding: 0px !important;
}
.input-td input {
  width: 100%;
  height: 100%;
  border: 1px solid #ccc;
  padding: 7px 10px;
}
.inputcontainer {
  position: relative;
}
.icon-container {
  position: absolute;
  right: 0px;
  bottom:0px;
}
.loader {
  position: relative;
  height: 20px;
  width: 20px;
  display: inline-block;
  animation: around 5.4s infinite;
}

@keyframes around {
  0% {
    transform: rotate(0deg)
  }
  100% {
    transform: rotate(360deg)
  }
}

.loader::after, .loader::before {
  content: "";
  background: white;
  position: absolute;
  display: inline-block;
  width: 100%;
  height: 100%;
  border-width: 2px;
  border-color: #333 #333 transparent transparent;
  border-style: solid;
  border-radius: 20px;
  box-sizing: border-box;
  top: 0;
  left: 0;
  animation: around 0.7s ease-in-out infinite;
}

.loader::after {
  animation: around 0.7s ease-in-out 0.1s infinite;
  background: transparent;
}
</style>
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>
  var dtbl;
  $(function () {
    dtbl=$('#tblERP').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      pageLength:100,
      buttons: [
        { 
            extend: 'csv',
        }
    ]
    });
//btnMovUpdate 



  });
  /*EXPORT TO EXCEL*/
  $(document).on("click","#btnExcel",function(){
  curdata=dtbl.rows().data();
  tbl=$("<table>");
  thd=$("<thead>").appendTo(tbl);
  hdrw=$("<tr>").appendTo(thd);
  $("<th>").html("Sl. No").appendTo(hdrw);
  $("<th>").html("Theatre").appendTo(hdrw);
  $("<th>").html("Town").appendTo(hdrw);
  $("<th>").html("Zone").appendTo(hdrw);
  $("<th>").html("Integrator").appendTo(hdrw);
  $("<th>").html("Version").appendTo(hdrw);
  $("<th>").html("Terms (%)").appendTo(hdrw);
  $("<th>").html("No.of Shows").appendTo(hdrw);
  $("<th>").html("Show Times").appendTo(hdrw);
  tbdy=$("<tbody>").appendTo(tbl);
  $.each(curdata,function(key,item){
tr=$("<tr>").appendTo(tbdy);
id=$(item[6]).data("id");
$("<td>").html(item[0]).appendTo(tr);
$("<td>").html(item[1]).appendTo(tr);
$("<td>").html(item[2]).appendTo(tr);
$("<td>").html(item[3]).appendTo(tr);
$("<td>").html(item[4]).appendTo(tr);
$("<td>").html(item[5]).appendTo(tr);
$("<td>").html($("#trm"+id).val()).appendTo(tr);
$("<td>").html($("#shcnt"+id).val()).appendTo(tr);
$("<td>").html($("#shtm"+id).val()).appendTo(tr);
  });
  //return false;
  var uri = 'data:application/vnd.ms-excel;base64,',
            template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"  xmlns="http://www.w3.org/TR/REC-html40"><head> <!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets> <x:ExcelWorksheet><x:Name>{worksheet}</x:Name> <x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions> </x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook> </xml><![endif]--></head><body> <table>{table}</table><div style="text-align:center"><h4>Solution by <span style="color:red;"> MovieClicks</span></h4></div><div style="text-align:center"><small>Powered by Integrated Redcherry Solutions</small></div></body></html>',  

                base64 = function (s) {  
                    return window.btoa(unescape(encodeURIComponent(s)))  
                },  
                format = function (s, c) {  
                    return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; })  
                }  
            var ctx = { worksheet:'release-plan'|| 'Worksheet', table: tbl.html() }
              const downloadLink = document.createElement('a');
  downloadLink.href = uri + base64(format(template, ctx));
  downloadLink.download = $("#pgHead").html().toLowerCase().replaceAll(" ","-")+".xls";
  downloadLink.click();
        })

/*EXPORT TO EXCEL ENDS*/ 
  $(document).on("blur",".ajaxInput",function(e){
    postValue(this);
  });
  $(document).on('keyup', ".ajaxInput",function (e) {
    if (e.key === 'Enter' || e.keyCode === 13) {
      $(e.currentTarget).blur();
        //postValue(e.currentTarget);
    }
});
  function postValue(inp){
id=$(inp).data("id");
oldval=$(inp).data("old");
typ=$(inp).data("type");
val=$(inp).val();
if(oldval!=val){
  $(inp).closest("td").find(".inputcontainer").remove();
  loader='<div class="inputcontainer"><div class="icon-container"><i class="loader"></i></div></div>';
  $(inp).closest("td").append(loader);
  $.ajax({
      url: '<?php echo ROOT?>ajax/rep-ajax.php', 
      type: 'POST',
      data: {"action": 'rpFields',"rdid":id,"typ":typ,"val":val},
    })
    .done(function(response) {
      $(inp).closest("td").find(".inputcontainer").remove();
      $(inp).data("old",val);
    })
  }
}
</script>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1 id="pgHead"><?php echo $rpname?></h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Release Plan</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            
            <div class="box-body">
              <?php
              $movobj->where("mm_id",$mmid);
              $movobj->where("mv_status",9,"!=");
              $versions=$movobj->get("mv_movie",null,"mv_id,mv_lang,mv_3d");
              foreach($versions as $vr){
                $vrstr[$vr["mv_id"]]=$LANGAR[$vr["mv_lang"]]." ".$VERSIONAR[$vr["mv_3d"]];
              }
              if($rpid){
              $movobj->groupBy("th.th_id,rd.mv_id");
                $movobj->where("rd.rp_id",$rpid);
                $movobj->join("mv_release_plan_detail rd","rd.th_id=th.th_id");
                $movobj->join("mv_zone zn","zn.zn_id=th.th_zone");
              $movobj->join("mv_screen sc","sc.th_id=th.th_id AND sc.sc_status!=9");
                $tharray=$movobj->get("mv_theatre th",null,"rd.rpd_id,th.th_id,th.th_sname,th.th_town,zn.zn_name,rd.mv_id,GROUP_CONCAT(DISTINCT sc.sc_digital) AS intg,rd.rp_terms,rd.rp_shcount,rd.rp_shtime");
              }else{
              $movobj->groupBy("mt.th_id,mt.mv_id");
              $movobj->orderBy("th.th_zone,th.th_town,th.th_sname","ASC");
              $movobj->where("th.th_status",9,"!=");
              //$movobj->where("mt.mm_id",$mmid);
              $movobj->join("mv_mvtheatre mt","th.th_id=mt.th_id AND mt.dist_id=$curdist AND mt.mm_id=$mmid");
              $movobj->join("mv_zone zn","zn.zn_id=th.th_zone");
              $movobj->join("mv_screen sc","sc.th_id=th.th_id AND sc.sc_status!=9");
              $tharray=$movobj->get("mv_theatre th",null,"th.th_id,th.th_sname,th.th_town,zn.zn_name,mt.mv_id,GROUP_CONCAT(DISTINCT sc.sc_digital) AS intg");
            }
              if($movobj->count){
              ?>
              <table id="tblERP" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th width="2%">Si NO</th>
                  <th width="20%">Theatre</th>
                  <th width="10%">Town</th>
                  <th width="10%">Zone</th>
                  <th width="5%">Integrator</th>
                  <th width="10%">Version</th>
                  <th width="5%">Terms (%)</th>
                  <th width="5%">No.of Shows</th>
                  <th width="20%">Show Times</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                foreach ($tharray as $key => $th) {

                ?>
                <tr>
                  <td><?php echo $key+1;?></td>
                  <td><?php echo $th["th_sname"]?></td>
                  <td><?php echo $th["th_town"]?></td>
                  <td><?php echo $th["zn_name"]?></td>
                  <td><?php echo $th["intg"]?></td>
                  <td><?php echo $vrstr[$th["mv_id"]]?></td>
                  <td class="input-td"><input type="text" class="ajaxInput" id="trm<?php echo $th["rpd_id"]?>" data-id="<?php echo $th["rpd_id"]?>" data-type="rp_terms" data-old="<?php echo $th["rp_terms"]?>" value="<?php echo $th["rp_terms"]?>">
                  </td>
                  <td class="input-td"><input type="text" class="ajaxInput" id="shcnt<?php echo $th["rpd_id"]?>" data-id="<?php echo $th["rpd_id"]?>" data-type="rp_shcount" data-old="<?php echo $th["rp_terms"]?>" value="<?php echo $th["rp_shcount"]?>"></td>
                  <td class="input-td"><input type="text" class="ajaxInput" id="shtm<?php echo $th["rpd_id"]?>" data-id="<?php echo $th["rpd_id"]?>" data-type="rp_shtime" data-old="<?php echo $th["rp_terms"]?>" value="<?php echo $th["rp_shtime"]?>"></td>
                </tr>
                <?php }?>
                
                </tbody>
                
              </table>
              <div class="col-md-12 no-padding text-right">
                <button class="btn btn-success"  onclick="history.back()">Go Back</button>
              <button class="btn btn-primary" id="btnExcel"  >Export To Excel</button></div>
              <?php }  else {  ?>
              <div class="callout callout-danger row">
                <h4><i class="icon fa fa-warning"></i> Alert!</h4>
                Oops No release plan to display.
              </div>

                <?php } ?>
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
  <?php footer();