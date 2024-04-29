<?php
include("template.php");
head("Movieclick Distribution System -Administrator Home page");
main_nav();

$dashwidget=check_access("dasbord_widget");
$managerwidget=check_access("manager_widget");
$storperm=check_access("store_widget");
$dashbj=new MysqliDb(HOST,USER,PWD,DB);
?>
<script type="text/javascript">
  var mvper="<?php echo $dashwidget?>";
  var manperm="<?php echo $managerwidget?>";
</script>
  <link rel="stylesheet" href="<?php echo ROOT?>plugins/morris/morris.css">
<script src="<?php echo ROOT?>plugins/morris/morris.js"></script>
<script src="<?php echo ROOT?>js/dashboard.js?ver=1.0"></script>
<style type="text/css">
  .pieOpener{color: #fff;}
  .pieOpener:hover{color: #fff;}
  ul#legend {
  /*float: right;*/
  list-style-type: none;
}
span.colorDot {
  font-size: 20pt;
}
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Dashboard
        <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>

    <!-- Main content -->

    
    <section class="content">
<?php if($dashwidget){?>
      <div class="row">
        
        <!-- ./col -->
        <div class="col-lg-2 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-maroon">
            <div class="inner">
             <a class="pieOpener" href="#" data-title="Shows by District" data-action="shows"> 
              <p>Shows</p>
              <h4>Today : <?php 

$dashbj->where("sh.sh_date",date("Y-m-d"));
if($_SESSION['UTYPE']!=8){
$dashbj->join("mv_usertheatre ut","ut.th_id=sh.th_id AND ut.u_id='$_SESSION[LOGGED]'");
}
if($_COOKIE["movieid"]){
$dashbj->where("sh.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_mvdistributor md","sh.mv_id=md.mv_id");
$shcnt=$dashbj->getValue("mv_show sh","COUNT(sh.sh_id)");
echo $shcnt?$shcnt:"--";
            ?></h4>
              <h4>Cummulative : <?php 
if($_SESSION['UTYPE']!=8){
$dashbj->join("mv_usertheatre ut","ut.th_id=sh.th_id AND ut.u_id='$_SESSION[LOGGED]'");
}
if($_COOKIE["movieid"]){
$dashbj->where("sh.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_mvdistributor md","sh.mv_id=md.mv_id");
$shcnt=$dashbj->getValue("mv_show sh","COUNT(sh.sh_id)");
echo $shcnt?$shcnt:"--";
            ?></h4>
          </a>
            </div>
          </div>
        </div>
        <div class="col-lg-2 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            
            <div class="inner">
             <a class="pieOpener" href="#" data-title="Audience" data-action="auience"> 
              <p>Audience</p>
              <h4 id="wid2">Today : <?php 
$dashbj->where("sh.sh_date",date("Y-m-d"),"LIKE");
if($_SESSION['UTYPE']!=8){
$dashbj->join("mv_usertheatre ut","ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
}
if($_COOKIE["movieid"]){
$dashbj->where("sh.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_show sh","td.sh_id=sh.sh_id");
$audience=$dashbj->getValue("mv_ticket td","SUM(td.td_cnt)");
echo $audience?IND_money_format($audience):"--";?></h4>
       <h4 id="wid2">Cummulative : <?php 
if($_SESSION['UTYPE']!=8){
$dashbj->join("mv_usertheatre ut","ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
}
if($_COOKIE["movieid"]){
$dashbj->where("sh.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_show sh","td.sh_id=sh.sh_id");
$audience=$dashbj->getValue("mv_ticket td","SUM(td.td_cnt)");
echo $audience?IND_money_format($audience):"--";?></h4>        
            </a></div>

          </div>
        </div>
        <!-- ./col -->
       
        <div class="col-lg-2 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
             <a class="pieOpener" href="#" data-title="Gross by District" data-action="gross"> 
              <p>Gross</p>
              <h4>Today : <?php 
             $dashbj->where("sh.sh_date",date("Y-m-d"),"LIKE");
if($_SESSION['UTYPE']!=8){
$dashbj->join("mv_usertheatre ut","ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
}
if($_COOKIE["movieid"]){
$dashbj->where("sh.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_show sh","sh.sh_id=td.sh_id");
$res=$dashbj->getOne("mv_ticket td","SUM(td.td_cnt*td.td_total) AS gross,SUM(td.td_cnt*td.td_admin) AS net");
$grs=$res["gross"]?$res["gross"]/100000:0;
echo $grs?IND_money_format($grs)." L":"--";
            ?></h4>
            <h4>Cummulative : <?php 
if($_SESSION['UTYPE']!=8){
$dashbj->join("mv_usertheatre ut","ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
}
if($_COOKIE["movieid"]){
$dashbj->where("sh.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_show sh","sh.sh_id=td.sh_id");
$tres=$dashbj->getOne("mv_ticket td","SUM(td.td_cnt*td.td_total) AS gross,SUM(td.td_cnt*td.td_admin) AS net");
$tgrs=$tres["gross"]?$tres["gross"]/100000:0;
echo $tgrs?IND_money_format($tgrs)." L":"--";
            ?></h4>
            </a>  
            </div>
          </div>
        </div>
        <div class="col-lg-2 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-orange">
            <div class="inner">
             <a class="pieOpener" href="#" data-title="Net. by District" data-action="net"> 
             <p>Net</p>
              <h4>Today : <?php 
            $net=$res["net"]?$res["net"]/100000:0;
            echo $net?IND_money_format($net)." L":"--";
            ?></h4>
            <h4>Cummulative : <?php 
            $tnet=$tres["net"]?$tres["net"]/100000:0;
            echo $tnet?IND_money_format($tnet)." L":"--";
            ?></h4>
            </a>  
            </div>
          </div>
        </div>
        <div class="col-lg-2 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-blue">
            <div class="inner">
              
             <p>Stations</p>
              <a class="pieOpener" href="#" data-title="Theatres by District" data-action="theatre"><h4>Theatres: <?php 
              if($_SESSION['UTYPE']!=8){
$dashbj->join("mv_usertheatre ut","ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
}
if($_COOKIE["movieid"]){
$dashbj->where("td.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_show sh","sh.sh_id=td.sh_id");
$dashbj->where("sh.sh_date",date("Y-m-d"),"LIKE");
$thtr=$dashbj->getOne("mv_ticket td","COUNT(DISTINCT td.th_id) AS thcnt,COUNT(DISTINCT td.sc_id) AS sccnt");
echo $thtr["thcnt"]?$thtr["thcnt"]:"--";
            ?></h4> </a>
            <a class="pieOpener" href="#" data-title="Screens by District" data-action="screen"> 
              <h4>Screens: <?php 
echo $thtr["sccnt"]?$thtr["sccnt"]:"--";
            ?></h4></a>
         
            </div>
          </div>
        </div>
        
        <div class="col-lg-2 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-navy">
            <div class="inner">
              
             <p>Share</p>
              <a class="pieOpener" href="#" data-title="Total share by District" data-action="totalshare">
                <h4 id="toshare"></h4></a>
            <a class="pieOpener" href="#" data-title="Today share by District" data-action="todayshare">
                <h4 id="curdayshre"></h4></a>
            </div>
          
          </div>
        </div>
        
        <!-- ./col -->
      </div>
      <!-- Small boxes (Stat box) -->
<div class="box box-solid bg-blue-active">
            <div class="box-header">
              <i class="fa fa-th"></i>

              <h3 class="box-title">Sales Graph</h3>

              <div class="box-tools pull-right">
                <div class="btn-group">
                  <div class="dropdown show">
  <a class="btn btn-danger dropdown-toggle" href="#" role="button" id="salesChartMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Total Gross</a>

  <ul class="dropdown-menu" aria-labelledby="salesChartMenu">
    <li><a class="dropdown-item sgopen" data-opt="Gross" href="#">Total Gross</a></li>
    <li><a class="dropdown-item sgopen" data-opt="Audience" href="#">Total Audience</a></li>
    <li><a class="dropdown-item sgopen" data-opt="Shows" href="#">Total Shows</a></li>
  </ul>
</div></div><div class="btn-group">
                <button type="button" class="btn bg-teal btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn bg-teal btn-sm" data-widget="remove"><i class="fa fa-times"></i>
                </button>
              </div>
              </div>
            </div>
            <div class="box-body border-radius-none">
              <div class="chart" id="line-chart" style="height: 330px;"></div>
            </div>
            <!-- /.box-body -->
            <div class="box-footer no-border">
              
              <!-- /.row -->
            </div>
            <!-- /.box-footer -->
          </div>






      <!-- Main row -->
      <div class="row">
        
        
        <!-- right col (We are only adding the ID to make the widgets sortable)-->
        <section class="col-lg-6 connectedSortable">
          
          <!-- Calendar -->
          <div class="box box-solid bg-blue-gradient">
            <div class="box-header">
              <i class="fa fa-calendar"></i>

              <h3 class="box-title">Top 25 Theatres (Aud)</h3>
              <!-- tools box -->
              <div class="box-tools pull-right">
                <button type="button" class="btn bg-blue btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn bg-blue btn-sm" data-widget="remove"><i class="fa fa-times"></i>
                </button>
              </div>
              <!-- /. tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">
              <!--The calendar -->
              <div id="topTen" style="width: 100%"></div>
            </div>
            <!-- /.box-body -->
            <div class="box-footer text-black">
              
              <!-- /.row -->
            </div>
          </div>
        </section>
        <section class="col-lg-6 connectedSortable">
          
          <!-- Calendar -->
          <div class="box box-solid bg-navy">
            <div class="box-header">
              <i class="fa fa-calendar"></i>

              <h3 class="box-title">Top 25 Theatres (Gross)</h3>
              <!-- tools box -->
              <div class="box-tools pull-right">
                <button type="button" class="btn bg-navy btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn bg-navy btn-sm" data-widget="remove"><i class="fa fa-times"></i>
                </button>
              </div>
              <!-- /. tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">
              <!--The calendar -->
              <div id="topTenGrs" style="width: 100%"></div>
            </div>
            <!-- /.box-body -->
            <div class="box-footer text-black">
              
              <!-- /.row -->
            </div>
          </div>
        </section>
        <!-- right col -->
      </div>
<?php }?>

      <!-- /.row (main row) -->

    </section>
    <!-- /.content -->
  </div>
<!-- PIE MODAL STARTS -->
<div id="pieModal" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="pieHead">Confirm Deletion</h4>
            </div>
            <div class="modal-body" >
              <ul class="col-xs-12 col-md-6" id="legend"></ul>
    <div class="col-xs-12 col-md-6" id="pieWrap"></div>
    <div class="clearfix"></div>
            </div>
            <div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- PIE MODAL ENDS -->
  
  <!-- /.content-wrapper -->
  <?php footer();
