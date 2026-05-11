<template>
    <v-container>
        <v-data-table :headers="headers" :items="GET_RTLIST.data || []" :server-items-length="GET_RTLIST.total || total"
            :options.sync="options" :footer-props="{
            'items-per-page-options': itemsPerPageOptions
        }" :loading="load" loading-text="Loading... Please wait">

            <template v-slot:[`item.action`]="{ item }">
                <v-btn color="primary" icon small @click="updateReport(item, 'Update')">
                    <v-icon>mdi-pencil</v-icon>
                </v-btn>
                <v-btn color="red" icon small @click="deleteReport(item)">
                    <v-icon>mdi-trash-can</v-icon>
                </v-btn>
            </template>

        </v-data-table>
    </v-container>
</template>

<script>
import { mapGetters } from "vuex";
import Swal from "sweetalert2";
export default {
    data() {
        return {
            headers: [
                { text: "Report Title Category", align: "start", value: "report_category", sortable: false },
                { text: "Report Description", align: "start", value: "report_description", sortable: false },
                { text: "Actions", align: "start", value: "action", sortable: false },
            ],
            itemsPerPageOptions: [10, 20, 30, 40, 50, -1],
            options: {},
            total: 0,
            load: false,
        }
    },
    methods: {
        deleteReport(item) {
            Swal.fire({
                text: "Are you sure to remove this report category?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$store.dispatch('deleteReport', item)
                        .then((response) => {
                            Swal.fire("Success", response.message, "warning");

                            const refresh = {
                                itemsPerPage: this.options.itemsPerPage,
                                page: this.options.page,
                            };

                            this.$store.dispatch('getAllReportTemplate', refresh);
                        })

                }
            })
        },
        updateReport(item, mode) {
            this.$store.commit('SET_RT_VAL', true);
            this.$store.commit('SET_RT_MODE', mode);
            this.$store.commit('SET_RT', item);
        },
        getAllRTemplate() {
            this.load = true
            const payload = {
                itemsPerPage: this.options.itemsPerPage,
                page: this.options.page,
            };

            this.$store.dispatch('getAllReportTemplate', payload).then(() => {
                this.load = false;
            });
        },
    },
    computed: {
        ...mapGetters([
            'GET_RTLIST',
            'GET_RT',
        ])
    },
    mounted() {

    },
    watch: {
        options: {
            handler(val) {
                if (val.itemsPerPage < 0) {
                    this.options.itemsPerPage = this.GET_RTLIST.total
                }
                this.getAllRTemplate();
            },
            deep: true,
        },
    }


}
</script>