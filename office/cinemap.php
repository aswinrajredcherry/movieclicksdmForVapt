<?php
include("template.php");
head("Movieclick Distribution System - CINEMAP");
main_nav();

$chartobj = new MysqliDb(HOST, USER, PWD, DB);
if ($_COOKIE["movieid"]) {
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
}

$theatres = [];
$theatreIds = [];
foreach ((array) $theatreRows as $row) {
    $theatres[] = ["title" => $row["mv"], "district" => $row["district"], "gross" => (float) $row["grs"], "geometry" => ["type" => "Point", "coordinates" => [(float) $row["lon"], (float) $row["lat"]],],];
    $theatreIds[] = (int) $row["id"];
}

// District-level aggregation, built from the same filtered theatre rows
$districtAgg = [];
foreach ($theatreRows as $row) {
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
// exit;
$summaryJson = json_encode($summary, JSON_UNESCAPED_UNICODE);
$geojsonPath = __DIR__ . "/../geojson/kerala.geojson";
// $geojsonVersion = file_exists($geojsonPath) ? filemtime($geojsonPath) : time();
?>
<style>
    :root {
        --cm-bg: #d3d8e0;
        --cm-bg-deep: #121111;
        --cm-panel: #111c33;
        --cm-panel-border: #1f2c47;
        --cm-text: #e7ecf5;
        --cm-text-dim: #93a1bd;
        --cm-accent: #ff3b30;
        --cm-accent-soft: rgba(255, 59, 48, 0.18);
        --cm-good: #2fd48f;
        --cm-radius: 12px;
        --cm-header-h: 76px;
        --cm-sidebar-w: 300px;
    }

    * {
        box-sizing: border-box;
    } 
    .content-wrapper {
        background: var(--cm-bg-deep);
    }

    .cinemap-app {
        display: flex;
        flex-direction: column;
        width: 100%;
        overflow: hidden;
        background: var(--cm-bg-deep);
        color: var(--cm-text);
        font-family: "Inter", "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        /* height is set from JS (sizeApp()) to fill the space AdminLTE
           actually gives us — safer than guessing header/footer px values */
    }

    /* .cm-header {
        height: var(--cm-header-h);
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 24px;
        background: var(--cm-bg);
        border-bottom: 1px solid var(--cm-panel-border);
    } */

    /* .cm-header-brand {
        display: flex;
        align-items: center;
        gap: 12px;
    } */

    /* .cm-header-logo {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--cm-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    } */

    /* .cm-header-title h1 {
        font-size: 17px;
        letter-spacing: 0.02em;
        margin: 0;
        font-weight: 700;
    } */

    /* .cm-header-title p {
        margin: 2px 0 0;
        font-size: 12px;
        color: var(--cm-text-dim);
    } */

    /* .cm-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    } */

    /* .cm-pill {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border-radius: 9px;
        background: var(--cm-panel);
        border: 1px solid var(--cm-panel-border);
        color: var(--cm-text);
        font-size: 13px;
        cursor: pointer;
    }

    .cm-pill:hover {
        border-color: #33456e;
    } */

    .cm-body {
        flex: 1 1 auto;
        display: flex;
        min-height: 0;
        position: relative;
    }

    .cm-sidebar {
        width: var(--cm-sidebar-w);
        flex: 0 0 auto;
        height: 100%;
        overflow-y: auto;
        padding: 18px;
        background: var(--cm-bg);
        border-left: 1px solid var(--cm-panel-border);
        border-right: none;
        order: 2;
    }

    .cm-sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .cm-sidebar::-webkit-scrollbar-thumb {
        background: #dadce1;
        border-radius: 4px;
    }

    .cm-card {
        background: var(--cm-panel);
        border: 1px solid var(--cm-panel-border);
        border-radius: var(--cm-radius);
        padding: 14px;
        margin-bottom: 16px;
    }

    .cm-card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.03em;
        color: var(--cm-text-dim);
        margin-bottom: 10px;
    }

    .cm-district-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 5px 5px;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.12s ease;
    }

    .cm-district-row:hover {
        background: rgba(23, 3, 3, 0.04);
    }

    .cm-district-row.active {
        background: var(--cm-accent-soft);
    }

    .cm-district-row .cm-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 10px;
        flex: 0 0 auto;
    }

    .cm-district-row .cm-name {
        font-size: 13.5px;
        display: flex;
        align-items: center;
        flex: 1 1 auto;
    }

    .cm-district-row .cm-gross {
        font-size: 13px;
        font-weight: 600;
        color: var(--cm-text);
        margin-right: 6px;
    }

    .cm-district-row .cm-chev {
        color: var(--cm-text-dim);
        font-size: 11px;
    }

    .cm-overview-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 9px 2px;
    }

    /* .cm-overview-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
    } */

    .cm-overview-label {
        font-size: 12px;
        color: var(--cm-text-dim);
    }

    .cm-overview-value {
        font-size: 17px;
        font-weight: 700;
        margin-top: 1px;
    }

    .cm-legend-bar {
        height: 8px;
        border-radius: 4px;
        margin: 8px 0 6px;
        background: linear-gradient(90deg, #48d3c8, #f4d35e, #ff5b52);
    }

    .cm-legend-labels {
        display: flex;
        justify-content: space-between;
        font-size: 11.5px;
        color: var(--cm-text-dim);
    }

    .cm-map-wrap {
        flex: 1 1 auto;
        position: relative;
        height: 100%;
        overflow: hidden;
        background: radial-gradient(ellipse at 60% 40%, #10203a 0%, #060a14 70%);
    }

    #chartdiv {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }

    .cm-map-controls {
        position: absolute;
        right: 20px;
        top: 300px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        z-index: 5;
    }

    .cm-map-btn {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--cm-panel);
        border: 1px solid var(--cm-panel-border);
        color: var(--cm-text);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 16px;
    }

    .cm-map-btn:hover {
        border-color: #8f1268;
    }

    .cm-map-footer {
        position: absolute;
        left: 20px;
        bottom: 16px;
        font-size: 12.5px;
        color: var(--cm-text-dim);
        background: rgba(179, 12, 23, 0.6);
        padding: 6px 10px;
        border-radius: 8px;
        z-index: 5;
    }

    .cm-map-error {
        position: absolute;
        left: 20px;
        right: 20px;
        top: 20px;
        z-index: 8;
        display: none;
        background: rgba(255, 59, 48, 0.14);
        border: 1px solid rgba(255, 59, 48, 0.4);
        color: #ffb4ae;
        font-size: 12.5px;
        padding: 10px 14px;
        border-radius: 8px;
    }

    .cm-map-error.visible {
        display: block;
    }

    .cm-district-panel {
        position: absolute;
        right: 24px;
        top: 24px;
        width: 240px;
        background: var(--cm-panel);
        border: 1px solid var(--cm-panel-border);
        border-radius: var(--cm-radius);
        padding: 16px;
        z-index: 6;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        display: none;
    }

    .cm-district-panel.visible {
        display: block;
    }

    .cm-district-panel-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
    }

    .cm-district-panel-name {
        font-size: 17px;
        font-weight: 700;
        color: var(--cm-accent);
    }

    .cm-district-panel-close {
        background: none;
        border: none;
        color: var(--cm-text-dim);
        cursor: pointer;
        font-size: 15px;
        line-height: 1;
        padding: 2px;
    }

    .cm-district-panel-stat {
        margin-top: 14px;
    }

    .cm-district-panel-stat .lbl {
        font-size: 11.5px;
        color: var(--cm-text-dim);
    }

    .cm-district-panel-stat .val {
        font-size: 25px;
        font-weight: 800;
        margin-top: 2px;
    }

    .cm-district-panel-stat .val.gross {
        color: var(--cm-good);
    }

    .cm-view-theatres-btn {
        margin-top: 14px;
        width: 100%;
        padding: 9px 10px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid var(--cm-panel-border);
        color: var(--cm-text);
        font-size: 13px;
        text-align: left;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
    }

    .cm-view-theatres-btn:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .cm-modal-overlay {
        position: absolute;
        inset: 0;
        background: rgba(3, 6, 14, 0.55);
        z-index: 20;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .cm-modal-overlay.visible {
        display: flex;
    }

    .cm-theatre-modal {
        width: min(460px, 92%);
        max-height: 80%;
        display: flex;
        flex-direction: column;
        background: var(--cm-panel);
        border: 1px solid var(--cm-panel-border);
        border-radius: var(--cm-radius);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        overflow: hidden;
    }

    .cm-theatre-modal-header {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 18px;
        border-bottom: 1px solid var(--cm-panel-border);
    }

    .cm-theatre-modal-header .title {
        font-size: 16px;
        font-weight: 700;
    }

    .cm-theatre-modal-header .sub {
        font-size: 12.5px;
        color: var(--cm-text-dim);
        margin-top: 2px;
    }

    .cm-theatre-modal-close {
        background: none;
        border: none;
        color: var(--cm-text-dim);
        font-size: 18px;
        cursor: pointer;
    }

    .cm-theatre-modal-body {
        flex: 1 1 auto;
        overflow-y: auto;
        padding: 6px 0;
        color: #dadce1;
    }

    .cm-theatre-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 18px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        font-size: 13.5px;
    }

    .cm-theatre-row .name {
        font-weight: 600;
    }

    .cm-theatre-row .gross {
        color: var(--cm-good);
        font-weight: 600;
    }

    .cm-theatre-modal-footer {
        flex: 0 0 auto;
        padding: 12px 18px;
        border-top: 1px solid var(--cm-panel-border);
        font-size: 12.5px;
        color: var(--cm-text-dim);
        display: flex;
        justify-content: space-between;
    }

    .cm-empty-state {
        padding: 24px 18px;
        text-align: center;
        color: var(--cm-text-dim);
        font-size: 13px;
    }

    @media (max-width: 980px) {
        .cm-sidebar {
            width: 300px;
        }

        .cm-district-panel {
            width: 210px;
        }
    }

    @media (max-width: 760px) {
        .cm-body {
            flex-direction: column;
        }

        .cm-sidebar {
            width: 100%;
            height: 40%;
            border-right: none;
            border-bottom: 1px solid var(--cm-panel-border);
        }

        .cm-map-wrap {
            height: 60%;
        }

        .cm-district-panel {
            left: 16px;
            right: 16px;
            width: auto;
            top: 16px;
        }
    }
