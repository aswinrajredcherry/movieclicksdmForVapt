<?php
include("template.php");
$mmid=$_GET["mvid"];
$dist=$_GET["dist"];
if(!$mmid || !$dist){
  header("location:".ADMINROOT."notfound");
}
check_access();
head("Movieclick Distribution - Movie Distributions");
main_nav();
$movobj=new MysqliDb(HOST,USER,PWD,DB); 
$movobj->where("mm_id",$mmid);
$moviename=$movobj->getValue("mv_moviemaster","mm_title");

$movobj->where("dist_id",$_SESSION["DIST"]?$_SESSION["DIST"]:$dist);
$distname=$movobj->getValue("mv_distributor","dist_name");
$curdist=$_SESSION["DIST"]?$_SESSION["DIST"]:$dist;

?>
<link rel="stylesheet" href="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.css">
<script src="<?php echo ROOT?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script>
  $(function () {
    $('#tblERP').DataTable({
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
                var ctx = { worksheet:'release-plan'|| 'Worksheet', table: document.getElementById("tblERP").innerHTML }  
                window.location.href = uri + base64(format(template, ctx))  
            }  
        })();

/*EXPORT TO EXCEL ENDS*/ 
</script>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>Release Plan for <?php echo "$moviename By $distname"?></h1>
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
              $movobj=new MysqliDb(HOST,USER,PWD,DB); 
              $movobj->where("mm_id",$mmid);
              $movobj->where("mv_status",9,"!=");
              $versions=$movobj->get("mv_movie",null,"mv_id,mv_lang,mv_3d");
              foreach($versions as $vr){
                $vrstr[$vr["mv_id"]]=$LANGAR[$vr["mv_lang"]]." ".$VERSIONAR[$vr["mv_3d"]];
              }
              /*echo $movobj->getLastQuery();
              print_r($exist);*/
              $movobj->orderBy("th.th_sname","ASC");
              $movobj->where("th.th_status",9,"!=");
              //$movobj->where("mt.mm_id",$mmid);
              $movobj->join("mv_mvtheatre mt","th.th_id=mt.th_id AND mt.dist_id=$curdist AND mt.mm_id=$mmid");
              $movobj->join("mv_zone zn","zn.zn_id=th.th_zone");
              $tharray=$movobj->get("mv_theatre th",null,"th.th_id,th.th_sname,th.th_town,zn.zn_name,mt.mv_id");

              if($movobj->count){
              ?>
              <table id="tblERP" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th width="2%">Si NO</th>
                  <th width="10%">Zone</th>
                  <th width="10%">Town</th>
                  <th width="20%">Theatre</th>
                  <th>Version</th>
                </tr>
                </thead>
                <tbody>
                <?php 
                foreach ($tharray as $key => $th) {

                ?>
                <tr>
                  <td><?php echo $key+1;?></td>
                  <td><?php echo $th["zn_name"]?></td>
                  <td><?php echo $th["th_town"]?></td>
                  <td><?php echo $th["th_sname"]?></td>
                  <td><?php echo $vrstr[$th["mv_id"]]?></td>
                </tr>
                <?php }?>
                
                </tbody>
                
              </table>
              <div class="col-md-12 no-padding text-right">
              <button class="btn btn-primary" id="btnExcel" onclick='exportThis()' >Export To Excel</button></div>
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