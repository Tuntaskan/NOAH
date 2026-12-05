<iframe src="https://www.google.com/maps?q=-6.189053,106.840019&output=embed"
        width="600" height="450" style="border:0" loading="lazy"></iframe>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<div id="map" style="height: 400px;"></div>
<script>
  var map = L.map('map').setView([-6.189053,106.840019], 15);
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 19}).addTo(map);
  L.marker([-6.189053,106.840019]).addTo(map).bindPopup('Taman ismail marzuki').openPopup();
</script>

https://maps.app.goo.gl/crQZd1sLDXxY3UWY8