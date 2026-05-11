<template>
    <v-container>
        <!-- Autocomplete will use @change -->
        <v-autocomplete dense label="Choose Industry" @change="getworkid" :items="GET_ALL_WORK?.data?.data || []"
            item-text="work_category" item-value="id"></v-autocomplete>
        <v-data-table :headers="headers" :loading="load" :items="this.GET_WORKER_DETAILS.data"
            :server-items-length="this.GET_WORKER_DETAILS.total" :options.sync="options" :items-per-page="itemsPerPage"
            loading-text="Loading... Please wait" :sort-by.sync="sortBy" :sort-desc.sync="sortDesc"
            :footer-props="{ 'items-per-page-options': itemsPerPageOptions }" @update:options="updateOptions">
            <template v-slot:[`item.actions`]="{ item }">
                <v-btn color="primary" icon small outlined @click="viewWorker(item)">
                    <v-icon>mdi-eye</v-icon>
                </v-btn>
            </template>
        </v-data-table>
    </v-container>
</template>

<script>
import Swal from 'sweetalert2';
import { mapGetters } from 'vuex';

export default {
    data() {
        return {
            load: false,
            totalItems: 0,
            itemsPerPage: 10,
            itemsPerPageOptions: [10, 20, 30, 40, 50],
            sortBy: "",
            sortDesc: false,
            options: {},
            headers: [
                { text: "Worker Name", align: "start", sortable: false, value: "worker_name" },
                { text: "Actions", align: "center", sortable: false, value: "actions" }
            ],
            load: true,
            workID: null,
        }
    },

    methods: {
        viewWorker(val) {
        },

        async fetchEsp() {
            await this.$store.dispatch('getAllWork');
        },

        async getworkid(val) {
            if (val) {
                this.$store.commit('SET_WORKER_DETAILS', []);
                this.load = true;
                this.workID = val;
                await this.fetchWorkers();
            } else {
                return
            }
        },

        async fetchWorkers() {
            const payload = {
                work_id: this.workID,
                page: this.options.page,
                itemsPerPage: this.options.itemsPerPage
            }
            await this.$store.dispatch('getWorkersProfile', payload);
            this.load = false;
        },

        updateOptions(options) {
            this.sortBy = options.sortBy[0];
            this.sortDesc = options.sortDesc[0];
            this.fetchWorkers();
        }
    },

    computed: {
        ...mapGetters([
            'GET_ALL_WORK',
            'GET_WORKER_DETAILS'
        ]),
    },

    mounted() {
        this.fetchEsp();
    },

    watch: {
        options: {
            handler() {
                this.fetchWorkers();
            },
            deep: true,
        },
    },
}
</script>