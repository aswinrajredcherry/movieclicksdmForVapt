<?php
include("template.php");
head("Movieclick Distribution System -Administrator Home page");
main_nav();

$dashwidget = check_access("dasbord_widget");
$managerwidget = check_access("manager_widget");
$storperm = check_access("store_widget");
$dashbj = new MysqliDb(HOST, USER, PWD, DB);
$mvidar = array();
?>
<script type="text/javascript">
  var mvper = "<?php echo $dashwidget ?>";
  var manperm = "<?php echo $managerwidget ?>";
</script>
<link rel="stylesheet" href="<?php echo ROOT ?>plugins/morris/morris.css">
<script src="<?php echo ROOT ?>plugins/morris/morris.js?ver=2.0"></script>
<script src="<?php echo ROOT ?>js/dashboard.js?ver=2.0"></script>
<script src="<?php echo ROOT ?>js/html2canvas.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<style>
  html,
  body {
    height: 100%;
    margin: 0;
    padding: 0;
  }

  #map {
    width: 100%;
    height: 100vh;
  }
</style>
</head>


<script>
  $(document).ready(function () {
    $(document).on("click", "#btnDownload", function () {
      $(this).html("Downloading..");
      $(this).addClass("btn-danger");
      const element = document.getElementById("report");
      const originalHeight = element.style.height;
      const originalWidth = element.style.width;

      const currentPosition = element.scrollTop;
      const originalScrollHeight = element.scrollHeight;
      const originalScrollWidth = element.scrollWidth;
      // console.log(originalScrollWidth);

      element.style.height = "auto";
      element.style.width = originalScrollWidth + "px";

      html2canvas(element, {
        dpi: 300,
        scale: 3,
        useCORS: true
      }).then(canvas => {
        const img = canvas.toDataURL("image/jpeg", 1);
        const link = document.createElement('a');
        link.href = img;
        link.download = 'weekly-report.jpg';
        link.click();

        // Restore original state
        element.style.height = originalHeight;
        element.style.width = originalWidth;
        element.scrollTop = currentPosition;
        $("#btnDownload").html("<i class='fa fa-download'></i> ");
        $("#btnDownload").removeClass("btn-danger");

      });
    });
  });

