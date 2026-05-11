<template>
  <v-dialog v-model="this.GET_CHOSEN_VAL" persistent width="100%" transition="dialog-top-transition" fullscreen>
    <v-card>
      <v-card-title>
        {{ GET_CHOSEN_INFO.worker_name }}
        <v-spacer>-</v-spacer>
        {{ GET_CHOSEN_INFO.work_category }}
        <v-spacer></v-spacer>
        <v-btn icon color="red" outlined small @click="closeBS" v-if="GET_WINDOW_VALUE === 1">
          <v-icon color="red">mdi-close-circle</v-icon>
        </v-btn>
        <v-btn icon outlined small @click="backBS" v-else-if="GET_WINDOW_VALUE === 2">
          <v-icon color="red">mdi-arrow-left-circle</v-icon>
        </v-btn>
      </v-card-title>
      <v-divider></v-divider>
      <v-window>
        <v-window-item v-if="GET_WINDOW_VALUE === 1">
          <v-card-subtitle>
            <v-slide-group>
              <v-slide-item v-for="(pic, index) in GET_PROFILE.data || []" :key="index">
                <v-img width="200" height="400" :src="getFullImagePath(pic.file_path)" class="mr-3"></v-img>
              </v-slide-item>
            </v-slide-group>
          </v-card-subtitle>
          <v-card-subtitle>
            <v-chip-group>
              <v-chip class="ma-3" v-for="(skills, index) in GET_SKILLS.data || []" :key="index">
              {{ skills.skills }}
              </v-chip>
            </v-chip-group>
          </v-card-subtitle>
          <v-card-text>
            <v-form @submit.prevent="submitBooking" ref="form">
              <v-col>
                <v-row cols="8">
                  <v-text-field dense outlined :rules="rules.lettersOnly" v-model="booking.contact_person"
                    label="Contact Person"></v-text-field>
                </v-row>
                <v-row cols="4">
                  <v-text-field dense outlined label="Contact #" :rules="rules.contact_number" maxlength="11"
                    v-model="booking.contact_number"></v-text-field>
                </v-row>
              </v-col>
              <v-col>
                <v-row cols="10">
                  <v-text-field dense outlined label="Address" :rules="rules.required"
                    v-model="booking.address"></v-text-field>
                </v-row>
                <v-row cols="2">
                  <v-btn tile block color="primary" elevation="0" @click="openMap">
                    PIN
                    <v-icon color="red">mdi-map-marker</v-icon>
                  </v-btn>
                </v-row>
              </v-col>
              <v-col>
                <v-row cols="9">
                  <v-textarea no-resize rows="4" dense outlined label="Remarks" v-model="booking.remarks"
                    :rules="rules.required"></v-textarea>
                </v-row>
                <v-row cols="3">
                  <v-text-field dense outlined label="Set Price" maxlength="5" :rules="rules.validPrice"
                    v-model="booking.price"></v-text-field>
                  <v-btn small elevation="0" type="submit" tile color="primary">Book</v-btn>
                </v-row>
              </v-col>
            </v-form>
          </v-card-text>
          <v-card-actions>
            <v-spacer></v-spacer>
          </v-card-actions>
        </v-window-item>
        <v-window-item tile v-else-if="GET_WINDOW_VALUE === 2">
          <Map />
        </v-window-item>
      </v-window>
    </v-card>
  </v-dialog>
</template>

