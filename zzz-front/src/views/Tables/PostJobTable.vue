<template>
    <v-card flat tile elevation="2">
        <v-card-title v-if="GET_ROLE == 2">
            Post A Job
            <v-spacer></v-spacer>
            <v-btn small tile color="primary" elevation="1" @click="openDialog">Post Job</v-btn>
        </v-card-title>
        <v-card-title v-else>
            Posted Jobs
            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider></v-divider>
        <v-card-text>
            <v-data-table dense :headers="headers" :items="GET_PJs.data || []" :server-items-length="GET_PJs.total"
                :options.sync="options" :items-per-page="itemsPerPage" :loading="load"
                loading-text="Loading... Please wait" :sort-by.sync="sortBy" :sort-desc.sync="sortDesc"
                :footer-props="{ 'items-per-page-options': itemsPerPageOptions }" @update:options="updateOptions">
                <template v-slot:[`item.actions`]="{ item }" v-if="GET_ROLE == 2">
                    <!-- <v-btn color="primary" icon small>
                        <v-icon>mdi-pencil</v-icon>
                    </v-btn> -->
                    <v-btn color="warning" icon small @click="viewListofInterested(item)">
                        <v-icon>mdi-eye</v-icon>
                    </v-btn>
                    <v-btn color="red" icon small @click="deletePost(item)">
                        <v-icon>mdi-trash-can</v-icon>
                    </v-btn>
                </template>
                <template v-slot:[`item.actions`]="{ item }" v-else>
                    <v-btn color="warning" icon small @click="viewJob(item)">
                        <v-icon>mdi-eye</v-icon>
                    </v-btn>
                </template>
                <template v-slot:[`item.work_duration`]="{ item }">
                    {{ formatDate(item.work_duration) }}
                </template>
            </v-data-table>

        </v-card-text>
        <PostJobDialog v-if="GET_PJ_DIALOG" />
        <ViewJob v-if="GET_JOB_DIALOG" />
        <ViewListsInterestedDialog v-if="GET_INT_DIALOG" />
    </v-card>
</template>

<script>
import { mapGetters } from 'vuex';
import PostJobDialog from '../Dialogs/PostJobDialog.vue';
import ViewJob from "../Dialogs/ViewJobDialog";
import ViewListsInterestedDialog from "../Dialogs/ViewListsInterestedDialog.vue";
import Swal from 'sweetalert2';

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
                { text: 'Work Category', value: 'work_category', sortable: false, align: 'center' },
                { text: 'Price', value: 'price', sortable: false, align: 'center' },
                { text: 'Work Description', value: 'scope_of_works', sortable: false, align: 'center' },
                { text: 'Deadline', value: 'work_duration', sortable: false, align: 'center' },
                { text: 'Actions', value: 'actions', sortable: false, align: 'center' },
            ],
        }
    },
    methods: {
        formatDate(date) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(date).toLocaleDateString('en-US', options);
        },

        async viewListofInterested(val) {
            const payload = {
                fow_id: val.fow_id,
                pr_id: val.id,
            }
            this.$store.commit('SET_INT_DIALOG', true);
            this.$store.commit('SET_JOB', val);
            await this.$store.dispatch('getInterested', payload)
        },

        deletePost(val) {
            const payload = {
                id: val.id
            }

            Swal.fire({
                text: "Are you sure to remove this post? This can't be undone",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes",
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$store.dispatch('deletepostedjob', payload).then((response) => {
                        Swal.fire("Post Removed", "Job Posted has been successfully removed.", "success");
                        this.fetchTable();
                    })
                }
            })


        },
        viewJob(val) {
            this.$store.commit('SET_JOB_DIALOG', true);
            this.$store.commit('SET_JOB', val);
        },
        openDialog() {
            this.$store.commit('SET_PJ_DIALOG', true);
        },
        async fetchTable() {
            const payload = {
                page: this.options.page,
                itemsPerPage: this.options.itemsPerPage
            };
            await this.$store.dispatch('getpostedJobs', payload).then((response) => {
            });
            this.load = false;
        },
        updateOptions(options) {
            this.sortBy = options.sortBy[0];
            this.sortDesc = options.sortDesc[0];
            this.fetchTable();
        }
    },
    computed: {
        ...mapGetters([
            'GET_PJ_DIALOG',
            'GET_PJs',
            'GET_ROLE',
            'GET_JOB_DIALOG',
            'GET_INT_DIALOG',
        ]),

        userRole() {
            return this.GET_ROLE;
        }
    },
    components: {
        PostJobDialog,
        ViewJob,
        ViewListsInterestedDialog,
    },
    watch: {
        options: {
            handler() {
                this.fetchTable();
            },
            deep: true,
        },
    },
    mounted() {
        // this.fetchTable();
    }
}
</script>
