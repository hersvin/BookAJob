<template>
    <v-card>
        <v-card-title>
            <v-autocomplete dense :items="poststatuses" v-model="selectedstatus"
                @change="fetchHistory()"></v-autocomplete>
        </v-card-title>
        <v-divider></v-divider>
        <v-card-subtitle></v-card-subtitle>
        <v-card-text>
            <v-data-table :headers="headers" :items="GET_AJ?.data || []" :server-items-length="GET_AJ.total"
                :options.sync="options" :items-per-page="itemsPerPage" :loading="load"
                loading-text="Loading... Please wait" :sort-by.sync="sortBy" :sort-desc.sync="sortDesc"
                :footer-props="{ 'items-per-page-options': itemsPerPageOptions }" @update:options="updateOptions">
                <!-- Name Validation -->
                <template v-slot:[`item.name`]="{ item }" v-if="GET_ROLE == 1">
                    {{ "Booker: " + item.booker_name }}
                </template>
                <template v-slot:[`item.name`]="{ item }" v-else>
                    {{ "Worker: " + item.worker_name }}
                </template>
                <!-- Date -->
                <template v-slot:[`item.work_duration`]="{ item }">
                    {{ formatDate(item.work_duration) }}
                </template>
                <!-- Actions -->
                <template v-slot:[`item.actions`]="{ item }" v-if="GET_ROLE == 1">
                    <v-btn small icon color="success"><v-icon>mdi-check</v-icon></v-btn>
                    <v-btn small icon color="red"><v-icon>mdi-close</v-icon></v-btn>
                </template>
                <template v-slot:[`item.actions`]="{ item }" v-else>
                    <v-btn small icon color="success"><v-icon>mdi-check</v-icon></v-btn>
                </template>
            </v-data-table>

        </v-card-text>
    </v-card>

</template>

<script>
import Swal from "sweetalert2";
import { mapGetters } from "vuex";
import echo from "@/broadcasting/echo-config.js";

export default {
    data() {
        return {
            load: true,
            totalItems: 0,
            itemsPerPage: 10,
            itemsPerPageOptions: [10, 20, 30, 40, 50],
            sortBy: "",
            sortDesc: false,
            options: {},
            headers: [
                { text: "Name", value: "name", sortable: false, align: "start" },
                { text: "Work", value: "work", sortable: false, align: "start" },
                { text: "Price", value: "price", sortable: false, align: "start" },
                { text: "Deadline", value: "work_duration", sortable: false, align: "start" },
                { text: "Work Description", value: "remarks", sortable: false, align: "start" },
                { text: "Actions", value: "actions", sortable: false, align: "start" },
            ],
            poststatuses: [
                { text: "Assigned", value: 7 },
                { text: "To Review", value: 8 },
                { text: "Done", value: 9 },
            ],
            selectedstatus: null,

        }
    },

    methods: {
        async fetchHistory() {
            this.$store.commit('SET_AJ', []);
            this.load = true;
            const payload = {
                page: this.options.page,
                itemsPerPage: this.options.itemsPerPage,
                status: this.selectedstatus
            }

            await this.$store.dispatch('getAssignedWorks', payload)
            this.load = false;
        },

        updateOptions(options) {
            this.sortBy = options.sortBy[0];
            this.sortDesc = options.sortDesc[0];
            this.fetchHistory();
        },

        formatDate(date) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(date).toLocaleDateString('en-US', options);
        }
    },

    computed: {
        ...mapGetters([
            'GET_AJ',
            'GET_ROLE',
        ])
    },

    watch: {
        options: {
            handler() {
                // this.fetchHistory();
            },
            deep: true,
        },
    },
}
</script>