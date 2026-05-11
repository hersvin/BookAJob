<template>
<<<<<<< Updated upstream
    <v-sheet>
        <v-container>
            <v-autocomplete hide-details label="Booking Status" @change="changeStatus" :items="statuses"
                item-text="text" item-value="value"></v-autocomplete>
            <v-data-table :headers="headers" :items="GET_BOOKER_HSTRY?.data || []" disable-sort
                :server-items-length="GET_BOOKER_HSTRY?.total" :options.sync="options" :footer-props="{
                'items-per-page-options': itemsPerPageOptions
            }" :loading="load" loading-text="Loading... Please wait">
                <!-- Standard Viewing ACTION -->
                <template v-slot:[`item.action`]="{ item }" v-if="GET_STATUS_FILTER == 1">
                    <v-btn color="warning" icon small>
                        <v-icon>mdi-eye</v-icon>
                    </v-btn>
                </template>
                <template v-slot:[`item.action`]="{ item }" v-else-if="GET_STATUS_FILTER == 2">
                    <v-btn color="warning" icon small>
                        <v-icon>mdi-eye</v-icon>
                    </v-btn>
                </template>
                <!-- Payout ACTION -->
                <template v-slot:[`item.action`]="{ item }" v-else-if="GET_STATUS_FILTER == 3">
                    <v-btn color="success" icon small @click="payWorker(item)">
                        <v-icon>mdi-cash-multiple</v-icon>
                    </v-btn>
                </template>
                <!-- Ratings / Report ACTION -->
                <template v-slot:[`item.action`]="{ item }" v-else-if="GET_STATUS_FILTER == 4">
                    <!-- Report -->
                    <v-btn color="red" icon small @click="reportHistory(item)">
                        <v-icon>mdi-exclamation-thick</v-icon>
                    </v-btn>
                    <ReportDialog v-if="GET_RD == true" />
                    <!-- Rate -->
                    <v-btn color="warning" icon small @click="rateWorker(item)">
                        <v-icon>mdi-star</v-icon>
                    </v-btn>
                    <DoneDialog v-if="GET_DONE_DIALOG == true" />
                </template>
                <template v-slot:[`item.work_duration`]="{ item }">
                    {{ formatDate(item.work_duration) }}
                </template>
            </v-data-table>
            <PaypalDialog v-if="GET_PP_DIALOG == true" />
        </v-container>
    </v-sheet>
=======
  <v-sheet>
    <v-container>
      <v-autocomplete
        hide-details
        label="Booking Status"
        @change="changeStatus"
        :items="statuses"
        item-text="text"
        item-value="value"></v-autocomplete>
      <v-data-table
        :headers="headers"
        :items="GET_BOOKER_HSTRY?.data || []"
        disable-sort
        :server-items-length="GET_BOOKER_HSTRY?.total"
        :options.sync="options"
        :footer-props="{
          'items-per-page-options': itemsPerPageOptions,
        }"
        :loading="load"
        loading-text="Loading... Please wait">
        <!-- Standard Viewing ACTION -->
        <template
          v-slot:[`item.action`]="{ item }"
          v-if="GET_STATUS_FILTER == 1">
          <v-btn color="warning" icon small @click="viewAssigned(item)">
            <v-icon>mdi-eye</v-icon>
          </v-btn>
        </template>
        <template
          v-slot:[`item.action`]="{ item }"
          v-else-if="GET_STATUS_FILTER == 2">
          <v-btn color="warning" icon small @click="viewAssigned(item)">
            <v-icon>mdi-eye</v-icon>
          </v-btn>
        </template>
        <!-- Payout ACTION -->
        <template
          v-slot:[`item.action`]="{ item }"
          v-else-if="GET_STATUS_FILTER == 3">
          <v-btn color="success" icon small @click="payWorker(item)">
            <v-icon>mdi-cash-multiple</v-icon>
          </v-btn>
        </template>
        <!-- Ratings / Report ACTION -->
        <template
          v-slot:[`item.action`]="{ item }"
          v-else-if="GET_STATUS_FILTER == 4">
          <!-- Report -->
          <v-btn color="red" icon small @click="reportHistory(item)">
            <v-icon>mdi-exclamation-thick</v-icon>
          </v-btn>
          <ReportDialog v-if="GET_RD == true" />
          <!-- Rate -->
          <v-btn color="warning" icon small @click="rateWorker(item)">
            <v-icon>mdi-star</v-icon>
          </v-btn>
          <DoneDialog v-if="GET_DONE_DIALOG == true" />
        </template>
        <template v-slot:[`item.work_duration`]="{ item }">
          {{ formatDate(item.work_duration) }}
        </template>
      </v-data-table>
      <PaypalDialog v-if="GET_PP_DIALOG == true" />
      <ViewJobDialog v-if="GET_JOB_DIALOG == true" />
    </v-container>
  </v-sheet>
>>>>>>> Stashed changes
</template>

