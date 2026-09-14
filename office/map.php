<?php
include("template.php");
head("Movieclick Distribution System - CINEMAP");
main_nav();
?>
<div class="content-wrapper">
    <?php
    if (!$_COOKIE["movieid"]) {
        ?>
        <div style="width: 400px; margin:auto; padding-top:50px">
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
    <?php } else {
        $chartobj = new MysqliDb(HOST, USER, PWD, DB);
        $chartobj->where("mm_id", $_COOKIE["movieid"]);
        $mvidar = $chartobj->getValue("mv_movie", "mv_id", null);
        $chartobj->where("tm.mv_id", $mvidar, "IN");
        if ($_SESSION['UTYPE'] != 8) {
            $chartobj->join("mv_usertheatre ut", "ut.th_id=tm.th_id AND ut.u_id='$_SESSION[LOGGED]'");
        }
        $chartobj->orderBy("grs", "DESC");
        $chartobj->groupBy("th.th_id");
        $chartobj->join("mv_theatre th", "th.th_id=tm.th_id");
        $chartobj->join("mv_district d", "d.dst_id=th.th_district");
        $theatreRows = $chartobj->get("mv_ticket tm", null, "th.th_id AS id,th.th_sname AS mv, th.th_district  AS district_id,d.dst_name AS district,th.latitude AS lat,th.longitude AS lon,ROUND(SUM(td_cnt*td_total)) AS grs");
        // echo $chartobj->getLastQuery();
        $theatres = [];
        // $theatreIds = [];
        $districtAgg = [];
        foreach ((array) $theatreRows as $row) {
            $theatres[] = ["title" => $row["mv"], "district" => $row["district"], "gross" => (float) $row["grs"], "geometry" => ["type" => "Point", "coordinates" => [(float) $row["lon"], (float) $row["lat"]],],];
            // $theatreIds[] = (int) $row["id"];
            $d = $row["district"] ?: "null";
            if (!isset($districtAgg[$d]))
                $districtAgg[$d] = ["theatreCount" => 0, "gross" => 0.0];
            $districtAgg[$d]["theatreCount"]++;
            // print_r($districtAgg);
            // exit;
            $districtAgg[$d]["gross"] += (float) $row["grs"];
        }
        $districts = [];
        foreach ($districtAgg as $name => $agg) {
            $districts[] = ["district" => $name, "theatreCount" => $agg["theatreCount"], "gross" => round($agg["gross"]),];
        }
        usort($districts, function ($a, $b) {
            return $b["gross"] <=> $a["gross"];
        });
        $summary = [
            "totalGross" => round(array_sum(array_column($theatres, "gross"))),
            "totalTheatres" => count($theatres),
            "totalDistricts" => count($districts),
        ];
        $theatresJson = json_encode($theatres, JSON_UNESCAPED_UNICODE);
        $districtsJson = json_encode($districts, JSON_UNESCAPED_UNICODE);
        // print_r($districtsJson);
        $summaryJson = json_encode($summary, JSON_UNESCAPED_UNICODE);
        $geojsonPath = __DIR__ . "/../geojson/kerala.geojson";
        // $geojsonVersion = file_exists($geojsonPath) ? filemtime($geojsonPath) : time();
        ?>
        <link rel="stylesheet" href="<?php echo ROOT ?>css/cinemap.css" />
        <?php if ($chartobj->count) { ?>
            <div class="cinemap-app">
                <div class="cm-body">
                    <aside class="cm-sidebar">
                        <div class="cm-card">
                            <div class="cm-card-title">GROSS BY DISTRICT</div>
                            <div id="cmDistrictList">
                                <div class="cm-empty-state">No districts to show.</div>
                            </div>
                        </div>
                        <div class="cm-card">
                            <div class="cm-card-title">TOTAL OVERVIEW</div>
                            <div class="cm-overview-item">
                                <div class="cm-overview"></div>
                                <div>
                                    <div class="cm-overview-label">Total Gross</div>
                                    <div class="cm-overview-value" id="cmTotalGross">₹0</div>
                                </div>
                            </div>
                            <div class="cm-overview-item">
                                <div class="cm-overview"></div>
                                <div>
                                    <div class="cm-overview-label">Total Theatres</div>
                                    <div class="cm-overview-value" id="cmTotalTheatres">0</div>
                                </div>
                            </div>
                            <div class="cm-overview-item">
                                <div class="cm-overview"></div>
                                <div>
                                    <div class="cm-overview-label">Total Districts</div>
                                    <div class="cm-overview-value" id="cmTotalDistricts">0</div>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="cm-card">
                    <div class="cm-card-title">GROSS COLLECTION (₹)</div>
                    <div class="cm-legend-bar"></div>
                    <div class="cm-legend-labels"><span>Low</span><span>High</span></div>
                </div> -->
                    </aside>
                    <div class="cm-map-wrap">
                        <div id="chartdiv"></div>
                        <div class="cm-map-error" id="cmMapError"></div>

                        <div class="cm-district-panel" id="cmDistrictPanel">
                            <div class="cm-district-panel-head">
                                <div class="cm-district-panel-name" id="cmPanelName">—</div>
                                <button class="cm-district-panel-close" id="cmPanelClose">✕</button>
                            </div>
                            <div class="cm-district-panel-stat">
                                <div class="lbl">Gross Collection</div>
                                <div class="val gross" id="cmPanelGross">₹0</div>
                            </div>
                            <div class="cm-district-panel-stat">
                                <div class="lbl">Total Theatres</div>
                                <div class="val" id="cmPanelTheatres">0</div>
                            </div>
                            <button class="cm-view-theatres-btn" id="cmPanelViewTheatres">View Theatres <span>→</span></button>
                        </div>
                        <div class="cm-map-controls">
                            <button class="cm-map-btn" id="cmHome" title="Reset view">⌂</button>
                            <!-- <button class="cm-map-btn" id="cmZoomIn" title="Zoom in">+</button>
                    <button class="cm-map-btn" id="cmZoomOut" title="Zoom out">−</button> -->
                            <button class="cm-map-btn" id="cmLocate" title="Locate selected district">◎</button>
                        </div>
                        <div class="cm-map-footer">ⓘ Click on a district to view theatres in that district</div>
                    </div>
                </div>
            </div>
        <?php } else { ?>
            <div class="clearfix"></div>
            <div class="callout callout-danger row" style=" margin: 10px;">
                <h4><i class="icon fa fa-warning"></i> Alert!</h4>
                Oops No Data Available.
            </div><br>
        <?php } ?>
        <div class="cm-modal-overlay" id="cmModalOverlay">
            <div class="cm-theatre-modal">
                <div class="cm-theatre-modal-header">
                    <div>
                        <div class="title" id="cmModalTitle">District</div>
                        <div class="sub" id="cmModalSub">0 Theatres</div>
                    </div>
                    <button class="cm-theatre-modal-close" id="cmModalClose">✕</button>
                </div>
                <div class="cm-theatre-modal-body" id="cmModalBody"></div>
                <div class="cm-theatre-modal-footer">
                    <span>Total Gross</span>
                    <span id="cmModalTotalGross">₹0</span>
                </div>
            </div>
        </div>
    <?php } ?>
