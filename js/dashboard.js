/*
 * Author: shinith
 
 **/

$(function () {

  "use strict";

  //Make the dashboard widgets sortable Using jquery UI
  
  $(".connectedSortable .box-header, .connectedSortable .nav-tabs-custom").css("cursor", "move");

  //jQuery UI sortable for the todo list
  // $(".todo-list").sortable({
  //   placeholder: "sort-highlight",
  //   handle: ".handle",
  //   forcePlaceholderSize: true,
  //   zIndex: 999999
  // });

  $('.daterange').daterangepicker({
    ranges: {
      'Today': [moment(), moment()],
      'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
      'Last 7 Days': [moment().subtract(6, 'days'), moment()],
      'Last 30 Days': [moment().subtract(29, 'days'), moment()],
      'This Month': [moment().startOf('month'), moment().endOf('month')],
      'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    },
    startDate: moment().subtract(29, 'days'),
    endDate: moment()
  }, function (start, end) {
    window.alert("You chose: " + start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
  });

  $(".knob").knob();
  //jvectormap data
  var visitorsData = {
    "US": 398, //USA
    "SA": 400, //Saudi Arabia
    "CA": 1000, //Canada
    "DE": 500, //Germany
    "FR": 760, //France
    "CN": 300, //China
    "AU": 700, //Australia
    "BR": 600, //Brazil
    "IN": 800, //India
    "GB": 320, //Great Britain
    "RU": 3000 //Russia
  };
  //World map by jvectormap
  
  //Sparkline charts
  var myvalues = [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021];
  $('#sparkline-1').sparkline(myvalues, {
    type: 'line',
    lineColor: '#92c1dc',
    fillColor: "#ebf4f9",
    height: '50',
    width: '80'
  });
  myvalues = [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921];
  $('#sparkline-2').sparkline(myvalues, {
    type: 'line',
    lineColor: '#92c1dc',
    fillColor: "#ebf4f9",
    height: '50',
    width: '80'
  });
  myvalues = [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21];
  $('#sparkline-3').sparkline(myvalues, {
    type: 'line',
    lineColor: '#92c1dc',
    fillColor: "#ebf4f9",
    height: '50',
    width: '80'
  });


  

  /* Morris.js Charts */
  // Sales chart
  
function share(opt=0)
  {
    let lbl=["Cummulative : ","Today : "];
    let elm=["#curdayshre","#toshare"];
    $.ajax({
       url: ROOT+'ajax/chart-ajax.php',
       type: 'POST',
       data: {"action": 'share',"today":opt},
       success: function(response){
        try
        {
          // console.log(response)
          let jsnresp=$.parseJSON(response);
          $(elm[opt]).html(lbl[opt]+jsnresp.share);
        }catch(exp){}
      }});
  }
  function saleGraph(opt="Gross")
  {
     var ret=[];
     var yaxis;
     $.ajax({
       url: ROOT+'ajax/chart-ajax.php',
       type: 'POST',
       data: {"action": 'bookChart',"opt":opt},
       success: function(response){
        try
        {//console.log(response);
          var jsnresp=[];
          //return false;
           jsnresp=$.parseJSON(response);
         slgrph.options.labels=[opt];
          slgrph.setData(jsnresp);
        }
        catch (exp){console.log(exp)
      }
       }
     });
     
  }
  function topTenGrs()
  {
     var ret=[];
     var yaxis;
     $.ajax({
       url: ROOT+'ajax/common-ajax.php',
       type: 'POST',
       data: {"action": 'topTenGrs'},
       success: function(response){
        try
        {
          console.log(response);
          var jsnresp=[];
          //return false;
           jsnresp=$.parseJSON(response);
          //console.log(jsnresp);
           var line = new Morris.Bar({
      element: 'topTenGrs',
      resize: true,
      data:jsnresp ,
      xkey: 'mv',
      ykeys: ['grs'],
      labels: ['Theatre'],
      barColors: ['#fcaf0c'],
      stacked: true,
      hideHover: 'true',
      gridTextColor: "#fff",
      gridStrokeWidth: 0.4,
      pointSize: 2,
      pointStrokeColors: ["#fcaf0c"],
      gridLineColor: "#efefef",
      gridTextFamily: "Open Sans",
      gridTextSize: 10,
      xLabelAngle: 60
    });
        }
        catch (exp){console.log(exp)}
       }
     });
     
    
  }
  function topTenMovies()
  {
     var ret=[];
     var yaxis;
     $.ajax({
       url: ROOT+'ajax/common-ajax.php',
       type: 'POST',
       data: {"action": 'topTen'},
       success: function(response){
        try
        {
          console.log(response);
          var jsnresp=[];
          //return false;
           jsnresp=$.parseJSON(response);
          //console.log(jsnresp);
           var line = new Morris.Bar({
      element: 'topTen',
      resize: true,
      data:jsnresp ,
      xkey: 'mv',
      ykeys: ['cnt'],
      labels: ['Theatre'],
      barColors: ['#fcaf0c'],
      stacked: true,
      hideHover: 'true',
      gridTextColor: "#fff",
      gridStrokeWidth: 0.4,
      pointSize: 2,
      pointStrokeColors: ["#fcaf0c"],
      gridLineColor: "#efefef",
      gridTextFamily: "Open Sans",
      gridTextSize: 10,
      xLabelAngle: 60
    });
        }
        catch (exp){console.log(exp)}
       }
     });
     
    
  }

  
  
  function screensale()
  {
     var ret=[];
     var yaxis;
     $.ajax({
       url: ROOT+'ajax/common-ajax.php',
       type: 'POST',
       data: {"action": 'screensale'},
       success: function(response){
        try
        {
          console.log(response);
          var jsnresp=[];
          //return false;
           jsnresp=$.parseJSON(response);
          //console.log(jsnresp);
           var line = new Morris.Bar({
      element: 'screensale',
      resize: true,
      data:jsnresp ,
      xkey: 'sh_date',
      ykeys: ['scrn1','scrn2'],
      labels: ['Screen 1','Screen 2','Screen 3'],
      barColors: ['#f9cf25','#6254fe'],
      //stacked: true,
      hideHover: 'true',
      gridTextColor: "#fff",
      gridStrokeWidth: 0.4,
      pointSize: 2,
      pointStrokeColors: ["#f9cf25","#4231fc"],
      gridLineColor: "#efefef",
      gridTextFamily: "Open Sans",
      gridTextSize: 10,
      xLabelAngle: 60
    });
        }
        catch (exp){console.log(exp)}
       }
     });
     
    
  }

   if(mvper){
var slgrph = new Morris.Line({
      element: 'line-chart',
      resize: true,
      data:[{"mnth":"","value":""}] ,
      xkey: 'mnth',
      ykeys: ['value'],
      labels:[],
      lineColors: ['#fcaf0c'],
      lineWidth: 2,
      parseTime: false,
      hideHover: 'true',
      gridTextColor: "#fff",
      gridStrokeWidth: 0.4,
      pointSize: 5,
      pointStrokeColors: ["#efefef"],
      gridLineColor: "#efefef",
      gridTextFamily: "Open Sans",
      gridTextSize: 10,
      
    });
saleGraph();
topTenMovies();
topTenGrs();
share();
share(1);
}
if(manperm){
    mansaleGraph();
  mantopTenMovies();

//screensale();
}
var pidata;

let rupee = new Intl.NumberFormat('en-IN');
var piechrt = Morris.Donut({
     element: 'pieWrap',
     resize: true,
     hideHover: 'auto',
     dataLabels:true,
     /*colors:["#fc4503","#f55c25","#f2865e","#f5a158","#f5d453","#f2be9b","#d9bba7","#d8d9a9","#c8cfb0","#939aad","#737680","#666769","#dedede","#f5f2f2"],*/
    data:[{label:"",value:0}]
    });
$(document).on("click",".sgopen",function(atg){
  atg.preventDefault();
  $("#salesChartMenu").html("Total "+$(this).data("opt"));
  saleGraph($(this).data("opt"));
});
$(document).on("click",".pieOpener",function(atg){
atg.preventDefault();
let myact=$(this).data("action");
$("#pieHead").html($(this).data("title"));
//$("#pieWrap").html("");
  piechrt.setData([]);
pidata=[];
$.ajax({
       url: ROOT+'ajax/chart-ajax.php',
       type: 'POST',
       data: {"action": myact},
       success: function(response){
        try
        {
        let jsn=$.parseJSON(response);
       pidata=jsn.data;
        $("#pieModal").modal("show");
        }catch(exp){
          console.log(exp);
        }
      }});
});   
$("#pieModal").on('shown.bs.modal', function () {
  piechrt.setData(pidata);
   $('#legend').html("");
   pidata.forEach(function(label, i){
    var legendText = label.label+" ("+rupee.format(label.value)+")";
    var legendColor = piechrt.options.colors[i];
    var legendItem = $('<li></li>').text(legendText).css('color', 'black');
    var legendColorDot = $('<span></span>').html("&#9632; ").addClass('colorDot').css('color', legendColor);
    $(legendItem).prepend(legendColorDot)
    $('#legend').append(legendItem);
    /*var legendItem = $('<li></li>').text(label['label']).prepend('<i>&nbsp;</i>');
    legendItem.find('i').css('backgroundColor', piechrt.options.colors[i]);*/
    $('#legend').append(legendItem)
  })
 
});
  //Donut Chart
  

  
  /* The todo list plugin */
  // $(".todo-list").todolist({
  //   onCheck: function (ele) {
  //     window.console.log("The element has been checked");
  //     return ele;
  //   },
  //   onUncheck: function (ele) {
  //     window.console.log("The element has been unchecked");
  //     return ele;
  //   }
  // });

});
