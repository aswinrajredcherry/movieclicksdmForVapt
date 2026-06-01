<?php
// include("template.php");
include("../includes/config.php");
include("../includes/functions.php");
include("../includes/MysqliDb.php");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Leaflet GeoJSON Example</title>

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
<?php
// if ($_COOKIE['movieid']) {
//     $lcobj->where("mm_id", $_COOKIE['movieid']);

// }

?>

<body>
    <div id="map"></div>
    <script>
        // Create map
        const map = L.map('map');
        const bounds = [
            [9.9312, 76.2673],
            [9.9667, 76.2425],
        ];
        map.fitBounds(bounds);
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        // L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        //     attribution: '&copy; OpenStreetMap & CARTO'
        // }).addTo(map);
        // L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        //     attribution: '&copy; Esri'
        // }).addTo(map);
        // Sample GeoJSON
        const geojsonData = {
            "type": "Featurecollection",
            "features": [
                {

                    "type": "Feature",
                    "geometry": {
                        "type": "Point",
                        "coordinates": [76.2673, 9.9312]
                    },
                    "properties": {
                        "name": "Kochi"
                    }
                },
                {
                    "type": "Feature",
                    "geometry": {
                        "type": "Point",
                        "coordinates": [76.2425, 9.9667]
                    },
                    "properties": {
                        "name": "kollam"
                    }
                }
            ]
        };

        // Add GeoJSON layer
        L.geoJSON(geojsonData).addTo(map);
    </script>

</body>

</html>