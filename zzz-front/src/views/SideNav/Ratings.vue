<template>
    <v-container>
        <v-card flat tile elevation="2">
            <v-card-title>
                <v-btn-toggle mandatory>
                    <v-btn tile small elevation="0" color="yellow" @click="ratingWindowOne">List of Ratings</v-btn>
                    <v-btn tile small elevation="0" color="yellow" @click="ratingWindowTwo">Ratings Template</v-btn>
                </v-btn-toggle>
                <v-spacer></v-spacer>
                <v-btn tile small elevation="0" color="primary" @click="addRateTemplate" v-if="GET_RATE_WINDOW == 2">Add
                    a
                    Ratings
                    Template</v-btn>
                <v-text-field v-model="search" append-icon="mdi-magnify" label="Search" v-else single-line hide-details
                    dense @keyup.enter="searchbyRef"></v-text-field>
            </v-card-title>
            <v-divider></v-divider>
            <v-window>
                <v-window-item v-if="this.GET_RATE_WINDOW == 1">
                    <v-col>
                        <v-card flat tile>
                            <RatingsTable />
                        </v-card>
                    </v-col>
                </v-window-item>
                <v-window-item v-else>
                    <v-col>
                        <v-card flat tile>
                            <RatingsTemplate />
                            <RatingTemplateDialog />
                        </v-card>
                    </v-col>
                </v-window-item>
            </v-window>
        </v-card>
    </v-container>
</template>

<script>
import { mapGetters } from 'vuex';
import Swal from "sweetalert2";
import RatingsTable from '../Tables/RatingsTable.vue';
import RatingsTemplate from "../Tables/RatingsTemplaTable.vue";
import RatingTemplateDialog from '../Dialogs/RatingTemplateDialog.vue';
export default {
    data() {
        return {
            search: '',
        }
    },
    methods: {
        searchbyRef() {
            const payload = {
                reference_number: this.search
            }
            if (!this.search) {
                Swal.fire({
                    title: "Empty Field",
                    text: "Please input the reference number.",
                    icon: "warning"
                });
            } else {
                this.$store.dispatch('searchbyRN', payload).then((response) => {
                    this.$store.commit('SET_RATING_RECORDS', response);
                    //Create that it will open a dialog here
                })
            }

        },
        addRateTemplate() {
            this.$store.commit('SET_RATE_DIALOG_VAL', true);
            this.$store.commit('SET_RATE_DIALOG_MODE', 'Create');
        },
        ratingWindowTwo() {
            this.$store.commit("SET_RATE_WINDOW", 2);
        },
        ratingWindowOne() {
            this.$store.commit("SET_RATE_WINDOW", 1);
        },
    },
    computed: {
        ...mapGetters([
            'GET_RATE_WINDOW'
        ])
    },
    components: {
        RatingsTable,
        RatingsTemplate,
        RatingTemplateDialog,
    }

}
</script>