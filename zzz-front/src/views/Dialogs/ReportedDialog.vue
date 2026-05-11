<template>
    <v-dialog width="100%" persistent v-model="this.GET_RDIALOG">
        <v-card flat tile>
            <v-card-title>
                Report Details
                <v-spacer></v-spacer>
                <v-btn icon outlined small dense color="red" @click="closeDialog()">
                    <v-icon>mdi-close-circle</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="mb-5"></v-divider>
            <v-card-subtitle>
                <div>
                    <span>Report Reason: {{ GET_1REPORT.report_category }}</span> </br>
                    <span>Reference Number: {{ GET_1REPORT.reference_number }}</span> </br>
                    <span v-if="GET_1REPORT.reported_by == 2">
                        Reported By: {{ GET_1REPORT.booker }}
                    </span>
                    <span v-else-if="GET_1REPORT.reported_by == 1">
                        Reported By: {{ GET_1REPORT.worker_name }}
                    </span>
                </div>
            </v-card-subtitle>
            <v-divider class="mb-5"></v-divider>
            <v-card-text>
                <v-row>
                    <v-col>
                        <v-text-field dense outlined label="Work Offered" readonly v-model="GET_1REPORT.work"></v-text-field>
                    </v-col>
                    <v-col>
                        <v-text-field dense outlined label="Paid Price" readonly
                            v-model="GET_1REPORT.price"></v-text-field>
                    </v-col>
                </v-row>
                <v-row>
                    <v-col class="d-flex justify-center align-center">
                        <v-img :src="GET_1REPORT.image_url" max-width="350"></v-img>
                    </v-col>
                </v-row>
                <v-row>
                    <v-col>
                        <v-text-field dense outlined label="Worker" readonly
                            v-model="GET_1REPORT.worker_name"></v-text-field>
                    </v-col>
                    <v-col>
                        <v-text-field dense outlined label="Booker" readonly
                            v-model="GET_1REPORT.booker"></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import Swal from "sweetalert2";
import { mapGetters } from "vuex";

export default {
    data() {
        return {

        }
    },
    methods: {
        closeDialog() {
            this.$store.commit('SET_RDIALOG', false);
            this.$store.commit('SET_1REPORT', {});
        }
    },
    computed: {
        ...mapGetters([
            'GET_RDIALOG',
            'GET_1REPORT',
        ])
    },
    mounted() {

    }
}
</script>