<?php
// application/data/data_geojson.php

// Data Masjid Kubah Emas dalam format GeoJSON string
$masjid_data_json = '{
    "type": "FeatureCollection",
    "features": [
        {
            "type": "Feature",
            "properties": {
                "NAMOBJ": "Masjid Dian Al-Mahri (Kubah Emas)",
                "ALAMAT": "Jl. Raya Meruyung, Meruyung, Kec. Limo, Kota Depok, Jawa Barat",
                "FOTO": "https://upload.wikimedia.org/wikipedia/commons/thumb/6/67/Dian_Al_Mahri_Mosque.jpg/320px-Dian_Al_Mahri_Mosque.jpg"
            },
            "geometry": {
                "type": "Point",
                "coordinates": [106.770559, -6.383870] 
            }
        }
    ]
}';