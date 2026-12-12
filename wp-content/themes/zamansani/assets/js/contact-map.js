
document.addEventListener('DOMContentLoaded', function () {

    if (typeof L === 'undefined') {
        console.error('ZamanSani: Leaflet is not loaded.');
        return;
    }

    const mapElements = document.querySelectorAll(
        '#contact-maps .zs-map'
    );

    if (!mapElements.length) {
        console.warn('ZamanSani: Map elements not found.');
        return;
    }

    mapElements.forEach(function (element) {

        const lat = parseFloat(element.dataset.lat);
        const lng = parseFloat(element.dataset.lng);
        const title = element.dataset.title || 'زمان ثانی';

        if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
            console.error('Invalid coordinates:', element.id);
            return;
        }

        const map = L.map(element, {
            scrollWheelZoom: false,
            zoomControl: true
        }).setView([lat, lng], 15);

        L.tileLayer(
            'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }
        ).addTo(map);

        L.marker([lat, lng])
            .addTo(map)
            .bindPopup('<strong>' + title + '</strong>');

        setTimeout(function () {
            map.invalidateSize();
        }, 300);

    });

    console.log('ZamanSani: Maps initialized.');

});
