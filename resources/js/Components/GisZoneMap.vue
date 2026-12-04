<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import {
    MapPin,
    Navigation,
    Layers,
    Truck,
    AlertTriangle,
    CheckCircle2,
    Crosshair,
    LocateFixed,
    Maximize2,
    BadgePercent,
} from 'lucide-vue-next';

const props = defineProps({
    shippingConfig: {
        type: Object,
        required: true,
    },
    materialTotal: {
        type: Number,
        default: 0,
    },
    initialLat: {
        type: [Number, String, null],
        default: null,
    },
    initialLng: {
        type: [Number, String, null],
        default: null,
    },
    initialFleet: {
        type: String,
        default: 'pickup',
    },
    compact: {
        type: Boolean,
        default: false,
    },
    showFleetSelector: {
        type: Boolean,
        default: true,
    },
});

const emit = defineEmits(['update:location', 'update:fleet']);

const mapContainer = ref(null);
const selectedDistrictSlug = ref('');
const selectedFleet = ref(props.initialFleet === 'engkel' ? 'engkel' : 'pickup');
const selectedPoint = ref(
    props.initialLat !== null && props.initialLng !== null
        ? { lat: Number(props.initialLat), lng: Number(props.initialLng), label: 'Titik Pengiriman Terpilih' }
        : null
);
const gpsError = ref('');
const isLocating = ref(false);

const visibleZones = ref({
    zona_1: true,
    zona_2: true,
    zona_3: true,
});

let map = null;
let storeMarker = null;
let deliveryMarker = null;
let routePolyline = null;
const zonePolygonLayers = {};
const districtMarkers = [];

const storeLatLng = computed(() => [
    Number(props.shippingConfig?.store_coords?.lat ?? -5.385),
    Number(props.shippingConfig?.store_coords?.lng ?? 105.285),
]);

const roadFactor = computed(() => Number(props.shippingConfig?.road_factor ?? 1.25));
const maxDistanceKm = computed(() => Number(props.shippingConfig?.max_order_distance_km ?? 25));

const haversineKm = (lat1, lng1, lat2, lng2) => {
    const R = 6371.0;
    const toRad = (deg) => (deg * Math.PI) / 180;
    const dLat = toRad(lat2 - lat1);
    const dLng = toRad(lng2 - lng1);
    const a =
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) * Math.sin(dLng / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c;
};

const calculateShippingForPoint = (lat, lng, label = '') => {
    const [sLat, sLng] = storeLatLng.value;
    const straightKm = haversineKm(sLat, sLng, lat, lng);
    const distanceKm = Math.round(Math.max(0.5, straightKm * roadFactor.value) * 10) / 10;
    const billableKm = Math.max(1, Math.ceil(distanceKm));
    const isWithinLimit = distanceKm <= maxDistanceKm.value;

    if (!isWithinLimit) {
        return {
            lat: Number(lat.toFixed(7)),
            lng: Number(lng.toFixed(7)),
            label,
            distance_km: distanceKm,
            billable_km: billableKm,
            zone_code: 'out_of_range',
            zone_name: 'Di Luar Jangkauan',
            zone_label: 'Melebihi Batas Maksimal Layanan',
            fleet: selectedFleet.value,
            rate_per_km: null,
            base_shipping_cost: null,
            shipping_cost: null,
            is_free_shipping: false,
            free_shipping_min_total: null,
            is_within_limit: false,
            max_order_distance_km: maxDistanceKm.value,
            limit_message: `Jarak tujuan (${distanceKm} km) melebihi batas maksimal jangkauan pemesanan online (${maxDistanceKm.value} km dari gudang).`,
        };
    }

    const zones = props.shippingConfig?.zones || [];
    let matchedZone = zones[zones.length - 1] || {
        code: 'zona_3',
        name: 'Zona 3',
        label: 'Penyangga Terluar',
        rate_per_km_pickup: 9500,
        rate_per_km_engkel: 14500,
        min_fee_pickup: 120000,
        min_fee_engkel: 185000,
        free_shipping_min_total: 4000000,
    };

    for (const z of zones) {
        if (distanceKm <= Number(z.max_km)) {
            matchedZone = z;
            break;
        }
    }

    const ratePerKm =
        selectedFleet.value === 'engkel'
            ? Number(matchedZone.rate_per_km_engkel)
            : Number(matchedZone.rate_per_km_pickup);
    const minFee =
        selectedFleet.value === 'engkel'
            ? Number(matchedZone.min_fee_engkel)
            : Number(matchedZone.min_fee_pickup);

    const baseCost = Math.max(minFee, billableKm * ratePerKm);
    const freeMin = Number(matchedZone.free_shipping_min_total);
    const isFreeShipping = props.materialTotal > 0 && props.materialTotal >= freeMin;

    return {
        lat: Number(lat.toFixed(7)),
        lng: Number(lng.toFixed(7)),
        label,
        distance_km: distanceKm,
        billable_km: billableKm,
        zone_code: matchedZone.code,
        zone_name: matchedZone.name,
        zone_label: matchedZone.label,
        fleet: selectedFleet.value,
        rate_per_km: ratePerKm,
        base_shipping_cost: baseCost,
        shipping_cost: isFreeShipping ? 0 : baseCost,
        is_free_shipping: isFreeShipping,
        free_shipping_min_total: freeMin,
        is_within_limit: true,
        max_order_distance_km: maxDistanceKm.value,
        limit_message: null,
    };
};

