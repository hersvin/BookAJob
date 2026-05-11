<template>
  <v-card tile>
    <v-simple-table fixed-header v-if="this.show == true">
      <template>
        <thead>
          <tr>
            <th class="text-left font-weight-medium">Booked Worker</th>
            <th class="text-left font-weight-medium">Work</th>
            <th class="text-left font-weight-medium">Status</th>
            <th class="text-left font-weight-medium">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="text-left">
              <strong>{{ this.bookerBooking.worker_name }}</strong
              ><br />
              <small>{{ this.bookerBooking.bookingnum }}</small
              ><br />
            </td>
            <td class="text-left">
              {{ this.bookerBooking.work }} - ₱{{ this.bookerBooking.price }}
              <v-btn
                x-small
                tile
                color="primary"
                v-if="this.GET_BOOKING_STATUS == 1"
                @click="ifClicked(bookingid)"
                >Change</v-btn
              >
            </td>
            <td class="text-left">
              <v-chip :color="colors" pill>{{ this.status }}</v-chip>
            </td>
            <td class="text-left" v-if="this.GET_BOOKING_STATUS == 1">
              <v-btn
                x-small
                tile
                color="red white--text"
                @click="cancelBooking(bookingid)"
                >Cancel</v-btn
              >
            </td>
            <td class="text-left" v-else-if="this.GET_BOOKING_STATUS == 2">
              <v-btn
                x-small
                tile
                color="primary white--text"
                @click="doneBooking(bookingid)"
                >Done</v-btn
              >
              <!-- <v-btn x-small tile color="red white--text" @click="cancelBooking(bookingid)">Cancel</v-btn> -->
            </td>
            <td class="text-left" v-else>
              <v-btn x-small tile color="green" text
                >Transaction Completed</v-btn
              >
            </td>
          </tr>
        </tbody>
        <v-dialog persistent v-model="ifChange" width="100%">
          <v-card>
            <v-card-title
              >Change Price
              <v-spacer></v-spacer>
              <v-btn small icon outlined @click="closePrice"
                ><v-icon color="red">mdi-close-circle</v-icon></v-btn
              >
            </v-card-title>
            <v-card-subtitle></v-card-subtitle>
            <v-divider></v-divider>
            <v-card-text>
              <v-text-field
                dense
                outlined
                label="Input New Price"
                maxlength="5"
                v-model="newPrice"
                :rules="rules.validPrice"></v-text-field>
              <v-btn
                x-small
                tile
                color="green white--text"
                @click="changePrice()"
                >Change</v-btn
              >
            </v-card-text>
          </v-card>
        </v-dialog>
      </template>
    </v-simple-table>
    <v-simple-table v-if="this.show == false">
      <template>
        <thead>
          <tr>
            <th class="text-left font-weight-medium">Booked Worker</th>
            <th class="text-left font-weight-medium">Work</th>
            <th class="text-left font-weight-medium">Status</th>
            <th class="text-left font-weight-medium">Actions</th>
          </tr>
        </thead>
        <tbody class="text-center">
          <tr>
            <td colspan="4">No Records Found</td>
          </tr>
        </tbody>
      </template>
    </v-simple-table>
    <DoneDialogVue />
  </v-card>
</template>

<script>
import Swal from "sweetalert2";
import { mapGetters } from "vuex";
import echo from "@/broadcasting/echo-config.js";

import DoneDialogVue from "../Dialogs/DoneDialog.vue";
export default {
  methods: {
    doneBooking(id) {
      this.$store.commit("SET_DONE_DIALOG", true);
      this.$store.commit("SET_DONE_ID", id);
    },
    checkForUpdates() {
      this.$store.dispatch("getBookerRecord").then((response) => {
        if (response.data) {
          this.show = true;
          if (response.data.status === "1") {
            this.status = "Processing";
            this.colors = "green";
          } else if (response.data.status === "2") {
            this.status = "Ongoing";
            this.colors = "yellow";
          } else if (response.data.status == "3") {
            this.status = "Done";
            this.colors = "primary";
          } else if (response.data.status == "4") {
            this.status = "Declined by Worker";
            this.colors = "red";
          } else if (response.data.status == "5") {
            this.status = "Cancelled by Booker";
            this.colors = "red";
          } else if (response.data.status == "6") {
            this.status = "Cancelled by Worker";
            this.colors = "red";
          }

          // Not covered by if else block
          this.bookerBooking = response.data;
          this.bookingid = response.data.booking_id;
        } else {
          this.show = false;
          echo.leaveChannel(`book-a-job.` + this.GET_BOOKER_BOOKING.booking_id);
        }
      });
    },
    cancelBooking(id) {
      const payload = {
        id: id,
      };
      Swal.fire({
        text: "Are you sure to cancel booking?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Okay",
      }).then((result) => {
        if (result.isConfirmed) {
          this.$store.dispatch("cancelBooking", payload).then(() => {
            Swal.fire("Success", "Booking Cancelled", "success");
            const channel = echo.leaveChannel(
              `book-a-job.` + this.GET_BOOKER_BOOKING.booking_id
            );
            this.checkForUpdates();
          });
        }
      });
    },
    ifClicked(val) {
      this.ifChange = true;
    },
    closePrice() {
      this.ifChange = false;
      this.newPrice = null;
    },
    changePrice() {
      if (
        this.newPrice == "" ||
        this.newPrice == null ||
        this.newPrice == undefined
      ) {
        Swal.fire({
          text: "Cannot be Empty",
          icon: "warning",
        });
      } else {
        const payload = {
          id: this.bookingid,
          price: this.newPrice,
        };

        this.$store.dispatch("updatePrice", payload).then(() => {
          this.ifChange = false;
          this.newPrice = null;
          this.checkForUpdates();
        });
      }
    },
    listenForPrivateChannelEvents() {
      try {
        const channel = echo.channel(
          `book-a-job.` + this.GET_BOOKER_BOOKING.booking_id
        );
        channel.listen("ChangePrice", (e) => {
          this.handlePriceChange(e.bookingId, e.newPrice);
          Swal.fire({
            text: "Price has been Changed to " + e.newPrice,
            icon: "warning",
          });
          this.checkForUpdates();
        });
      } catch (error) {
        console.error("Error subscribing to channel:", error);
      }
    },
    handlePriceChange(productId, newPrice) {},
  },
  data() {
    return {
      bookerBooking: {},
      bookingid: null,
      status: null,
      colors: null,
      show: false,
      newPrice: null,
      ifChange: false,
      rules: {
        validPrice: [
          (value) =>
            /^(?:\d{1,3}(?:,\d{3})*|\d+)(?:\.\d{2})?$/.test(value) ||
            "Please remove spaces or special characters.",
        ],
      },
      dialogWidth: "30%",
      bookingId: null,
    };
  },
  mounted() {
    this.checkForUpdates();
    this.listenForPrivateChannelEvents();
  },
  computed: {
    ...mapGetters([
      "GET_BOOKER_BOOKING",
      "GET_BOOKING_STATUS",
      "GET_DONE_DIALOG",
    ]),
  },
  watch: {
    "$vuetify.breakpoint.width"(newWidth) {
      if (newWidth < 600) {
        this.dialogWidth = "90%";
      } else {
        this.dialogWidth = "30%";
      }
    },
  },

  components: {
    DoneDialogVue,
  },
};
</script>
