<template>
    <v-dialog v-model="GET_INT_DIALOG" persistent transition="dialog-top-transition">
        <v-card tile>
            <v-card-title>
                Interested Workers
                <v-spacer></v-spacer>
                <v-btn small icon outlined color="red" @click="closeDialog"><v-icon>mdi-close-circle</v-icon></v-btn>
            </v-card-title>
            <v-divider></v-divider>
            <v-card-subtitle></v-card-subtitle>
            <v-card-text>
                <v-list>
                    <v-list-item-group>
                        <!-- Check if GET_INT_DATA exists and has data, otherwise display fallback message -->
                        <template v-if="GET_INT_DATA && GET_INT_DATA.data && GET_INT_DATA.data.length">
                            <v-list-item v-for="(worker, index) in GET_INT_DATA.data" :key="index" class="mb-10">
                                <v-img max-width="50" max-height="50" :src="worker.image_url"></v-img>
                                <v-list-item-content>
                                    <v-list-item-title class="list-item-title" @click="showWorker(worker)">
                                        {{ index + 1 }}. {{ worker.name }}
                                    </v-list-item-title>
                                </v-list-item-content>
                            </v-list-item>
                            <v-divider class="mb-5 mt-5"></v-divider>
                        </template>
                        <template v-else>
                            <v-list-item>
                                <v-list-item-content>
                                    <v-list-item-title class="list-item-title">
                                        No worker took interest yet.
                                    </v-list-item-title>
                                </v-list-item-content>
                            </v-list-item>
                        </template>
                    </v-list-item-group>
                </v-list>

            </v-card-text>
        </v-card>
        <ViewWorkerDialog v-if="GET_PW === true" />
    </v-dialog>
</template>

<script>
import { mapGetters } from "vuex";
import Swal from "sweetalert2";
import ViewWorkerDialog from "../Dialogs/ViewWorkerDialog";

export default {
    data() {
        return {

        }
    },

    methods: {
        showWorker(val) {
            this.$store.commit('SET_PW', true);
            this.$store.commit('SET_WORKER', val);
            const payload = {
                user_id: val.worker_id,
                fow_id: val.fow_id
            }
            this.$store.dispatch('getworkerRating', payload);
            this.$store.dispatch('getprofiles', payload)
            this.$store.dispatch('getSkills', payload);
            this.$store.dispatch('getRatePrice', payload);

        },

        closeDialog() {
            this.$store.commit('SET_INT_DIALOG', false);
            this.$store.commit('SET_JOB', []);
            this.$store.commit("SET_INT_DATA", []);
            this.$store.commit("SET_PW", {});
            this.$store.commit("SET_PROFILE", []);
            this.$store.commit("SET_SKILLS", []);
            this.$store.commit("SET_RATE_PRICE", null);
            this.$store.commit('SET_WORKER', {});
        }
    },

    computed: {
        ...mapGetters([
            'GET_INT_DIALOG',
            'GET_INT_DATA',
            'GET_PW',
            'GET_PROFILE',
            'GET_SKILLS',
        ])
    },

    components: {
        ViewWorkerDialog
    }
}
</script>