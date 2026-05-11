<template>
    <v-sheet>
        <v-container>
            <v-autocomplete hide-details label="Booking Status" :items="statuses" item-text="text" item-value="value"
                @change="changeStatus"></v-autocomplete>
            <v-data-table :headers="headers" :items="GET_WORKER_HSTRY?.data || []" disable-sort
                :server-items-length="GET_WORKER_HSTRY?.total" :options.sync="options" :footer-props="{
                'items-per-page-options': itemsPerPageOptions
            }" :loading="load" loading-text="Loading... Please wait">
                <template v-slot:[`item.action`]="{ item }" v-if="GET_STATUS_FILTER == 1">
                    <v-btn color="success" icon small @click="acceptBooking(item)">
                        <v-icon>mdi-check-bold</v-icon>
                    </v-btn>
                    <v-btn color="warning" icon small>
                        <v-icon>mdi-eye</v-icon>
                    </v-btn>
                </template>
                <template v-slot:[`item.action`]="{ item }" v-else-if="GET_STATUS_FILTER == 2">
                    <v-btn color="success" icon small @click="taskDone(item)">
                        <v-icon>mdi-sticker-check</v-icon>
                    </v-btn>
                </template>
                <template v-slot:[`item.action`]="{ item }" v-else-if="GET_STATUS_FILTER == 3">
                    <v-btn color="warning" icon small>
                        <v-icon>mdi-eye</v-icon>
                    </v-btn>
                </template>
                <template v-slot:[`item.action`]="{ item }" v-else-if="GET_STATUS_FILTER == 4">
                    <v-btn color="red" icon small @click="reportHistory(item)">
                        <v-icon>mdi-exclamation-thick</v-icon>
                    </v-btn>
                    <ReportDialog v-if="GET_RD == true" />
                </template>
                <!-- Deadline -->
                <template v-slot:[`item.work_duration`]="{ item }">
                    {{ formatDate(item.work_duration) }}
                </template>
            </v-data-table>
        </v-container>
    </v-sheet>
</template>

<script>
import Swal from 'sweetalert2';
import { mapGetters } from 'vuex';
import ReportDialog from "../Dialogs/ReportDialog";

export default {
    data() {
        return {
            headers: [
                { text: "Reference No.", value: "reference_number", align: "start", sortable: false },
                { text: "Name", value: "name", align: 'start', sortable: false },
                { text: "Price", value: "price", align: 'start', sortable: false },
                { text: "Industry", value: "work_category", align: 'start', sortable: false },
                { text: "Scope of Works", value: "scope_of_works", align: 'start', sortable: false },
                { text: "Deadline", value: "work_duration", align: 'start', sortable: false },
                { text: "Actions", value: "action", align: "start", sortable: false }
            ],
            itemsPerPageOptions: [10, 20, 30, 40, 50, -1],
            options: {},
            total: 0,
            load: true,
            statuses: [
                { text: "Assigned", value: 1 },
                { text: "Ongoing", value: 2 },
                { text: "Waiting for Payment", value: 3 },
                { text: "Done or Paid", value: 4 }
            ],
            selectedstatus: null
        }
    },

    methods: {
        taskDone(item) {
            const payload = {
                brid: item.br_id,
                status: this.selectedstatus + 1
            }
            Swal.fire({
                title: "Proceed",
                text: "Are you sure this task of yours is done?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$store.dispatch('changeStatus', payload).then((response) => {
                        Swal.fire("Success", "Booking Accepted!", "success");
                        this.loadHistory();
                    })
                }
            });
        },
        acceptBooking(item) {
            const payload = {
                brid: item.br_id,
                status: this.selectedstatus + 1
            }
            Swal.fire({
                text: "Are you sure to Accept this Booking?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$store.dispatch('changeStatus', payload).then((response) => {
                        Swal.fire("Success", "Booking Accepted!", "success");
                        this.loadHistory();
                    })
                }
            });

        },
        changeStatus(val) {
            this.$store.commit('SET_BOOKER_HSTRY', []);
            this.selectedstatus = val;
            this.$store.commit('SET_STATUS_FILTER', val);
            this.loadHistory();
        },
        loadHistory() {
            const role = this.GET_ROLE;
            const payload = {
                itemsPerPage: this.options.itemsPerPage,
                page: this.options.page,
                status: this.selectedstatus
            };
            if (role == 1) {
                this.$store.dispatch("workerHistory", payload).then((response) => {
                    this.load = false;
                })
            } else {
                return
            }
        },
        reportHistory(val) {
            this.$store.commit('SET_HSTRY', val);
            this.$store.commit('SET_RD', true);
        },
        formatDate(date) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(date).toLocaleDateString('en-US', options);
        },
    },

    computed: {
        ...mapGetters([
            'GET_WORKER_HSTRY',
            'GET_ROLE',
            'GET_RD',
            'GET_HSTRY',
            'GET_STATUS_FILTER'
        ])
    },

    mounted() {
        // this.loadHistory();
    },

    watch: {
        options: {
            handler(val) {
                if (val.itemsPerPage < 0) {
                    this.options.itemsPerPage = this.GET_WORKER_HSTRY.total
                    this.loadHistory();
                } else {
                    return
                }

            },
            deep: true,
        },
    },

    components: {
        ReportDialog
    }
}
</script>