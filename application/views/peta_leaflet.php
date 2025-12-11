<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<style>
    /* Membuat container popup bawaan Leaflet menjadi transparan */
    .leaflet-popup-content-wrapper {
        background: transparent !important; /* Hilangkan warna putih bawaan */
        box-shadow: none !important;        /* Hilangkan bayangan bawaan */
        padding: 0 !important;
        border: none !important;
    }

    /* Menghilangkan margin pada konten popup */
    .leaflet-popup-content {
        margin: 0 !important;
        width: auto !important;
    }

    /* (Opsional) Menghilangkan panah kecil di bawah popup jika tidak diinginkan */
    .leaflet-popup-tip-container {
        display: none;
    }
</style>

<body>
<div class="content">  
    <div id="map" style="width: 100%; height: 530px; color:black;"></div>  
    </div>  
    <script>  
        var prov = new L.LayerGroup();
        var faskes = new L.LayerGroup();
        var sungai = new L.LayerGroup();
        var Provinsi = new L.LayerGroup();
        var Restoran = new L.LayerGroup();

        var map = L.map('map', {  
            center: [-6.4025, 106.7708], // Koordinat Tengah Sawangan, Depok
            zoom: 13,                    // Zoom level diperbesar (13 cukup untuk level kecamatan)
            zoomControl: false,
            layers:[]
        });  

        var GoogleMaps = new L.TileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', { opacity: 1.0,
            attribution: 'Latihan Web GIS'
        });

        var Esri_NatGeoWorldMap = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/NatGeo_World_Map/MapServer/tile/{z}/{y}/{x}',{ 
            attribution: 'Tiles &copy; Esri &mdash; National Geographic, Esri, DeLorme, NAVTEQ, UNEP-WCMC, USGS, NASA, ESA, METI, NRCAN, GEBCO, NOAA, iPC',
            maxZoom: 16 
        });

        var GoogleSatelliteHybrid= L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {  
            maxZoom: 22,  
            attribution: 'Latihan Web GIS'  
        }).addTo(map); 

        var GoogleRoads = new L.TileLayer('https://mt1.google.com/vt/lyrs=h&x={x}&y={y}&z={z}',{
            opacity: 1.0,
            attribution: 'Latihan Web GIS'
        });

        var baseLayers = { 'Google Maps': GoogleMaps,
                            'Esri NatGeoWorldMap': Esri_NatGeoWorldMap,
                            'Google Satellite Hybrid': GoogleSatelliteHybrid,
                            'Google Roads': GoogleRoads
                        };  

        var groupedOverlays = 
        { "Peta Dasar":
            {'Ibu Kota Provinsi' :prov, 
            'Jaringan sungai':sungai,
            'Provinsi':Provinsi,
            'Restoran Halal':Restoran 
            },
        "Peta Khusus":{'Fasilitas Kesehatan' :faskes}
        };

        L.control.groupedLayers(baseLayers, groupedOverlays).addTo(map);
        
        var osmUrl='https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}';  
        var osmAttrib='Map data &copy; OpenStreetMap contributors';  
        var osm2 = new L.TileLayer(osmUrl, {minZoom: 0, maxZoom: 13, attribution: osmAttrib });  
        var rect1 = {color: "#ff1100", weight: 3};  
        var rect2 = {color: "#0000AA", weight: 1, opacity:0, fillOpacity:0};  
        var miniMap = new L.Control.MiniMap(osm2, {toggleDisplay: true, position : "bottomright", 
        aimingRectOptions : rect1, shadowRectOptions: rect2}).addTo(map); 

        L.Control.geocoder({position :"topleft", collapsed:true}).addTo(map); 

        /* GPS enabled geolocation control set to follow the user's location */  
        var locateControl = L.control.locate({  
            position: "topleft",  
            drawCircle: true,  
            follow: true,  
            setView: true,  
            keepCurrentZoomLevel: true,  
            markerStyle: {  
                weight: 1,  
                opacity: 0.8,  
                fillOpacity: 0.8  
            },  
                circleStyle: {  
                weight: 1,  
                clickable: false  
                },  
                icon: "fa fa-location-arrow",  
                metric: false,  
                strings: {  
                    title: "My location",  
                    popup: "You are within {distance} {unit} from this point",  
                    outsideMapBoundsMsg: "You seem located outside the boundaries of the map"  
                    },  
            locateOptions: {  
            maxZoom: 18,  
            watch: true,  
            enableHighAccuracy: true,  
            maximumAge: 10000,  
            timeout: 10000  
            }  
        }).addTo(map); 


        var zoom_bar = new L.Control.ZoomBar({position: 'topleft'}).addTo(map); 
        
        L.control.coordinates({  
                    position:"bottomleft",  
                    decimals:2,  
                    decimalSeperator:",",  
                    labelTemplateLat:"Latitude: {y}",  
                    labelTemplateLng:"Longitude: {x}"  
         }).addTo(map); 
        /* scala */ 
        L.control.scale({metric: true, position: "bottomleft"}).addTo(map); 

        var north = L.control({position: "bottomleft"});  
            north.onAdd = function(map) {  
            var div = L.DomUtil.create("div", "info legend");  
            div.innerHTML = '<img src="<?=base_url()?>assets/arah-mata-angin.png"style=width:200px;>';  
            return div; }  
            north.addTo(map); 
        
        $.getJSON("<?=base_url()?>assets/provinsi_pt.geojson",function(data){
            var ratIcon = L.icon({
                iconUrl: '<?=base_url()?>assets/marker-1.png',
                iconSize: [12,10]
            });
            L.geoJson(data,{
                pointToLayer: function(feature,latlng){
                    var marker = L.marker(latlng,{icon: ratIcon});
                    marker.bindPopup(feature.properties.CITY_NAME);
                    return marker;
                }
            }).addTo(prov);
        });

        $.getJSON("<?=base_url()?>assets/puskesmas.geojson",function(data){
            var ratIcon = L.icon({
                iconUrl: '<?=base_url()?>assets/marker-2.png',
                iconSize: [12,10]
            });
            L.geoJson(data,{
                pointToLayer: function(feature,latlng){
                    var marker = L.marker(latlng,{icon: ratIcon});
                    marker.bindPopup(feature.properties.NAMOBJ);
                    return marker;
                }
            }).addTo(faskes);
        });

        $.getJSON("<?=base_url()?>assets/rsu.geojson",function(data){
            var ratIcon = L.icon({
                iconUrl: '<?=base_url()?>assets/marker-3.png',
                iconSize: [12,10]
            });
            L.geoJson(data,{
                pointToLayer: function(feature,latlng){
                    var marker = L.marker(latlng,{icon: ratIcon});
                    marker.bindPopup(feature.properties.NAMOBJ);
                    return marker;
                }
            }).addTo(faskes);
         });

        $.getJSON("<?=base_url()?>assets/poliklinik.geojson",function(data){
            var ratIcon = L.icon({
                iconUrl: '<?=base_url()?>assets/marker-4.png',
                iconSize: [12,10]
            });
            L.geoJson(data,{
                pointToLayer: function(feature,latlng){
                    var marker = L.marker(latlng,{icon: ratIcon});
                    marker.bindPopup(feature.properties.NAMOBJ);
                    return marker;
                }
            }).addTo(faskes);
         });
        
        $.getJSON("<?=base_url()?>assets/sungai.geojson",function(data){
            L.geoJson(data,{
                style: function(feature){
                    return {
                        color: "#0000FF",
                        weight: 2
                    };
                }
            }).addTo(sungai);   
         });

         $.getJSON("<?=base_url()?>/assets/provinsi_pg.geojson",function(kode){
            L.geoJson( kode, {
                style: function(feature){
                  var fillColor,
                    kode = feature.properties.kode;
                if ( kode > 21 ) fillColor = "#006837";
                else if (kode>20) fillColor="#fec44f"
                else if (kode>19) fillColor="#c2e699"
                else if (kode>18) fillColor="#fee0d2"
                else if (kode>17) fillColor="#756bb1"
                else if (kode>16) fillColor="#8c510a"
                else if (kode>15) fillColor="#01665e"
                else if (kode>14) fillColor="#e41a1c"
                else if (kode>13) fillColor="#636363"
                else if (kode>12) fillColor= "#762a83"
                else if (kode>11) fillColor="#1b7837"
                else if (kode>10) fillColor="#d53e4f"
                else if (kode>9) fillColor="#67001f"
                else if (kode>8) fillColor="#c994c7"
                else if (kode>7) fillColor="#fdbb84"
                else if (kode>6) fillColor="#dd1c77"
                else if (kode>5) fillColor="#3182bd"
                else if ( kode > 4 ) fillColor ="#f03b20"
                else if ( kode > 3 ) fillColor = "#31a354";
                else if ( kode > 2 ) fillColor = "#78c679";
                else if ( kode > 1 ) fillColor = "#c2e699";
                else if ( kode > 0 ) fillColor = "#ffffcc";
                else fillColor = "#f7f7f7"; // no data
                return { color: "#999", weight: 1, fillColor: fillColor, fillOpacity: .6 };
                },
                onEachFeature: function( feature, layer ){
                  layer.bindPopup(feature.properties.PROV)
                }
            }).addTo(Provinsi);
        });

        $.getJSON("<?=base_url()?>assets/Restoran.geojson", function(data){
        var ratIcon = L.icon({
            iconUrl: '<?=base_url()?>assets/marker-5.png',
            iconSize: [32, 32],
            iconAnchor: [16, 32],
            popupAnchor: [0, -32]
        });

        L.geoJson(data, {
            pointToLayer: function(feature, latlng) {
                var marker = L.marker(latlng, {icon: ratIcon});
                var kontenPopup = `
                    <div style="
                        font-family: 'Roboto', -apple-system, BlinkMacSystemFont, Arial, sans-serif;
                        width: 230px; /* Ukuran lebih kecil */
                        background: #ffffff;
                        border-radius: 12px; /* Radius sedikit disesuaikan */
                        overflow: hidden;
                        /* Bayangan lebih kuat untuk efek melayang tanpa background belakang */
                        box-shadow: 0 8px 24px rgba(0,0,0,0.3);
                        margin: 0;">

                        <div style="width: 100%; height: 130px; position: relative; background: #f0f0f0;">
                            <img src="${feature.properties.FOTO}"
                                style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                alt="Foto Lokasi">
                        </div>

                        <div style="padding: 10px 12px 12px 12px;">

                            <h2 style="
                                margin: 0 0 4px 0;
                                font-size: 16px; /* Font size sedikit diperkecil */
                                font-weight: 600;
                                color: #202124;
                                line-height: 1.3;">
                                ${feature.properties.NAMOBJ}
                            </h2>

                            <div style="font-size: 13px; color: #70757a; margin-bottom: 6px;">
                                <span>${feature.properties.RENTANG_HARGA}</span>
                            </div>

                            <div style="font-size: 13px; margin-bottom: 8px; display: flex; align-items: center;">
                                <span style="color: ${feature.properties.JAM_BUKA.toLowerCase().includes('tutup') ? '#d93025' : '#188038'}; font-weight: 500; margin-right: 4px;">
                                    ${feature.properties.JAM_BUKA.toLowerCase().includes('tutup') ? 'Tutup' : 'Buka'}
                                </span>
                                <span style="color: #70757a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                · ${feature.properties.JAM_BUKA}
                                </span>
                            </div>

                            <div style="
                                margin-top: 8px;
                                padding-top: 8px;
                                border-top: 1px solid #e8eaed;
                                font-size: 11px; /* Font size alamat diperkecil */
                                color: #70757a;
                                line-height: 1.4;">
                                📍 ${feature.properties.ALAMAT}
                            </div>

                        </div>
                    </div>
                `;

                marker.bindPopup(kontenPopup);
                return marker;
            }
            }).addTo(map);
         });
    </script> 
</body>     