<script>
import Swal from "sweetalert2";
import { mapGetters } from "vuex";
import ReportDialog from "../Dialogs/ReportDialog";
import PaypalDialog from "../Dialogs/PaypalDialog.vue";
import DoneDialog from "../Dialogs/DoneDialog.vue";
<<<<<<< Updated upstream
=======
import ViewJobDialog from "../Dialogs/ViewJobDialog.vue";
>>>>>>> Stashed changes
import { loadScript } from "@paypal/paypal-js";
export default {
  data() {
    return {
      headers: [
        {
          text: "Reference No.",
          value: "reference_number",
          align: "start",
          sortable: false,
        },
        { text: "Name", value: "name", align: "start", sortable: false },
        { text: "Price", value: "price", align: "start", sortable: false },
        {
          text: "Industry",
          value: "work_category",
          align: "start",
          sortable: false,
        },
        {
          text: "Task Description",
          value: "scope_of_works",
          align: "start",
          sortable: false,
        },
        {
          text: "Deadline",
          value: "work_duration",
          align: "start",
          sortable: false,
        },
        {
          text: "City",
          value: "city_address",
          align: "start",
          sortable: false,
        },
        {
          text: "Street",
          value: "street_address",
          align: "start",
          sortable: false,
        },
        { text: "Actions", value: "action", align: "start", sortable: false },
      ],
      itemsPerPageOptions: [10, 20, 30, 40, 50, -1],
      options: {},
      total: 0,
      load: true,
      statuses: [
        { text: "Assigned", value: 1 },
        { text: "Ongoing", value: 2 },
        { text: "Waiting for Payment", value: 3 },
        { text: "Done or Paid", value: 4 },
      ],
      selectedstatus: null,
    };
  },

  methods: {
    viewAssigned(val) {
      this.$store.commit("SET_JOB_DIALOG", true);
      this.$store.commit("SET_JOB", val);
      console.log(val);
    },
    rateWorker(item) {
      this.$store.commit("SET_DONE_DIALOG", true);
      this.$store.commit("SET_HSTRY", item);
    },
    async payWorker(item) {
      this.$store.commit("SET_TO_PAY", item);
      this.$store.commit("SET_PP_DIALOG", true);
    },
    changeStatus(val) {
      this.$store.commit("SET_BOOKER_HSTRY", []);
      this.selectedstatus = val;
      this.$store.commit("SET_STATUS_FILTER", val);
      this.loadHistory();
    },
    loadHistory() {
      const role = this.GET_ROLE;
      const payload = {
        itemsPerPage: this.options.itemsPerPage,
        page: this.options.page,
        status: this.selectedstatus,
      };
      if (role == 2) {
        this.$store.dispatch("bookerHistory", payload).then((response) => {
          this.load = false;
        });
      } else {
        return;
      }
    },
    reportHistory(val) {
      this.$store.commit("SET_HSTRY", val);
      this.$store.commit("SET_RD", true);
    },
    formatDate(date) {
      const options = { year: "numeric", month: "long", day: "numeric" };
      return new Date(date).toLocaleDateString("en-US", options);
    },
  },

  computed: {
    ...mapGetters([
      "GET_BOOKER_HSTRY",
      "GET_ROLE",
      "GET_RD",
      "GET_HSTRY",
      "GET_STATUS_FILTER",
      "GET_PP_DIALOG",
      "GET_DONE_DIALOG",
      "GET_JOB_DIALOG",
    ]),
  },

  mounted() {
    // this.loadHistory();
  },

  watch: {
    options: {
      handler(val) {
        if (val.itemsPerPage < 0) {
          this.options.itemsPerPage = this.GET_BOOKER_HSTRY.total;
        }
        this.loadHistory();
      },
      deep: true,
    },
  },

<<<<<<< Updated upstream
    methods: {
        rateWorker(item) {
            this.$store.commit('SET_DONE_DIALOG', true);
            this.$store.commit('SET_HSTRY', item);
        },
        async payWorker(item) {
            this.$store.commit('SET_TO_PAY', item);
            this.$store.commit('SET_PP_DIALOG', true);
        },
        changeStatus(val) {
            this.$store.commit('SET_BOOKER_HSTRY', []);
            this.selectedstatus = val;
            this.$store.commit('SET_STATUS_FILTER', val);
            this.loadHistory();
        },
        loadHistory() {
            const role = this.GET_ROLE;
            const payload = {
                itemsPerPage: this.options.itemsPerPage,
                page: this.options.page,
                status: this.selectedstatus,
            };
            if (role == 2) {
                this.$store.dispatch("bookerHistory", payload).then((response) => {
                    this.load = false;
                })
            } else {
                return
            }
        },
        reportHistory(val) {
            this.$store.commit('SET_HSTRY', val);
            this.$store.commit('SET_RD', true);
        },
        formatDate(date) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(date).toLocaleDateString('en-US', options);
        },
    },

    computed: {
        ...mapGetters([
            'GET_BOOKER_HSTRY',
            'GET_ROLE',
            'GET_RD',
            'GET_HSTRY',
            'GET_STATUS_FILTER',
            'GET_PP_DIALOG',
            'GET_DONE_DIALOG',
        ])
    },

    mounted() {
        // this.loadHistory();
    },

    watch: {
        options: {
            handler(val) {
                if (val.itemsPerPage < 0) {
                    this.options.itemsPerPage = this.GET_BOOKER_HSTRY.total
                }
                this.loadHistory();
            },
            deep: true,
        },
    },

    components: {
        ReportDialog,
        PaypalDialog,
        DoneDialog,
    }
}
</script>
=======
  components: {
    ReportDialog,
    PaypalDialog,
    DoneDialog,
    ViewJobDialog,
  },
};
</script>
>>>>>>> Stashed changes
