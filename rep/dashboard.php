<?php include("template.php");
head();
?>
<style type="text/css">
    .menu-wrap a{display: block;
    min-height: 140px;
    align-items: center;border:1px solid #000;margin-bottom: 20px;padding: 15px;text-decoration: none;color: #000;}
    .menu-wrap a:hover img{
    filter: grayscale(100%);
    -webkit-filter: grayscale(100%);
}
    .menu-wrap a:hover{text-decoration: none;color: #c30001;border-color: #c30001;}
.suhed{padding-top: 15px;color: #2d2d2d;font-weight: 600;
  font-family: Verdana, sans-serif;
  font-size: 12px;}
.box1{border-radius: 5px;background-color: #e2ecff; border: 1px solid  #6092fe !important;}.box2{background-color: #fcefdc;border-radius: 5px;border: 1px solid  #e89a25 !important;animation: blink-abrupt 1s step-end infinite;}.box3{background-color: #dbf0ea; border-radius: 5px;border: 1px solid  #4ab491 !important;}.box4{background-color: #fae1e1; border-radius: 5px;border: 1px solid  #e04545 !important;}

@keyframes blink-abrupt {
  50% {
    /* The color it snaps to halfway through the cycle */
    background-color: #e74c3c; 
  }
}

.box5{background-color: #daa3e045;
  border-radius: 5px;
  border: 1px solid  #a225e8 !important;}

</style>
<div  class="container" >
<div class="row">


<div class="col-sm-12 text-center ">
 <div class="form-group" style="padding-top: 10%;">
    <div class="col-sm-12 menu-wrap">
    <div class="col-sm-6 col-xs-6"><a class="box1" href="<?php echo ROOT?>rep/add-show"><img width="60%" src="<?php echo ROOT?>images/typing.png"><div class="suhed">ENTER THE SHOW DETAILS</div></a></div>
    <div class="col-sm-6 col-xs-6"><a class="box2"  href="<?php echo ROOT?>rep/previous-records"><img  width="60%"  src="<?php echo ROOT?>images/history2.png"><div class="suhed">VIEW / EDIT DETAILS</div></a></div>

<div class="row "> <div class="col-sm-3 col-xs-3"></div> <div class="col-sm-6 col-xs-6"><a class="box5"  href="<?php echo ROOT?>rep/dcr-terms"><img  width="50%"  src="<?php echo ROOT?>images/terms.png"><div class="suhed">DCR TERMS</div></a></div> <div class="col-sm-3 col-xs-3"></div></div>

    <div class="col-sm-6 col-xs-6"><a class="box3"  href="<?php echo ROOT?>rep/add-dcr"><img  width="60%" src="<?php  echo ROOT?>images/file2.png"><div  class="suhed">ATTACH DCR</div></a></div>
    <div class="col-sm-6 col-xs-6"><a class="box4" href="<?php echo ROOT?>rep/attach-file"><img  width="60%" src="<?php echo ROOT?>images/attachment2.png"><div  class="suhed">ATTACH PES</div></a></div>
    
</div>
  <!-- <a class="btn-block btn btn-lg btn-success mb-20 btn-big" href="<?php echo ROOT?>previous-records">VIEW PREVIOUS ENTRIES</a> 
  <a class="btn-block btn btn-lg btn-danger mb-20 btn-big" href="<?php echo ROOT?>add-show">ENTER THE SHOW DETAILS</a>
  <a class="btn-block btn btn-lg btn-primary mb-20 btn-big" href="<?php echo ROOT?>add-dcr">ATTACH DCR</a>
  <a class="btn-block btn btn-lg btn-warning mb-20 btn-big" href="<?php echo ROOT?>attach-file">ATTACH PICTURE ENDING FILES</a>-->
  
</div>
</div>



</div>
</div>
<?php footer();?>

</body>
</html>
