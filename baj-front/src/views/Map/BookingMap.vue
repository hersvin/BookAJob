<template>
    <v-lazy>
        <v-container>
            <v-card tile>
                <v-card-title>
                    <v-btn v-if="!hasValue" tile color="primary" elevation="0" small @click="zoomToButtonLocation">
                        My Location
                        <v-icon color="red">mdi-map-marker</v-icon>
                    </v-btn>
                    <v-spacer></v-spacer>
                    <v-btn tile elevation="0" color="green" small @click="saveLocation">
                        Pin Location
                        <v-icon color="red">mdi-pin</v-icon>
                    </v-btn>
                    <v-btn v-if="hasValue" small tile elevation="0" color="blue-grey" @click="takePinned"><v-icon
                            color="yellow">mdi-radar</v-icon></v-btn>
                </v-card-title>
                <v-card-text>
                    <l-map :zoom="zoom" class="map-container" ref="map" :center="center" style="height: 500px"
                        @click="newLocation">
                        <l-tile-layer :url="url" :attribution="attribution"></l-tile-layer>
                        <l-marker :lat-lng="GET_MARKER_POSITION" :icon="customIcon"></l-marker>
                        <l-marker v-if="hasValue" :lat-lng="GET_TO_GO_LOCATION" :icon="customIcon"></l-marker>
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

export default {
    data() {
        return {
            zoom: 13,
            center: null,
            url: 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            customIcon: L.icon({
                iconUrl: markerIcon,
                shadowUrl: markerShadow,
                iconSize: [25, 40],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                tooltipAnchor: [16, -28],
            }),
            hasValue: false,
            location: {
                latitude: null,
                longitude: null
            }
        };
    },
    methods: {
        newLocation(event) {
            const { lat, lng } = event.latlng;
            this.$store.commit('SET_MARKER_POSITION', [lat, lng]);
        },

        setMapCenterAndZoom() {
            this.$nextTick(() => {
                if (this.$refs.map && this.$refs.map.mapObject) {
                    const map = this.$refs.map.mapObject;
                    map.setView(this.GET_CENTER, this.GET_ZOOM);
                }
            });
        },

        zoomToButtonLocation() {
            // Get the latitude and longitude of the button's location
            const buttonLocation = [this.GET_CENTER[0], this.GET_CENTER[1]]; // Replace with actual coordinates

            // Zoom to the button's location
            this.$nextTick(() => {
                if (this.$refs.map && this.$refs.map.mapObject) {
                    const map = this.$refs.map.mapObject;
                    map.setView(buttonLocation, 20, { animate: true });
                    this.$store.commit("SET_MARKER_POSITION", buttonLocation);
                }
            });
        },

        takePinned() {
            const buttonLocation = [this.GET_TO_GO_LOCATION[0], this.GET_TO_GO_LOCATION[1]];
            this.$nextTick(() => {
                if (this.$refs.map && this.$refs.map.mapObject) {
                    const map = this.$refs.map.mapObject;
                    map.setView(buttonLocation, 20, { animate: true });
                    this.$store.commit("SET_MARKER_POSITION", buttonLocation);
                }
            });
        },

        saveLocation() {
            var longlat = [this.location.latitude, this.location.longitude]
            this.$store.commit("SET_TO_GO_LOCATION", longlat);
            if (this.GET_TO_GO_LOCATION[0] !== 0 || this.GET_TO_GO_LOCATION[1] !== 0) {
                Swal.fire({
                    text: "Location Pinned Successfully.",
                    icon: "success"
                });
                this.$store.commit('SET_WINDOW_VALUE', 1);
            }
        }
    },
    components: {
        LMap, LTileLayer, LMarker,
    },
    computed: {
        ...mapGetters([
            'GET_MARKER_POSITION',
            'GET_ZOOM',
            'GET_CENTER',
            'GET_TO_GO_LOCATION',
            'GET_WINDOW_VALUE',
        ])
    },
    mounted() {
        // Check if geolocation is available in the browser
        if ("geolocation" in navigator) {

            navigator.geolocation.getCurrentPosition((position) => {
                // The user's current location coordinates are available in `position.coords`
                const { latitude, longitude } = position.coords;
                // You can now use these coordinates to set the center of your map
                // this.center = [latitude, longitude];
                this.$store.commit("SET_CENTER", [latitude, longitude])
                this.$store.commit("SET_MARKER_POSITION", [latitude, longitude])

            });
        } else {
            // Handle the case where geolocation is not available

            Swal.fire({
                icon: 'error',
                title: 'Geolocation not available',
                text: 'Geolocation is not supported in this browser.',
            });
        }

        this.zoom = this.GET_ZOOM;
        this.center = this.GET_CENTER;
        if (this.GET_TO_GO_LOCATION[0] !== 0 || this.GET_TO_GO_LOCATION[1] !== 0) {
            this.hasValue = true;
        }

    },

    watch: {
        GET_ZOOM(newZoom) {
            this.setMapCenterAndZoom();
        },
        GET_CENTER(newCenter) {
            this.setMapCenterAndZoom();
        },
        GET_MARKER_POSITION(val) {
            var newloc = {
                latitude: val[0],
                longitude: val[1]
            }
            this.location = newloc;
        }
    },
};
</script>