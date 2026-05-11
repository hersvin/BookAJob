<template>
    <v-data-table :headers="headers" :items="this.GET_ALL_WORK?.data || []" :loading="load"
        loading-text="Loading... Please wait" :options.sync="options" :server-items-length="GET_ALL_WORK.total || total" :footer-props="{
            'items-per-page-options': itemsPerPageOptions
        }" :items-per-page="parseInt(GET_ALL_WORK.per_page ) || 10" class="table-container elevation-1 ma-1">
        <!-- Use computed property names for dynamic slot -->
        <template v-slot:[`item.action`]="{ item }">
            <v-btn color="primary" icon small dense @click="dialogLists(item, 'Update')">
                <v-icon>mdi-pencil</v-icon>
            </v-btn>
            <v-btn color="red" icon small dense @click="deleteWork(item)">
                <v-icon>mdi-delete</v-icon>
            </v-btn>
        </template>
    </v-data-table>
</template>


<script>
import swal from "sweetalert2";
import { mapGetters } from 'vuex';

export default {
    data() {
        return {
            action: null,
            headers: [
                { text: "Work Title", value: "work_category", sortable: false },
                { text: "Actions", align: "center", value: "action", sortable: false },
            ],
            workcategories: [],
            options: {},
            itemsPerPageOptions: [10, 20, 30, 40, 50, -1],
            load: true,
            total: 0,
        }
    },
    methods: {
        getAllWork() {
            let payload = {
                page: this.options.page,
                itemsPerPage: this.options.itemsPerPage,
            }
            this.$store.dispatch('getAllWork', payload).then((response) => {
                this.total = response.total
                this.load = false
            })
        },
        dialogLists(item, action) {
            this.$store.dispatch('getSingleWork', item);
            this.$store.commit('SET_DIALOG_STATE_MODE', action)
            this.$store.commit('SET_DIALOG_STATUS', true)
        },
        deleteWork(item) {
            swal.fire({
                text: "Are you sure to delete this?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, remove it",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$store.dispatch('deletework', item).then((response) => {
                        let payload = {
                            page: this.options.page,
                            itemsPerPage: this.options.itemsPerPage,
                        }
                        swal.fire("Success", "Removed Successfully!", "success");
                        this.$store.dispatch('getAllWork', payload);
                    })
                }
            })
        }
    },
    mounted() {
        this.getAllWork()

    },
    computed: {
        ...mapGetters([
            'GET_ALL_WORK',
            'GET_DIALOG_STATE_MODE',
            'GET_DIALOG_STATUS',
        ]),
    },
    watch: {
        options: {
            handler(val) {
                if (val.itemsPerPage < 0) {
                    this.options.itemsPerPage = this.total
                }
                this.getAllWork()
            },
            deep: true,
        },
    }

}
</script>