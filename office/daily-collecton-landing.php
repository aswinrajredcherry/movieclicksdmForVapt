<?php
include("template.php");
head("Movieclick - Daily Collection Report");
main_nav();
$date = $_GET["txtDate"] ? $_GET["txtDate"] : date("Y-m-d");
$today = date("Y-m-d");
$version = $_GET['version'];
?>
<style type="text/css">
  .padicon {
    float: right;
    color: #811;
  }

  .padlr5 {
    padding-left: 5px !important;
    padding-right: 5px !important;
  }

  .padl5 {
    padding-left: 5px !important;
  }

  .pt10 {
    padding-top: 10px !important;
  }

  .padr5 {
    padding-right: 5px !important;
  }

  .colred {
    color: #ff2121 !important;
  }

  .fontw {
    font-weight: 700 !important;
  }

  .inputsty {
    border: 1px solid #858585;
    box-shadow: none !important;

    color: #4a4a4a;
    margin: 10px 0px;
    font-size: 12px;
    padding-left: 10px;
  }

  .nopad {
    padding: 0px;
  }

  .dropleft {
    right: 100% !important;
    left: auto !important;
    top: -10px !important;
  }

  .table-child th {
    background-color: #811;
    color: #fff;
    font-size: 11px;
    padding: 5px;
  }

  .table-child td {
    padding: 5px;
    font-size: 10px;
    border-bottom: 1px dashed #c1c1c1 !important;
  }

  #dispWrp tr {
    cursor: pointer;
  }

  .thead-dark th {
    position: sticky;
    top: 0;
    background-color: #c30001;
  }
</style>
<script src="<?php echo ROOT ?>js/bootstrap-datepaginator.js"></script>
<link rel="stylesheet" href="<?php echo ROOT ?>plugins/datatables/dataTables.bootstrap.css">
<link rel="stylesheet" type="text/css" href="<?php echo ROOT ?>plugins/datatables/button-datatables.min.css" />

<link rel="stylesheet" href="<?php echo ROOT ?>css/flatpickr.css" />
<script src="<?php echo ROOT ?>plugins/datatables/button.datatables.min.js"></script>

<script src="<?php echo ROOT ?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo ROOT ?>plugins/datatables/button.datatables.min.js"></script>
<script src="<?php echo ROOT ?>js/flatpickr.js"></script>

