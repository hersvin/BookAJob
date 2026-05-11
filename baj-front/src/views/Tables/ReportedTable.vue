<template>
    <v-container>
        <v-text-field v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details></v-text-field>
        <v-data-table :headers="headers" :items="GET_RPRTD.data || []" :server-items-length="GET_RPRTD.total || total"
            :options.sync="options" :search="search" :items-per-page="itemsPerPage" :loading="load"
            loading-text="Loading... Please wait" :footer-props="{
            'items-per-page-options': itemsPerPageOptions
        }">
            <template v-slot:[`item.reported_by`]="{ item }">
                <div>
                    <span v-if="item.reported_by == 2">
                        Booker: {{ item.booker }}
                    </span>
                    <span v-else-if="item.reported_by == 1">
                        Worker: {{ item.worker_name }}
                    </span>
                </div>
            </template>

            <!-- <template v-slot:[`item.action`]="{ item }">
                <v-btn color="warning" icon small @click="viewReport(item)">
                    <v-icon>mdi-eye</v-icon>
                </v-btn>
            </template> -->
        </v-data-table>
        <SingleDialogReport v-if="GET_RDIALOG === true" />
    </v-container>
</template>

<script>
import { mapGetters } from "vuex";
import Vue from "vue";
import SingleDialogReport from "../Dialogs/ReportedDialog.vue";
export default {
    data() {
        return {
            headers: [
                { text: "Report Topic", align: "start", value: "report_category", sortable: false },
                { text: "Reference No.", align: "start", value: "reference_number", sortable: false },
                { text: "Reported By", align: "start", value: "reported_by", sortable: false },
                { text: "Work Offered", align: "start", value: "work", sortable: false },
                { text: "Actions", align: "start", value: "action", sortable: false },
            ],
            itemsPerPageOptions: [10, 20, 30, 40, 50], // -1 is removed for searching of all
            total: 0,
            load: true,
            page: 1,
            itemsPerPage: 10,
            options: {},
            search: '',
        };
    },
    methods: {
        async loadReports() {

            const payload = {
                itemsPerPage: this.options.itemsPerPage,
                page: this.options.page,
            }

            await this.$store.dispatch("getAllReports", payload).then((response) => {
                // const dataArray = Object.values(response.data.data.data);
                // const observableArray = Vue.observable(dataArray);
                // this.$store.commit("SET_RPRTD", observableArray);
                this.load = false;
                this.total = this.GET_RPRTD.total;
            });
        },
        viewReport(item) {
            this.$store.commit('SET_1REPORT', item);
            this.$store.commit('SET_RDIALOG', true);
        }
    },
    computed: {
        ...mapGetters(["GET_RPRTD", 'GET_RDIALOG']),
    },
    watch: {
        options: {
            handler() {
                this.loadReports()
            },
            deep: true,
        },
    },

    components: {
        SingleDialogReport
    },

    mounted() {
        // this.loadReports();
    },
};
</script>