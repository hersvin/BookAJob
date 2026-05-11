<template>
    <v-sheet>
        <v-dialog v-model="GET_PW" persistent>
            <v-card tile>
                <v-card-title>
                    <v-row>
                        {{ GET_WORKER.name }}
                        <v-spacer></v-spacer>
                        <!-- <v-btn small icon outlined color="red" @click="closeDialog()">
                            <v-icon>mdi-close-circle</v-icon>
                        </v-btn> -->
                        <v-btn small icon outlined color="blue"
                            @click="backDialog"><v-icon>mdi-arrow-left</v-icon></v-btn>
                    </v-row>
                </v-card-title>
                <v-divider></v-divider>
                <v-card-subtitle>
                    <v-row justify="center" class="mb-5 ma-5">
                        <v-avatar size="128" tile color="blue">
                            <v-img :src="GET_WORKER.image_url"></v-img>
                        </v-avatar>
                    </v-row>
                    <v-slide-group>
                        <v-slide-item v-for="(pic, index) in GET_PROFILE.data" :key="index">
                            <v-img :src="getFullImagePath(pic.file_path)" class="mr-3" height="150" width="150"
                                style="position: relative;">
                            </v-img>
                        </v-slide-item>
                    </v-slide-group>
                </v-card-subtitle>
                <v-card-text>
                    <v-rating :value="GET_WRKR_RTNG.average_rating" size="35" readonly half-increments
                        color="warning"></v-rating> {{ GET_WRKR_RTNG.average_rating }}/5
                    <v-chip-group>
                        <v-chip class="ma-3" v-for="(skills, index) in this.GET_SKILLS.data" :key="index">
                            {{ skills.skills }}
                        </v-chip>
                    </v-chip-group>
                    Rate: <strong>PHP {{ GET_RATE_PRICE }}.00</strong> <br>
                    <i>Contact Me At: </i><br>
                    <v-card-actions>
                        <v-row justify="center">
                            <i>{{ GET_WORKER.contact_number }}
                                | {{ GET_WORKER.email }}</i>
                        </v-row>
                    </v-card-actions>
                    <v-card-actions class="mt-3">
                        <v-row>
                            <v-btn small block tile color="primary" elevation="0" @click="assignWorker">Assign</v-btn>
                        </v-row>
                    </v-card-actions>
                </v-card-text>

            </v-card>
        </v-dialog>
    </v-sheet>
</template>

<script>
import { mapGetters } from "vuex";
import Swal from "sweetalert2";
export default {
    data() {
        return {
        }
    },
    methods: {
        backDialog() {
            this.$store.commit('SET_PW', false);
        },
        assignWorker() {
            const payload = {
                worker_id: this.GET_WORKER.worker_id,
                prid: this.GET_WORKER.pr_id,
            }
            this.$store.dispatch('assignWorker', payload).then(() => {
                this.$store.dispatch('getpostedJobs');
                this.closeDialog();
                Swal.fire({
                    text: "Wait for the Worker to Notice",
                    title: "Worker Assigned",
                    icon: "success"
                });
            });
        },

        closeDialog() {
            this.$store.commit('SET_PW', false);
            this.$store.commit("SET_RATE_PRICE", null);
            this.$store.commit("SET_SKILLS", []);
            this.$store.commit("SET_WORKER", {});
            this.$store.commit("SET_PROFILE", []);
            this.$store.commit("SET_WRKR_RTNG", []);
            this.$store.commit("SET_RATE_PRICE", null);
            this.$store.commit("SET_INT_DIALOG", false);
        },
        getFullImagePath(filePath) {
            const BASE_URL = 'http://127.0.0.1:8000/';
            // const BASE_URL = 'https://baj.ucc-bscs.com/storage/app/';
            return BASE_URL + filePath;
        },
    },
    computed: {
        ...mapGetters([
            'GET_PW',
            'GET_PROFILE',
            'GET_SKILLS',
            'GET_WORKER',
            'GET_RATE_PRICE',
            'GET_WRKR_RTNG',
        ])
    },
    watch: {
    },

}
</script>