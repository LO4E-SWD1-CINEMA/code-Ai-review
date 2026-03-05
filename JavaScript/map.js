
export class MapView {
  constructor(options = {}) {
    this.containerId = options.containerId || 'map';
    this.baseLat = options.baseLat || 52.3702;
    this.baseLng = options.baseLng || 4.8952;
    this.markers = options.markers || 5;
    this.init();
  }

  init() {
    if (typeof L === 'undefined') return;
    this.map = L.map(this.containerId).setView([this.baseLat, this.baseLng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors',
    }).addTo(this.map);

    for (let i = 1; i <= this.markers; i++) {
      const lat = this.baseLat + this.randomOffset();
      const lng = this.baseLng + this.randomOffset();
      L.marker([lat, lng]).addTo(this.map).bindPopup(`Luxora Bioscoop ${i}`);
    }
  }

  randomOffset() {
    return (Math.random() - 0.5) / 200;
  }
}


document.addEventListener('DOMContentLoaded', () => {
  if (document.getElementById('map')) new MapView();
});

export default MapView;
