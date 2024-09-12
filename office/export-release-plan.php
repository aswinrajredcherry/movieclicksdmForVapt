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
  $("<th>").html("Integrator").appendTo(hdrw);
  $("<th>").html("Version").appendTo(hdrw);
  $("<th>").html("Zone").appendTo(hdrw);
  tbdy=$("<tbody>").appendTo(tbl);
  $.each(curdata,function(key,item){
tr=$("<tr>").appendTo(tbdy);
$("<td>").html(item[0]).appendTo(tr);
$("<td>").html(item[1]).appendTo(tr);
$("<td>").html(item[2]).appendTo(tr);
$("<td>").html(item[3]).appendTo(tr);
$("<td>").html(item[4]).appendTo(tr);
$("<td>").html(item[5]).appendTo(tr);
  });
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
</script>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1 id="pgHead"> <?php echo $rpname?:"Release Plan for $moviename By $distname"?></h1>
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
                $tharray=$movobj->get("mv_theatre th",null,"th.th_id,th.th_sname,th.th_town,zn.zn_name,rd.mv_id,GROUP_CONCAT(DISTINCT sc.sc_digital) AS intg");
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
                  <th>Integrator</th>
                  <th>Version</th>
                  <th width="10%">Zone</th>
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
                  <td><?php echo $th["intg"]?></td>
                  <td><?php echo $vrstr[$th["mv_id"]]?></td>
                  <td><?php echo $th["zn_name"]?></td>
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