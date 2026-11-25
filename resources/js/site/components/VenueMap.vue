<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { createBrandMapStyle, initialZoom, venueMapBounds } from '../maps/balaganchik-style';
import 'maplibre-gl/dist/maplibre-gl.css';
import workerUrl from 'maplibre-gl/dist/maplibre-gl-worker.mjs?url';

const site = computed(() => usePage().props.layout.site);
const venueCoordinates = site.value.coordinates ?? [131.951206, 43.212514];
const [[west, south], [east, north]] = venueMapBounds;
const [longitude, latitude] = venueCoordinates;
const withinCoverage = longitude >= west && longitude <= east && latitude >= south && latitude <= north;
const venueZoom = site.value.mapZoom ?? initialZoom;
const root = ref(null);
const host = ref(null);
const state = ref('waiting');
const zoom = ref(venueZoom.toFixed(1));
let map, observer, resizeObserver, timer;
let disposed = false;
let generation = 0;

function camera() {
    const desktop = window.matchMedia('(min-width: 768px)').matches;
    return {
        center: venueCoordinates,
        zoom: venueZoom,
        bearing: 0,
        pitch: 0,
        padding: {
            left: desktop ? Math.round(host.value.clientWidth * 0.43) : 20,
            right: 20,
            top: 40,
            bottom: 40,
        },
    };
}
function recenter() {
    if (map)
        map.flyTo({
            ...camera(),
            duration: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 700,
        });
}
async function initialize() {
    const current = ++generation;
    clearTimeout(timer);
    map?.remove();
    map = undefined;
    state.value = 'loading';
    try {
        const maplibregl = await import('maplibre-gl');
        maplibregl.setWorkerUrl(workerUrl);
        maplibregl.setWorkerCount(2);
        if (disposed || current !== generation || !host.value) return;
        map = new maplibregl.Map({
            container: host.value,
            style: createBrandMapStyle(),
            ...camera(),
            minZoom: 10,
            maxZoom: 19,
            maxBounds: venueMapBounds,
            renderWorldCopies: false,
            cooperativeGestures: true,
            attributionControl: false,
            locale: {
                'NavigationControl.ZoomIn': 'Приблизить',
                'NavigationControl.ZoomOut': 'Отдалить',
                'NavigationControl.ResetBearing': 'Повернуть на север',
                'Popup.Close': 'Закрыть информацию',
                'CooperativeGesturesHandler.WindowsHelpText': 'Для изменения масштаба удерживайте Ctrl',
                'CooperativeGesturesHandler.MacHelpText': 'Для изменения масштаба удерживайте ⌘',
                'CooperativeGesturesHandler.MobileHelpText': 'Перемещайте карту двумя пальцами',
            },
        });
        map.jumpTo(camera());
        map.addControl(new maplibregl.NavigationControl({ visualizePitch: false }), 'top-right');
        map.on('zoomend', () => {
            zoom.value = map.getZoom().toFixed(1);
        });
        const markerButton = document.createElement('button');
        markerButton.type = 'button';
        markerButton.className = 'venue-map__marker';
        const icon = document.createElement('img');
        icon.src = '/images/map-marker.svg';
        icon.alt = '';
        icon.width = icon.height = 48;
        markerButton.append(icon);
        const content = document.createElement('div');
        const title = document.createElement('strong');
        title.textContent = site.value.name;
        const address = document.createElement('p');
        address.textContent = [site.value.address, site.value.venue, site.value.floor].filter(Boolean).join(' · ');
        const hours = document.createElement('p');
        hours.textContent = [site.value.workingDays, site.value.workingHours].filter(Boolean).join(', ');
        content.append(title, address, hours);
        new maplibregl.Marker({ element: markerButton, anchor: 'center' })
            .setLngLat(venueCoordinates)
            .setPopup(new maplibregl.Popup({ offset: 30, maxWidth: '260px' }).setDOMContent(content))
            .addTo(map);
        markerButton.setAttribute('aria-label', `${site.value.name} — показать адрес и режим работы`);
        function markReady() {
            if (current !== generation || !map || state.value === 'ready') return;
            if (map.queryRenderedFeatures().length > 0) {
                state.value = 'ready';
                clearTimeout(timer);
            }
        }
        map.on('load', markReady);
        map.on('idle', markReady);
        map.on('error', () => {
            if (current === generation && state.value !== 'ready') state.value = 'error';
        });
        timer = setTimeout(() => {
            if (current === generation && state.value !== 'ready') state.value = 'error';
        }, 20000);
    } catch {
        if (!disposed && current === generation) state.value = 'error';
    }
}
onMounted(() => {
    if (!withinCoverage) {
        state.value = 'outside-coverage';
        return;
    }
    resizeObserver = new ResizeObserver(() => {
        if (map) {
            map.resize();
            map.setPadding(camera().padding);
        }
    });
    resizeObserver.observe(root.value);
    observer = new IntersectionObserver(
        ([entry]) => {
            if (entry.isIntersecting) {
                observer.disconnect();
                initialize();
            }
        },
        { rootMargin: '300px' },
    );
    observer.observe(root.value);
});
onBeforeUnmount(() => {
    disposed = true;
    generation++;
    clearTimeout(timer);
    observer?.disconnect();
    resizeObserver?.disconnect();
    map?.remove();
});
</script>

<template>
    <div
        ref="root"
        class="contacts__map venue-map"
        :data-map-state="state"
        :data-map-zoom="zoom"
        role="region"
        :aria-busy="state === 'waiting' || state === 'loading'"
        :aria-label="`Интерактивная карта: ${site.name}, ${site.address}`"
    >
        <div v-if="state === 'waiting' || state === 'loading'" class="venue-map__skeleton" aria-hidden="true"></div>
        <div ref="host" class="venue-map__canvas"></div>
        <button v-if="state === 'ready'" class="venue-map__recenter" type="button" @click="recenter">К центру</button>
        <details v-if="state === 'ready'" class="venue-map__attribution">
            <summary aria-label="Источники карты" title="Источники карты">
                <svg viewBox="0 0 16 16" width="16" height="16" fill="currentColor" aria-hidden="true">
                    <circle cx="8" cy="4" r="1.25" />
                    <rect x="7" y="6.5" width="2" height="6.5" rx="1" />
                </svg>
            </summary>
            <div class="venue-map__attribution-links">
                <a href="https://openfreemap.org/" target="_blank" rel="noopener noreferrer">OpenFreeMap</a> ·
                <a href="https://openmaptiles.org/" target="_blank" rel="noopener noreferrer">OpenMapTiles</a> · ©
                <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer"
                    >OpenStreetMap contributors</a
                >
            </div>
        </details>
        <div v-if="state === 'outside-coverage'" class="venue-map__status venue-map__status--error" role="status">
            <p>Этот адрес за пределами локальной карты.</p>
            <a v-if="site.routeUrl" :href="site.routeUrl" target="_blank" rel="noopener noreferrer">Построить маршрут</a>
        </div>
        <div v-if="state === 'error'" class="venue-map__status venue-map__status--error" role="status">
            <p>Не удалось загрузить карту. Проверьте соединение.</p>
            <button type="button" @click="initialize">Повторить</button>
        </div>
    </div>
</template>
