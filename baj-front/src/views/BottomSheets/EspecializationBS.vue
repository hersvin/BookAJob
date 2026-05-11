<template>
    <v-bottom-sheet v-model="this.GET_SHEET_STATE" persistent inset>
        <v-card>
            <v-card-title>
                Especialization
                <v-spacer></v-spacer>
                <v-btn small icon outlined color="red" @click="closeSheet()" @keydown.esc="closeSheet()"><v-icon>
                        mdi-close-circle
                    </v-icon></v-btn>
            </v-card-title>
            <v-card-subtitle></v-card-subtitle>
            <v-divider></v-divider>
            <v-card-text class="mt-5">
                <v-combobox outlined dense deletable small-chips multiple solo :items="GET_ALL_WORK?.data || []"
                    item-text="work_category" item-value="id" @change="getWorkID"
                    v-model="GET_FETCHED_ESP"></v-combobox>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn v-if="this.GET_FETCHED_ESP.length == 0" small color="yellow lighten-1"
                        @click="storeEsp()">Add
                        Specialization</v-btn>
                    <v-btn v-if="this.GET_FETCHED_ESP.length != 0" :disabled="disabled" small color="yellow lighten-1"
                        @click="updateEsp()">Update
                        Specialization</v-btn>
                    <v-spacer></v-spacer>
                </v-card-actions>
            </v-card-text>
        </v-card>
    </v-bottom-sheet>
</template>

<script>
import Swal from "sweetalert2";
import { mapGetters } from 'vuex';

export default {
    data() {
        return {
            list: [], // Lists of Work Categories
            idvalue: [], // In this array, the selected array of users will be stored here before dispatch
            fetchedEsp: [], // In this array, fetched array of users from the database
            disabled: false,
        }
    },
    methods: {
        closeSheet() {
            this.$store.commit("SET_SHEET_STATE", false);
            this.$store.commit('SET_SHEET_MODE', null);
            this.idvalue = []

        },
        getWorkID(data) {
            this.idvalue = data.map(item => item.id);
        },
        storeEsp() {
            const payload = {
                id: JSON.parse(JSON.stringify(this.idvalue)),
            }
            this.$store.dispatch("storeEspecialization", payload).then((response) => {
                if (response.status == 200 || 201) {
                    Swal.fire({
                        text: response.message,
                        icon: "success",
                    });
                    this.$store.dispatch("getEspecialization");
                    this.closeSheet();
                }
            });
        },
        updateEsp() {
            const payload = {
                id: JSON.parse(JSON.stringify(this.idvalue)),
            }
            this.$store.dispatch("updateEspecialization", payload).then((response) => {
                if (response.status == 200 || 201) {
                    Swal.fire({
                        text: response.message,
                        icon: "success",
                    });
                }
                this.$store.dispatch("getEspecialization");
                this.closeSheet();
            })
        },
        reloadEsp() {
            this.$store.dispatch("getEspecialization").then(() => {
                if (this.GET_FETCHED_ESP) {
                    this.fetchedEsp = this.GET_FETCHED_ESP
                        .map(item => ({ id: item.id, work_category: item.work_category }))
                }
            });
        },
        fetchEsp() {
            this.$store.dispatch("getAllWork");
        }
    },

    computed: {
        ...mapGetters([
            'GET_SHEET_MODE',
            'GET_SHEET_STATE',
            'GET_ALL_WORK',
            'GET_FETCHED_ESP',
        ]),

    },

    watch: {
        idvalue: {
            handler(newVal) {
                this.disabled = newVal.length === 0;
            },
            deep: true // Watch for changes inside the array
        }
    },

    mounted() {
        this.fetchEsp();
        this.reloadEsp();
    },

}
</script>