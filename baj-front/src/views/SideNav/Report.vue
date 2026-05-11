<template>
    <v-container>
        <v-card flat tile elevation="2">
            <v-card-title>
                <v-btn-toggle mandatory>
                    <v-btn tile small elevation="0" color="yellow" @click="firstWindow">List of Reports</v-btn>
                    <v-btn tile small elevation="0" color="yellow" @click="secondWindow">Report Templates</v-btn>
                </v-btn-toggle>
                <v-spacer></v-spacer>
                <v-btn tile small elevation="0" color="primary" v-if="this.GET_RWINDOW == 2" @click="addTemplate">Add a
                    Report
                    Template</v-btn>
            </v-card-title>
            <v-divider></v-divider>
            <v-window>
                <v-window-item v-if="this.GET_RWINDOW == 1">
                    <v-col>
                        <v-card flat tile>
                            <ReportedTable />
                        </v-card>
                    </v-col>
                </v-window-item>
                <v-window-item v-else>
                    <v-col>
                        <v-card flat tile>
                            <ReportTemplateTableVue />
                            <ReportTemplateDialog v-if="this.GET_RWINDOW == 2" />
                        </v-card>
                    </v-col>
                </v-window-item>
            </v-window>
        </v-card>
    </v-container>
</template>

<script>
import { mapGetters } from "vuex";
import ReportedTable from "../Tables/ReportedTable.vue";
import ReportTemplateTableVue from "../Tables/ReportTemplateTable.vue";
import ReportTemplateDialog from "../Dialogs/ReportTemplateDialog.vue";

export default {
    data() {
        return {
        }
    },
    methods: {
        addTemplate() {
            this.$store.commit("SET_RT_MODE", "Create");
            this.$store.commit("SET_RT_VAL", true);
        },
        firstWindow() {
            this.$store.commit("SET_RWINDOW", 1);
        },
        secondWindow() {
            this.$store.commit("SET_RWINDOW", 2);
        },
    },
    computed: {
        ...mapGetters([
            'GET_RWINDOW'
        ])
    },
    components: {
        ReportedTable,
        ReportTemplateTableVue,
        ReportTemplateDialog,
    }

}
</script>