@push('styles')
    <style>
        #map-multi {
            width: 100%;
            height: 400px;
            border-radius: 12px;
            z-index: 1;
        }
    </style>
@endpush

<div id="map-multi"></div>

@push('scripts')
    <script>
        (function () {
            const reports = @json($reports->items()); // Get items from paginator

            // Default center (Jakarta/Monas)
            const defaultLat = -6.175392;
            const defaultLng = 106.827153;

            const map = L.map('map-multi').setView([defaultLat, defaultLng], 12);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors'
            }).addTo(map);

            const markers = [];

            reports.forEach(report => {
                if (report.latitude && report.longitude) {
                    const lat = parseFloat(report.latitude);
                    const lng = parseFloat(report.longitude);

                    if (!isNaN(lat) && !isNaN(lng)) {
                        const marker = L.marker([lat, lng]).addTo(map);

                        const popupContent = `
                                <div style="min-width: 150px;">
                                    <strong>${report.title}</strong><br>
                                    <small>${report.location}</small><br>
                                    <a href="/laporan/${report.id}" class="btn btn-sm btn-success mt-2 text-white">Lihat Detail</a>
                                </div>
                            `;

                        marker.bindPopup(popupContent);
                        markers.push(marker);
                    }
                }
            });

            // If markers exist, fit bounds to show all of them
            if (markers.length > 0) {
                const group = new L.featureGroup(markers);
                map.fitBounds(group.getBounds().pad(0.1));
            }
        })();
    </script>
@endpush