const calculatedResult = computed(() => {
    if (!selectedPoint.value) return null;
    return calculateShippingForPoint(
        selectedPoint.value.lat,
        selectedPoint.value.lng,
        selectedPoint.value.label || ''
    );
});

watch(
    calculatedResult,
    (val) => {
        emit('update:location', val);
    },
    { immediate: true }
);

watch(selectedFleet, (val) => {
    emit('update:fleet', val);
});

const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(val || 0);
};

const renderDeliverySelectionOnMap = () => {
    if (!map) return;

    if (deliveryMarker) {
        map.removeLayer(deliveryMarker);
        deliveryMarker = null;
    }
    if (routePolyline) {
        map.removeLayer(routePolyline);
        routePolyline = null;
    }

    const res = calculatedResult.value;
    if (!res) return;

    const lineColor = res.is_within_limit ? '#0F172A' : '#DC2626';
    const pinBg = res.is_within_limit ? '#D9531E' : '#DC2626';

    routePolyline = L.polyline([storeLatLng.value, [res.lat, res.lng]], {
        color: lineColor,
        weight: 3,
        dashArray: '8, 6',
        opacity: 0.9,
    }).addTo(map);

    const tooltipLabel = res.is_within_limit
        ? `<b>${res.distance_km} km</b> · ${res.zone_name} · ${res.is_free_shipping ? 'Gratis Ongkir' : formatRupiah(res.shipping_cost)}`
        : `<b>${res.distance_km} km</b> · Di Luar Batas Maksimal (${maxDistanceKm.value} km)`;

    routePolyline.bindTooltip(tooltipLabel, { permanent: true, direction: 'center', className: 'gis-distance-pill' });

    const pinIcon = L.divIcon({
        className: 'custom-delivery-pin',
        html: `
            <div style="display:flex;align-items:center;justify-content:center;width:32px;height:32px;background:${pinBg};color:#fff;border-radius:9999px;border:2.5px solid #fff;box-shadow:0 6px 14px rgba(15,23,42,0.3);">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
        `,
        iconSize: [32, 32],
        iconAnchor: [16, 16],
    });

    deliveryMarker = L.marker([res.lat, res.lng], { icon: pinIcon }).addTo(map);

    const bounds = L.latLngBounds([storeLatLng.value, [res.lat, res.lng]]);
    map.fitBounds(bounds, { padding: [50, 50], maxZoom: 13, animate: true });
};

const selectCoordinates = (lat, lng, label = 'Titik Lokasi Pilihan') => {
    gpsError.value = '';
    selectedPoint.value = { lat, lng, label };
    renderDeliverySelectionOnMap();
};

