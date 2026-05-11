<template>
    <v-container>
        <v-data-table :headers="headers" :items="this.GET_RATINGS.data || []"
            :server-items-length="this.GET_RATINGS.total || total" :options.sync="options" :footer-props="{
            'items-per-page-options': itemsPerPageOptions
        }" :loading="load" loading-text="Loading... Please wait">
            <template v-slot:[`item.action`]="{ item }">
                <v-btn color="primary" icon small @click="updateRating(item, 'Update')">
                    <v-icon>mdi-pencil</v-icon>
                </v-btn>
                <v-btn color="red" icon small @click="deleteRating(item)">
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
                { text: "Rating Title Category", align: "start", value: "rating_category", sortable: false },
                { text: "Rating Description", align: "start", value: "rating_description", sortable: false },
                { text: "Actions", align: "start", value: "action", sortable: false },
            ],
            itemsPerPageOptions: [10, 20, 30, 40, 50, -1],
            options: {},
            total: 0,
            load: false
        }
    },
    methods: {
        deleteRating(item) {
            Swal.fire({
                text: "Are you sure to remove this rating template?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$store.dispatch("deleteRating", item).then((response) => {
                        Swal.fire("Success", response.message, 'success');

                        this.getAllRatingTemplate();
                    })
                }
            })
        },
        updateRating(item) {
            this.$store.commit('SET_RATE_DIALOG_MODE', 'Update');
            this.$store.commit('SET_RATE_DIALOG_VAL', true);
            this.$store.commit('SET_RATE', item);
        },
        getAllRatingTemplate() {
            this.load = true

            const payload = {
                itemsPerPage: this.options.itemsPerPage,
                page: this.options.page,
            };

            this.$store.dispatch('getAllRatingTemplate', payload).then(() => {
                this.load = false;
            });
        },
    },
    computed: {
        ...mapGetters([
            'GET_RATINGS',
            'GET_RATE',
        ])
    },
    watch: {
        options: {
            handler(val) {
                if (val.itemsPerPage < 0) {
                    this.options.itemsPerPage = this.GET_RATINGS.total
                }
                this.getAllRatingTemplate();
            },
            deep: true,
        },
    }

}
</script>