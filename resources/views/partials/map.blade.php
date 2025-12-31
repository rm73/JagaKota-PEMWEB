@php
    $mapId = $id ?? 'map';
@endphp

@push('styles')
    <style>
        .cortex-map-container {
            width: 100%;
            height: 400px;
            border-radius: 8px;
        }
    </style>
@endpush

<div id="{{ $mapId }}" class="cortex-map-container"
    data-lat="{{ $lat ?? '-6.200000' }}"
    data-lng="{{ $lng ?? '106.816666' }}"
    data-zoom="{{ $zoom ?? 13 }}"
    data-readonly="{{ $readonly ?? false }}">
</div>

@push('scripts')
    <script>
        (function () {
            const mapId = "{{ $mapId }}";
            const el = document.getElementById(mapId);
            if (!el) return;
            
            const lat = parseFloat(el.dataset.lat) || -6.200000;
            const lng = parseFloat(el.dataset.lng) || 106.816666;
            const zoom = parseInt(el.dataset.zoom) || 13;
            // Get readonly attribute, default to false (0 or empty string will be false)
            const isReadonly = el.dataset.readonly === 'true' || el.dataset.readonly === '1';

            const map = L.map(mapId).setView([lat, lng], zoom);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors'
            }).addTo(map);

            const marker = L.marker([lat, lng], { draggable: false }).addTo(map);

            // Only allow changing location if NOT read-only
            if (!isReadonly) {
                map.on('click', function (e) {
                    marker.setLatLng(e.latlng);
                    const latInput = document.querySelector('input[name="latitude"]');
                    const lngInput = document.querySelector('input[name="longitude"]');
                    if (latInput) latInput.value = e.latlng.lat;
                    if (lngInput) lngInput.value = e.latlng.lng;
                });
            }
        })();
    </script>
@endpush