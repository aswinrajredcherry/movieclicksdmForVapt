<?php
include("template.php");
head();
$todaty = date("Y-m-d");
$yestday = date("Y-m-d", strtotime("- 1 Day"));
?>
<link rel="stylesheet" href="<?php echo ROOT ?>css/flatpickr.css" />

<div class="container">
  <div class="row">
    <div class="col-xs-12 text-left ">
      <div class="form-group" style="padding-top: 20px;">
        <div class="col-xs-12 nopad">
          <div class="col-xs-12 padlr5 table-responsive" style="font-size: 14px;">
            <?php
            $disbtn = false;
            $dcobj = new MysqliDb(HOST, USER, PWD, DB);
            $distqry = $_SESSION['RPUSER'] ? " WHERE td.r_id =$_SESSION[RPUSER]" : "";
            $collrptarr = "SELECT dc.dm_id,th.th_sname,th.th_id,mv.mv_title,mv.mv_lang,mv.mv_id,mv.mv_3d, SUM(td_cnt) AS cnt,SUM(td_cnt*td_total) AS ttl,sc.sc_name,DATE_FORMAT(sh.sh_ftime,'%b %d,%Y %h:%i %p') as shtime,MAX(td_id) AS td_id,sh.sh_id,sc.sc_id,DATE_FORMAT(sh.sh_ftime,'%h:%i %p') as shwtime,sh.sh_date FROM mv_ticket td 
            JOIN mv_show sh ON sh.sh_id=td.sh_id JOIN mv_movie mv ON mv.mv_id=sh.mv_id JOIN  mv_theatre th ON th.th_id=sh.th_id JOIN mv_screen sc ON sc.sc_id=sh.sc_id  LEFT JOIN mv_dcrmaster dc ON dc.th_id=th.th_id AND dc.mv_id=sh.mv_id AND dc.dm_date=sh.sh_date $distqry GROUP BY sh.sh_id ORDER BY td_id DESC LIMIT 10";
            //WHERE  sh.sh_date IN('$todaty','$yestday')
            // echo $collrptarr;
            $dcollrpt = $dcobj->rawQuery($collrptarr);
            if ($dcobj->count > 0) {

              ?>
              <table class="table table-bordered table-hover table-striped">
                <thead class="thead-dark">
                  <tr style="background-color: #c30001;color: white;">
                    <th scope="col">#</th>
                    <th scope="col">Theatre</th>
                    <th scope="col">Screen</th>
                    <th scope="col">Movie</th>
                    <th scope="col">Showtime</th>
                    <th scope="col">Audience</th>
                    <th scope="col">Gross</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($dcollrpt as $index => $row) {
                    $mvttl = "[" . $LANGAR[$row["mv_lang"]] . " " . $VERSIONAR[$row["mv_3d"]] . "] " . $row["mv_title"];
                    ?>
                    <tr>
                      <td><?php echo $index + 1; ?></td>
                      <td><?php echo $row["th_sname"] ?></td>
                      <td><?php echo $row["sc_name"] ?></td>
                      <td><?php echo $mvttl ?></td>
                      <td><a href="#" style="color: #c30001;font-weight: 600;" class='openModal'
                          data-movie="<?php echo $mvttl ?>" data-screen="<?php echo $row["sc_name"] ?>"
                          data-shtm="<?php echo $row["shtime"] ?>" data-id="<?php echo $row["sh_id"] ?>">
                          <?php echo $row["shtime"] ?> </a></td>
                      <td><?php echo $row["cnt"] ?></td>
                      <td><?php echo number_format($row["ttl"], 2) ?></td>
                      <td>
                        <?php if ($row["dm_id"] == null) { ?>
                          <a class="openShwModal" href="#" style="font-size: 10px;" data-movie="<?php echo $mvttl ?>"
                            data-screen="<?php echo $row["sc_name"] ?>" data-time="<?php echo $row["shwtime"] ?>"
                            data-shdt="<?php echo $row["sh_date"] ?>" data-mvid="<?php echo $row["mv_id"] ?>"
                            data-id="<?php echo $row["sh_id"] ?>" data-thid="<?php echo $row["th_id"] ?>"
                            data-thnm="<?php echo $row["th_sname"] ?>" data-scid="<?php echo $row["sc_id"] ?>">
                            <p>Edit Details</p>
                          </a>
                        <?php } else {
                          echo "<p class='text-success' style='font-size: 10px;'>DCR Created</p>";
                        } ?>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            <?php } else
              echo '<div style="margin-top:40%;" class="alert alert-danger">No previous records to show</div>'; ?>
            <a class="float-btn" href="<?php echo ROOT ?>rep/dashboard"><i class="fa fa-chevron-left"></i></a>


          </div>



        </div>
        <div style="clear: both;"></div>
        <div id="pageNot"></div>


      </div>


    </div>

  </div>


</div>

</div>
<div class="modal fade " id="mdlShowDetail" data-backdrop="static" data-keyboard="false" tabindex="-1"
  aria-labelledby="mdlShowDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left" id="mdlShowDetailLabel"> <b>Show details </b></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="overlay">

          <div class="col-xs-12 ">
            <div class="col-xs-12 padlr5 ">

              <div>
                <span class="fontw"> Movie : </span> <span class="colred" id="mvname"> </span>
              </div>

            </div>

          </div>


          <div class="col-xs-12 pt10">

            <div class="col-xs-12 padlr5 ">

              <div>
                <span class="fontw"> Screen :
                </span> <span class="" id="scname"> </span>
              </div>

            </div>
          </div>



          <div class="col-xs-12 pt10">
            <div class="col-xs-6 padlr5 ">

              <div>
                <span class="fontw"> Date :
                </span> <span class="" id="shdat"> </span>
              </div>

            </div>
            <div class="col-xs-6 padlr5 ">

              <div>
                <span class="fontw"> Show Time : </span> <span id="shtime"> </span>
              </div>

            </div>

          </div>
          <div id="dispWrp"></div>


          <hr>
          <div class="clearfix"></div>

        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade " id="mdlEditShow" data-backdrop="static" data-keyboard="false" tabindex="-1"
  aria-labelledby="mdlEditShowLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title pull-left">Show details at <span id="mdlEditShowLabel" class="text-danger"></span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form name="frmshwdet" id="frmshwdet" method="post">
        <input type="hidden" name="action" value="inputData">
        <input type="hidden" name="shid" id="shid">
        <input type="hidden" name="selTheatre" id="selTheatre">
        <input type="hidden" name="selScreen" id="selScreen">
        <input type="hidden" name="selMovie" id="mvid">
        <input type="hidden" name="txtdt" id="txtdt">
        <div class="modal-body">
          <div class="col-xs-12 text-left ">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="shdat">Date</label>
                  <span class="form-control" id="shdate"> </span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="txtStime">Time</label>
                  <input type="text" name="txtStime" id="txtStime" class="form-control tpckr" placeholder="Showtime">
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Movie</label>
                  <span class="form-control" id="movieName"> </span>

                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="scrname">Screen</label>
                  <span class="form-control" id="scrname"> </span>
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
            <button type="button" class="btn btn-sm btn-danger" id='cnfDel'><i class="fa fa-trash"></i> Yes confirm
              delete</button>
          </div>
          <hr>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-success" id='btnConfirm'>Save</button>
          <div id="EditpageNot" class="pt10"></div>
        </div>
      </form>
    </div>
  </div>
</div>

<?php footer(); ?>
<script src="<?php echo ROOT ?>js/flatpickr.js"></script>

<script type="text/javascript">
  //openModal data-target='#mdlShowDetail'
  var clicked = false;
  var jsclass = {};
  var jsrate = {};
  var jsmovies = {};
  shid = "";

  $(".tpckr").flatpickr({
    enableTime: true,
    noCalendar: true,
    dateFormat: "h:i K",
    disableMobile: true
  });
  $(document).on("click", ".openModal", function (evt) {
    evt.preventDefault();
    if (clicked) {
      return false;
    }
    clicked = true;
    $("#dispWrp,#pageNot,#shdat,#shtime,#scname").html("");
    row = "";
    shid = $(this).data("id");
    scname = $(this).data("screen");
    mvnm = $(this).data("movie");
    shtm = $(this).data("shtm");
    tmar = shtm.split(" ");
    toentax = 0;
    $("#scname").html(scname);
    $("#shdat").html(tmar[0] + " " + tmar[1]);
    $("#shtime").html(tmar[2] + " " + tmar[3]);
    $("#mvname").html(mvnm);
    $.ajax({
      url: '<?php echo ROOT ?>ajax/theatre-ajax.php',
      type: 'POST',
      data: {
        "action": 'getShowdetail',
        "shid": shid
      },
    })
      .done(function (response) {
        clicked = false;
        try {
          jsnresp = $.parseJSON(response);
          if (jsnresp.status == "done") {
            $("#mdlShowDetail").modal("show");
            $.each(jsnresp.data, function (index, elm) {
              clsnm = elm.cl_name;
              adm = elm.td_admin;
              adm = adm ? parseFloat(adm) : 0;
              gst = elm.td_gst;
              gst = gst ? parseFloat(gst) : 0;
              entax = elm.td_entax;
              entax = entax ? parseFloat(entax) : 0;
              sld = elm.td_cnt;
              sld = sld ? parseFloat(sld) : 0;
              tmccess = 5;
              sglert = elm.td_total;
              net = adm * sld;
              totgst = sld * gst;
              grs = sglert * sld;
              toentax = entax * sld;
              row += "<div class='col-xs-12 pt10'> <div class='col-xs-12 pt10 padlr5 ' style='border: dashed 1px #a90707;padding-bottom: 10px;margin-top: 10px;'><div style='padding-bottom: 10px;'> <span class='colred'> <i class='fa fa-circle' aria-hidden='true'></i> </span>  <span class=''> " + (clsnm) + " (Ticket Rate - " + sglert + " Rs) </span> </div><div class='padbt5 col-xs-6 padlr5'><span class='fontw'> Sold  :  </span> <span class=''> " + sld + " </span></div><div class='col-xs-6 padlr5 '><div><span class='fontw'> Gross  :  </span> <span class='colred'> " + grs.toFixed(2) + " </span></div></div><div  class='col-xs-12 nopad '><div class='col-xs-4 padlr5 '><div><span class='fontw'> Net   :  </span> <span class=''> " + net.toFixed(2) + " </span></div></div>  <div class='col-xs-4 padlr5 '><div><span class='fontw'> G.S.T  :  </span> <span class=''> " + totgst.toFixed(2) + " </span></div></div> <div class='col-xs-4 padlr5 '><div><span class='fontw'> Ent. Tax  :  </span> <span class=''> " + toentax.toFixed(2) + " </span></div></div></div></div></div><hr>"
            });
            $("#dispWrp").html(row);
          } else {
            $("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
          }
        } catch (exp) {
          $("<div class='alert alert-danger'>Something went wrong</div>").appendTo("#pageNot");
        }


      });

  });
  $(document).on("click", "#btnDel", function (evt) {
    $(this).hide();
    $("#canDel").fadeIn();
    $("#cnfDel").html("Yes I understand the risk").removeAttr("disabled").fadeIn();
  });
  $(document).on("click", "#canDel", function (evt) {
    $("#cnfDel,#canDel").hide();
    $("#btnDel").fadeIn();
  });
  $(document).on("click", "#cnfDel", function (evt) {
    $("#cnfDel").html("Processing..").attr("disabled", "disabled");
    $.ajax({
      url: '<?php echo ROOT ?>ajax/delete-ajax.php',
      type: 'POST',
      data: {
        "action": 'delTick',
        "delid": shid
      },
    })
      .done(function (response) {
        jsnresp = $.parseJSON(response);
        if ($(jsnresp.status == "done")) {
          location.reload();
        }
      });

  });
  $(document).on("click", ".openShwModal", function (evt) {
    evt.preventDefault();
    // $("#mdlEditShow").modal("show");
    curshowmvid = null;
    $("#EditpageNot,#shtime,#scname").html("");
    $("#delWrap,#cnfDel,#canDel").hide();
    shid = $(this).data("id");
    thname = $(this).data("thnm");
    scname = $(this).data("screen");
    mvttl = $(this).data("movie");
    scid = $(this).data("scid");
    thid = $(this).data("thid");
    stime = $(this).data("time");
    mvid = $(this).data("mvid");
    shdt = $(this).data("shdt");
    $("#delWrap,#btnDel").show();
    $("#shdate").html(shdt);

    $("#mdlEditShowLabel").html(thname);
    $("#shid").val(shid);
    $("#selTheatre").val(thid);
    $("#selScreen").val(scid);
    $("#txtStime").val(stime);
    $("#movieName").html(mvttl);
    $("#mvid").val(mvid);
    $("#txtdt").val(shdt);





    $("#scrname").html(scname);
    // $("#mdlEditShow").modal("show")
    $.ajax({
      url: '<?php echo ROOT ?>ajax/theatre-ajax.php',
      type: 'POST',
      data: {
        "action": 'getClass',
        "scid": scid,
        "shid": shid,
        "thid": thid
      },
    })
      .done(function (resposne) {
        try {
          jsn = $.parseJSON(resposne);
          if (jsn.status == 'logout') {
            $("<div style='clear:both' class='alert alert-danger'>").html(jsn.msg).appendTo("#pageNot");
            return false;
          }
          jsclass = jsn.classes;
          jsrate = jsn.tickets;
          jsmovies = jsn.movies;
          curshowmvid = jsn.curshowmvid;
          if (jsn.status == "done") {
            drowClass();
            $("#mdlEditShow").modal("show");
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
      $.each(loopclass, function (index, cl) {
        wrpr = $("<div class='row classrow'>").appendTo("#clsWrpr");
        admwrp = $("<div class='col-md-6 col-xs-6'>").appendTo(wrpr);
        $('<label></label>').html("Rate : " + cl.name).appendTo(admwrp);
        curate = jsrate && jsrate[index] ? jsrate[index]["rate"] : "";
        cucnt = jsrate && jsrate[index] ? jsrate[index]["cnt"] : "";
        if (cl.rate) {
          try {
            actrate = $.parseJSON(cl.rate)[0];
            ratelen = actrate.length;
            ratesel = $("<select name='clsadmin[]' class='form-control inputsty inptadmin' >").appendTo(admwrp);
            if (ratelen > 1) {
              $("<option value=''>").html("Ticket Charge").appendTo(ratesel);

            }
            $(actrate).each(function (ind, itm) {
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
          ratesel.find("option").each(function (key, itm) {
            if (curate == $(this).html()) {
              $(this).attr("selected", "selected");
            }
          });
        } else {

          $("<input type='number' name='clsadmin[]' class='form-control inputsty numeric inptadmin' placeholder='Ticket Charge'>").val(curate).appendTo(admwrp);
        }

        fldwrp = $("<div class='col-md-6 col-xs-6'>").appendTo(wrpr);
        $('<label></label>').html("Sold : " + cl.name).appendTo(fldwrp);
        $("<input type='hidden' name='clsid[]'>").val(index).appendTo(fldwrp);
        $("<input type='number' name='clscnt[]' class='form-control inputsty numeric inptsold' placeholder='No. of Tickets'>").val(cucnt).appendTo(fldwrp);

      });
      $("#btnConfirm").show();

      $(document).on("click", "#btnConfirm", function (e) {
        e.preventDefault();
        $("#EditpageNot").html("");
        btn = $(this);
        btn.attr("disabled", "disabled").html("Please wait..");
        $.ajax({
          url: '<?php echo ROOT ?>ajax/rep-ajax.php',
          type: 'post',
          data: $("#frmshwdet").serialize(),
        })
          .done(function (response) {
            btn.removeAttr("disabled").html("Save");
            jsnresp = $.parseJSON(response);
            if (jsnresp.status == 'done') {
              $("<div style='clear:both' class='alert alert-success'>").html("Show details submitted succesfully").appendTo("#EditpageNot");
              location.reload();
            }

            if (jsnresp.status == 'exist') {
              $("<div style='clear:both' class='alert alert-danger'>").html(jsnresp.msg).appendTo("#EditpageNot");
              setTimeout(function () {
                $("#pageNot").html("");
              }, 3000);
            }

            if (jsnresp.status == 'logout') {
              $("<div style='clear:both' class='alert alert-danger'>").html(jsnresp.msg).appendTo("#EditpageNot");
              setTimeout(function () {
                location.reload()
              }, 3000);
            }
          });

      });
    }
  }
</script>
</body>

</html>