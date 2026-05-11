<template>
    <v-data-table :headers="headers" :items="GET_RATING_RECORDS.data || []" dense
        :server-items-length="this.GET_RATING_RECORDS.total" :options.sync="options" :footer-props="{
            'items-per-page-options': itemsPerPageOptions
        }" :loading="load" loading-text="Loading... Please wait">
        <template v-slot:[`item.rating_category`]="{ item }">
            <div>
                {{ item.rating_category }}
                <v-divider></v-divider>
                <v-rating size="15" :value="item.stars" color="yellow" readonly></v-rating>
            </div>
        </template>
        <!-- <template v-slot:[`item.action`]="{ item }">
            <v-btn color="warning" icon small>
                <v-icon>mdi-eye</v-icon>
            </v-btn>
        </template> -->
    </v-data-table>
</template>

<script>
import { mapGetters } from "vuex";
export default {
    data() {
        return {
            headers: [
                { text: "Reference No.", value: "reference_number", align: "center", sortable: false },
                { text: "Work Category", value: "work", align: 'center', sortable: false },
                { text: "Rate", value: "rating_category", align: 'center' , sortable: false},
                { text: "Booker", value: "contact_person", align: 'center' , sortable: false},
                { text: "Worker", value: "worker_name", align: 'center', sortable: false },
                { text: "Price", value: "price", align: 'center', sortable: false },
                // { text: "Actions", value: "action" }
            ],
            itemsPerPageOptions: [10, 20, 30, 40, 50, -1],
            options: {},
            total: 0,
            load: false,
            search: "",
        }
    },
    methods: {
        getRatingRecords() {
            this.load = true;

            const payload = {
                itemsPerPage: this.options.itemsPerPage,
                page: this.options.page,
            };

            this.$store.dispatch("getRatingsAdmin", payload).then(() => {
                this.load = false
            });
        }
    },
    computed: {
        ...mapGetters([
            'GET_RATING_RECORDS',
        ])
    },
    mounted() {
        this.$store.dispatch('getRatingsAdmin');
    },
    watch: {
        options: {
            handler(val) {
                if (val.itemsPerPage < 0) {
                    this.options.itemsPerPage = this.GET_RATING_RECORDS.total
                }
                this.getRatingRecords();
            },
            deep: true,
        },
    }
}
</script>