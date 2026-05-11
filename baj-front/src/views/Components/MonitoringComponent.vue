<template>
    <v-container>
        <v-card elevation="2" flat tile>
            <v-card-title>Dashboard
                <v-spacer></v-spacer>
                <v-btn x-small color="red" tile text @click="submitLogout">
                    <v-icon small>mdi-exit-to-app</v-icon>
                    Log out</v-btn>
            </v-card-title>
            <v-card-subtitle></v-card-subtitle>
            <v-divider></v-divider>
            <v-card-text>
                <v-row no-gutters>
                    <v-col cols="12" sm="6">
                        <div class="center-chart">
                            <apexchart width="600" :options="pieOptions" type="pie" :series="bookingSeries">
                            </apexchart>
                        </div>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-container>
</template>

<script>
import api from "@/api/credentials.js";
import { mapGetters } from "vuex";
export default {
    data() {
        return {
            pieOptions: {
                labels: ["Assigned", "Ongoing", "Waiting for Payment", "Done"],
            },
        }
    },
    methods: {
        fetchearnings() {
            this.$store.dispatch('getTotalEarnings');
        },
        fetchbookingstats() {
            this.$store.dispatch('getTotalBookingsStatus');
        },
        submitLogout() {
            localStorage.removeItem("generals");
            localStorage.removeItem("admins");
            localStorage.removeItem("User Role");
            localStorage.removeItem("Status");
            localStorage.removeItem("token");
            this.$router.push({ name: "home" });
            api
                .logout()
                .then(() => {
                })
                .catch((error) => {
                    console.error(error);
                });
        }
    },
    computed: {
        ...mapGetters([
            'GET_BKNG_STATS',
            'GET_EARNINGS'
        ]),

        bookingSeries() {
            const totals = this.GET_BKNG_STATS.status_totals;
            return totals ? Object.values(totals) : [];
        },

    },
    mounted() {
        this.fetchbookingstats();
        this.fetchearnings();
    },
}
</script>