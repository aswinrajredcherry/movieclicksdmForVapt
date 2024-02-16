<?php
include("template.php");
head("Movieclick Distribution System -Administrator Home page");
main_nav();
$dashwidget=check_access("dasbord_widget");
$managerwidget=check_access("manager_widget");
$storperm=check_access("store_widget");
?>
<script type="text/javascript">
  var mvper="<?php echo $dashwidget?>";
  var manperm="<?php echo $managerwidget?>";
</script>
  <link rel="stylesheet" href="<?php echo ROOT?>plugins/morris/morris.css">
<script src="<?php echo ROOT?>plugins/morris/morris.min.js"></script>
<script src="<?php echo ROOT?>js/dashboard.js?ver=1.0"></script>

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
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-maroon">
            <div class="inner">
              <p>Shows</p>
              <h4><?php 
$dashbj=new MysqliDb(HOST,USER,PWD,DB);
$dashbj->where("sh.sh_date",date("Y-m-d"));
if($_SESSION['DIST']){
$dashbj->where("md.dist_id",$_SESSION['DIST']);
}
if($_COOKIE["movieid"]){
$dashbj->where("sh.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_mvdistributor md","sh.mv_id=md.mv_id");
$shcnt=$dashbj->getValue("mv_show sh","COUNT(sh.sh_id)");
echo $shcnt?$shcnt:"--";
            ?></h4>
              <h4><?php 
if($_SESSION['DIST']){
$dashbj->where("md.dist_id",$_SESSION['DIST']);
}
if($_COOKIE["movieid"]){
$dashbj->where("sh.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_mvdistributor md","sh.mv_id=md.mv_id");
$shcnt=$dashbj->getValue("mv_show sh","COUNT(sh.sh_id)");
echo $shcnt?$shcnt:"--";
            ?></h4>
            </div>
            <div class="icon">
              <i class="ion ion-envelop"></i>
            </div>
            
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <p>Audience</p>
              <h4 id="wid2"><?php 
$dashbj->where("sh.sh_date",date("Y-m-d"),"LIKE");
if($_SESSION['DIST']){
$dashbj->where("td.dist_id",$_SESSION['DIST']);
}
if($_COOKIE["movieid"]){
$dashbj->where("sh.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_show sh","td.sh_id=sh.sh_id");
$audience=$dashbj->getValue("mv_ticket td","SUM(td.td_cnt)");
echo $audience?$audience:"--"; ?></h4>
       <h4 id="wid2"><?php 
if($_SESSION['DIST']){
$dashbj->where("td.dist_id",$_SESSION['DIST']);
}
if($_COOKIE["movieid"]){
$dashbj->where("sh.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_show sh","td.sh_id=sh.sh_id");
$audience=$dashbj->getValue("mv_ticket td","SUM(td.td_cnt)");
echo $audience?$audience:"--"; ?></h4>        
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            
          </div>
        </div>
        <!-- ./col -->
       
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <p>Gross</p>
              <h4><?php 
             $dashbj->where("sh.sh_date",date("Y-m-d"),"LIKE");
if($_SESSION['DIST']){
$dashbj->where("td.dist_id",$_SESSION['DIST']);
}
if($_COOKIE["movieid"]){
$dashbj->where("sh.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_show sh","sh.sh_id=td.sh_id");
$res=$dashbj->getOne("mv_ticket td","SUM(td.td_cnt*td.td_total) AS gross,SUM(td.td_cnt*td.td_admin) AS net");
echo $res["gross"]?number_format($res["gross"],2):"--";
            ?></h4>
            <h4><?php 
if($_SESSION['DIST']){
$dashbj->where("td.dist_id",$_SESSION['DIST']);
}
if($_COOKIE["movieid"]){
$dashbj->where("sh.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_show sh","sh.sh_id=td.sh_id");
$tres=$dashbj->getOne("mv_ticket td","SUM(td.td_cnt*td.td_total) AS gross,SUM(td.td_cnt*td.td_admin) AS net");
echo $tres["gross"]?number_format($tres["gross"],2):"--";
            ?></h4>
              
            </div>
            <div class="icon">
              <i class="ion ion-envelop"></i>
            </div>
            
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-maroon">
            <div class="inner">
             <p>Net</p>
              <h4><?php 
            echo $res["net"]?number_format($res["net"],2):"--";;
            ?></h4>
            <h4><?php 
            echo $tres["net"]?number_format($tres["net"],2):"--";;
            ?></h4>
              
            </div>
            <div class="icon">
              <i class="ion ion-envelop"></i>
            </div>
            
          </div>
        </div>
        <!-- ./col -->
      </div>
      <!-- Small boxes (Stat box) -->
    <?php }
     if($managerwidget){?>
      <div class="row">
        
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-maroon">
            <div class="inner">
              <p>Shows</p>
              <h4><?php 
$dashbj=new MysqliDb(HOST,USER,PWD,DB);
$dashbj->where("td.td_showtime",date("Y-m-d")."%","LIKE");
if($_SESSION['DIST']){
$dashbj->where("td.dist_id",$_SESSION['DIST']);
}
if($_COOKIE["movieid"]){
$dashbj->where("td.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_mvdistributor md","md.dist_id=td.dist_id");
$today=$dashbj->getOne("mv_ticket_sale td","COUNT(td.td_id) AS shows,SUM(td.td_cnt) AS sold,SUM(td.td_net) AS net,SUM(td.td_gross) AS gross");

if($_SESSION['DIST']){
$dashbj->where("td.dist_id",$_SESSION['DIST']);
}
if($_COOKIE["movieid"]){
$dashbj->where("td.mv_id",$_COOKIE["movieid"]);
}
$dashbj->join("mv_mvdistributor md","md.dist_id=td.dist_id");
$allday=$dashbj->getOne("mv_ticket_sale td","COUNT(td.td_id) AS shows,SUM(td.td_cnt) AS sold,SUM(td.td_net) AS net,SUM(td.td_gross) AS gross");
echo $today["shows"]?$today["shows"]:"--";
            ?></h4>
              <h4><?php  echo $allday["shows"]?$allday["shows"]:"--";?></h4>
            </div>
            <div class="icon">
              <i class="ion ion-envelop"></i>
            </div>
            
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <p>Audience</p>
              <h4 id="wid2"><?php 
echo $today["sold"]?$today["sold"]:"--";?></h4>
       <h4 id="wid2"><?php  echo $allday["sold"]?$allday["sold"]:"--";?></h4>        
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            
          </div>
        </div>
        <!-- ./col -->
       
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <p>Gross</p>
              <h4><?php  echo $today["gross"]?number_format($today["gross"],2):"--";
            ?></h4>
            <h4><?php  echo $allday["gross"]?number_format($allday["gross"],2):"--";?></h4>
              
            </div>
            <div class="icon">
              <i class="ion ion-envelop"></i>
            </div>
            
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-maroon">
            <div class="inner">
             <p>Net</p>
              <h4><?php echo $today["net"]?number_format($today["net"],2):"--";
            ?></h4>
            <h4><?php  echo $allday["net"]?number_format($allday["net"],2):"--";?></h4>
              
            </div>
            <div class="icon">
              <i class="ion ion-envelop"></i>
            </div>
            
          </div>
        </div>
        <!-- ./col -->
      </div>
      <!-- Small boxes (Stat box) -->
    <?php }
     if($dashwidget){?>
<div class="box box-solid bg-teal-gradient">
            <div class="box-header">
              <i class="fa fa-th"></i>

              <h3 class="box-title">Sales Graph</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn bg-teal btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn bg-teal btn-sm" data-widget="remove"><i class="fa fa-times"></i>
                </button>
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
        <section class="col-lg-12 connectedSortable">
          
          <!-- Calendar -->
          <div class="box box-solid bg-aqua-gradient">
            <div class="box-header">
              <i class="fa fa-calendar"></i>

              <h3 class="box-title">Top Ten Theatres</h3>
              <!-- tools box -->
              <div class="box-tools pull-right">
                <button type="button" class="btn bg-teal btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn bg-teal btn-sm" data-widget="remove"><i class="fa fa-times"></i>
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

        <!-- right col -->
      </div>
<?php }if($managerwidget){?>
<div class="box box-solid bg-teal-gradient">
            <div class="box-header">
              <i class="fa fa-th"></i>

              <h3 class="box-title">Sales Graph</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn bg-teal btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn bg-teal btn-sm" data-widget="remove"><i class="fa fa-times"></i>
                </button>
              </div>
            </div>
            <div class="box-body border-radius-none">
              <div class="chart" id="manager-line-chart" style="height: 330px;"></div>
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
        <section class="col-lg-12 connectedSortable">
          
          <!-- Calendar -->
          <div class="box box-solid bg-aqua-gradient">
            <div class="box-header">
              <i class="fa fa-calendar"></i>

              <h3 class="box-title">Top Ten Theatres</h3>
              <!-- tools box -->
              <div class="box-tools pull-right">
                <button type="button" class="btn bg-teal btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn bg-teal btn-sm" data-widget="remove"><i class="fa fa-times"></i>
                </button>
              </div>
              <!-- /. tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">
              <!--The calendar -->
              <div id="manager-topTen" style="width: 100%"></div>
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

  
  <!-- /.content-wrapper -->
  <?php footer();