</style>
<script src="https://cdn.amcharts.com/lib/5/index.js"></script>
<script src="https://cdn.amcharts.com/lib/5/map.js"></script>
<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
<script src="https://cdn.amcharts.com/lib/5/geodata/indiaLow.js"></script>

<div class="content-wrapper">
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

                <div class="cm-card">
                    <div class="cm-card-title">GROSS COLLECTION (₹)</div>
                    <div class="cm-legend-bar"></div>
                    <div class="cm-legend-labels"><span>Low</span><span>High</span></div>
                </div>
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
</div><!-- /.content-wrapper -->

<script>
    (function () {
        "use strict";
        // ---- data injected from PHP (same query/permission logic as before) ---
        var THEATRES = <?php echo $theatresJson; ?>;
        var DISTRICTS = <?php echo $districtsJson; ?>;
        // const maxGross = Math.max(...DISTRICTS.map(d => d.gross));
        const topDistrict = DISTRICTS.reduce((max, d) =>
            d.gross > max.gross ? d : max
        ).district;
        console.log(topDistrict);

        var SUMMARY = <?php echo $summaryJson; ?>;
        var defaultDistrict = <?php echo json_encode($defaultDistrict); ?>;
        var root, chart, polygonSeries, clusteredSeries;
        var zooming = false;
        var districtsById = {};
        var theatresByDistrict = {};
        var selectedDistrict = topDistrict;

        // function inrCompact(n) {
        //     n = n || 0;
        //     if (n >= 10000000) return "₹" + (n / 10000000).toFixed(2) + " Cr";
        //     if (n >= 100000) return "₹" + (n / 100000).toFixed(2) + " L";
        //     // return inr(n);
        // }
        function normalizeName(n) {
            if (n === null || n === undefined) return "";
            return String(n).trim().toLowerCase();
        }
        function escapeHtml(s) {
            return String(s || "").replace(/[&<>"']/g, function (c) {
                return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
            });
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

        function formatGross(value) {
            value = Number(value) || 0;

            if (value >= 10000000) {
                return (value / 10000000).toFixed(2).replace(/\.00$/, '') + ' CR';
            }

            if (value >= 100000) {
                return (value / 100000).toFixed(2).replace(/\.00$/, '') + ' L';
            }
            return new Intl.NumberFormat('en-IN').format(value);
        }
        function renderSidebar() {
            var $list = $("#cmDistrictList").empty();
            DISTRICTS.forEach(function (d, i) {
                var gross = d.gross ? Number(d.gross) : 0;
                var color = DOT_COLORS[i % DOT_COLORS.length];
                var $row = $('<div class="cm-district-row" data-district="' + escapeHtml(d.district) + '">' +
                    '<span class="cm-name"><span class="cm-dot" style="background:' + color + '"></span>' + escapeHtml(d.district) + '</span>' +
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
            var markers = THEATRES.map(function (item) {
                var lon = item.geometry.coordinates[0];
                var lat = item.geometry.coordinates[1];
                return {
                    title: item.title,
                    district: item.district,
                    gross: item.gross,
                    lat: lat,
                    lon: lon,
                    tooltipHTML:
                        escapeHtml(item.title) +
                        escapeHtml(item.district) + "<br>" +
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
                    // geojson.features.forEach(function (f) {
                    //     var name = f.properties.DISTRICT || f.properties.district || "";
                    //     f.properties.tooltipHTML = name;
                    // });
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

            var pointSeries = chart.series.push(am5map.MapPointSeries.new(root, {}));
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

            pointSeries.data.setAll(markers);
            root._logo && root._logo.dispose();
        });
        function selectDistrictByName(name, zoomIn) {
            if (!name) return;
            var key = normalizeName(name);
            selectedDistrict = name;

            $(".cm-district-row").removeClass("active");
            $(".cm-district-row[data-district='" + escapeHtml(name) + "']").addClass("active");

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
                    $body.append('<div class="cm-theatre-row"><span class="name">' + escapeHtml(t.title) +
                        '</span><span class="gross">' + (t.gross) + '</span></div>');
                });
            }
            $("#cmModalTotalGross").text(d.gross);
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

        // ---- boot -----------------------------------------------------------
        $(function () {
            renderSidebar();
            sizeApp();
            $(window).on("resize", sizeApp);

            $("#cmPanelClose").on("click", function () { $("#cmDistrictPanel").removeClass("visible"); });
            $("#cmPanelViewTheatres").on("click", function () { if (selectedDistrict) openTheatreModal(selectedDistrict); });
            $("#cmModalClose").on("click", closeModal);
            $("#cmModalOverlay").on("click", function (e) { if (e.target.id === "cmModalOverlay") closeModal(); });

            // $("#cmZoomIn").on("click", function () { changeZoom(1); });
            // $("#cmZoomOut").on("click", function () { changeZoom(-1); });
            $("#cmHome").on("click", function () {
                if (chart) {
                    chart.goHome();
                }
            });
            $("#cmLocate").on("click", function () { if (selectedDistrict) selectDistrictByName(selectedDistrict, true); });

            // am5.ready(function () { initMap(); });
        });
    })();
</script>

<?php footer(); ?>