const onDistrictChange = () => {
    if (!selectedDistrictSlug.value) return;
    const found = (props.shippingConfig?.districts || []).find(
        (d) => d.slug === selectedDistrictSlug.value
    );
    if (found) {
        selectCoordinates(Number(found.lat), Number(found.lng), found.name);
    }
};

const useCurrentLocation = () => {
    gpsError.value = '';
    if (!navigator.geolocation) {
        gpsError.value = 'Browser Anda tidak mendukung deteksi lokasi GPS.';
        return;
    }
    isLocating.value = true;
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            isLocating.value = false;
            selectedDistrictSlug.value = '';
            selectCoordinates(pos.coords.latitude, pos.coords.longitude, 'Lokasi GPS Perangkat Anda');
        },
        () => {
            isLocating.value = false;
            gpsError.value = 'Gagal membaca lokasi GPS. Silakan klik langsung pada peta atau pilih wilayah.';
        },
        { enableHighAccuracy: true, timeout: 8000 }
    );
};

const toggleZoneLayer = (zoneCode) => {
    visibleZones.value[zoneCode] = !visibleZones.value[zoneCode];
    const layer = zonePolygonLayers[zoneCode];
    if (!map || !layer) return;
    if (visibleZones.value[zoneCode]) {
        layer.addTo(map);
    } else {
        map.removeLayer(layer);
    }
};

const focusStore = () => {
    if (!map) return;
    map.setView(storeLatLng.value, 13, { animate: true });
    if (storeMarker) storeMarker.openPopup();
};

const fitAllCoverage = () => {
    if (!map) return;
    const outerLayer = zonePolygonLayers.zona_3 || zonePolygonLayers.zona_2;
    if (outerLayer) {
        map.fitBounds(outerLayer.getBounds(), { padding: [25, 25], animate: true });
    }
};

const initMap = () => {
    if (!mapContainer.value) return;

    map = L.map(mapContainer.value, {
        center: storeLatLng.value,
        zoom: 11,
        zoomControl: true,
        scrollWheelZoom: true,
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors | Web GIS Jarak Per Km MATERIALKU',
    }).addTo(map);

    // Gambar poligon zona wilayah per km (dari terluar ke terdalam agar klik/hover tetap rapi)
    const zonesOrdered = [...(props.shippingConfig?.zones || [])].reverse();
    zonesOrdered.forEach((zone) => {
        if (!zone.polygon || zone.polygon.length === 0) return;
        const poly = L.polygon(zone.polygon, {
            color: zone.color,
            fillColor: zone.color,
            fillOpacity: zone.code === 'zona_1' ? 0.16 : zone.code === 'zona_2' ? 0.10 : 0.06,
            weight: 2,
            dashArray: zone.code === 'zona_3' ? '6, 6' : null,
        }).addTo(map);

        poly.bindTooltip(
            `<b>${zone.name} (${zone.min_km}–${zone.max_km} km)</b><br>${zone.label}<br>Pickup: ${formatRupiah(zone.rate_per_km_pickup)}/km`,
            { sticky: true }
        );

        zonePolygonLayers[zone.code] = poly;
    });

    // Pin Pusat Gudang & Toko
    const storeIcon = L.divIcon({
        className: 'custom-store-pin',
        html: `
            <div style="display:flex;align-items:center;justify-content:center;width:38px;height:38px;background:#0F172A;color:#fff;border-radius:10px;border:2.5px solid #fff;box-shadow:0 8px 18px rgba(15,23,42,0.35);">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#F97316" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/></svg>
            </div>
        `,
        iconSize: [38, 38],
        iconAnchor: [19, 19],
        popupAnchor: [0, -18],
    });

    storeMarker = L.marker(storeLatLng.value, { icon: storeIcon }).addTo(map);
    storeMarker.bindPopup(
        `<div style="font-size:12px;line-height:1.4;min-width:190px;">
            <strong style="color:#0F172A;">Gudang Pusat MATERIALKU</strong><br>
            <span style="color:#475569;">Titik nol perhitungan jarak & ongkir per km.<br>Batas layanan online: maks. <b>${maxDistanceKm.value} km</b>.</span>
        </div>`
    );

    // Titik-titik wilayah kecamatan interaktif
    (props.shippingConfig?.districts || []).forEach((dist) => {
        const dotColor = dist.is_within_limit ? '#0F172A' : '#DC2626';
        const marker = L.circleMarker([dist.lat, dist.lng], {
            radius: 5,
            color: '#FFFFFF',
            weight: 2,
            fillColor: dotColor,
            fillOpacity: 0.9,
        }).addTo(map);

        const labelStatus = dist.is_within_limit
            ? `${dist.distance_km} km · ${dist.zone_name}`
            : `${dist.distance_km} km · Di Luar Batas (${maxDistanceKm.value} km)`;
        marker.bindTooltip(`<b>${dist.name}</b><br>${labelStatus}`, { direction: 'top' });

        marker.on('click', () => {
            selectedDistrictSlug.value = dist.slug;
            selectCoordinates(Number(dist.lat), Number(dist.lng), dist.name);
        });

        districtMarkers.push(marker);
    });

    // Klik bebas di mana saja pada peta untuk hitung jarak & ongkir per km
    map.on('click', (e) => {
        selectedDistrictSlug.value = '';
        selectCoordinates(e.latlng.lat, e.latlng.lng, 'Titik Pin Peta Kustom');
    });

    if (selectedPoint.value) {
        renderDeliverySelectionOnMap();
    } else {
        fitAllCoverage();
    }
};

