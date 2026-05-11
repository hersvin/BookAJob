<template>
  <v-card tile>
    <v-simple-table fixed-header v-if="this.show == true">
      <template>
        <thead>
          <tr>
            <th class="text-left font-weight-medium">Booker Name</th>
            <th class="text-left font-weight-medium">Work</th>
            <th class="text-left font-weight-medium">Status</th>
            <th class="text-left font-weight-medium">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="text-left">
              Name: <strong>{{ this.workerBooking.contact_person }}</strong
              ><br />
              Address: <strong>{{ this.workerBooking.address }}</strong
              ><br />
              Contact: <strong>{{ this.workerBooking.bookingnum }}</strong
              ><br />
              Remarks:
              <label class="font-italic">{{
                this.workerBooking.remarks
              }}</label>
            </td>
            <td class="text-left">
              <strong
                >{{ this.workerBooking.work }} - ₱{{ this.workerBooking.price
                }}<br />
                <v-btn
                  x-small
                  tile
                  color="primary"
                  @click="ifClicked(bookingid)"
                  v-if="this.GET_BOOKING_STATUS == 1"
                  >Change</v-btn
                >
              </strong>
            </td>
            <td class="text-left">
              <v-chip :color="colors" pill>{{ this.status }}</v-chip>
            </td>
            <td class="text-left" v-if="this.GET_BOOKING_STATUS == 1">
              <v-btn
                x-small
                tile
                color="green white--text"
                @click="acceptBooking(bookingid)"
                >Accept</v-btn
              >
              <v-btn
                x-small
                tile
                color="red white--text"
                @click="declineBooking(bookingid)"
                >Decline</v-btn
              >
            </td>
            <td class="text-left" v-else-if="this.GET_BOOKING_STATUS == 2">
              <v-btn
                x-small
                tile
                color="red white--text"
                @click="cancelBooking(bookingid)"
                >Cancel</v-btn
              >
            </td>
            <td class="text-left" v-else>
              <v-btn x-small tile color="green" text
                >Transaction Completed</v-btn
              >
            </td>
          </tr>
        </tbody>
        <!-- Dialog -->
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
    <CancelDialog />
  </v-card>
</template>

<script>
import Swal from "sweetalert2";
import { mapGetters } from "vuex";
import echo from "@/broadcasting/echo-config.js";

import CancelDialog from "@/views/Dialogs/CancelDialog.vue";
export default {
  data() {
    return {
      status: null,
      colors: null,
      workerBooking: {},
      bookingid: null,
      dialogWidth: "30%",
      ifChange: false,
      newPrice: null,
      rules: {
        validPrice: [
          (value) =>
            /^(?:\d{1,3}(?:,\d{3})*|\d+)(?:\.\d{2})?$/.test(value) ||
            "Please remove spaces or special characters.",
        ],
      },
      show: false,
    };
  },
  methods: {
    checkForUpdates() {
      this.$store.dispatch("getWorkerRecord").then((response) => {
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

          // Not covered by the if else block
          this.workerBooking = response.data;
          this.bookingid = response.data.booking_id;
        } else {
          this.show = false;
          echo.leaveChannel(`book-a-job.` + this.GET_WORKER_BOOKING.booking_id);
        }
      });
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
    ifClicked(val) {
      this.ifChange = true;
    },
    closePrice() {
      this.ifChange = false;
      this.newPrice = null;
    },
    declineBooking(id) {
      const payload = {
        id: id,
      };
      Swal.fire({
        text: "Are you sure to decline this booking?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Okay",
      }).then((result) => {
        if (result.isConfirmed) {
          this.$store.dispatch("cancelBooking", payload).then(() => {
            Swal.fire("Success", "Booking Declined", "success");
            echo.leaveChannel(
              `book-a-job.` + this.GET_WORKER_BOOKING.booking_id
            );
            this.checkForUpdates();
          });
        }
      });
    },
    acceptBooking(id) {
      const payload = {
        id: id,
      };
      Swal.fire({
        text: "Do you want to Accept this Booking",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Okay",
      }).then((result) => {
        if (result.isConfirmed) {
          this.$store.dispatch("acceptBooking", payload).then(() => {
            Swal.fire("Success", "Booking Accepted", "success");
          });
        }
      });
    },
    // Cancel booking is when the booking is accepted then want to be cancelled by the worker
    cancelBooking(id) {
      this.$store.commit("SET_CANCEL_DIALOG", true);
      this.$store.commit("SET_CANCEL_ID", id);
      echo.leaveChannel(`book-a-job.` + this.GET_WORKER_BOOKING.booking_id);
      this.checkForUpdates();
    },

    listenForPrivateChannelEvents() {
      try {
        const channel = echo.channel(
          `book-a-job.` + this.GET_WORKER_BOOKING.booking_id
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

  mounted() {
    this.checkForUpdates();
    this.listenForPrivateChannelEvents();
  },

  computed: {
    ...mapGetters(["GET_WORKER_BOOKING", "GET_BOOKING_STATUS"]),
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
    CancelDialog,
  },
};
</script>
