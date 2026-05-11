<template>
    <v-card flat tile elevation="2">
        <v-card-title>
            Post Me As ...
            <v-btn small tile color="primary" elevation="1" @click="openPortfolio">Create Profile</v-btn>
            <v-spacer></v-spacer>
            <v-autocomplete class="ma-5" label="Select Especialization Here" dense :items="GET_FETCHED_ESP || []"
                item-text="work_category" item-value="id" @change="getmyprofile"></v-autocomplete>
        </v-card-title>
        <v-divider></v-divider>
        <v-card-text>
            <v-data-table :items="GET_PROFILE.data || []" :headers="headers" :server-items-length="GET_PROFILE.total"
                :options.sync="options" :items-per-page="itemsPerPage" :loading="load"
                loading-text="Loading... Please wait" :sort-by.sync="sortBy" :sort-desc.sync="sortDesc"
                :footer-props="{ 'items-per-page-options': itemsPerPageOptions }" @update:options="updateOptions">
                <template v-slot:[`item.actions`]="{ item }">
                    <v-btn color="primary" icon small @click="editprofile(item)">
                        <v-icon>mdi-pencil</v-icon>
                    </v-btn>
                    <v-btn color="red" icon small @click="deleteprofile(item)">
                        <v-icon>mdi-trash-can</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
            <PostWorkerDialog v-if="GET_PW_DIALOG == true" />
        </v-card-text>
    </v-card>

</template>

<script>
import { mapGetters } from "vuex";
import PostWorkerDialog from "/src/views/Dialogs/PostWorkerDialog";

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
                { text: "Work Industry", value: "work_category", sortable: false },
                { text: 'Actions', value: 'actions', sortable: false },
            ]
        }
    },

    methods: {
        openPortfolio() {
            this.$store.commit('SET_PW_MODE', 'Create');
            this.$store.commit('SET_PW_DIALOG', true);
        },
        getmyprofile(val) {
            this.load = true;
            const payload = {
                page: this.options.page,
                itemsPerPage: this.options.itemsPerPage,
                fow_id: val
            };
            this.$store.dispatch('getprofiles', payload);
            this.load = false;
        },
        async fetchEsp() {
            await this.$store.dispatch('getEspecialization');
        },
        updateOptions(options) {
            this.sortBy = options.sortBy[0];
            this.sortDesc = options.sortDesc[0];
            this.getmyprofile();
        },
        deleteprofile(val) {
        },
        editprofile(val) {
        }
    },

    computed: {
        ...mapGetters([
            'GET_PW_MODE',
            'GET_PW_DIALOG',
            'GET_FETCHED_ESP',
            'GET_PROFILE',
        ])
    },

    mounted() {
        this.fetchEsp();
    },

    components: {
        PostWorkerDialog,
    },

    watch: {
        options: {
            handler() {
                // this.getmyprofile();
            },
            deep: true,
        },
    },
}
</script>