</script>
<style type="text/css">
  .pieOpener {
    color: #fff;
  }

  .pieOpener:hover {
    color: #fff;
  }

  /*text tspan{display: none;}*/
  ul#legend {
    /*float: right;*/
    list-style-type: none;
  }

  span.colorDot {
    font-size: 20pt;
  }

  #weekly table {
    font-size: 9px;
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
    <?php if ($dashwidget) { ?>
      <div class="row">

        <!-- ./col -->
        <div class="col-lg-2 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-maroon">
            <div class="inner">
              <a class="pieOpener" href="#" data-title="Shows by District" data-action="shows">
                <span
                  style="position:absolute; top:10px; right:10px; background:rgba(0,0,0,0.2); border-radius:6px; padding:4px 8px; font-size:12px;">
                  <i class="fa fa-bar-chart"></i>
                </span>
                <p>Shows</p>
                <h4>Today : <?php
                if ($_COOKIE["movieid"]) {
                  $dashbj->where("mm_id", $_COOKIE["movieid"]);
                  $mvidar = $dashbj->getValue("mv_movie", "mv_id", null);
                  $dashbj->where("sh.sh_date", date("Y-m-d"));
                  if ($_SESSION['UTYPE'] != 8) {
                    $dashbj->join("mv_usertheatre ut", "ut.th_id=sh.th_id AND ut.u_id='$_SESSION[LOGGED]'");
                  }
                  $dashbj->where("sh.mv_id", $mvidar, "IN");
                  $dashbj->join("mv_movie mv", "mv.mv_id=sh.mv_id");
                  //$dashbj->join("mv_mmdistributor md","md.mm_id=mv.mm_id");
                  $shcnt = $dashbj->getValue("mv_show sh", "COUNT(sh.sh_id)");
                  echo $shcnt ? $shcnt : "--";
                }
                ?></h4>
                <h4>Overall : <?php
                if ($_COOKIE["movieid"]) {
                  if ($_SESSION['UTYPE'] != 8) {
                    $dashbj->join("mv_usertheatre ut", "ut.th_id=sh.th_id AND ut.u_id='$_SESSION[LOGGED]'");
                  }
                  $dashbj->where("sh.mv_id", $mvidar, "IN");
                  $dashbj->join("mv_movie mv", "mv.mv_id=sh.mv_id");
                  //$dashbj->join("mv_mmdistributor md","md.mm_id=mv.mm_id");
                  $shcnt = $dashbj->getValue("mv_show sh", "COUNT(sh.sh_id)");
                  echo $shcnt ? $shcnt : "--";
                }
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
                <span
                  style="position:absolute; top:10px; right:10px; background:rgba(0,0,0,0.2); border-radius:6px; padding:4px 8px; font-size:12px;">
                  <i class="fa fa-bar-chart"></i>
                </span>
                <p>Audience</p>
                <h4 id="wid2">Today : <?php
                if ($_COOKIE["movieid"]) {
                  $dashbj->where("sh.sh_date", date("Y-m-d"), "LIKE");
                  if ($_SESSION['UTYPE'] != 8) {
                    $dashbj->join("mv_usertheatre ut", "ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
                  }

                  $dashbj->where("sh.mv_id", $mvidar, "IN");

                  $dashbj->join("mv_show sh", "td.sh_id=sh.sh_id");
                  $audience = $dashbj->getValue("mv_ticket td", "SUM(td.td_cnt)");
                  echo $audience ? IND_money_format($audience) : "--";
                } ?></h4>
                <h4 id="wid2">Overall : <?php
                if ($_COOKIE["movieid"]) {
                  if ($_SESSION['UTYPE'] != 8) {
                    $dashbj->join("mv_usertheatre ut", "ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
                  }
                  $dashbj->where("sh.mv_id", $mvidar, "IN");

                  $dashbj->join("mv_show sh", "td.sh_id=sh.sh_id");
                  $audience = $dashbj->getValue("mv_ticket td", "SUM(td.td_cnt)");
                  echo $audience ? IND_money_format($audience) : "--";
                } ?></h4>
              </a>
            </div>

          </div>
        </div>
        <!-- ./col -->

        <div class="col-lg-2 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <a class="pieOpener" href="#" data-title="Gross by District" data-action="gross">
                <span
                  style="position:absolute; top:10px; right:10px; background:rgba(0,0,0,0.2); border-radius:6px; padding:4px 8px; font-size:12px;">
                  <i class="fa fa-bar-chart"></i>
                </span>
                <p>Gross</p>
                <h4>Today :
                  <?php
                  if ($_COOKIE["movieid"]) {
                    $dashbj->where("sh.sh_date", date("Y-m-d"), "LIKE");
                    if ($_SESSION['UTYPE'] != 8) {
                      $dashbj->join("mv_usertheatre ut", "ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
                    }

                    $dashbj->where("sh.mv_id", $mvidar, "IN");
                    $dashbj->join("mv_show sh", "sh.sh_id=td.sh_id");
                    $res = $dashbj->getOne("mv_ticket td", "SUM(td.td_cnt*td.td_total) AS gross,SUM(td.td_cnt*td.td_admin) AS net");
                    $grs = $res["gross"] ? $res["gross"] / 100000 : 0;
                    echo $grs ? IND_money_format($grs) . "L" : "--";
                  }
                  ?>
                </h4>
                <h4>Overall : <?php
                if ($_COOKIE["movieid"]) {
                  if ($_SESSION['UTYPE'] != 8) {
                    $dashbj->join("mv_usertheatre ut", "ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
                  }
                  $dashbj->where("sh.mv_id", $mvidar, "IN");
                  $dashbj->join("mv_show sh", "sh.sh_id=td.sh_id");
                  $tres = $dashbj->getOne("mv_ticket td", "SUM(td.td_cnt*td.td_total) AS gross,SUM(td.td_cnt*td.td_admin) AS net");
                  $tgrs = $tres["gross"] ? $tres["gross"] / 100000 : 0;
                  echo $tgrs ? IND_money_format($tgrs) . "L" : "--";
                }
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
                <span
                  style="position:absolute; top:10px; right:10px; background:rgba(0,0,0,0.2); border-radius:6px; padding:4px 8px; font-size:12px;">
                  <i class="fa fa-bar-chart"></i>
                </span>
                <p>Net</p>
                <h4>Today : <?php
                $net = $res["net"] ? $res["net"] / 100000 : 0;
                echo $net ? IND_money_format($net) . "L" : "--";
                ?></h4>
                <h4>Overall : <?php
                $tnet = $tres["net"] ? $tres["net"] / 100000 : 0;
                echo $tnet ? IND_money_format($tnet) . "L" : "--";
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
              <a class="pieOpener" href="#" data-title="Theatres by District" data-action="theatre">
                <span
                  style="position:absolute; top:10px; right:10px; background:rgba(0,0,0,0.2); border-radius:6px; padding:4px 8px; font-size:12px;">
                  <i class="fa fa-bar-chart"></i>
                </span>
                <h4>Theatres: <?php
                if ($_COOKIE["movieid"]) {
                  if ($_SESSION['UTYPE'] != 8) {
                    $dashbj->join("mv_usertheatre ut", "ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
                  }
                  $dashbj->where("td.mv_id", $mvidar, "IN");
                  $dashbj->join("mv_show sh", "sh.sh_id=td.sh_id");
                  $dashbj->where("sh.sh_date", date("Y-m-d"), "LIKE");
                  $thtr = $dashbj->getOne("mv_ticket td", "COUNT(DISTINCT td.th_id) AS thcnt,COUNT(DISTINCT td.sc_id) AS sccnt");
                  echo $thtr["thcnt"] ? $thtr["thcnt"] : "--";
                } ?></h4>
              </a>
              <a class="pieOpener" href="#" data-title="Screens by District" data-action="screen">
                <span
                  style="position:absolute; top:10px; right:10px; background:rgba(0,0,0,0.2); border-radius:6px; padding:4px 8px; font-size:12px;">
                  <i class="fa fa-bar-chart"></i>
                </span>
                <h4>Screens: <?php
                echo $thtr["sccnt"] ? $thtr["sccnt"] : "--";
                ?></h4>
              </a>

            </div>
          </div>
        </div>

        <div class="col-lg-2 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-navy">
            <div class="inner">

              <p>Share</p>
              <a class="pieOpener" href="#" data-title="Total share by District" data-action="totalshare">
                <span
                  style="position:absolute; top:10px; right:10px; background:rgba(0,0,0,0.2); border-radius:6px; padding:4px 8px; font-size:12px;">
                  <i class="fa fa-bar-chart"></i>
                </span>
                <h4 id="toshare"></h4>
              </a>
              <a class="pieOpener" href="#" data-title="Today share by District" data-action="todayshare">
                <h4 id="curdayshre"></h4>
              </a>
            </div>

          </div>
        </div>

        <!-- ./col -->
      </div>
      <!-- Small boxes (Stat box) -->

      <div class="row">
        <section class="col-lg-6 connectedSortable">
          <div class="box box-solid bg-blue-active">
            <div class="box-header">
              <i class="fa fa-th"></i>

              <h3 class="box-title">Sales Graph</h3>



              <div class="box-tools pull-right">
                <div class="btn-group">
                  <div class="dropdown show">
                    <a class="btn btn-danger btn-sm dropdown-toggle" href="#" role="button" id="salesChartMenu"
                      data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Total Gross <i
                        class="fa fa-chevron-down"></i></a>

                    <ul class="dropdown-menu" aria-labelledby="salesChartMenu">
                      <li><a class="dropdown-item sgopen" data-opt="Gross" href="#">Total Gross</a></li>
                      <li><a class="dropdown-item sgopen" data-opt="Audience" href="#">Total Audience</a></li>
                      <li><a class="dropdown-item sgopen" data-opt="Shows" href="#">Total Shows</a></li>
                    </ul>
                  </div>
                </div>
                <div class="btn-group">
                  <button type="button" class="btn bg-teal btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                  </button>
                  <button type="button" class="btn bg-teal btn-sm" data-widget="remove"><i class="fa fa-times"></i>
                  </button>
                </div>
              </div>
            </div>
            <div class="box-body border-radius-none">
              <div class="chart" id="line-chart" style="height: 390px;"></div>
            </div>
            <!-- /.box-body -->
            <div class="box-footer no-border">

              <!-- /.row -->
            </div>
            <!-- /.box-footer -->
          </div>
        </section>
        <section class="col-lg-6 connectedSortable" id="weekly">

          <div class="box box-solid bg-navy">
            <div class="box-header">
              <i class="fa fa-calendar"></i>
              <h3 class="box-title">Weekly Report</h3>
              <div class="box-tools pull-right">
                <button type="button" class="btn bg-navy btn-sm" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
                <button type="button" class="btn bg-navy btn-sm" data-widget="remove"><i class="fa fa-times"></i>
                </button>
                <button type='button' id='btnDownload' class='btn-success' style="border-radius: 5px;">
                  <i class="fa fa-download"></i>
                </button>

              </div>
              <!-- /. tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">

              <!-- /.box-body -->
              <div class="box-footer text-black table-responsive" style="height:430px;overflow-y: auto;" id="report">
                <table class="table table-bordered">
                  <?php
                  $dmdt = date("d-m-Y");
                  // $dmdt="30-04-2024";
                  $throbj = new MysqliDb(HOST, USER, PWD, DB);
                  $throbj->where("mv_id", $mvidar, "IN");
                  $throbj->where("sh_status", 9, "!=");
                  $fshdt = $throbj->getValue("mv_show", "MIN(sh_date)", 1);
                  $fstfrdy = date("w", strtotime($fshdt)) == 5 ? $fshdt : date("d-m-Y", strtotime('last Friday', strtotime($fshdt)));

                  $curtmstp = strtotime($dmdt);
                  $latfdrday = date('Y-m-d', (date("w", $curtmstp) == 5 ? $curtmstp : strtotime('last Friday', $curtmstp)));
                  $nxtmstmp = strtotime($latfdrday + "7 Days");
                  $nxtthsday = date('Y-m-d', ($nxtmstmp > $curtmstp ? $curtmstp : $nxtmstmp));
                  $sdt = $fshdt;
                  $edt = date("Y-m-d", strtotime($dmdt));
                  $curwk = -1;
                  $thsdy = date('w', strtotime($fshdt)) == 4 ? true : false;
                  while (strtotime($sdt) <= strtotime($edt)) {
                    $curwk++;
                    if ($thsdy) {
                      $end = $sdt;
                      $thsdy = false;
                    } else {
                      $end = date('Y-m-d', strtotime("next thursday", strtotime($sdt)));
                    }
                    $wkend = strtotime($edt) < strtotime($end) ? $edt : $end;
                    $sdt = date("Y-m-d", strtotime("+1 day", strtotime($end)));
                    $wekar[$wkend] = $curwk;
                  }
                  $dtweek = $wekar[$edt];
                  $daydiff = strtotime($dmdt) - strtotime($fshdt);
                  $curday = round($daydiff / 86400);
                  $day = date("l", strtotime($dmdt));
                  $curwkobj = new MysqliDb(HOST, USER, PWD, DB);
                  $curwkobj->where("td.mv_id", $mvidar, "IN");
                  if ($_POST["today"]) {
                    $curwkobj->where("sh.sh_date", date("Y-m-d"), "LIKE");
                  }
                  if ($_SESSION['UTYPE'] != 8) {
                    $curwkobj->join("mv_usertheatre ut", "ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
                  }
                  // $curwkobj->groupBy("dm.dm_date");
                
                  $curwkobj->orderBy("sh.sh_date", "ASC");
                  $curwkobj->groupBy("dm_date,sh_date,td.th_id,dm_percent");
                  $curwkobj->join("mv_show sh", "sh.sh_id = td.sh_id");
                  $curwkobj->join("mv_movie mv", "mv.mv_id = sh.mv_id");
                  $curwkobj->join("mv_class cl", "cl.cl_id = td.cl_id");
                  $curwkobj->join("mv_dcrmaster dm", "dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date AND sh.th_id=dm.th_id", "LEFT");
                  $curwkobj->where("mv.mv_id", $mvidar, "IN");
                  $curwkobj->where("sh.sh_date", date("Y-m-d", strtotime($latfdrday . "- 1 Day")), ">=");
                  $curwkobj->where("sh.sh_date", $nxtthsday, "<=");
                  $shreslt = $curwkobj->get("mv_ticket td", null, "COUNT(sh.sh_id) as scnt,COUNT(DISTINCT sh.sh_id) as showcnt,COUNT(DISTINCT sh.sc_id) as sccnt,SUM(cl.cl_count) as cnt,COUNT(DISTINCT sh.th_id) as thcnt,SUM(td.td_cnt) AS aud,SUM(td.td_total*td.td_cnt) AS gross,SUM((td.td_admin*td.td_cnt)) AS net,SUM(dm.dm_bata+dm.dm_kfc) AS totot,dm.dm_percent,sh.sh_date");
                  $curwkcnt = $curwkobj->count;
                  //echo $curwkobj->getLastQuery();
                  $curwkobj->where("mv_id", $mvidar, "IN");
                  $lastshdate = $curwkobj->getValue("mv_show", "MAX(UNIX_TIMESTAMP(sh_date))");
                  $allsql = $latfdrday < $nxtthsday ? $latfdrday : $nxtthsday;
                  $curwkobj->orderBy("sh.sh_date", "ASC");
                  if ($_SESSION['UTYPE'] != 8) {
                    $curwkobj->join("mv_usertheatre ut", "ut.th_id=td.th_id AND ut.u_id='$_SESSION[LOGGED]'");
                  }
                  $curwkobj->groupBy("dm_date,sh_date,td.th_id,dm_percent");
                  $curwkobj->join("mv_show sh", "sh.sh_id = td.sh_id");
                  $curwkobj->join("mv_movie mv", "mv.mv_id = sh.mv_id");
                  $curwkobj->join("mv_class cl", "cl.cl_id = td.cl_id");
                  $curwkobj->join("mv_dcrmaster dm", "dm.dist_id = td.dist_id AND td.mv_id=dm.mv_id AND dm.dm_date=sh.sh_date AND sh.th_id=dm.th_id", "LEFT");
                  $curwkobj->where("mv.mv_id", $mvidar, "IN");
                  $curwkobj->where("sh.sh_date", $allsql, "<");

                  $wkshreslt = $curwkobj->get("mv_ticket td", null, "COUNT(sh.sh_id) as scnt,COUNT(DISTINCT sh.sh_id) as showcnt,COUNT(DISTINCT sh.sc_id) as sccnt,SUM(cl.cl_count) as cnt,COUNT(DISTINCT sh.th_id) as thcnt,SUM(td.td_cnt) AS aud,SUM(td.td_total*td.td_cnt) AS gross,SUM((td.td_admin*td.td_cnt)) AS net,SUM(dm.dm_bata+dm.dm_kfc) AS totot,dm.dm_percent,sh.sh_date");
                  $wkcntexist = $curwkobj->count;
                  foreach ($wkshreslt as $shr) {
                    $wnet = $shr["net"];
                    $wkotamt = $shr["scnt"] ? $shr["totot"] / $shr["scnt"] : $shr["totot"];
                    //echo $wkotamt."<br>";
                    $wkprc = $shr["dm_percent"];
                    $wkth[$shr["sh_date"]] += ($shr["thcnt"]);
                    $wksc[$shr["sh_date"]] += ($shr["sccnt"]);
                    try {
                      $wkshow[$shr["sh_date"]] += ($shr["showcnt"]);
                      $wkcnt[$shr["sh_date"]] += ($shr["cnt"]);
                      $wkaud[$shr["sh_date"]] += ($shr["aud"]);
                      $wkgross[$shr["sh_date"]] += ($shr["gross"]);
                    } catch (Exception $exp) {
                      print_r($exp);
                    }
                    // $dtnet[$shr["sh_date"]]+=($net-$otamt);
                    $wknet[$shr["sh_date"]] += ($shr["net"] - $wkotamt);
                    $wkshare[$shr["sh_date"]] += (($wnet - $wkotamt) * ($wkprc / 100));
                  }
                  $wshcnt = 0;
                  $wtnet = 0;
                  $wkhsnet = 0;
                  $curwk = 0;
                  $lstftim = strtotime($latfdrday);
                  $looptime = strtotime($latfdrday);
                  $fshtm = strtotime($fshdt);
                  $ffdtime = strtotime($fstfrdy);
                  if ($wkcntexist > 0) {
                    ?>
                    <thead>
                      <tr style="background: #c30001;color: white;">
                        <th>Week</th>
                        <th>Theatres</th>
                        <th>Screens</th>
                        <th>Shows</th>
                        <th>Audience</th>
                        <th>Gross</th>
                        <th>Net</th>
                        <th>Share</th>

                      </tr>
                    </thead>
                    <tbody id="weekTbdy">
                      <?php
                      while ($ffdtime < $lstftim) {
                        if ($ffdtime > $lastshdate) {
                          break;
                        }
                        $alshcnt = 0;
                        $alticnt = 0;
                        $alhsnet = 0;
                        $alnet = 0;
                        $ffdtime += 604800;
                        $curwk++;
                        $prvthcnt = $wkthtr;
                        $prvsccnt = $wkscrn;

                        $prvshcnt = $wkshowcnt;
                        $prvaudcnt = $wkaudcnt;
                        $prvgrs = $wkgrs;
                        $prvnet = $wknt;
                        $prvshr = $wshare;
                        $wkthtr = 0;
                        $wkscrn = 0;
                        $wkshowcnt = 0;
                        $wkaudcnt = 0;
                        $wshare = 0;
                        $wkgrs = 0;
                        $wknt = 0;
                        $wkarr = array();
                        $wkscar = array();
                        foreach ($wkshow as $tmstmp => $crwk) {
                          if (strtotime($tmstmp) < $ffdtime) {
                            array_push($wkarr, $wkth[$tmstmp]);
                            $wkthtr = max($wkarr);
                            unset($wkth[$tmstmp]);

                            array_push($wkscar, $wksc[$tmstmp]);
                            $wkscrn = max($wkscar);
                            unset($wksc[$tmstmp]);
                            $wkshowcnt += $wkshow[$tmstmp] ? $wkshow[$tmstmp] : 0;
                            unset($wkshow[$tmstmp]);
                            $wkaudcnt += $wkaud[$tmstmp] ? $wkaud[$tmstmp] : 0;
                            unset($wkaud[$tmstmp]);
                            $wkgrs += $wkgross[$tmstmp] ? $wkgross[$tmstmp] : 0;
                            unset($wkgross[$tmstmp]);
                            $wknt += $wknet[$tmstmp] ? $wknet[$tmstmp] : 0;
                            unset($wknet[$tmstmp]);
                            // print_r($wkshare[$tmstmp]);
                            $wshare += $wkshare[$tmstmp] ? $wkshare[$tmstmp] : 0;
                            unset($wkshare[$tmstmp]);


                          }
                        }
                        $wkgr = $wkgrs ? $wkgrs / 100000 : '0';
                        $wnt = $wknt ? $wknt / 100000 : '0';
                        $wksh = $wshare ? $wshare / 100000 : '0';
                        $thprc = $prvthcnt ? ((($wkthtr - $prvthcnt) / $prvthcnt) * 100) : 0;
                        $thprc = "<span style='margin-left:10px;font-size:10px;" . ($thprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($thprc, 2)) . "%</span>";
                        $scprc = $prvsccnt ? ((($wkscrn - $prvsccnt) / $prvsccnt) * 100) : 0;
                        $scprc = "<span style='margin-left:10px;font-size:10px;" . ($scprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($scprc, 2)) . "%</span>";
                        $shprc = $prvshcnt ? ((($wkshowcnt - $prvshcnt) / $prvshcnt) * 100) : 0;
                        $shprc = "<span style='margin-left:10px;font-size:10px;" . ($shprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($shprc, 2)) . "%</span>";
                        $audprc = $prvaudcnt ? ((($wkaudcnt - $prvaudcnt) / $prvaudcnt) * 100) : 0;
                        $audprc = "<span style='margin-left:10px;font-size:10px;" . ($audprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($audprc, 2)) . "%</span>";
                        $grsprc = $prvgrs ? ((($wkgrs - $prvgrs) / $prvgrs) * 100) : 0;
                        $grsprc = "<span style='margin-left:10px;font-size:10px;" . ($grsprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($grsprc, 2)) . "%</span>";
                        $netprc = $prvnet ? ((($wknt - $prvnet) / $prvnet) * 100) : 0;
                        $netprc = "<span style='margin-left:10px;font-size:10px;" . ($netprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($netprc, 2)) . "%</span>";
                        $shrprc = $prvshr ? ((($wshare - $prvshr) / $prvshr) * 100) : 0;
                        $shrprc = "<span style='margin-left:10px;font-size:10px;" . ($shrprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($shrprc, 2)) . "%</span>";
                        ?>

                        <tr id="drpdown" data-mvid=<?php echo "$_COOKIE[movieid]" ?>
                          data-wkstart='<?php echo date("Y-m-d", $ffdtime - 604800); ?>'
                          data-wkend='<?php echo date("Y-m-d", ($ffdtime)); ?>'>

                          <td><?php echo "Week:$curwk"; ?></td>
                          <td><?php echo $wkthtr . "<small>$thprc </small>" ?></td>
                          <td><?php echo $wkscrn . "<small>$scprc </small>" ?></td>
                          <td><?php echo $wkshowcnt . "<small>$shprc </small>" ?></td>
                          <td><?php echo number_format($wkaudcnt, 2) . "<small>$audprc </small>" ?></td>
                          <td>
                            <?php echo $wkgr ? IND_money_format(round($wkgr, 2)) . "L" . "<small>$grsprc </small>" : '0L'; ?>
                          </td>
                          <td><?php echo $wnt ? IND_money_format(round($wnt, 2)) . "L" . "<small>$netprc </small>" : '0L'; ?>
                          </td>
                          <td>
                            <?php echo $wksh ? IND_money_format(round($wksh, 2)) . "L" . "<small>$shrprc </small>" : '0L'; ?>
                          </td>
                        </tr>

                        <?php
                        $totshocnt += $wkshowcnt;
                        $totaudcnt += $wkaudcnt;
                        $totgrs += $wkgr;
                        $gtotnet += $wnt;
                        $totshr += $wksh;
                      } ?>
                      <tr>
                        <th colspan="3">Total</th>
                        <th><?php echo IND_money_format(round($totshocnt, 2)) ?></th>
                        <th><?php echo IND_money_format(round($totaudcnt, 2)) . "L" ?></th>
                        <th><?php echo IND_money_format(round($totgrs, 2)) . "L" ?></th>
                        <th><?php echo IND_money_format(round($gtotnet, 2)) . "L" ?></th>
                        <th><?php echo IND_money_format(round($totshr, 2)) . "L" ?></th>

                      </tr>
                    </tbody>
                  <?php }

                  // echo $curwkobj->getLastQuery();
                  foreach ($shreslt as $shr) {
                    $net = $shr["net"];
                    $scnt = $shr["scnt"];
                    $otamt = $shr["scnt"] ? $shr["totot"] / $shr["scnt"] : $shr["totot"];
                    $prc = $shr["dm_percent"];
                    $dtsc[$shr["sh_date"]] += ($shr["sccnt"]);
                    $dtth[$shr["sh_date"]] += ($shr["thcnt"]);
                    $dtshow[$shr["sh_date"]] += ($shr["showcnt"]);
                    $dtcnt[$shr["sh_date"]] += ($shr["cnt"]);
                    $dtaud[$shr["sh_date"]] += ($shr["aud"]);
                    $dtgross[$shr["sh_date"]] += ($shr["gross"]);
                    // $dtnet[$shr["sh_date"]]+=($net-$otamt);
                    $dtnet[$shr["sh_date"]] += ($shr["net"] - $otamt);
                    $share[$shr["sh_date"]] += (($net - $otamt) * ($prc / 100));

                  }
                  // print_r($share);
                  ?>

                  <?php
                  if ($curwkcnt > 0) {
                    ?>
                    <thead>
                      <tr style="background: #c30001;color: white;">
                        <th>Date</th>
                        <th>Theatres</th>
                        <th>Screens</th>
                        <th>Shows</th>
                        <th>Audience</th>
                        <th>Gross</th>
                        <th>Net</th>
                        <th>Share</th>

                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $tottheatre = 0;
                      $totscreen = 0;

                      $totshows = 0;
                      $totaudience = 0;
                      $totgross = 0;
                      $totnet = 0;
                      $totshare = 0;
                      for ($i = 0; $i <= 6; $i++) {
                        $curwdy = date("D : d", strtotime($latfdrday . "+$i Day"));
                        //$date=$share?array_keys($share)[$i]:date("d-m-Y");
                        $date = date("Y-m-d", strtotime($latfdrday . "+$i Day"));
                        $prvdate = date("Y-m-d", strtotime($date . "-1 Day"));
                        $prvdythcnt = $dtth[$prvdate] ? $dtth[$prvdate] : '0';
                        $prvdysccnt = $dtsc[$prvdate] ? $dtsc[$prvdate] : '0';
                        $prvdyshcnt = $dtshow[$prvdate] ? $dtshow[$prvdate] : '0';
                        $prvdyaudcnt = $dtaud[$prvdate] ? $dtaud[$prvdate] : '0';
                        $prvdyshr = $share[$prvdate] ? $share[$prvdate] : '0';
                        $prvdygrs = $dtgross[$prvdate] ? $dtgross[$prvdate] : '0';
                        $prvdynet = $dtnet[$prvdate] ? $dtnet[$prvdate] : '0';

                        $dythtr = 0;
                        $dyscrn = 0;

                        $dyshowcnt = 0;
                        $dyaudcnt = 0;
                        $dyshare = 0;
                        $dygrs = 0;
                        $dynt = 0;
                        $dythtr = $dtth[$date] ? $dtth[$date] : '0';

                        $dyscrn = $dtsc[$date] ? $dtsc[$date] : '0';

                        $dyshowcnt = $dtshow[$date] ? $dtshow[$date] : '0';
                        $dyaudcnt = $dtaud[$date] ? $dtaud[$date] : '0';
                        $dyshare = $share[$date] ? $share[$date] : '0';
                        $dygrs = $dtgross[$date] ? $dtgross[$date] : '0';
                        $dynt = $dtnet[$date] ? $dtnet[$date] : '0';
                        $net = $dtnet[$date] ? $dtnet[$date] / 100000 : '0';
                        $gross = $dtgross[$date] ? $dtgross[$date] / 100000 : '0';
                        $shr = $share[$date] ? $share[$date] / 100000 : '0';
                        $tottheatre += $dtth[$date];
                        $totscreen += $dtsc[$date];

                        $totshows += $dtshow[$date];
                        $totaudience += $dtaud[$date];
                        $totgross += IND_money_format(round($gross, 2));
                        $totnet += IND_money_format(round($net, 2));
                        $totshare += IND_money_format(round($shr, 2));
                        $scdyprc = $prvdysccnt ? ((($dyscrn - $prvdysccnt) / $prvdysccnt) * 100) : 0;
                        $scdyprc = "<span style='margin-left:10px;font-size:10px;" . ($scdyprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($scdyprc, 2)) . "%</span>";

                        $thdyprc = $prvdythcnt ? ((($dythtr - $prvdythcnt) / $prvdythcnt) * 100) : 0;
                        $thdyprc = "<span style='margin-left:10px;font-size:10px;" . ($thdyprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($thdyprc, 2)) . "%</span>";
                        $shcntdyprc = $prvdyshcnt ? ((($dyshowcnt - $prvdyshcnt) / $prvdyshcnt) * 100) : 0;
                        $shcntdyprc = "<span style='margin-left:10px;font-size:10px;" . ($shcntdyprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($shcntdyprc, 2)) . "%</span>";
                        $auddyprc = $prvdyaudcnt ? ((($dyaudcnt - $prvdyaudcnt) / $prvdyaudcnt) * 100) : 0;
                        $auddyprc = "<span style='margin-left:10px;font-size:10px;" . ($auddyprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($auddyprc, 2)) . "%</span>";
                        $grossdyprc = $prvdygrs ? ((($dygrs - $prvdygrs) / $prvdygrs) * 100) : 0;
                        $grossdyprc = "<span style='margin-left:10px;font-size:10px;" . ($grossdyprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($grossdyprc, 2)) . "%</span>";
                        $shrdyprc = $prvdyshr ? ((($dyshare - $prvdyshr) / $prvdyshr) * 100) : 0;
                        $shrdyprc = "<span style='margin-left:10px;font-size:10px;" . ($shrdyprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($shrdyprc, 2)) . "%</span>";
                        $netdyprc = $prvdynet ? ((($dynt - $prvdynet) / $prvdynet) * 100) : 0;
                        $netdyprc = "<span style='margin-left:10px;font-size:10px;" . ($netdyprc > 0 ? "color:#28c31a;'>" : "color:#c31a1a;'>") . (round($netdyprc, 2)) . "%</span>";
                        ?>
                        <tr>
                          <td><a
                              href="<?php echo $date ? ADMINROOT . "daily-collection/$date" : "javascript:void(0)" ?>"><?php echo $curwdy ?></a>
                          </td>
                          <td><?php echo $dtth[$date] ? $dtth[$date] . "<small>$thdyprc </small>" : '0' ?></td>
                          <td><?php echo $dtsc[$date] ? $dtsc[$date] . "<small>$scdyprc </small>" : '0' ?></td>
                          <td><?php echo $dtshow[$date] ? $dtshow[$date] . "<small>$shcntdyprc </small>" : '0' ?></td>
                          <td>
                            <?php echo $dtaud[$date] ? number_format($dtaud[$date], 2) . "<small>$auddyprc </small>" : '0' ?>
                          </td>
                          <td>
                            <?php echo $gross ? IND_money_format(round($gross, 2)) . "L" . "<small>$grossdyprc </small>" : '0L'; ?>
                          </td>
                          <td>
                            <?php echo $net ? IND_money_format(round($net, 2)) . "L" . "<small>$netdyprc </small>" : '0L'; ?>
                          </td>
                          <td>
                            <?php echo $shr ? IND_money_format(round($shr, 2)) . "L" . "<small>$shrdyprc </small>" : '0L'; ?>
                          </td>
                        </tr>
                      <?php }
                      ?>
                    <tfoot>
                      <th colspan="3">Total</th>
                      <th><?php echo $totshows ?></th>
                      <th><?php echo number_format($totaudience, 2) ?></th>
                      <th><?php echo $totgross ? $totgross . "L" : '0L'; ?></th>
                      <th><?php echo $totnet ? $totnet . "L" : '0L'; ?></th>
                      <th><?php echo $totshare ? $totshare . "L" : '0L'; ?></th>
                    </tfoot>

                    </tbody>
                    <?php

                  } else {
                    $disbtn = true;
                    ?>
                    <tr>
                      <td colspan="8">
                        <h4><i class="icon fa fa-warning"></i>Nothing to show on current week</h4>
                      </td>

                    </tr>
                    <?php
                  }
                  // echo $disbtn?"":"<button type='button' id='btnDownload'  class='btn btn-success pull-right'>Download</button>";
                
                  ?>
                </table>
              </div>

            </div>

        </section>
        <section class="col-lg-6 connectedSortable">

          <!-- Calendar -->
          <div class="box box-solid bg-navy">
            <div class="box-header">
              <i class="fa fa-calendar"></i>

              <h3 class="box-title">Top 25 Theatres (Audience)</h3>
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
              <div id="topTen" style="width: 100%;height:700px"></div>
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
              <div id="topTenGrs" style="width: 100%;height:700px"></div>
            </div>
            <!-- /.box-body -->
            <div class="box-footer text-black">

              <!-- /.row -->
            </div>
          </div>
        </section>
        <!-- right col -->
        <section class="col-lg-12 ">

          <!-- Calendar -->
          <div class="box box-solid bg-navy">
            <div class="box-header">
              <i class="fa fa-calendar"></i>

              <h3 class="box-title">Theatres (GROSS)</h3>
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
              <div id="topTen" style="width: 100%;height:900px"></div>
            </div>
            <!-- /.box-body -->
            <div class="box-footer text-black">

              <!-- /.row -->
            </div>
          </div>
          
        </section>

      </div>


    <?php } ?>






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
      <div class="modal-body">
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
