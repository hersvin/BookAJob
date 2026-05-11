<template>
    <v-row class="mt-5">
        <v-col>
            <v-btn small dense color="primary" class="mb-5" @click="addWorker()">Add Worker</v-btn>
            <v-container>
                <WorkerListsTable />
            </v-container>
            <WorkerListsDialog v-if="GET_DIALOG_STATUS == true" />
        </v-col>
    </v-row>
</template>

<script>
import WorkerListsTable from "@/views/Tables/WorkerListsTable.vue";
import WorkerListsDialog from "@/views/Dialogs/WorkerListsDialog.vue";

import { mapGetters } from "vuex";

export default {
    data() {
        return {
        }
    },
    methods: {
        addWorker() {
            this.$store.commit("SET_DIALOG_STATE_MODE", "ADD")
            this.$store.commit("SET_DIALOG_STATUS", true)
        }
    },
    components: {
        WorkerListsTable,
        WorkerListsDialog
    },
    computed: {
        ...mapGetters([
            'GET_DIALOG_STATE_MODE',
            'GET_DIALOG_STATUS'
        ])
    }
}
</script>