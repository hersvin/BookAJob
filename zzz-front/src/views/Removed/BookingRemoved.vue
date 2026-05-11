<template>
    <v-container class="booking">
        <v-row>
            <v-col :cols="isMobile ? 12 : 3">
                <v-card tile elevation="1">
                    <v-card-title>
                        <h4>Map Settings</h4>
                    </v-card-title>
                    <v-divider></v-divider>
                    <v-card-subtitle>
                        <SearchWorker />
                        <!-- Syncing of Worker's Location | Exclusive for Worker Only -->
                        <v-btn small block v-if="this.GET_ROLE == 1" @click="syncWorkerCoords"
                            :loading="syncloader">Sync Location <v-icon color="primary">mdi-sync</v-icon></v-btn>
                        <v-spacer></v-spacer>
                        <!-- Searching of Workers Available | Exclusive for Booker Only -->
                        <v-btn small block v-if="this.GET_ROLE == 2" @click="openSearchDialog">
                            Search Workers <v-icon color="success">mdi-account-badge</v-icon>
                        </v-btn>
                    </v-card-subtitle>
                </v-card>
            </v-col>
            <v-col :cols="isMobile ? 12 : 9">
                <BookerBookingTableVue v-if="this.GET_ROLE == 2" />
                <WorkerBookingTable v-if="this.GET_ROLE == 1" />
                <WorkerWaypointMapVue v-if="this.GET_ROLE == 1 && this.GET_BOOKING_STATUS == 2" />
                <!-- <BookerWaypointMapVue v-if="this.GET_ROLE == 2 && this.GET_BOOKING_STATUS == 2" /> -->
            </v-col>
            <v-col> </v-col>
        </v-row>
        <BookBookerBS v-if="this.GET_CHOSEN_VAL == true" />
    </v-container>
</template>

<script>
import BookBookerBS from "../BottomSheets/BookBookerBS.vue";
import Swal from "sweetalert2";
import { mapGetters } from "vuex";
// UI Imports
import Map from "@/views/Map/BookingMap.vue";
import SearchWorker from "@/views/Dialogs/SearchWorkersDialog.vue";
import BookerBookingTableVue from "../Tables/BookerBookingTable.vue";
import WorkerBookingTable from "../Tables/WorkerBookingTable.vue";
import WorkerWaypointMapVue from "../Map/WorkerWaypointMap.vue";
import BookerWaypointMapVue from "../Map/BookerWaypointMap.vue";
export default {
    data() {
        return {
            isMobile: false,
            syncloader: false,
        };
    },
    methods: {
        handleResize() {
            this.isMobile = window.innerWidth <= 600; // Adjust the width based on your design
        },

        syncWorkerCoords() {
            this.syncloader = true;
            const payload = {
                latitude: this.GET_CENTER[0],
                longitude: this.GET_CENTER[1],
            };
            this.$store
                .dispatch("updateLongLat", payload)
                .then((response) => {
                    if (response.status == 200) {
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: "Location Synced Successfully",
                        });
                        this.syncloader = false;
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: "Failed to sync location. Please try again later.",
                        });
                        this.syncloader = false;
                    }
                })
                .catch((error) => {
                    console.error("Error updating data:", error);
                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: "An error occurred while updating data. Please try again later.",
                    });
                });
        },

        openSearchDialog() {
            this.$store.commit("SET_SEARCH_BOOKER", true);
        },
    },
    components: {
        Map,
        SearchWorker,
        BookBookerBS,
        BookerBookingTableVue,
        WorkerBookingTable,
        WorkerWaypointMapVue,
        BookerWaypointMapVue,
    },

    computed: {
        ...mapGetters([
            "GET_ROLE",
            "GET_CENTER",
            "GET_SEARCH_BOOKER",
            "GET_CHOSEN_VAL",
            "GET_MAP_VAL",
            "GET_BOOKING_STATUS",
        ]),
    },

    mounted() {
        window.addEventListener("resize", this.handleResize);
        this.handleResize();
    },

    destroyed() {
        window.removeEventListener("resize", this.handleResize);
    },
};
</script>

<style scoped>
.booking {
    margin-top: 40px;
    height: 100%;
    width: 100%;
}

@media (max-width: 600px) and (min-width: 300px) {
    .booking {
        position: fixed;
    }
}
</style>