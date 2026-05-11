<template>
  <v-dialog v-model="GET_MODAL_STATE_MODE" width="100%" persistent transition="dialog-top-transition"
    class="booker-register">
    <v-form ref="registrationForm" @submit.prevent>
      <v-card>
        <v-card-title class="LeagueSpartanFont">
          Booker Registration
          <v-spacer></v-spacer>
          <v-btn @click="backtoRegister()" color="red" icon outlined small dense>
            <v-icon>mdi-arrow-left</v-icon>
          </v-btn>
        </v-card-title>
        <v-divider></v-divider>
        <v-card-subtitle> </v-card-subtitle>
        <v-card-text>
          <label for="">Personal Information</label>
          <div>
            <div cols="9">
              <v-text-field v-model="bookerRegistration.firstname" :rules="rules.required" dense outlined
                label="First Name"></v-text-field>
              <v-text-field v-model="bookerRegistration.middlename" dense outlined label="Middle Name"></v-text-field>
              <v-text-field v-model="bookerRegistration.lastname" :rules="rules.required" dense outlined
                label="Last Name"></v-text-field>
              <v-text-field v-model="bookerRegistration.suffix" dense outlined label="Suffix"></v-text-field>
            </div>
            <div cols="3">
              <v-combobox :items="genders" :rules="rules.required" v-model="bookerRegistration.gender" dense outlined
                label="Gender"></v-combobox>
              <v-text-field v-model="bookerRegistration.selectedDate" :rules="rules.date" readonly @click="datepicker()"
                label="Birth Date" dense outlined></v-text-field>
            </div>
          </div>
          <label for="">Contact Details</label>
          <div>
            <div cols="8">
              <v-text-field v-model="bookerRegistration.email" :rules="rules.email" dense outlined
                label="Email"></v-text-field>
              <v-text-field v-model="bookerRegistration.contact_number" :rules="rules.contact_number" maxlength="11"
                dense outlined label="Contact Number"></v-text-field>
            </div>
            <div cols="4">
              <v-text-field v-model="bookerRegistration.street_address" :rules="rules.required" dense outlined
                label="Street Address"></v-text-field>
              <v-text-field v-model="bookerRegistration.city_address" :rules="rules.required" dense outlined
                label="City Address"></v-text-field>
            </div>
          </div>
          <label for="">Account Information</label>
          <div>
            <div>
              <v-text-field v-model="bookerRegistration.username" :rules="rules.required" dense outlined
                label="Username"></v-text-field>
            </div>
          </div>
          <div>
            <div>
              <v-text-field dense outlined label="Password" v-model="bookerRegistration.password"
                :append-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'" :rules="rules.required"
                :type="showPassword ? 'text' : 'password'" @click:append="showPassword = !showPassword">
              </v-text-field>
            </div>
            <div>
              <v-text-field dense outlined label="Confirm Password" v-model="bookerRegistration.confirmPassword"
                :append-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'" :rules="rules.required"
                :type="showPassword ? 'text' : 'password'" @click:append="showPassword = !showPassword">
              </v-text-field>
            </div>
          </div>
          <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn class="LeagueSpartanFont" @click="confirmRegistration()" color="yellow lighten-1 primary--text" small
              dense>Sign Up</v-btn>
          </v-card-actions>
        </v-card-text>
      </v-card>

      <v-dialog v-model="bdaydialog" :width="datedialogWidth" persistent>
        <v-date-picker v-model="date">
          <v-btn small elevation="0" text color="red" @click="closedatedialog">close</v-btn>
          <v-spacer></v-spacer>
          <v-btn small elevation="0" @click="donepicking" text color="primary">OK</v-btn>
        </v-date-picker>
      </v-dialog>
    </v-form>
  </v-dialog>
</template>

<script>
import swal from "sweetalert2";
import { mapGetters } from "vuex";

export default {
  data() {
    return {
      date: null,
      datedialogWidth: "40%",
      bdaydialog: false,
      dialogWidth: "50%",
      showPassword: false,
      password: "Password",
      genders: ["Male", "Female", "Others"],
      // Worker's Form Fields
      bookerRegistration: {
        firstname: null,
        middlename: null,
        lastname: null,
        suffix: null,
        gender: null,
        email: null,
        contact_number: null,
        street_address: null,
        city_address: null,
        username: null,
        fileinput: null,
        password: null,
        confirmPassword: null,
        selectedDate: null
      },
      // Validation for Fields
      rules: {
        required: [(value) => !!value || "Field is required"],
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
      },
    };
  },
  methods: {
    donepicking() {
      // Get today's date
      const today = new Date();

      const minDate = new Date(today.getFullYear() - 18, today.getMonth(), today.getDate());

      const selectedDate = new Date(this.date);

      if (selectedDate <= minDate) {
        this.bookerRegistration.selectedDate = this.date;
        this.bdaydialog = false;
      } else {
        swal.fire({
          title: "Age Invalid",
          text: "Must be 18+ above.",
          icon: "warning"
        });
        this.date = null;
      }
    },
    closedatedialog() {
      this.bdaydialog = false;
    },
    datepicker() {
      this.bdaydialog = true;
    },
    backtoRegister() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Register");
    },
    confirmRegistration() {
      let payload = {
        // name: this.bookerRegistration.name,
        firstname: this.bookerRegistration.firstname,
        middlename: this.bookerRegistration.middlename,
        lastname: this.bookerRegistration.lastname,
        suffix: this.bookerRegistration.suffix,
        gender: this.bookerRegistration.gender,
        bday: this.bookerRegistration.selectedDate,
        email: this.bookerRegistration.email,
        contact_number: this.bookerRegistration.contact_number,
        street_address: this.bookerRegistration.street_address,
        city_address: this.bookerRegistration.city_address,
        username: this.bookerRegistration.username,
        fileinput: this.bookerRegistration.fileinput,
        confirmPassword: this.bookerRegistration.confirmPassword,
      };
      if (this.$refs.registrationForm.validate()) {
        if (
          this.bookerRegistration.password !=
          this.bookerRegistration.confirmPassword
        ) {
          swal.fire({
            text: "Passwords are not matched",
            icon: "warning",
          });
        } else {
          this.$store.dispatch("registerBooker", payload);
        }
      }
    },
  },
  computed: {
    ...mapGetters(["GET_MODAL_STATE_VALUE", "GET_MODAL_STATE_MODE"]),
  },
  watch: {
    "$vuetify.breakpoint.width"(newWidth) {
      if (newWidth < 600) {
        this.dialogWidth = "90%";
      } else {
        this.dialogWidth = "50%";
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

@media (max-width: 600px) {}

@media (min-width: 1024px) {
  .v-dialog__content {
    padding: 5rem 20rem 5rem 20rem;
  }
}
</style>
