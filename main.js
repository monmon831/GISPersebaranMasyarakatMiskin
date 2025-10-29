import './style.css';
import { Map, View } from 'ol';
import TileLayer from 'ol/layer/Tile';
import VectorLayer from 'ol/layer/Vector';
import { fromLonLat } from 'ol/proj';
import OSM from 'ol/source/OSM';
import VectorSource from 'ol/source/Vector';
import GeoJSON from 'ol/format/GeoJSON';
import { Icon, Style } from 'ol/style';
import Overlay  from 'ol/Overlay.js';


//menampilkan polygon okura dengan data .json

const okura = new VectorLayer({
  source: new VectorSource({
    format: new GeoJSON(),
    url: 'data/map_output.json'
  })
});

// titik kos dan icon
const rumah = new VectorLayer({
  source: new VectorSource({
    format: new GeoJSON(),
    url: 'data/output_export.json'
  }),
  style: new Style({
    image: new Icon(({
      anchor: [0.5, 46],
      anchorXUnits: 'fraction',
      anchorYUnits: 'pixels',      
      src: 'icon/home.png',
      width: 32,
      height: 32
    }))
  })
});


//pop up
const container = document.getElementById('popup' );
const content_element = document. getElementById('popup-content');
const closer = document.getElementById('popup-closer');

//overlay pop up
const overlay = new Overlay({
  element: container,
  autoPan: {
    animation: {
      duration: 250,
    },
  },
});


// Layer untuk kabupaten Riau
const rumbai = new VectorLayer({
  background: '#1a2b39',
  source: new VectorSource({
    url: 'data/map_output.json',
    format: new GeoJSON(),
  }),
  style: {
    'fill-color': [
      'interpolate',
      ['linear'],
      ['get', 'FID'],
      1,
      '#ffff33',
      13,
      '#3358ff',
    ],
  },
});

const map = new Map({
  target: 'map',
  layers: [
    new TileLayer({
      source: new OSM()
    }), okura, rumah  // panggil variabel
  ],
  overlays: [overlay],
  view: new View({
    center: fromLonLat([101.506374, 0.599029]),
    zoom: 13,
  })
});

// Menambahkan overlay ke peta
map.addOverlay(overlay);

// JS untuk menampilkan popup saat diklik
// JS untuk menampilkan popup saat diklik
map.on('singleclick', function (evt) {
  const feature = map.forEachFeatureAtPixel(evt.pixel, function (feature) {
    return feature;
  });

  // Cek jika feature tidak ditemukan
  if (!feature) {
    overlay.setPosition(undefined);
    return;
  }

  // Mengambil koordinat dan konten untuk ditampilkan di popup
  const coordinate = evt.coordinate;
  const content = `
    <h3>Nama Kepala Keluarga: ${feature.get('Nama_Anggo')}</h3>`;
  content_element.innerHTML = content;
  overlay.setPosition(coordinate);
});



// Handler klik untuk menutup popup
closer.onclick = function () {
  overlay.setPosition(undefined);
  closer.blur();
  return false;
};



//popup agar tidak bentrok
// Membuat overlay untuk popup

//popup
const popup = new Overlay({
  element: document.getElementById('popup'),
  positioning: 'top-center',
  stopEvent: false,
  offset: [0, -15]
});

map.addOverlay(popup);

map.on('singleclick', function (evt) {
  const feature = map.forEachFeatureAtPixel(evt.pixel, function (feat) {
    return feat;
  });

  if (feature) {
    const coordinates = feature.getGeometry().getCoordinates();
    let content = `
      <h3>Informasi Masyarakat Miskin</h3>
      <p>Nama Kepala Keluarga: <strong>${feature.get('Nama_Anggo')}</strong></p>
    `;

    document.getElementById('popup-content').innerHTML = content;
    popup.setPosition(coordinates);
  } else {
    popup.setPosition(undefined);
  }
});


//highlight
const featureOverlay = new VectorLayer({
  source: new VectorSource(),
  map: map,
  style: {
    'stroke-color': 'rgba(255, 255, 255, 0.7)',
    'stroke-width': 2,
  },
});

let highlight;

const highlightFeature = function (pixel) {
  const feature = map.forEachFeatureAtPixel(pixel, function (feature) {
    return feature;
  });

  if (feature !== highlight) {
    if (highlight) {
      featureOverlay.getSource().removeFeature(highlight);
    }
    if (feature) {
      featureOverlay.getSource().addFeature(feature);
    }
    highlight = feature;
  }
};

const displayFeatureInfo = function (pixel) {
  const feature = map.forEachFeatureAtPixel(pixel, function (feat) {
    return feat;
  });

  const info = document.getElementById('info');
  if (feature) {
    info.innerHTML = feature.get('Nama_Anggo') || '&nbsp;';
  } else {
    info.innerHTML = '&nbsp;';
  }
};

//Event pergerakan pointer
map.on('pointermove', function (evt) {
  if (evt.dragging) {
    popup.setPosition(undefined);
    }
    const pixel = map.getEventPixel(evt.originalEvent)
    ;
    highlightFeature(pixel);
    displayFeatureInfo(pixel);
    });

//Kontrol visibilitas layer menggunakan checkbox
const polygonLayerCheckbox = document.getElementById('polygon');
const pointLayerCheckbox = document.getElementById('point');

polygonLayerCheckbox.addEventListener('change', function () {
  okura.setVisible(polygonLayerCheckbox.checked);
});

pointLayerCheckbox.addEventListener('change', function () {
  rumah.setVisible(pointLayerCheckbox.checked);
});


// Menambahkan overlay ke peta
map.addOverlay(overlay);

map.on('singleclick', function (evt) {
  const feature = map.forEachFeatureAtPixel(evt.pixel, function (feature) {
    return feature;
  });

  if (!feature) return;

  const coordinate = evt.coordinate;
  const Nama_Anggo = feature.get('Nama_Anggo'); // Get the name of the head of the family
  
  // Create popup content with the image
  const content = `<p>Nama Kepala Keluarga: ${Nama_Anggo}</p>` +
    `<img src="gambar/${Nama_Anggo}.jpg" 
         alt="${Nama_Anggo}" 
         onerror="this.onerror=null;this.src='gambar/default.jpg';" 
         style="width:100%; height:auto;">`;

  content_element.innerHTML = content;
  overlay.setPosition(coordinate);
});



// Handler klik untuk menutup popup
closer.onclick = function () {
  overlay.setPosition(undefined);
  closer.blur();
  return false;
};
