@extends('layouts.app')

@section('title', 'خريطة البلاغات - صوتك يوصل')

@section('content')
    <div class="h-screen pt-16 flex flex-col">
        <!-- Map Header -->
        <div class="bg-white border-b border-gray-200 px-4 py-3 shadow-sm z-10 flex justify-between items-center">
            <div>
                <h1 class="text-lg font-bold text-gray-800">خريطة بلاغات محافظة البحيرة</h1>
                <p class="text-xs text-gray-500">عرض حي لجميع البلاغات المعتمدة في المحافظة</p>
            </div>
            <a href="{{ route('requests.create') }}" class="btn-primary text-sm px-4 py-2">
                سجل بلاغ جديد
            </a>
        </div>

        <!-- Map Container -->
        <div id="map" class="flex-1 w-full bg-gray-100 z-0"></div>
    </div>

    <!-- Leaflet Configuration -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.heat/0.2.0/leaflet-heat.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Center on Beheira Governorate (Damanhour)
            const beheiraCoords = [31.036, 30.468]; // Damanhour

            // Initialize Map
            var map = L.map('map', {
                center: beheiraCoords,
                zoom: 10,
                minZoom: 8
            });

            // Add Standard OpenStreetMap Tile Layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19
            }).addTo(map);

            // Heatmap Data
            var heatData = @json($heatmapData);

            if (heatData.length > 0) {
                // Add Heatmap Layer
                var heat = L.heatLayer(heatData, {
                    radius: 30,
                    blur: 20,
                    maxZoom: 15,
                    gradient: { 0.4: 'blue', 0.65: 'lime', 1: 'red' }
                }).addTo(map);

                // Add Individual Markers for better interactivity
                heatData.forEach(function (point) {
                    L.circleMarker(point, {
                        radius: 5,
                        fillColor: "#ff7800",
                        color: "#000",
                        weight: 1,
                        opacity: 1,
                        fillOpacity: 0.8
                    }).addTo(map);
                });
            } else {
                // If no data, show a marker at center saying "No reports yet"
                L.popup()
                    .setLatLng(beheiraCoords)
                    .setContent('<div class="text-center p-2">لا توجد بلاغات نشطة حالياً في البحيرة</div>')
                    .openOn(map);
            }
        });
    </script>
@endsection