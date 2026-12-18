//Συντεταγμένες της βιβλιοθήκης [γεωγραφικό πλάτος, γεωγραφικό μήκος]
const libraryPosition = [40.63434789971081, 22.939306976112395];

//Δημιουργεί τον χάρτη στο div με id="map" και τον κεντράρει στην βιβλιοθήκη.
const map = L.map('map').setView(libraryPosition, 16);

//Φορτώνει τα "πλακίδια" του χάρτη από το OpenStreetMap
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {attribution: '&copy; OpenStreetMap contributors'}).addTo(map);

//Marker στη θεση της βιβλιοθήκης
L.marker(libraryPosition).addTo(map).bindPopup('Δημοτική Βιβλιοθήκη');