</div><!-- /.content-wrapper -->


<?php footer(); ?>
<script src="https://cdn.amcharts.com/lib/5/index.js"></script>
<script src="https://cdn.amcharts.com/lib/5/map.js"></script>
<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
<script src="https://cdn.amcharts.com/lib/5/geodata/indiaLow.js"></script>

<script>
    (function () {
        "use strict";
        // ---- data injected from PHP (same query/permission logic as before) ---
        var THEATRES = <?php echo $theatresJson; ?>;
        var DISTRICTS = <?php echo $districtsJson; ?>;
        // const maxGross = Math.max(...DISTRICTS.map(d => d.gross));
        if (DISTRICTS.length > 0) {
            // console.log(DISTRICTS);
            const topDistrict = DISTRICTS.reduce((max, d) =>
                d.gross > max.gross ? d : max
            ).district;
            // console.log(topDistrict);
            var SUMMARY = <?php echo $summaryJson; ?>;
            var defaultDistrict = <?php echo json_encode($defaultDistrict); ?>;
            var root, chart, polygonSeries, clusteredSeries;
            var pointSeries;
            var markers = [];
            var zooming = false;
            var districtsById = {};
            var theatresByDistrict = {};
            var selectedDistrict = topDistrict;
            function normalizeName(n) {
                if (n === null || n === undefined) return "";
                return String(n).trim().toLowerCase();
            }
            DISTRICTS.forEach(function (d) {
                districtsById[normalizeName(d.district)] = d;
            });
            THEATRES.forEach(function (t) {
                var key = normalizeName(t.district);
                if (!theatresByDistrict[key]) theatresByDistrict[key] = [];
                theatresByDistrict[key].push(t);
            });

            // ---- sidebar -------------------------------------------------------
            var DOT_COLORS = ["#8fd694", "#7fb8e6", "#e792b0", "#e6d27f", "#b79ce6",
                "#c9a6ec", "#f2a35c", "#7fc9d6", "#e79292", "#8fe0c9",
                "#b79ce6", "#e79bc4", "#7fb8e6", "#f2c56c"];
            function NumberFormat(num) {
                return new Intl.NumberFormat('en-IN').format(num);
            }
            function formatGross(value) {
                value = Number(value) || 0;

                if (value >= 10000000) {
                    return (value / 10000000).toFixed(2).replace(/\.00$/, '') + ' CR';
                }

                if (value >= 100000) {
                    return (value / 100000).toFixed(2).replace(/\.00$/, '') + ' L';
                }
                return NumberFormat(value);
            }
            function renderSidebar() {
                var $list = $("#cmDistrictList").empty();
                DISTRICTS.forEach(function (d, i) {
                    var gross = d.gross ? Number(d.gross) : 0;
                    var color = DOT_COLORS[i % DOT_COLORS.length];
                    var $row = $('<div class="cm-district-row" data-district="' + (d.district) + '">' +
                        '<span class="cm-name"><span class="cm-dot" style="background:' + color + '"></span>' + (d.district) + '</span>' +
                        '<span class="cm-gross">' + formatGross(gross) + '</span>' +
                        '<span class="cm-chev">›</span></div>');
                    // console.log(d.district);
                    $row.on("click", function () { selectDistrictByName(d.district, true); });
                    $list.append($row);
                });
                $("#cmTotalGross").text(formatGross(SUMMARY.totalGross));
                $("#cmTotalTheatres").text(SUMMARY.totalTheatres || 0);
                $("#cmTotalDistricts").text(SUMMARY.totalDistricts || 0);
            }
            var zooming = false;
            am5.ready(function () {

                // thdata is now already in the correct shape — no need to remap fields
                markers = THEATRES.map(function (item) {
                    var lon = item.geometry.coordinates[0];
                    var lat = item.geometry.coordinates[1];
                    return {
                        title: item.title,
                        district: item.district,
                        gross: item.gross,
                        lat: lat,
                        lon: lon,
                        tooltipHTML:
                            (item.title) +
                            (item.district) + "<br>" +
                            "Gross: ₹" + item.gross,
                        geometry: item.geometry   // already correct: {type:"Point", coordinates:[lon,lat]}
                    };
                });

                root = am5.Root.new("chartdiv");
                root.setThemes([am5themes_Animated.new(root)]);

                chart = root.container.children.push(
                    am5map.MapChart.new(root, {
                        panX: "translateX",
                        panY: "translateY",
                        projection: am5map.geoMercator(),
                        wheelY: "zoom",
                        pinchZoom: true
                    })
                );
                chart.set("homeZoomLevel", 1);

                polygonSeries = chart.series.push(am5map.MapPolygonSeries.new(root, {}));
                polygonSeries.mapPolygons.template.setAll({
                    // tooltipHTML: "{tooltipHTML}",  
                    interactive: true,
                    fill: am5.color(0xD6EAF8),
                    stroke: am5.color(0xFFFFFF),
                    strokeWidth: 1.5,
                    cursorOverStyle: "pointer"
                });
                polygonSeries.mapPolygons.template.states.create("hover", { fill: am5.color(0x5DADE2) });
                polygonSeries.mapPolygons.template.states.create("selected", { fill: am5.color(0xff3b30) });

                fetch("<?php echo ROOT; ?>geojson/kerala.geojson")
                    .then(function (r) { return r.json(); })
                    .then(function (geojson) {
                        polygonSeries.set("geoJSON", geojson);
                    })
                    .catch(function (err) { console.error(err); });

                polygonSeries.events.on("datavalidated", function () { chart.goHome(); });

                polygonSeries.mapPolygons.template.events.on("click", function (evt) {
                    if (zooming) return;
                    // zooming = true;
                    var ctx = evt.target.dataItem.dataContext;
                    var districtName = ctx.DISTRICT || ctx.district || "";
                    selectDistrictByName(districtName, true);
                    // setTimeout(function () { zooming = false; }, 600);
                });

                pointSeries = chart.series.push(am5map.MapPointSeries.new(root, {}));
                pointSeries.bullets.push(function (root, series, dataItem) {
                    var container = am5.Container.new(root, { cursorOverStyle: "pointer" });
                    container.children.push(am5.Circle.new(root, {
                        radius: 2.5, fill: am5.color(0xff0000), fillOpacity: 0.2
                    }));
                    container.children.push(am5.Circle.new(root, {
                        radius: 5, fill: am5.color(0xff3b30), stroke: am5.color(0xffffff),
                        strokeWidth: 1.5,
                        tooltipHTML: "{tooltipHTML}"
                    }));
                    container.events.on("click", function (evt) {
                        var ctx = dataItem.dataContext;   // { title, district, gross, geometry, tooltipHTML }
                        if (ctx && ctx.district) {
                            showDistrictPanel(ctx.district);
                        }
                    });
                    return am5.Bullet.new(root, { sprite: container });
                });

                // pointSeries.data.setAll(markers);
                root._logo && root._logo.dispose();
            });
            function selectDistrictByName(name, zoomIn) {
                if (!name) return;
                var key = normalizeName(name);
                selectedDistrict = name;
                $(".cm-district-row").removeClass("active");
                $(".cm-district-row[data-district='" + (name) + "']").addClass("active");
                if (zoomIn) {
                    updateMarkersForDistrict(name);   // ← only show points when zooming into the district
                } else {
                    updateMarkersForDistrict(null);   // ← keep hidden otherwise
                }
                if (polygonSeries) {
                    var matched = false;
                    var availableNames = [];
                    polygonSeries.mapPolygons.each(function (polygon) {
                        var ctx = polygon.dataItem.dataContext;
                        var pName = ctx.DISTRICT || ctx.district;
                        availableNames.push(pName);
                        if (normalizeName(pName) === key) {
                            matched = true;
                            polygon.states.apply("selected");
                            if (zoomIn && !zooming) {
                                zooming = true;
                                polygonSeries.zoomToDataItem(polygon.dataItem);
                                setTimeout(function () { zooming = false; }, 600);
                            }
                        } else {
                            polygon.states.apply("default");
                        }
                    });
                    if (!matched) {
                        console.warn(
                            'CINEMAP: no geojson polygon matched district "' + name + '" (normalized: "' + key + '"). ' +
                            "Available geojson district names:", availableNames
                        );
                    }
                }
                showDistrictPanel(name);
            }
            function updateMarkersForDistrict(districtName) {
                if (!pointSeries) return;
                if (!districtName) {
                    pointSeries.data.setAll([]);
                    return;
                }
                var key = normalizeName(districtName);
                var filtered = markers.filter(function (m) {
                    return normalizeName(m.district) === key;
                });
                pointSeries.data.setAll(filtered);
            }


            function showDistrictPanel(name) {
                var d = districtsById[normalizeName(name)] || { theatreCount: 0, clientCount: 0, gross: 0 };
                $("#cmPanelName").text(name);
                $("#cmPanelGross").text(formatGross(d.gross));
                $("#cmPanelTheatres").text(d.theatreCount);
                $("#cmDistrictPanel").addClass("visible");
            }

            // ---- theatre modal ------------------------------------------------
            function openTheatreModal(districtName) {
                var list = theatresByDistrict[normalizeName(districtName)] || [];
                var d = districtsById[normalizeName(districtName)] || { theatreCount: list.length, gross: 0 };

                $("#cmModalTitle").text(districtName);
                $("#cmModalSub").text(d.theatreCount + " Theatres");

                var $body = $("#cmModalBody").empty();
                if (!list.length) {
                    $body.append('<div class="cm-empty-state">No theatres found for this district.</div>');
                } else {
                    list.slice().sort(function (a, b) { return b.gross - a.gross; }).forEach(function (t) {
                        $body.append('<div class="cm-theatre-row"><span class="name">' + (t.title) +
                            '</span><span class="gross">' + NumberFormat(t.gross) + '</span></div>');
                    });
                }
                $("#cmModalTotalGross").text(NumberFormat(d.gross));
                $("#cmModalOverlay").addClass("visible");
            }
            function closeModal() { $("#cmModalOverlay").removeClass("visible"); }

            function changeZoom(direction) {
                if (!chart) return;

                var currentLevel = chart.get("zoomLevel") || chart.get("homeZoomLevel") || 1;
                var minLevel = chart.get("minZoomLevel") || 1;
                var maxLevel = chart.get("maxZoomLevel") || 12;
                var targetLevel = direction > 0 ? currentLevel * 1.25 : currentLevel / 1.25;
                targetLevel = Math.max(minLevel, Math.min(maxLevel, targetLevel));

                if (targetLevel === currentLevel) return;
                chart.animate({
                    key: "zoomLevel",
                    to: targetLevel,
                    duration: 300,
                    easing: am5.ease.out(am5.ease.cubic)
                });
            }

            // ---- sizing -----------------------------------------------------------
            // AdminLTE's header/footer heights aren't fixed constants we can rely
            // on across skins, so measure how much vertical room is actually left
            // and size the dashboard to fill exactly that, instead of assuming
            // 100vh (which ignores the header above and footer below it).
            function sizeApp() {
                var $app = $(".cinemap-app");
                if (!$app.length) return;
                var top = $app.offset().top;
                var bottomGap = 20; // leave a little breathing room above the footer
                var h = document.body.scrollHeight - top - bottomGap;
                if (h < 480) h = 480; // sane floor so it never collapses to near-zero
                $app.css("height", h + "px");
            }
            renderSidebar();
            sizeApp();
            if (selectedDistrict) {
                selectDistrictByName(selectedDistrict, false); // no points shown yet, just panel + sidebar
            }
            if (selectedDistrict) {
                $(".cm-district-row[data-district='" + selectedDistrict + "']").addClass("active");
            }
            $(window).on("resize", sizeApp);

            $("#cmPanelClose").on("click", function () { $("#cmDistrictPanel").removeClass("visible"); });
            $("#cmPanelViewTheatres").on("click", function () {
                if (selectedDistrict) openTheatreModal(selectedDistrict);
            });
            $("#cmModalClose").on("click", closeModal);
            $("#cmModalOverlay").on("click", function (e) { if (e.target.id === "cmModalOverlay") closeModal(); });

            // $("#cmZoomIn").on("click", function () { changeZoom(1); });
            // $("#cmZoomOut").on("click", function () { changeZoom(-1); });
            $("#cmHome").on("click", function () {
                if (chart) {
                    chart.goHome();
                }
                updateMarkersForDistrict(null);
                if (polygonSeries) {
                    polygonSeries.mapPolygons.each(function (polygon) {
                        polygon.states.apply("default");
                    });
                }
            });
            $("#cmLocate").on("click", function () { if (selectedDistrict) selectDistrictByName(selectedDistrict, true); });

            // am5.ready(function () { initMap(); });
        }

    })();
</script>