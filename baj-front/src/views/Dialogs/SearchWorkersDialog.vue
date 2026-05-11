<template>
    <v-dialog v-model="this.GET_SEARCH_BOOKER" persistent width="700" class="search-worker-dialog">
        <v-card>
            <v-card-title class="mb-3">
                <h4>Search Workers</h4>
                <v-spacer></v-spacer>
                <v-btn outlined small icon @click="closeDialog"><v-icon color="red">mdi-close-circle</v-icon></v-btn>
            </v-card-title>
            <v-card-subtitle class="d-flex">
                <v-autocomplete dense outlined :items="workerlists" item-text="work_category" item-value="id"
                    @change="getId" class="flex-grow-1"></v-autocomplete>
                <div class="mt-1 ml-3">
                    <v-btn small @click="searchWorkers">
                        Search<v-icon color="primary">mdi-magnify</v-icon>
                    </v-btn>
                </div>
            </v-card-subtitle>
            <v-card-text>
                <OnlineWorkersTable />
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import OnlineWorkersTable from "../Tables/OnlineWorkersTable.vue";
import { mapGetters } from "vuex";
export default {
    data() {
        return {
            workerlists: [],
            toSearch: {
                id: null,
                itemsPerPage: 10,
                page: 1,
                total: 0
            },

        }
    },
    methods: {
        closeDialog() {
            this.$store.commit("SET_SEARCH_BOOKER", false);
            this.$store.commit("SET_ONLINE_WORKERS", []);
            this.$store.commit("SET_CHOSEN_INFO", {});
            this.$store.commit("SET_BOOKER_DETAILS", {});
        },
        getId(selectedvalue) {
            this.toSearch.id = selectedvalue;
        },
        searchWorkers() {
            this.$store.commit('SET_PROFILE', []);
            let payload = {
                id: this.toSearch.id,
                itemsPerPage: this.toSearch.itemsPerPage,
                page: this.toSearch.page
            };
            this.$store.dispatch("getOnlineWorkers", payload).then((response) => {
                let onlinetotal = this.toSearch.total = response.data.data.total;
                this.$store.commit("SET_TOTAL", onlinetotal);
            });
        }
    },

    computed: {
        ...mapGetters([
            'GET_SEARCH_BOOKER',
            'GET_ALL_WORK',
            'GET_ONLINE_WORKERS',
            'GET_VALUE',
            'GET_TOTAL',
            'GET_LOADER',
        ])
    },

    components: {
        OnlineWorkersTable,
    },

    mounted() {
        this.$store.dispatch("getAllWork").then(() => {
            if (this.GET_ALL_WORK.data.data) {
                this.workerlists = this.GET_ALL_WORK.data.data
                    .map(item => ({ id: item.id, work_category: item.work_category }))
                    .flat();
            }
        });
    }

}
</script>

<style scoped>
.search-worker-dialog {
    z-index: 1000;
    /* Adjust the z-index value as needed */
}
</style>