watch(selectedFleet, () => {
    renderDeliverySelectionOnMap();
});

watch(
    () => props.materialTotal,
    () => {
        renderDeliverySelectionOnMap();
    }
);

onMounted(() => {
    initMap();
});

onBeforeUnmount(() => {
    if (map) {
        map.remove();
        map = null;
    }
});
</script>

<template>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Toolbar Atas GIS -->
        <div class="p-4 sm:p-5 border-b border-slate-200 bg-slate-50/70 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-primary">
                        <Layers class="w-3.5 h-3.5" />
                        <span>Sistem Zonasi Jarak Per Km (Maks. {{ maxDistanceKm }} km)</span>
                    </div>
                    <h3 class="font-headline font-bold text-base sm:text-lg text-secondary-900 mt-0.5">
                        Peta Jangkauan Pengiriman & Kalkulator Ongkir Per Km
                    </h3>
                </div>

                <!-- Layer Controls & Map Actions -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <button
                        v-for="z in shippingConfig?.zones || []"
                        :key="z.code"
                        type="button"
                        @click="toggleZoneLayer(z.code)"
                        :class="visibleZones[z.code] ? 'bg-white text-secondary-900 border-slate-300 shadow-2xs' : 'bg-slate-100 text-slate-400 border-slate-200'"
                        class="px-2.5 py-1.5 rounded-lg border text-[11px] font-bold transition inline-flex items-center gap-1.5"
                    >
                        <span
                            class="w-2.5 h-2.5 rounded-sm"
                            :style="{ backgroundColor: visibleZones[z.code] ? z.color : '#CBD5E1' }"
                        ></span>
                        <span>{{ z.name }} ({{ z.min_km }}–{{ z.max_km }} km)</span>
                    </button>

                    <button
                        type="button"
                        @click="focusStore"
                        class="px-2.5 py-1.5 rounded-lg bg-secondary-900 hover:bg-secondary-800 text-white text-[11px] font-bold transition inline-flex items-center gap-1"
                    >
                        <Navigation class="w-3 h-3" />
                        <span>Gudang</span>
                    </button>

                    <button
                        type="button"
                        @click="fitAllCoverage"
                        class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-slate-100 text-secondary-700 border border-slate-300 text-[11px] font-bold transition inline-flex items-center gap-1"
                    >
                        <Maximize2 class="w-3 h-3" />
                        <span>Semua Zona</span>
                    </button>
                </div>
            </div>

            <!-- Input Pemilihan Wilayah / GPS / Armada -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                <div :class="showFleetSelector ? 'md:col-span-5' : 'md:col-span-8'">
                    <label class="block text-[11px] font-bold text-secondary-800 mb-1">
                        Pilih Kecamatan / Wilayah Tujuan (atau klik langsung di peta)
                    </label>
                    <select
                        v-model="selectedDistrictSlug"
                        @change="onDistrictChange"
                        class="w-full px-3 py-2 text-xs font-medium bg-white border border-slate-300 rounded-xl focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none text-secondary-900"
                    >
                        <option value="">-- Pilih wilayah atau klik titik di peta --</option>
                        <option
                            v-for="dist in shippingConfig?.districts || []"
                            :key="dist.slug"
                            :value="dist.slug"
                        >
                            {{ dist.name }} — {{ dist.distance_km }} km ({{ dist.is_within_limit ? dist.zone_name : 'Di Luar Batas 25 km' }})
                        </option>
                    </select>
                </div>

                <div v-if="showFleetSelector" class="md:col-span-4">
                    <label class="block text-[11px] font-bold text-secondary-800 mb-1">
                        Armada Pengiriman
                    </label>
                    <div class="grid grid-cols-2 gap-1.5">
                        <button
                            type="button"
                            @click="selectedFleet = 'pickup'"
                            :class="selectedFleet === 'pickup' ? 'bg-secondary-900 text-white border-secondary-900' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50'"
                            class="py-2 px-2.5 rounded-xl border text-[11px] font-bold transition truncate"
                        >
                            Pickup (1.5T)
                        </button>
                        <button
                            type="button"
                            @click="selectedFleet = 'engkel'"
                            :class="selectedFleet === 'engkel' ? 'bg-secondary-900 text-white border-secondary-900' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50'"
                            class="py-2 px-2.5 rounded-xl border text-[11px] font-bold transition truncate"
                        >
                            Engkel (4T)
                        </button>
                    </div>
                </div>

                <div :class="showFleetSelector ? 'md:col-span-3' : 'md:col-span-4'">
                    <button
                        type="button"
                        @click="useCurrentLocation"
                        :disabled="isLocating"
                        class="w-full py-2 px-3 rounded-xl bg-white hover:bg-primary-50 text-secondary-900 hover:text-primary border border-slate-300 hover:border-primary/40 text-xs font-bold transition inline-flex items-center justify-center gap-1.5"
                    >
                        <LocateFixed class="w-3.5 h-3.5 text-primary" />
                        <span>{{ isLocating ? 'Mendeteksi...' : 'Lokasi GPS Saya' }}</span>
                    </button>
                </div>
            </div>

            <p v-if="gpsError" class="text-[11px] text-red-600 font-medium">
                {{ gpsError }}
            </p>
        </div>

        <!-- Area Peta Leaflet -->
        <div
            class="relative w-full bg-slate-100 z-0"
            :class="compact ? 'h-[300px] sm:h-[340px]' : 'h-[400px] sm:h-[460px]'"
        >
            <div ref="mapContainer" class="w-full h-full z-0"></div>

            <!-- Legend Ringkas Pojok Kiri Bawah -->
            <div class="hidden sm:block absolute bottom-3 left-3 z-[400] bg-white/95 backdrop-blur-sm px-3 py-2.5 rounded-xl border border-slate-200 shadow-md text-[11px] space-y-1 pointer-events-auto">
                <p class="font-bold text-secondary-900 uppercase tracking-wider text-[10px]">Batas Zona Jarak</p>
                <div v-for="z in shippingConfig?.zones || []" :key="z.code" class="flex items-center gap-2 text-slate-700">
                    <span class="w-2.5 h-2.5 rounded-sm shrink-0" :style="{ backgroundColor: z.color }"></span>
                    <span><strong>{{ z.name }}</strong> ({{ z.min_km }}–{{ z.max_km }} km)</span>
                </div>
                <div class="flex items-center gap-2 text-red-700 pt-0.5 border-t border-slate-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-red-600 shrink-0"></span>
                    <span><strong>&gt; {{ maxDistanceKm }} km:</strong> Di luar batas pemesanan</span>
                </div>
            </div>
        </div>

        <!-- Panel Hasil Perhitungan Jarak & Ongkir Per Km -->
        <div class="p-4 sm:p-5 border-t border-slate-200 bg-white">
            <div
                v-if="calculatedResult && !calculatedResult.is_within_limit"
                class="p-4 rounded-xl bg-red-50 border border-red-200 flex items-start gap-3 text-xs text-red-800"
            >
                <AlertTriangle class="w-5 h-5 text-red-600 shrink-0 mt-0.5" />
                <div class="space-y-1">
                    <p class="font-headline font-bold text-sm text-red-900">
                        Di Luar Batas Jangkauan Pemesanan ({{ calculatedResult.distance_km }} km &gt; Maks. {{ maxDistanceKm }} km)
                    </p>
                    <p class="leading-relaxed">
                        {{ calculatedResult.limit_message }} Silakan pilih titik pengiriman di dalam batas 25 km, atau hubungi admin via WhatsApp untuk pengadaan proyek skala besar luar kota.
                    </p>
                </div>
            </div>

            <div
                v-else-if="calculatedResult"
                class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs"
            >
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-[11px] text-slate-500 block">Jarak Tempuh Rute</span>
                    <span class="font-headline font-extrabold text-base text-secondary-900 tabular-nums">
                        {{ calculatedResult.distance_km }} km
                    </span>
                    <span class="text-[10px] text-slate-400 block">Dihitung {{ calculatedResult.billable_km }} km penuh</span>
                </div>

                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-[11px] text-slate-500 block">Zona Jarak</span>
                    <span class="font-headline font-extrabold text-base text-primary">
                        {{ calculatedResult.zone_name }}
                    </span>
                    <span class="text-[10px] text-slate-500 block truncate">{{ calculatedResult.zone_label }}</span>
                </div>

                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-[11px] text-slate-500 block">Tarif Per Km ({{ calculatedResult.fleet === 'engkel' ? 'Engkel' : 'Pickup' }})</span>
                    <span class="font-headline font-extrabold text-base text-secondary-900 tabular-nums">
                        {{ formatRupiah(calculatedResult.rate_per_km) }}/km
                    </span>
                    <span class="text-[10px] text-slate-400 block">
                        Gratis ongkir ≥ {{ formatRupiah(calculatedResult.free_shipping_min_total) }}
                    </span>
                </div>

                <div
                    :class="calculatedResult.is_free_shipping ? 'bg-emerald-50 border-emerald-200' : 'bg-primary-50 border-primary/20'"
                    class="p-3 rounded-xl border"
                >
                    <span class="text-[11px] text-slate-600 block">Estimasi Ongkir</span>
                    <span
                        v-if="calculatedResult.is_free_shipping"
                        class="font-headline font-extrabold text-base text-tertiary-700 inline-flex items-center gap-1"
                    >
                        <BadgePercent class="w-4 h-4" />
                        <span>GRATIS ONGKIR</span>
                    </span>
                    <span
                        v-else
                        class="font-headline font-extrabold text-base text-primary tabular-nums"
                    >
                        {{ formatRupiah(calculatedResult.shipping_cost) }}
                    </span>
                    <span class="text-[10px] text-slate-500 block">
                        {{ calculatedResult.is_free_shipping ? 'Syarat minimal belanja terpenuhi' : `${calculatedResult.billable_km} km × ${formatRupiah(calculatedResult.rate_per_km)}` }}
                    </span>
                </div>
            </div>

            <div
                v-else
                class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-3.5 rounded-xl bg-slate-50 border border-dashed border-slate-300 text-xs text-slate-600"
            >
                <div class="flex items-center gap-2">
                    <Crosshair class="w-4 h-4 text-primary shrink-0" />
                    <span>Pilih wilayah dari daftar atau klik langsung titik lokasi proyek Anda pada peta untuk menghitung jarak (km) dan tarif ongkir.</span>
                </div>
                <span class="font-bold text-secondary-900 shrink-0">Batas layanan: Maks. {{ maxDistanceKm }} km</span>
            </div>
        </div>
    </div>
</template>

<style scoped>
:deep(.gis-distance-pill) {
    background: #0F172A;
    color: #FFFFFF;
    border: 1px solid #334155;
    border-radius: 9999px;
    padding: 3px 10px;
    font-size: 11px;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.25);
}
</style>
