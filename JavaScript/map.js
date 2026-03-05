
const map = L.map("map").setView([52.3702, 4.8952], 15);


L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
  attribution: "&copy; OpenStreetMap contributors",
}).addTo(map);


const baseLat = 52.3702;
const baseLng = 4.8952;


function randomOffset() {
  return (Math.random() - 0.5) / 200;
}


for (let i = 1; i <= 5; i++) {
  const lat = baseLat + randomOffset();
  const lng = baseLng + randomOffset();
  L.marker([lat, lng])
    .addTo(map)
    .bindPopup(`Luxora Bioscoop ${i}`);
}
