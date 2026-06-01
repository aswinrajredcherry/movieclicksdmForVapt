<?php
include("../includes/config.php");
include("../includes/functions.php");
include("../includes/MysqliDb.php");
$menuobj = new MysqliDb(HOST, USER, PWD, DB);
$menuobj->where("up.u_type", $_SESSION["UTYPE"]);
$menuobj->groupBy("mm.mm_id,md.md_id");
$menuobj->orderBy("mm.mm_order,md.md_order", "ASC");
$menuobj->orderBy("mm.mm_id", "ASC");
$menuobj->join("mv_menumaster mm", "up.mm_id=mm.mm_id");
$menuobj->join("mv_menudetail md", "md.mm_id=mm.mm_id AND md.md_id=up.md_id", "LEFT");
$menuar = $menuobj->get("mv_upermit up", null, "mm.mm_id,mm.mm_title,mm.mm_url,mm.mm_icon,mm.mm_display,mm.mm_order,md.md_icon,md.md_slug,md_titile,md_url,md_menu");

//echo $menuobj->getLastQuery();
$acess = array();
$module = array();
foreach ($menuar as $menu) {
  $acess[$menu["mm_url"]] = 1;
  $acess[$menu["md_url"]] = 1;
  $module[$menu["md_slug"]] = 1;
}
check_access();
function head($title = "Movieclicks | Movieclicks Distribution Cloud", $sidebar = true)
{ ?>
  <!DOCTYPE html>
  <html>

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="<?php echo ROOT ?>css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo ROOT ?>css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="<?php echo ROOT ?>css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo ROOT ?>css/movie-min.css?ver=1.1">
    <link rel="stylesheet" href="<?php echo ROOT ?>css/_all-skins.min.css">
    <link rel="stylesheet" href="<?php echo ROOT ?>plugins/datepicker/datepicker3.css">
    <link rel="icon" href="<?php echo ROOT ?>images/favicon.ico">
    <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
    <!-- jQuery 2.2.0 -->
    <script type="text/javascript">
      var ROOT = "<?php echo ROOT ?>";
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-BF5V9Y8N0W"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag() { dataLayer.push(arguments); }
      gtag('js', new Date());

      gtag('config', 'G-BF5V9Y8N0W');
    </script>
    <script src="<?php echo ROOT ?>js/jQuery-2.2.0.min.js"></script>
    <!-- Bootstrap 3.3.5 -->
    <script src="<?php echo ROOT ?>js/popper.min.js"></script>
    <script src="<?php echo ROOT ?>js/bootstrap.min.js"></script>
    <script src="<?php echo ROOT ?>js/jquery-ui.min.js"></script>
    <script src="<?php echo ROOT ?>js/raphael-min.js"></script>
    <!-- Sparkline -->
    <script src="<?php echo ROOT ?>plugins/sparkline/jquery.sparkline.min.js"></script>
    <!-- jvectormap -->
    <!-- jQuery Knob Chart -->
    <script src="<?php echo ROOT ?>plugins/knob/jquery.knob.js"></script>
    <!-- daterangepicker -->
    <script src="<?php echo ROOT ?>js/moment.min.js"></script>
    <script src="<?php echo ROOT ?>plugins/daterangepicker/daterangepicker.js"></script>
    <!-- datepicker -->
    <script src="<?php echo ROOT ?>plugins/datepicker/bootstrap-datepicker.js"></script>
    <!-- Slimscroll -->
    <script src="<?php echo ROOT ?>plugins/slimScroll/jquery.slimscroll.min.js"></script>
    <!-- FastClick -->
    <script src="<?php echo ROOT ?>plugins/fastclick/fastclick.js"></script>
    <!-- AdminLTE App -->
    <script src="<?php echo ROOT ?>js/app.min.js"></script>



    <script src="<?php echo ROOT ?>js/demo.js"></script>
    <script src="<?php echo ROOT ?>js/common.js"></script>
    <script type="text/javascript">
      $(document).ready(function () {
        $("#calendar").datepicker();

        $(".selCookMov").change(function () {
          myval = $(this).val();
          $.ajax({
            url: '<?php echo ROOT ?>ajax/theatre-ajax.php',
            type: 'POST', data: { "action": 'setMovCook', "mvid": myval },
          })
            .done(function () {
              window.location.href = "<?php echo $_SERVER["REQUEST_URI"] ?>"
            })
            .fail(function () {
              console.log("error");
            })
            .always(function () {
              console.log("complete");
            });

        });
      });
    </script>
  </head>

  <body class="skin-blue sidebar-mini <?php echo $sidebar ? "" : "sidebar-collapse" ?>">
    <div class="wrapper">

      <header class="main-header">
        <!-- Logo -->
        <a href="javascript:void(0)" class="logo">
          <!-- mini logo for sidebar mini 50x50 pixels -->
          <span class="logo-mini"><img src="<?php echo ROOT ?>images/favicon.ico" height='40'></span>
          <!-- logo for regular state and mobile devices -->
          <span class="logo-lg"><img src="<?php echo ROOT ?>images/logo.png" height="40"></span>
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
          <!-- Sidebar toggle button-->
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
          </a>

          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">

              <li class="dropdown user user-menu">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                  <img src="<?php echo ROOT ?>images/avatar5.png" class="user-image" alt="User Image">
                  <span class="hidden-xs"><?php echo $_SESSION["USER"]; ?></span>
                </a>
                <ul class="dropdown-menu">
                  <!-- User image -->
                  <li class="user-header">
                    <img src="<?php echo ROOT ?>images/avatar5.png" class="img-circle" alt="User Image">

                    <p>
                      <?php echo $_SESSION["USER"] . "-" . $UTYPE[$_SESSION["UTYPE"]] ?> -
                    </p>
                  </li>
                  <!-- Menu Footer-->
                  <li class="user-footer">
                    <div class="pull-left">
                      <a href="#" class="btn btn-default btn-flat">Profile</a>
                    </div>
                    <div class="pull-right">
                      <a href="<?php echo ADMINROOT ?>logout.php" class="btn btn-default btn-flat">Sign out</a>
                    </div>
                  </li>
                </ul>
              </li>

            </ul>
          </div>
        </nav>
      </header>
    <?php
}
function main_nav()
{
  global $menuar;
  foreach ($menuar as $menu) {
    if ($menu["mm_display"] == 1) {
      $mainMenu[$menu["mm_id"]] = array("url" => $menu["mm_url"], "title" => $menu["mm_title"], "icon" => $menu["mm_icon"]);
      if ($menu["md_menu"] == 1) {
        $subMenu[$menu["mm_id"]][] = array("url" => $menu["md_url"], "title" => $menu["md_titile"], "icon" => $menu["md_icon"]);
      }
    }
  }
  ?>
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">

          <ul class="sidebar-menu">
            <li class="header">MAIN NAVIGATION</li>

            <?php foreach ($mainMenu as $mindex => $main) { ?>
              <li class="treeview">
                <a href="<?php echo $main["url"] ? ADMINROOT . $main["url"] : '#'; ?>">
                  <i class="<?php echo $main["icon"] ?>"></i>
                  <span><?php echo $main["title"]; ?></span>
                  <?php echo $subMenu[$mindex] ? "<i class='fa fa-angle-left pull-right'></i> </a> <ul class='treeview-menu'>" : "</a>";
                  foreach ($subMenu[$mindex] as $sub) { ?>

                <li><a href="<?php echo ADMINROOT . $sub["url"] ?>"><i
                      class="<?php echo $sub["icon"] ?>"></i><?php echo $sub["title"] ?></a></li>
              <?php }
                  echo $subMenu[$mindex] ? "</ul>" : "";
                  ?>


              </li>
            <?php } ?>

          </ul>
          <div class="mt20">
            <?php $movobj = new MysqliDb(HOST, USER, PWD, DB);
            $movobj->where("mv.mm_status", 0);
            $movobj->groupBy("mv.mm_id");
            $movobj->orderBy("mv.mm_id");
            if ($_SESSION["DIST"]) {
              $movobj->where("dst.dist_id", $_SESSION["DIST"]);
            }
            $movobj->join("mv_mmdistributor dst", "dst.mm_id=mv.mm_id");
            $mvarray = $movobj->get("mv_moviemaster mv", null, "mv.mm_id,mv.mm_title");
            ?>
            <select class="form-control selCookMov">
              <option value="">Select Movie</option>
              <?php foreach ($mvarray as $mov) {
                $selected = $_COOKIE['movieid'] == $mov["mm_id"] ? 'selected="selected"' : "";
                echo "<option value='$mov[mm_id]' $selected>$mov[mm_title]</option>";
              } ?>
            </select>
          </div>
          <?php echo $_COOKIE['movieid'] ? "<img class='img-responsive' src='" . ROOT . "uploads/mov" . $_COOKIE['movieid'] . ".jpg'>" : "" ?>

        </section>
        <!-- /.sidebar -->

      </aside>

    <?php
}
function footer()
{
  ?>
      <footer class="main-footer">
        <div class="pull-right hidden-xs">
          <b>Version</b> 2.3.2
        </div>
        <strong>Copyright &copy; 2015-2016 <a href="http://www.redcherrysolutions.com">Integrated Redcherry
            Solutions</a>.</strong> All rights
        reserved.
      </footer>
      <!-- DELETE CONFIR MODAL STARTS -->
      <div id="delConDlg" class="modal fade">

        <div class="modal-dialog">

          <div class="modal-content">

            <div class="modal-header">

              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>

              <h4 class="modal-title">Confirm Deletion</h4>

            </div>

            <div class="modal-body">

              <div class="form-group row">
                <p id="delErr" class="col-md-12 text-danger"></p>
                <div class="clearfix"></div>

                <div class="col-xs-12">
                  Do you really want to remove this <span id="delType"></span>
                </div>

              </div>



            </div>

            <div class="modal-footer">
              <button type="button" id="btnDelete" class="btn btn-danger">Delete </button>
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>


            </div>

          </div>

        </div>

      </div>
      <!-- DELETE CONFIRM MODAL ENDS -->

      <!--LOADER OVERLAY-->
      <div id="ajaxLoader" class="modal fade">
        <div class="modal-dialog" style="width: 100%;height: 100%; ">
          <div id="resultLoading"
            style="width: 100%;height: 100%;position: absolute;text-align: center;vertical-align: middle;margin: auto; top: 50%;">
            <div><img src="<?php echo ROOT . "images/ajax-loader.gif" ?>">
              <div> Loading</div>
            </div>
            <div class="bg"></div>
          </div>

        </div>
      </div>
      <!--LOADER OVERLAY-->
  </body>

  </html>
  <?php
}
?>