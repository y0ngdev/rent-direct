const loadLeaflet = async () => {
    const [leaflet] = await Promise.all([import('leaflet'), import('leaflet/dist/leaflet.css')]);

    return leaflet.default;
};

const createPin = (L, location, label, className = '') =>
    L.marker([location.latitude, location.longitude], {
        icon: L.divIcon({ className: `rd-pin ${className}`, iconSize: [22, 22] }),
        title: label,
        alt: label,
    });

const createMap = (L, element, campus) => {
    const map = L.map(element, { scrollWheelZoom: false }).setView([campus.latitude, campus.longitude], 14);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map);

    createPin(L, campus, 'FUTA campus', 'rd-pin-campus').bindTooltip('FUTA campus').addTo(map);

    return map;
};

// Popups are built from DOM nodes so listing titles are never parsed as HTML.
const createPopup = (marker) => {
    const popup = document.createElement('div');
    const link = document.createElement('a');
    const rent = document.createElement('div');

    link.href = marker.url;
    link.textContent = marker.title;
    rent.textContent = marker.rent;
    popup.append(link, rent);

    return popup;
};

document.addEventListener('alpine:init', () => {
    window.Alpine.data('listingMap', ({ campus, markers }) => {
        // Leaflet objects stay outside Alpine's reactive proxy.
        let L = null;
        let map = null;
        let layer = null;
        let latestMarkers = markers;

        return {
            async init() {
                L = await loadLeaflet();

                if (!this.$el.isConnected) {
                    return;
                }

                map = createMap(L, this.$el, campus);
                layer = L.layerGroup().addTo(map);
                this.show(latestMarkers);
            },

            show(nextMarkers) {
                latestMarkers = nextMarkers;

                if (!layer) {
                    return;
                }

                layer.clearLayers();
                latestMarkers.forEach((marker) => {
                    createPin(L, marker, marker.title).bindPopup(createPopup(marker)).addTo(layer);
                });

                const points = [campus, ...latestMarkers].map((point) => [point.latitude, point.longitude]);
                map.fitBounds(points, { padding: [32, 32], maxZoom: 15 });
            },

            destroy() {
                map?.remove();
                map = null;
                layer = null;
            },
        };
    });

    window.Alpine.data('locationPicker', ({ campus }) => {
        let L = null;
        let map = null;
        let pin = null;

        return {
            async init() {
                L = await loadLeaflet();

                if (!this.$el.isConnected) {
                    return;
                }

                map = createMap(L, this.$el, campus);
                map.on('click', ({ latlng }) => {
                    this.$wire.latitude = latlng.lat.toFixed(6);
                    this.$wire.longitude = latlng.lng.toFixed(6);
                });

                this.$watch('$wire.latitude', () => this.placePin());
                this.$watch('$wire.longitude', () => this.placePin());
                this.placePin();

                if (pin) {
                    map.setView(pin.getLatLng(), 15);
                }
            },

            placePin() {
                if (!map) {
                    return;
                }

                const latitude = Number.parseFloat(this.$wire.latitude);
                const longitude = Number.parseFloat(this.$wire.longitude);

                pin?.remove();
                pin = null;

                if (Number.isFinite(latitude) && Number.isFinite(longitude)) {
                    pin = createPin(L, { latitude, longitude }, 'Location of the home').addTo(map);
                }
            },

            destroy() {
                map?.remove();
                map = null;
                pin = null;
            },
        };
    });
});