<script>
  var mvr = {};
  $(document).ready(function() {
    tp = $(".tpckr").flatpickr({
      enableTime: true,
      noCalendar: true,
      dateFormat: "h:i K",
      disableMobile: true
    });
    var clmnames = ['Si No', 'Zone', 'District', 'Town', 'Theatre', 'Movie', 'Audience', "Shows", 'Net', "Gross", "Occupancy", "GST", "Bata", "KFC", "Action"];

    otable = $('#tblDcm').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": true,
      "ordering": true,
      "info": true,
      "stateSave": true,
      "autoWidth": false,
      "pageLength": 100,
      "aaSorting": [],
      "dom": 'Bfrtip',
      "buttons": [{
          extend: 'colvis',
          text: 'Filter by Column',
          columns: ':not(.no-export)',
          columnText: function(dt, idx, title) {
            return clmnames[idx];
          }
        },
        {
          className: "hide tblExcel",
          "extend": 'excel',
          "messageTop": "Daily Collection Report",
          "messageBottom": "Solution by MovieClicks Powered By Integrated Redcherry Solutions",
          exportOptions: {
            format: {
              body: function(data, row, column, node) {
                //return /*column>3 ? $(data).val():*/ data;
                if (column === 4 || column === 11 || column === 15) {
                  data = $(data).html();
                }
                return data;
              }
            },
            modifer: {
              page: 'all',
              search: 'none'
            }
          }
        },
      ]

    });
    $(document).on("click", "#btnExcel", function() {
      otable.button(".tblExcel").trigger();
    })
    otable.on('order.dt search.dt', function() {
      otable.column(0, {
        search: 'applied',
        order: 'applied'
      }).nodes().each(function(cell, i) {
        cell.innerHTML = i + 1;
      });
    }).draw();

    selbox = $("<select class='form-control input-sm' name='version' id='selVersion'>");
    if (Object.keys(mvr).length > 1) {
      $("<option value=''>").html("All Versions").appendTo(selbox);
    }
    $(mvr).each(function(key, itm) {
      $("<option value='" + itm.id + "'>").html(itm.version).appendTo(selbox);
    });
    $("#tblDcm_filter").append(selbox);
    $(selbox).val(<?php echo $version ?>);

    $("#vrsnTxt").html($("#selVersion").val() ? " [" + $("#selVersion option:selected").html() + "]" : "");
    var rptdt = "<?php echo date("d-m-Y", strtotime($date)); ?>";
    /*DATEPAGINATOR*/
    var options = {
      highlightToday: true,

      selectedDate: '<?php echo $date; ?>',
      selectedDateFormat: 'YYYY-MM-DD',
      "autoclose": true,
      endDate: '<?php echo $today; ?>',
      onSelectedDateChanged: function(event, date) {
        var curdate = moment(date).format("YYYY-MM-DD");
        $("#txtDate").val(curdate);
        //$("#frmDate").submit();
        location.href = '<?php echo ADMINROOT ?>daily-collection/' + encodeURIComponent(curdate) + ($("#selVersion").val() ? "&version=" + $("#selVersion").val() : "");

      }
    }
    $('#dtpage').datepaginator(options);
    /*DATEPAGINATOR ENDS*/
    $(document).on("click", ".modalImage", function(atg) {
      atg.preventDefault();
      myimg = $(this).data("image");
      $("#imgWrpr").html("");
      $("<img src='" + myimg + "'>").appendTo("#imgWrpr");
      $("#mdlDcrImg").modal("show");
    });
    $(document).on("click", "#btnPrint", function() {
      var cnt = $("#tblWrpr").clone();

      var head = "<!DOCTYPE html><html><head><style>.noprint{display:none;}.table{border-collapse:collapse;margin-top:10px; page-break-after:auto}thead { display:table-header-group }th{font-size:10px;}td{font-size:10px;}.table > tbody > tr > td, .table > tbody > tr > th, .table > thead > tr > td, .table > thead > tr > th { padding: 4px;border: solid 1px #d7d7d7;}</style></head><body><div style='text-align: center;'><div style='font-size:15px'>DAILY Collection Report</div></div><div style='' style='font-size:15px;font-weight:bold;'>DATE : " + rptdt + "</div>";
      var foot = "</body></html>";
      var ifrm = document.createElement('iframe');
      ifrm.width = '0';
      ifrm.height = '0';
      ifrm.src = 'about:blank';
      document.body.appendChild(ifrm);
      //var ifrm = document.getElementById('prtFrame');
      ifrm = (ifrm.contentWindow) ? ifrm.contentWindow : (ifrm.contentDocument.document) ? ifrm.contentDocument.document : ifrm.contentDocument;
      ifrm.document.open();
      ifrm.document.write(head + cnt.html() + foot);
      ifrm.document.close();
      ifrm.focus();
      console.log(head + cnt.html() + foot);
      //console.log(cnt.html());
      ifrm.print();
    });


    /*EXPORT TO EXCEL*/


    $(document).on("click", ".modlOpener", function() {
      dmid = $(this).data("id");
      percent = $(this).data("percent");
      kfc = $(this).data("kfc");
      bata = $(this).data("bata");
      thid = $(this).data("thid");
      mvid = $(this).data("mvid");
      dist = $(this).data("dist");
      thname = $(this).data("ttl");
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
      $("#dcrMdlTitle").html((dmid ? "Update DCR" : "Create DCR") + " @ " + thname);
      $("#mdlDcr").modal("show");
    });
    $(document).on("submit", "#frmDcr", function(evt) {
      evt.preventDefault();
      frmdata = $(this).serialize();
      $("#btnDcr").html("Please wait..").attr("disabled", "disabled");
      $.ajax({
          url: '<?php echo ROOT ?>ajax/theatre-ajax.php',
          type: 'POST',
          data: frmdata,
        })
        .done(function(response) {
          jsn = $.parseJSON(response);
          if (jsn.status == "done") {
            location.reload();
            $("<div class='alert alert-success'>").html("DCR Saved successfully").appendTo("#dcrMsg");
          }
        });

    });
    $(document).on("click", ".goToDcr", function(e) {
      e.preventDefault();
      dmid = $(this).data("id");
      mvid = $(this).data("mvid");
      thid = $(this).data("thid");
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
    <input type="hidden" name="txtDate" id="txtDate" value="<?php echo $date; ?>">
  </form>
  <?php $disbtn = false;
  $dcobj = new MysqliDb(HOST, USER, PWD, DB);
  $dcobj->where("mm_id", $_COOKIE["movieid"]);
  $single = $dcobj->getOne("mv_moviemaster", "mv_id,mm_title"); ?>
  <section class="content-header">
    <h1>Daily Collection Report for <?php echo $single["mm_title"] ?><span id="vrsnTxt"></span> On <?php echo date("d-m-Y", strtotime($date)); ?></h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo ROOT ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="#">Daily Revenue</a></li>

    </ol>
  </section>
  <!-- Main content -->
  <?php if (!$_COOKIE['movieid']) { ?>
    <div style="width: 400px; margin:auto;">
      <strong>Please Select Movie first</strong>
      <div class="mt20">
        <?php $movobj = new MysqliDb(HOST, USER, PWD, DB);
        $movobj->where("mv.mm_status", 0);
        $movobj->orderBy("mv.mm_id");
        if ($_SESSION["DIST"]) {
          $movobj->where("dst.dist_id", $_SESSION["DIST"]);
        }
        $movobj->join("mv_mmdistributor dst", "dst.mm_id=mv.mm_id");
        $mvarray = $movobj->get("mv_moviemaster mv", null, "mv.mm_id,mv.mm_title"); ?>
        <select class="form-control selCookMov">
          <option value="">Select Movie</option>
          <?php foreach ($mvarray as $mov) {
            $selected = $_COOKIE['movieid'] == $mov["mm_id"] ? 'selected="selected"' : "";
            echo "<option value='$mov[mm_id]' $selected>$mov[mm_title]</option>";
          } ?>
        </select>
      </div>
    </div>
  <?php } else { ?>
    <section class="content">
      <?php

      $dcobj->where("mm_id", $_COOKIE["movieid"]);
      $mvidar = $dcobj->getValue("mv_movie", "mv_id", null);
      $dcobj->where("mv_id", $mvidar, "IN");
      $versions = $dcobj->get("mv_movie", null, "mv_id,mv_lang,mv_3d");
      foreach ($versions as $ver) {
        $vrar[] = array("id" => $ver["mv_id"], "version" => $LANGAR[$ver["mv_lang"]] . " " . $VERSIONAR[$ver["mv_3d"]]);
      }
      echo "<script>mvr=" . json_encode($vrar) . ";</script>";
      if ($_SESSION['UTYPE'] != 8) {
        $joinqry = " JOIN mv_usertheatre ut ON ut.th_id=th.th_id AND ut.u_id='$_SESSION[LOGGED]'";
      }
      if ($version) {
        $versql = "AND mv.mv_id IN($version)";
        $shvrsn = "AND sh.mv_id IN($version)";
      } else {
        $versql = "AND mv.mv_id IN(" . implode(",", $mvidar) . ")";
        $shvrsn = "AND sh.mv_id IN(" . implode(",", $mvidar) . ")";
      }
      $collrptarr = "SELECT IFNULL(act.actual,0)AS actual,mv.mm_id,mv.mv_lang,mv.mv_3d,mv.mv_title, SUM(cl.cl_count) AS occ, SUM(td_cnt) AS cnt,SUM(td_cnt*td_admin) AS net,COUNT(DISTINCT sh.sh_id) AS shcnt,SUM(td_cnt*td_total) AS ttl,SUM(td_gst*td_cnt) AS gst,MAX(sh.sh_date)AS sh_date,th.th_sname,th.th_town,th.th_user,ds.dst_name as th_district,MAX(td_id) AS td_id,dm.dm_percent,dm.dm_file,dm.dm_bata,dm.dm_kfc,dm.dm_id,dm.dist_id,th.th_id,mv.mv_id,th.th_zone,mz.zn_name FROM mv_ticket td JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_movie mv ON mv.mv_id=sh.mv_id  JOIN mv_class cl ON cl.cl_id=td.cl_id JOIN mv_theatre th ON th.th_id=td.th_id LEFT JOIN  mv_dcrmaster dm on dm.th_id=th.th_id AND mv.mv_id=dm.mv_id AND dm.dm_date LIKE '$date' $joinqry JOIN mv_zone mz ON mz.zn_id = th.th_zone JOIN  mv_district ds ON ds.dst_id = th.th_district LEFT JOIN(SELECT COUNT(ac)AS actual,mv_id,th_id FROM (SELECT sh.mv_id,sh.th_id,COUNT(DISTINCT sh.sh_id) AS ac,SUM(td_cnt) AS cnt FROM mv_show sh JOIN mv_ticket mt ON mt.sh_id=sh.sh_id WHERE sh.sh_date LIKE '$date' $shvrsn GROUP BY sh.th_id,sh.sh_id HAVING  cnt >0)  a GROUP BY th_id) act ON act.th_id=th.th_id AND act.mv_id=mv.mv_id WHERE  sh.sh_date LIKE '$date'  $versql GROUP BY sh.th_id,th.th_zone,th.th_sname,th.th_district,th.th_id,dm.dm_percent,dm.dm_bata,dm.dm_id,mv.mv_id ORDER BY  mz.zn_id,th.th_district ASC";
      //echo $collrptarr;
      $dcollrpt = $dcobj->rawQuery($collrptarr);
      ?>
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-body">
              <div class=" col-md-4">
                <div id="dtpage"></div>
                <br>
              </div>

              <?php if ($dcobj->count) { ?>
                <div id="tblWrpr" class="table-responsive col-md-12">
                  <table id="tblDcm" class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th width="5%">Si NO</th>
                        <th width="10%">Zone</th>
                        <th width="10%">District</th>
                        <th width="10%">Town</th>

                        <th width="15%">Theatre</th>
                        <th width="15%">Movie</th>
                        <th width="10%">Audience</th>
                        <th width="10%">Act. Shows</th>
                        <th width="10%">Sch. Shows</th>
                        <th width="10%">Net</th>
                        <th width="10%">Gross</th>
                        <th width="10%">Occupancy</th>
                        <th width="10%">GST</th>
                        <th width="10%">Bata</th>
                        <th width="10%">KFC</th>
                        <th width="10%" class='noprint'>Action</th>
                      </tr>

                    </thead>
                    <tbody>
                      <?php

                      $editperm = check_access("dcr_edit");
                      $delperm = check_access("dcr_delete");
                      $counter = 0;
                      $ongttl = 0;
                      $grttl = 0;
                      $oftkt = 0;
                      $ttlnet = 0;
                      $ttlgst = 0;
                      $onttl = 0;
                      $ontkt = 0;
                      foreach ($dcollrpt as $colrpt):
                        $counter++;
                        $occpncy = ($colrpt["occ"] == 0) ? "Nil" : (($colrpt["cnt"] / $colrpt["occ"]) * 100);
                        $bg_color = ($occpncy < 20) ? '#ff4445' : (($occpncy < 25) ? 'orange' : 'white');
                        // $occpncy=0;
                        $oftkt += $colrpt["cnt"];
                        $toshow += $colrpt["shcnt"];
                        $ttlnet += $colrpt["net"];
                        $ttlgst += $colrpt["gst"];
                        $grttl += $colrpt["ttl"];
                      ?>
                        <tr>
                          <td><?php echo $counter ?></td>
                          <td><?php echo $colrpt["zn_name"]; ?></td>
                          <td><?php echo $colrpt["th_district"]; ?></td>
                          <td><?php echo $colrpt["th_town"]; ?></td>

                          <td><a href="#" style="color: black;font-weight: 600;text-decoration: underline;text-decoration-color: #c30001;" class='data openModal' data-thid=<?php echo $colrpt["th_id"] ?> data-mmid=<?php echo $colrpt["mm_id"] ?> data-mvid=<?php echo $colrpt["mv_id"] ?> data-thname="<?php echo $colrpt["th_sname"] ?>"> <?php echo $colrpt["th_sname"] ?> </a></td>

                          <td><?php echo $LANGAR[$colrpt["mv_lang"]] . " [" . $VERSIONAR[$colrpt["mv_3d"]] . "]"; ?></td>
                          <td><?php echo $colrpt["cnt"]; ?></td>
                          <td><?php echo $colrpt["actual"] ?></td>
                          <td><?php echo $colrpt["shcnt"]; ?></td>

                          <td><?php echo number_format($colrpt["net"], 2); ?></td>
                          <td><?php echo number_format($colrpt["ttl"], 2); ?></td>
                          <td align="center" style="background-color: <?php echo $bg_color; ?>"><?php echo ($occpncy == "Nil") ? "<div class='data' style='color:red;font-weight:bolder;text-align:center;'>Nil</div>" : "<span class='data'>" . number_format($occpncy) . "%</span>"; ?></td>
                          <td><?php echo number_format($colrpt["gst"], 2); ?></td>
                          <td><?php echo number_format($colrpt["dm_bata"], 2); ?></td>
                          <td><?php echo number_format($colrpt["dm_kfc"], 2); ?></td>
                          <td class='noprint'>
                            <?php echo $colrpt["dm_percent"] ? "<strong class='data'>$colrpt[dm_percent] %</strong>" : "<span></span>"; ?>
                            <?php echo $colrpt["dm_file"] ? "<i class='fa fa-file fa-2x text-success'></i>" : "<span></span>" ?>
                            <div class="btn-group"><a class="dropdown-toggle" href="#" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-size:1.5em;padding:10px;"><i class="fa fa-ellipsis-v" aria-hidden="true"></i></a>
                              <ul role="menu" class="dropdown-menu dropleft">
                                <?php echo $editperm ? "<li><a class='text-success modlOpener' data-id='$colrpt[dm_id]' data-thid='$colrpt[th_id]' data-mvid='$colrpt[mv_id]' data-percent='$colrpt[dm_percent]' data-ttl='$colrpt[th_sname]' data-dist='$colrpt[dist_id]' data-kfc='$colrpt[dm_kfc]' data-bata='$colrpt[dm_bata]' >" . ($colrpt["dm_id"] ? "Update" : "Create") . " DCR</a></li> " : "";

                                echo $colrpt["dm_id"] ? "<li><a class='text-aqua goToDcr' data-thid='$colrpt[th_id]' data-mvid='$colrpt[mv_id]' data-id='" . $colrpt["dm_id"] . "' >View Details</a></li> " : "";
                                echo strstr($colrpt["dm_file"], "g") && $colrpt["dm_file"] ? "<li><a href='#' class='text-teal modalImage' data-image='" . ROOT . "uploads/" . $colrpt["dm_file"] . "' >View DCR Image</a></li> " : "";
                                echo $colrpt["dm_file"] ? "<li><a href='" . ROOT . "downloader?file=$colrpt[dm_file]&name=" . urlencode($colrpt["th_sname"] . " " . $date . "-DCR") . "' class='text-orange' target='_blank' >Download DCR Attachment</a></li> " : "";
                                echo $delperm && $colrpt["dm_id"] ? "<li><a class='text-maroon' data-type='dcr' data-title='DCR' data-toggle='modal' data-target='#delConDlg' data-delid='" . $colrpt["dm_id"] . "' >Delete</a></li>" : "";
                                ?>
                              </ul>

                            </div>

                          </td>
                        </tr>
                      <?php endforeach; ?>

                    </tbody>

                  </table>
                </div>
              <?php } else {
                $disbtn = true;
              ?>
                <div class="clearfix"></div>
                <div class="callout callout-danger row">
                  <h4><i class="icon fa fa-warning"></i> Alert!</h4>
                  Oops No Report on <?php echo date("d-m-Y", strtotime($date)) ?>.
                </div><br>
                <?php }
              echo $disbtn ? "" : "<button type='button' id='btnPrint' class='btn btn-success pull-right'><i class='fa fa-print'></i>&nbsp;Print</button><button type='button' id='btnExcel' class='btn btn-success pull-right' style='margin:0Px 10px'>Export to excel</button>";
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
  <?php } ?>
</div>
<!-- /.content-wrapper -->

<!--   MODAL DCR DETAILS  -->

<div id="mdlDcr" class="modal fade">

  <div class="modal-dialog">

    <div class="modal-content">
      <form name="frmDcr" id="frmDcr">
        <input type="hidden" value="dcrPercent" name="action">
        <input type="hidden" value="" name="dmid" id="dmid">
        <input type="hidden" value="" name="mvid" id="mvid">
        <input type="hidden" value="" name="thid" id="thid">
        <input type="hidden" value="<?php echo $date ?>" name="dmdate" id="dmdate">

        <div class="modal-header">

          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title" id="dcrMdlTitle">Confirm Payments</h4>
        </div>

        <div class="modal-body">

          <div class="box-body">
            <?php if ($_SESSION['UTYPE'] == 8) { ?>
              <div class="form-group row">
                <label for="distid" class="col-sm-4 control-label">Distributor</label>
                <div class="col-sm-8">
                  <select class="form-control" name="distid" id="distid">
                    <option value="">Select</option>
                    <?php
                    $dstar = $dcobj->get("mv_distributor", null, "dist_id,dist_name");
                    foreach ($dstar as $key => $dst) {
                      echo "<option value='$dst[dist_id]'>$dst[dist_name]</option>";
                    }
                    ?>
                  </select>
                </div>
              </div>
            <?php } else {
              echo "<input type='hidden' name='distid' value='" . $_SESSION["DIST"] . "'>";
            } ?>
            <div class="form-group row">
              <label for="distid" class="col-sm-4 control-label">Percent</label>
              <div class="col-sm-8">
                <input class="form-control numeric" data-msg="Enter the percent" id="txtPrcent" name="txtPrcent">
              </div>
            </div>
            <div class="form-group row">
              <label for="distid" class="col-sm-4 control-label">Rep. Bata</label>
              <div class="col-sm-8">
                <input class="form-control numeric" data-msg="Enter the Rep. Bata" id="txtBata" name="txtBata">
              </div>
            </div>
            <div class="form-group row">
              <label for="txtKFC" class="col-sm-4 control-label">KFC.</label>
              <div class="col-sm-8">
                <input class="form-control numeric" data-msg="Enter the KFC" id="txtKFC" name="txtKFC">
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
<!--  END MODAL DCR DETAILS  -->

<!-- IMAGE MODAL -->
<div id="mdlDcrImg" class="modal fade">

  <div class="modal-dialog" style="width:auto;">

    <div class="modal-content">
      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Uploaded DCR</h4>
      </div>

      <div class="modal-body">

        <div class="box-body" id="imgWrpr">

        </div>
      </div>
    </div>
  </div>
</div>
<!-- IMAGE MODAL ENDS -->
<form name="frmGoDCR" id="frmGoDCR" target="_blank" method="post" action="<?php echo ADMINROOT ?>dcr-detail" style="display:none;">
  <input type="hidden" name="godcrId" id="godcrId">
  <input type="hidden" name="godcrThid" id="godcrThid">
  <input type="hidden" name="godcrmvid" id="godcrmvid">
</form>

<!-- MODAL PREVIOUSCOLLECTION DETAILS  -->


<div class="modal fade " id="mdlPrevCollection" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="mdlPrevCollectionLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left" id="mdlPrevCollectionLabel"><b>Previous Collection</b></h5>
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

            </tr>
          </thead>
          <tbody id="dispWrp" style="max-height: 100px;overflow-y: auto;">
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

<!-- END MODAL PREVIOUS COLLECTION DETAILS  -->

<!-- MODAL SHOW DETAILS AND EDIT -->

<div class="modal fade " id="mdlShowDetail" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="mdlShowDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left" id="mdlShowDetailLabel">Show details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form name="frmshwdet" id="frmshwdet" method="post">
        <input type="hidden" name="action" value="inputData">
        <input type="hidden" name="shid" id="shid">
        <input type="hidden" name="selTheatre" id="selTheatre">
        <input type="hidden" name="selScreen" id="selScreen">
        <input type="hidden" name="txtdt" id="txtdt" value="<?php echo $date ?>">
        <div class="modal-body">


          <div class="col-xs-12 text-left ">

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="shdat">Date</label>
                  <span class="form-control" id="shdat"> </span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="shdat">Time</label>
                  <input type="text" name="txtStime" id="txtStime" class="form-control tpckr" placeholder="Showtime">
                </div>
              </div>

            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="selMovie">Movie</label>
                  <select class="form-control" name="selMovie" id="selMovie">
                  </select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="shdat">Screen</label>
                  <span class="form-control" id="scname"> </span>
                </div>
              </div>
            </div>


          </div>
          <div style="clear: both;"></div>
          <div id="clsWrpr" class="col-xs-12"></div>




          <div class="clearfix"></div>
          <div class="col-md-12" id="delWrap">
            <button type="button" class="btn btn-danger" id='btnDel'><i class="fa fa-trash"></i></button>
            <button type="button" id="canDel" class="btn btn-sm btn-secondary">Cancel</button>
            <button type="button" class="btn btn-sm btn-danger" id='cnfDel'><i class="fa fa-trash"></i> Yes confirm delete</button>
          </div>
          <hr>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn bg-green" id='btnConfirm'>Save</button>
          <div id="pageNot" class="pt10"></div>
        </div>
      </form>
    </div>
  </div>
</div>
<!--  END MODAL SHOW DETAILS AND EDIT -->


<a id="exprtTag" class="hide"></a>

<?php footer(); ?>
<script>
  $(document).on("change", "#selVersion", function() {
    location.href = '<?php echo ADMINROOT ?>daily-collection/' + encodeURIComponent("<?php echo $date ?>") + ($(this).val() ? "&version=" + $(this).val() : "");
  });


  // PREVIOUS DAYS COLLECTION


  $(document).on("click", ".openModal", function(evt) {
    evt.preventDefault();
    $("#dispWrp").html("");
    thname = $(this).data("thname");

    $("#mdlPrevCollectionLabel").html("Previous Collection at <b>" + thname + "</b>");

    thid = $(this).data("thid");
    mvid = $(this).data("mvid");
    mmid = $(this).data("mmid");

    $.ajax({
        url: '<?php echo ROOT ?>ajax/theatre-ajax.php',
        type: 'POST',
        data: {
          "action": 'getPrevCollection',
          "mmid": mmid,
          "thid": thid,
          "mvid": mvid,
          "curdate": "<?php echo $date ?>"
        },
      })
      .done(function(response) {
        // console.log(response);
        // clicked=false;
        try {
          jsnresp = $.parseJSON(response);
          if (jsnresp.status == "done") {
            $("#selMovie").html("");
            $.each(jsnresp.data, function(index, elm) {
              date = elm.dmdate;
              cnt = elm.cnt;
              scnt = elm.scnt;
              exp = elm.exp;
              ttl = elm.ttl;
              admin = elm.admin;
              net = admin - (exp / scnt);
              net = parseFloat(net).toFixed(2);
              ttl = parseFloat(ttl).toFixed(2)

              // tr=$("<tr>").appendTo("#dispWrp");
              var tr = $("<tr>").attr({
                "data-thid": thid,
                "data-mvid": mvid,
                "data-date": date
              }).appendTo("#dispWrp");

              $("<td>").html(index + 1).appendTo(tr);
              $("<td>").html(date).appendTo(tr);
              $("<td>").html(cnt).appendTo(tr);

              $("<td>").html(net).appendTo(tr);
              $("<td>").html(ttl + '<i class="icon fa fa-caret-down padicon"></i>').appendTo(tr);
            });
            $.each(jsnresp.movies, function(index, elm) {
              $("<option>").val(elm.id).html(elm.title).appendTo("#selMovie");
            });
            if (jsnresp.data.length) {
              $("#mdlPrevCollection").modal("show");
            }

          } else {
            $("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
          }

        } catch (exp) {
          $("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
        }
      });
  });


  // SHOWS IN SPECIFIC DATES

  $(document).on("click", "#dispWrp tr", function() {

    var tr = $(this);
    var thid = tr.data("thid");
    var mvid = tr.data("mvid");
    var date = tr.data("date");

    if ($(this).hasClass("iamparent")) {
      $(this).next(".iamchild").remove();
    } else {

      $.ajax({
          url: '<?php echo ROOT ?>ajax/theatre-ajax.php',
          type: 'POST',
          data: {
            "action": 'getShowtime',
            "thid": thid,
            "mvid": mvid,
            "date": date
          },
        })
        .done(function(response) {
          jsnresp = $.parseJSON(response);
          chldrw = $("<tr class='iamchild'>").insertAfter(tr);
          chldcel = $("<td>").appendTo(chldrw);
          chldcel = $("<td colspan='4'>").appendTo(chldrw);
          chldtbl = $("<table class='table table-child'>").appendTo(chldcel);
          hedarw = $("<tr>").appendTo(chldtbl);
          // $("<th>").html("Si.No").appendTo(hedarw);
          $("<th>").html("Show Time").appendTo(hedarw);
          $("<th>").html("Screen").appendTo(hedarw);
          $("<th>").html("Audience").appendTo(hedarw);
          $("<th>").html("Net").appendTo(hedarw);
          $("<th>").html("Gross").appendTo(hedarw);
          $("<th>").html("Occupancy").appendTo(hedarw);
          $("<th>").html("Action").appendTo(hedarw);
          // console.log(response)
          $.each(jsnresp.data, function(index, show) {

            cnt = show.cnt;
            ttl = show.ttl;
            admin = show.admin;
            occupancy = show.capacity == 0 ? "<span style='color:#c30001;'>Nil</span>" : ((show.cnt / show.capacity) * 100).toPrecision(3) + " %";
            net = parseFloat(admin).toFixed(2);
            ttl = parseFloat(ttl).toFixed(2)
            var bdrow = $("<tr>").appendTo(chldtbl);
            $("<td>").html(show.shtime).appendTo(bdrow);
            $("<td>").html(show.sc_name).appendTo(bdrow);
            $("<td>").html(cnt).appendTo(bdrow);
            $("<td>").html(net).appendTo(bdrow);
            $("<td>").html(ttl).appendTo(bdrow);
            $("<td>").html(occupancy).appendTo(bdrow);

            $("<td>").html('<a class="btn btn-info btn-sm openShwModal" style="font-size: 10px;" data-id=' + show.sh_id + ' data-scrn="' + show.sc_name + '" data-thid=' + show.th_id + ' data-mv="' + show.mv_id + '"  data-mvnm="' + show.mv_title + '" data-scid=' + show.sc_id + ' data-time="' + show.shtime + '" data-date="' + show.shdate + '"><i class="fa fa-pencil-square-o" data-toggle="tooltip" title="Edit" data-placement="top"></i></a>').appendTo(bdrow);


          });
        });

    }
    $(this).toggleClass("iamparent");
  });
  // DELETE CONFIRMATION OF SHOW
  shid = "";
  $(document).on("click", "#btnDel", function(evt) {
    $(this).hide();
    $("#canDel").fadeIn();
    $("#cnfDel").html("Yes I understand the risk").removeAttr("disabled").fadeIn();
  });
  $(document).on("click", "#canDel", function(evt) {
    $("#cnfDel,#canDel").hide();
    $("#btnDel").fadeIn();
  });
  $(document).on("click", "#cnfDel", function(evt) {
    $("#cnfDel").html("Processing..").attr("disabled", "disabled");
    $.ajax({
        url: '<?php echo ROOT ?>ajax/delete-ajax.php',
        type: 'POST',
        data: {
          "action": 'delTick',
          "delid": shid
        },
      })
      .done(function(response) {
        jsnresp = $.parseJSON(response);
        if ($(jsnresp.status == "done")) {
          location.reload();
        }
      });

  });

  // EDITING SHOW DETAILS

  $(document).on("click", ".openShwModal", function(evt) {
    evt.stopPropagation();
    evt.preventDefault();
    /*if(clicked){
      return false;
    }
    clicked=true;*/
    $("#pageNot,#shtime,#scname").html("");
    $("#delWrap,#cnfDel,#canDel").hide();
    isedit = false;
    shid = $(this).data("id");
    thid = $(this).data("thid");
    scid = $(this).data("scid");
    mvid = $(this).data("mv");
    stime = $(this).data("time");
    scname = $(this).data("scrn");
    shdate = $(this).data("date");


    //mangerShow shid selTheatre selScreen selMovie txtdt btnUpdateDetail
    var isedit = shid ? true : false;
    if (isedit) {
      $("#delWrap,#btnDel").show();
    }
    //delWrap btnDel cnfDel
    $("#mdlShowDetailLabel").html("Show details at " + thname);
    $("#shid").val(shid);
    $("#selTheatre").val(thid);
    $("#selScreen").val(scid);
    $("#txtStime").val(stime);
    $("#txtdt").val(shdate);
    $("#selMovie").val(mvid);
    tp.setDate(stime);

    $("#shdat").html(shdate);
    $("#scname").html(scname);
    // $("#mvname").html(mvnm);
    $.ajax({
        url: '<?php echo ROOT ?>ajax/theatre-ajax.php',
        type: 'POST',
        data: {
          "action": 'getClass',
          "scid": scid,
          "shid": shid
        },
      })
      .done(function(resposne) {
        try {
          jsn = $.parseJSON(resposne);

          jsclass = jsn.classes;
          jsrate = jsn.tickets;
          if (jsn.status == "done") {
            drowClass();
            $("#mdlShowDetail").modal("show");
          }
        } catch (exp) {
          console.log(exp)
        }
      })
  });

  function drowClass() {
    $("#btnConfirm").hide();
    $("#clsWrpr").html("");
    if (Object.keys(jsclass).length) {
      loopclass = jsclass;
      $.each(loopclass, function(index, cl) {
        /*console.log(cls)
  $.each(cls,function(key,cl){*/
        wrpr = $("<div class='row classrow'>").appendTo("#clsWrpr");
        //$("<div class='fontw col-md-12 clsdisp'>").html(cl.name).appendTo(wrpr);
        admwrp = $("<div class='col-md-6 col-xs-6 padr5'>").appendTo(wrpr);
        $('<label></label>').html("Rate : " + cl.name).appendTo(admwrp);
        curate = jsrate && jsrate[index] ? jsrate[index]["rate"] : "";
        cucnt = jsrate && jsrate[index] ? jsrate[index]["cnt"] : "";
        if (cl.rate) {
          try {
            actrate = $.parseJSON(cl.rate)[0];
            ratelen = actrate.length;
            ratesel = $("<select name='clsadmin[]' class='form-control inputsty inptadmin'>").appendTo(admwrp);
            if (ratelen > 1) {
              $("<option value=''>").html("Ticket Charge").appendTo(ratesel);

            }
            $(actrate).each(function(ind, itm) {
              jsnrate = JSON.stringify(itm);
              cladmin = itm.adm ? parseFloat(itm.adm) : 0;
              clgst = itm.gst ? parseFloat(itm.gst) : 0;
              clent = itm.ent ? parseFloat(itm.ent) : 0;
              cltot = cladmin + clgst + clent + 5;
              $("<option value='" + jsnrate + "'>").html(cltot).appendTo(ratesel);

            });
          } catch (exp) {
            console.log(exp)
          }
          ratesel.find("option").each(function(key, itm) {
            if (curate == $(this).html()) {
              $(this).attr("selected", "selected");
            }
          });
        } else {

          $("<input type='number' name='clsadmin[]' class='form-control inputsty numeric inptadmin' placeholder='Ticket Charge'>").val(curate).appendTo(admwrp);
        }

        fldwrp = $("<div class='col-md-6 col-xs-6 padl5 '>").appendTo(wrpr);
        $('<label></label>').html("Sold : " + cl.name).appendTo(fldwrp);
        $("<input type='hidden' name='clsid[]'>").val(index).appendTo(fldwrp);
        $("<input type='number' name='clscnt[]' class='form-control inputsty numeric inptsold' placeholder='No. of Tickets'>").val(cucnt).appendTo(fldwrp);
        /*});*/
        $("#btnConfirm").show();
      });
    }

  }
  $(document).on("click", "#btnConfirm", function(e) {
    e.preventDefault();
    $("#pageNot").html("");
    btn = $(this);
    btn.attr("disabled", "disabled").html("Please wait..");
    $.ajax({
        url: '<?php echo ROOT ?>ajax/rep-ajax.php',
        type: 'post',
        data: $("#frmshwdet").serialize(),
      })
      .done(function(response) {
        btn.removeAttr("disabled").html("Save");
        jsnresp = $.parseJSON(response);
        if (jsnresp.status == 'done') {
          $("<div style='clear:both' class='alert alert-success'>").html("Show details submitted succesfully").appendTo("#pageNot");
          location.reload();
        }

        if (jsnresp.status == 'exist') {
          $("<div style='clear:both' class='alert alert-danger'>").html(jsnresp.msg).appendTo("#pageNot");
          setTimeout(function() {
            $("#pageNot").html("");
          }, 3000);
        }

        if (jsnresp.status == 'logout') {
          $("<div style='clear:both' class='alert alert-danger'>").html(jsnresp.msg).appendTo("#pageNot");
          setTimeout(function() {
            location.reload()
          }, 3000);
        }
      });

  });
</script>