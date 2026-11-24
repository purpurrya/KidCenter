export const initialZoom = 15.7;
export const venueMapBounds = [
    [131.75, 43.02],
    [132.16, 43.4],
];

const mapAssetRoot = '/maps/vladivostok-v1';

export function createBrandMapStyle() {
    const roadWidth = ['interpolate', ['linear'], ['zoom'], 10, 1, 14, 3, 17, 12, 20, 28];
    const label = ['coalesce', ['get', 'name:ru'], ['get', 'name']];
    return {
        version: 8,
        name: 'Балаганчик — сливочный, бирюза, золото',
        glyphs: `${globalThis.location.origin}${mapAssetRoot}/fonts/{fontstack}/{range}.pbf`,
        sources: {
            openmaptiles: {
                type: 'vector',
                tiles: [`${globalThis.location.origin}${mapAssetRoot}/tiles/{z}/{x}/{y}.pbf`],
                minzoom: 10,
                maxzoom: 14,
                bounds: venueMapBounds.flat(),
                attribution:
                    '<a href="https://openfreemap.org/" target="_blank">OpenFreeMap</a> · <a href="https://openmaptiles.org/" target="_blank">OpenMapTiles</a> · © <a href="https://www.openstreetmap.org/copyright" target="_blank">OpenStreetMap contributors</a>',
            },
        },
        layers: [
            {
                id: 'background',
                type: 'background',
                paint: { 'background-color': '#f6e9d3' },
            },
            {
                id: 'landcover',
                type: 'fill',
                source: 'openmaptiles',
                'source-layer': 'landcover',
                paint: { 'fill-color': '#e4e4ca', 'fill-opacity': 0.65 },
            },
            {
                id: 'parks',
                type: 'fill',
                source: 'openmaptiles',
                'source-layer': 'park',
                paint: { 'fill-color': '#cfdcc5', 'fill-opacity': 0.8 },
            },
            {
                id: 'landuse',
                type: 'fill',
                source: 'openmaptiles',
                'source-layer': 'landuse',
                paint: {
                    'fill-color': [
                        'match',
                        ['get', 'class'],
                        'residential',
                        '#efdfc3',
                        'industrial',
                        '#e5d8bf',
                        'commercial',
                        '#ebdbc0',
                        '#ede4ce',
                    ],
                    'fill-opacity': 0.6,
                },
            },
            {
                id: 'water',
                type: 'fill',
                source: 'openmaptiles',
                'source-layer': 'water',
                paint: { 'fill-color': '#add6cc' },
            },
            {
                id: 'waterways',
                type: 'line',
                source: 'openmaptiles',
                'source-layer': 'waterway',
                paint: {
                    'line-color': '#9ecfc2',
                    'line-width': ['interpolate', ['linear'], ['zoom'], 12, 1, 17, 4],
                },
            },
            {
                id: 'road-casing',
                type: 'line',
                source: 'openmaptiles',
                'source-layer': 'transportation',
                filter: ['!=', ['get', 'class'], 'rail'],
                layout: { 'line-cap': 'round', 'line-join': 'round' },
                paint: {
                    'line-color': '#d8c7aa',
                    'line-width': ['interpolate', ['linear'], ['zoom'], 10, 2, 14, 5, 17, 15, 20, 32],
                },
            },
            {
                id: 'roads',
                type: 'line',
                source: 'openmaptiles',
                'source-layer': 'transportation',
                filter: ['!=', ['get', 'class'], 'rail'],
                layout: { 'line-cap': 'round', 'line-join': 'round' },
                paint: { 'line-color': '#fff8eb', 'line-width': roadWidth },
            },
            {
                id: 'main-roads',
                type: 'line',
                source: 'openmaptiles',
                'source-layer': 'transportation',
                filter: ['in', ['get', 'class'], ['literal', ['motorway', 'trunk', 'primary']]],
                layout: { 'line-cap': 'round', 'line-join': 'round' },
                paint: { 'line-color': '#ecb023', 'line-width': roadWidth },
            },
            {
                id: 'railway',
                type: 'line',
                source: 'openmaptiles',
                'source-layer': 'transportation',
                filter: ['==', ['get', 'class'], 'rail'],
                paint: {
                    'line-color': '#b1a28e',
                    'line-width': 1.5,
                    'line-dasharray': [2, 3],
                },
            },
            {
                id: 'buildings',
                type: 'fill',
                source: 'openmaptiles',
                'source-layer': 'building',
                minzoom: 13,
                paint: {
                    'fill-color': '#ddc58f',
                    'fill-outline-color': '#c8ad72',
                    'fill-opacity': 0.85,
                },
            },
            {
                id: 'road-names',
                type: 'symbol',
                source: 'openmaptiles',
                'source-layer': 'transportation_name',
                minzoom: 13,
                layout: {
                    'symbol-placement': 'line',
                    'text-field': label,
                    'text-font': ['Noto Sans Regular'],
                    'text-size': 12,
                    'text-max-angle': 30,
                },
                paint: {
                    'text-color': '#6c6252',
                    'text-halo-color': '#fff8eb',
                    'text-halo-width': 2,
                },
            },
            {
                id: 'places',
                type: 'symbol',
                source: 'openmaptiles',
                'source-layer': 'place',
                layout: {
                    'text-field': label,
                    'text-font': ['Noto Sans Regular'],
                    'text-size': ['interpolate', ['linear'], ['zoom'], 10, 11, 15, 15],
                },
                paint: {
                    'text-color': '#6c6252',
                    'text-halo-color': '#fff8eb',
                    'text-halo-width': 2,
                },
            },
        ],
    };
}