<script>
import Map from "@/views/Map/BookingMap.vue";
import { mapGetters } from "vuex";
import Swal from "sweetalert2";
export default {
  data() {
    return {
      rules: {
        required: [(value) => !!value || "Field is required"],
        lettersOnly: [
          (value) => !!value || "Field is required",
          (value) =>
            /^[a-zA-Z,. ]+$/.test(value) ||
            "Only letters, spaces, dots, and commas are allowed",
        ],
        email: [
          (v) => !!v || "E-mail is required",
          (v) => /.+@.+\..+/.test(v) || "E-mail must be valid",
        ],
        contact_number: [
          (v) =>
            (v !== null && v !== undefined && /^\d+$/.test(v)) ||
            "Only numeric values are allowed",
          (v) =>
            (v !== null && v !== undefined && v.length >= 11) ||
            "Min 11 characters",
        ],
        validPrice: [
          (value) =>
            /^(?:\d{1,3}(?:,\d{3})*|\d+)(?:\.\d{2})?$/.test(value) ||
            "Please remove spaces or special characters.",
        ],
      },
      hasLocation: false,
      booking: {
        id: 0,
        contact_person: null,
        contact_number: null,
        address: null,
        remarks: null,
        price: 0,
        work: null,
      },
    };
  },
  methods: {
    closeBS() {
      this.$store.commit("SET_CHOSEN_VAL", false);
      this.$store.commit('SET_PROFILE', []);
      this.$store.commit('SET_SKILLS', []);
    },
    openMap() {
      this.$store.commit("SET_MAP_VAL", true);
      this.$store.commit("SET_WINDOW_VALUE", 2);
    },
    backBS() {
      this.$store.commit("SET_WINDOW_VALUE", 1);
    },
    clearBS() {
      this.$store.commit("SET_SEARCH_BOOKER", false);
      this.$store.commit("SET_ONLINE_WORKERS", []);
      this.$store.commit("SET_CHOSEN_INFO", []);
      this.$store.commit("SET_BOOKING_DETAILS", []);
      this.$store.commit("SET_TO_GO_LOCATION", [0, 0]);
      this.$store.commit("SET_CHOSEN_VAL", false);
      this.booking.contact_person = null;
      this.booking.contact_number = null;
      this.booking.address = null;
      this.booking.remarks = null;
      this.booking.price = 0;
    },
    submitBooking() {
      if (this.$refs.form.validate()) {
        if (this.booking.price <= 99) {
          Swal.fire({
            text: "Price is too low.",
            icon: "warning",
          });
        } else if (this.booking.price >= 10001) {
          Swal.fire({
            text: "Price is too high.",
            icon: "warning",
          });
        } else if (!this.hasLocation) {
          Swal.fire({
            text: "Location not Pinned. Pin a Location",
            icon: "warning",
          });
        } else {
          var payload = {
            worker_id: this.GET_CHOSEN_INFO.worker_id,
            contact_person: this.booking.contact_person,
            contact_number: this.booking.contact_number,
            address: this.booking.address,
            remarks: this.booking.remarks,
            longitude: this.GET_TO_GO_LOCATION[1],
            latitude: this.GET_TO_GO_LOCATION[0],
            price: this.booking.price,
            work: this.GET_CHOSEN_INFO.work_category,
            workerlong: this.GET_CHOSEN_INFO.longitude,
            workerlat: this.GET_CHOSEN_INFO.latitude,
          };
          this.$store.dispatch("initiateBooking", payload).then((response) => {
            if (response.status == 200) {
              Swal.fire({
                text: response.data.message,
                icon: "success",
              });
              this.$store.dispatch("getBookerRecord");
              this.clearBS();
            }
          });
          /* Add a vuex commit here that will disable the booking
                    if the booker is on process or negotiation with other worker */
        }
      } else {
        Swal.fire({
          text: "Please Check the Fields.",
          icon: "warning",
        });
      }
    },
    getFullImagePath(filePath) {
      if (filePath) {
        // const BASE_URL = 'http://127.0.0.1:8000/';
        const BASE_URL = 'https://baj.ucc-bscs.com/storage/app/';
        return BASE_URL + filePath;
      } else {
        return "https://media.istockphoto.com/vectors/no-image-available-sign-vector-id1138179183?k=6&m=1138179183&s=612x612&w=0&h=prMYPP9mLRNpTp3XIykjeJJ8oCZRhb2iez6vKs8a8eE=";
      }
    },
  },
  mounted() {
    this.$store.dispatch("getBookerDetails").then(() => {
      this.booking.contact_person = this.GET_BOOKER_DETAILS.data.name;
      this.booking.contact_number = this.GET_BOOKER_DETAILS.data.contact_number;
    });
  },
  computed: {
    ...mapGetters([
      "GET_CHOSEN_VAL",
      "GET_ONLINE_WORKERS",
      "GET_CHOSEN_INFO",
      "GET_TO_GO_LOCATION",
      "GET_MARKER_POSITION",
      "GET_WINDOW_VALUE",
      "GET_BOOKER_DETAILS",
      "GET_PROFILE",
      "GET_SKILLS",
    ]),
  },
  components: {
    Map,
  },
  watch: {
    GET_TO_GO_LOCATION() {
      if (
        this.GET_TO_GO_LOCATION[0] !== 0 ||
        this.GET_TO_GO_LOCATION[1] !== 0
      ) {
        this.hasLocation = true;
      }
    },
  },
};
</script>

<style scoped>
@font-face {
  font-family: "league-spartan";
  src: url("@/assets/fonts/LeagueSpartan-Bold.otf");
  font-weight: normal;
  font-style: normal;
}

.LeagueSpartanFont {
  font-family: "league-spartan", sans-serif;
}

@media (max-width: 320px) {}

@media (max-width: 600px) and (min-width: 321px) {
  .v-dialog__content {
    /* padding: 5rem; */
  }
}

@media (min-width: 1024px) {
  .v-dialog__content {
    padding: 20rem;
  }
}
</style>
