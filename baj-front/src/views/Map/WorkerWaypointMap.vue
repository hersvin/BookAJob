<template>
    <v-lazy>
        <v-container>
            <v-card tile>
                <v-card-title>
                </v-card-title>
                <v-card-text>
                    <l-map :zoom="zoom" class="map-container" ref="waymap" @ready="onMapReady()" :center="workerlocation"
                        style="height: 350px">
                        <l-tile-layer :url="url" :attribution="attribution"></l-tile-layer>
                        <l-marker :lat-lng="workerlocation" :icon="customIcon"></l-marker>
                        <l-marker :lat-lng="bookerlocation" :icon="customIcon"></l-marker>
                    </l-map>
                </v-card-text>

                <v-card-actions>
                </v-card-actions>
            </v-card>
        </v-container>
    </v-lazy>
</template>

<script>
import Swal from "sweetalert2";
import { mapGetters } from "vuex";
import L from 'leaflet';
import { LMap, LTileLayer, LMarker } from 'vue2-leaflet';
import 'leaflet/dist/leaflet.css';
import markerIcon from "@/assets/marker-icon-2x.png"
import markerShadow from "@/assets/marker-shadow.png"
import 'leaflet-geosearch';
import 'leaflet-geosearch/dist/geosearch.css';
import 'leaflet-routing-machine/dist/leaflet-routing-machine.css';
import 'leaflet-routing-machine';
import mapMarker from "@/assets/mapmarker.png"

import { Icon } from 'leaflet';

delete Icon.Default.prototype._getIconUrl;
Icon.Default.mergeOptions({
    iconRetinaUrl: require('leaflet/dist/images/marker-icon-2x.png'),
    iconUrl: require('leaflet/dist/images/marker-icon.png'),
    shadowUrl: require('leaflet/dist/images/marker-shadow.png'),
});

export default {
    data() {
        return {
            zoom: 15,
            center: null,
            url: 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            customIcon: L.icon({
                iconUrl: mapMarker,
                shadowUrl: markerShadow,
                iconSize: [25, 40],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                tooltipAnchor: [16, -28],
            }),
            workerlocation: [0, 0],
            bookerlocation: [0, 0]
        };
    },
    methods: {
        newLocation(event) {
            const { lat, lng } = event.latlng;
            this.$store.commit('SET_MARKER_POSITION', [lat, lng]);
        },

        setMapCenterAndZoom() {
            this.$nextTick(() => {
                if (this.$refs.waymap && this.$refs.waymap.mapObject) {
                    const map = this.$refs.waymap.mapObject;
                    map.setView(this.GET_CENTER, this.GET_ZOOM);
                }
            });
        },

        doSomethingOnReady() {
            if (this.$refs.waymap && this.$refs.waymap.mapObject) {
                var map = this.$refs.waymap.mapObject;
                // Your logic here
            }
        },

        onMapReady() {
            this.setupRouting();
            this.doSomethingOnReady();
        },

        checkLongLat() {
            this.workerlocation[0] = this.GET_WORKER_BOOKING.workerlat;
            this.workerlocation[1] = this.GET_WORKER_BOOKING.workerlong;
            this.bookerlocation[0] = this.GET_WORKER_BOOKING.latitude;
            this.bookerlocation[1] = this.GET_WORKER_BOOKING.longitude;
        },

        setupRouting() {
            this.$nextTick(() => {
                const map = this.$refs.waymap ? this.$refs.waymap.mapObject : null;
                // var map = L.map('map').setView(this.workerlocation, 15);

                if (map) {
                    const waypoints = [
                        L.latLng(this.bookerlocation[0], this.bookerlocation[1]),
                        L.latLng(this.workerlocation[0], this.workerlocation[1]),
                    ];

                    const control = L.Routing.control({
                        waypoints: waypoints,
                        createMarker: function (i, waypoint, n) {
                            const markerOptions = {
                                draggable: i === 1,
                            };

                            return L.marker(waypoint.latLng, markerOptions);
                        },
                    }).addTo(map);

                    control.on('routesfound', function (e) {
                        const routes = e.routes;
                    });
                } else {
                }
            });
        },


    },
    components: {
        LMap, LTileLayer, LMarker,
    },
    computed: {
        ...mapGetters([
            'GET_MARKER_POSITION',
            'GET_ZOOM',
            'GET_CENTER',
            'GET_WORKER_BOOKING',
        ])
    },
    mounted() {
        if ("geolocation" in navigator) {
            navigator.geolocation.getCurrentPosition((position) => {
                // The user's current location coordinates are available in `position.coords`
                const { latitude, longitude } = position.coords;
                // this.workerlocation = [latitude, longitude];
                this.center = this.workerlocation;
            });
        } else {
            // Handle the case where geolocation is not available
            Swal.fire({
                icon: 'error',
                title: 'Geolocation not available',
                text: 'Geolocation is not supported in this browser.',
            });
        }
        this.checkLongLat();

        if (L.Routing) {
            this.setupRouting();
        } else {
            console.error('Leaflet Routing Machine is not available. Please make sure it is installed.');
        }
        this.onMapReady()
    },
    watch: {
        GET_ZOOM(newZoom) {
            this.setMapCenterAndZoom();
        },
        GET_CENTER(newCenter) {
            this.setMapCenterAndZoom();
        },
    },
}
</script>