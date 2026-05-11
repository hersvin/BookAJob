<template>
    <v-data-table :headers="headers" :items="onlineworkers" :loading="load" loading-text="Loading... Please wait"
        :server-items-length="total" :footer-props="{
        'items-per-page-options': itemsPerPageOptions
    }" :items-per-page="10">
        <template v-slot:item="{ item }">
            <tr>
                <td class="text-left">
                    <v-img max-width="100" max-height="100" :src="item.image_url"></v-img>
                </td>
                <td class="text-left">{{
        item.worker_name
    }}</td>
                <td class="text-center">
                    <v-btn small icon color="primary" @click="chooseWorker(item)"><v-icon>mdi-eye</v-icon></v-btn>
                </td> <!-- Adjust this based on your data structure -->
            </tr>
        </template>

    </v-data-table>
</template>


<script>
import { mapGetters } from 'vuex';

export default {
    data() {
        return {
            action: null,
            headers: [
                // I do not know what to put in my values
                { text: "Worker", values: "file_name", sortable: false },
                { text: "Name", values: "first_name", sortable: false },
                { text: "Actions", values: "actions", align: "center", sortable: false }
            ],
            onlineworkers: [],
            itemsPerPageOptions: [10, 20, 30, 40, 50, -1],
            options: {},
            load: true,
            total: 0,
            workerimg: null,
        }
    },
    methods: {
        chooseWorker(item) {
            const payload = {
                fow_id: item.work_id,
                user_id: item.worker_id
            }
            this.$store.dispatch('getprofiles', payload);
            this.$store.dispatch('getSkills', payload);
            this.$store.commit("SET_CHOSEN_VAL", true);
            this.$store.commit("SET_CHOSEN_INFO", item);
        }
    },

    computed: {
        ...mapGetters([
            'GET_ONLINE_WORKERS',
            'GET_PAYLOAD',
            'GET_TOTAL',
            'GET_LOADER',
            'GET_CHOSEN_VAL',
        ])
    },

    mounted() {

    },

    watch: {
        GET_ONLINE_WORKERS(val) {
            if (val) {
                this.onlineworkers = val.filter(item => ({
                    first_name: item.first_name,
                    last_name: item.last_name,
                    middle_name: item.middle_name,
                    suffix: item.suffix,
                    gender: item.gender,
                    longitude: item.longitude,
                    latitude: item.latitude,
                    work_category: item.work_category,
                    image_url: item.image_url,
                    id: item.id,
                    file_name: item.file_name,
                    file_path: item.file_path
                }));
                this.total = this.GET_TOTAL;
                this.load = false;
            }
        }
    },

    components: {

    }


}
</script>