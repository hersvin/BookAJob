<template>
  <v-dialog
    v-model="GET_MODAL_STATE_MODE"
    width="100%"
    persistent
    transition="dialog-top-transition">
    <!-- Step 1 of Worker's Registration -->
    <v-form ref="registrationForm" @submit.prevent>
      <v-card v-if="GET_NEXT_BTN_VALUE == 1">
        <v-card-title class="LeagueSpartanFont">
          Worker Registration
          <v-spacer></v-spacer>
          <v-btn @click="closeDialog()" color="red" icon outlined small dense>
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-divider></v-divider>
        <v-card-subtitle> </v-card-subtitle>
        <v-card-text>
          <label for="">Personal Information</label>
          <div>
            <div cols="3">
              <v-text-field
                label="First Name"
                :rules="rules.required"
                v-model="registration.firstname"
                dense
                outlined></v-text-field>
            </div>
            <div cols="3">
              <v-text-field
                label="Middle Name"
                v-model="registration.middlename"
                dense
                outlined></v-text-field>
            </div>
            <div cols="3">
              <v-text-field
                label="Last Name"
                :rules="rules.required"
                v-model="registration.lastname"
                dense
                outlined></v-text-field>
            </div>
            <div cols="3">
              <v-text-field
                label="Suffix"
                v-model="registration.suffix"
                dense
                outlined></v-text-field>
            </div>
          </div>
          <div>
            <div cols="4">
              <v-text-field
                label="Email"
                :rules="rules.email"
                v-model="registration.email"
                dense
                outlined></v-text-field>
            </div>
            <div cols="3">
              <v-text-field
                label="Contact"
                maxlength="11"
                :rules="rules.contact_number"
                v-model="registration.contact_number"
                dense
                outlined></v-text-field>
            </div>
            <div cols="3">
              <v-text-field
                v-model="registration.selectedDate"
                :rules="rules.date"
                readonly
                @click="datepicker()"
                label="Birth Date"
                dense
                outlined></v-text-field>
              <v-dialog v-model="dateDialog" width="100%">
                <v-date-picker v-model="date" scrollable>
                  <v-spacer></v-spacer>
                  <v-btn text color="primary" @click="dateDialog = false">
                    Cancel
                  </v-btn>
                  <v-btn text color="primary" @click="save()"> OK </v-btn>
                </v-date-picker>
              </v-dialog>
            </div>
            <div cols="2">
              <v-combobox
                :items="genders"
                v-model="registration.gender"
                :rules="rules.required"
                label="Gender"
                dense
                outlined></v-combobox>
            </div>
          </div>
          <div>
            <div cols="5">
              <v-text-field
                label="Street Address"
                v-model="registration.streetaddress"
                :rules="rules.required"
                dense
                outlined></v-text-field>
            </div>
            <div cols="7">
              <v-text-field
                label="City Address"
                v-model="registration.cityaddress"
                :rules="rules.required"
                dense
                outlined></v-text-field>
            </div>
          </div>
          <div></div>
          <v-card-actions>
            <v-btn small dense @click="previousStep()">Back</v-btn>
            <v-spacer></v-spacer>
            <v-btn @click="proceedStep()" small dense>Next</v-btn>
          </v-card-actions>
        </v-card-text>
      </v-card>
      <!-- Step 2 of Worker's Registration -->
      <v-card v-else-if="GET_NEXT_BTN_VALUE == 2">
        <v-card-title class="LeagueSpartanFont">
          Worker Registration
          <v-spacer></v-spacer>
          <v-btn @click="closeDialog()" color="red" icon outlined small dense>
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-divider></v-divider>
        <v-card-subtitle> </v-card-subtitle>
        <v-card-text>
          <label for="">Account Information</label>
          <div>
            <div>
              <v-text-field
                v-model="registration.username"
                :rules="rules.required"
                dense
                outlined
                label="Username"></v-text-field>
            </div>
          </div>
          <div>
            <div>
              <v-text-field
                dense
                outlined
                label="Password"
                :rules="rules.required"
                v-model="registration.registerpassword"
                :append-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'"
                :type="showPassword ? 'text' : 'password'"
                @click:append="showPassword = !showPassword">
              </v-text-field>
            </div>
            <div>
              <v-text-field
                dense
                outlined
                label="Confirm Password"
                :rules="rules.confirmPassword"
                v-model="registration.confirmregisterpassword"
                :append-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'"
                :type="showPassword ? 'text' : 'password'"
                @click:append="showPassword = !showPassword">
              </v-text-field>
            </div>
          </div>
          <div>
            <div>
              <v-autocomplete
                dense
                outlined
                label="Select Work Especialization"
                multiple
                :items="GET_ALL_WORK?.data?.data"
                item-value="id"
                item-text="work_category"
                @change="selectedWork"
                :rules="rules.required"
                small-chips>
              </v-autocomplete>
            </div>
          </div>
          <v-card-actions>
            <v-btn small dense @click="previousStep()">Back</v-btn>
            <v-spacer></v-spacer>
            <v-btn small dense @click="confirmRegistration()">Register</v-btn>
          </v-card-actions>
        </v-card-text>
      </v-card>

      <v-card v-if="GET_NEXT_BTN_VALUE == 3">
        <v-card-title class="LeagueSpartanFont">
          Worker Registration
          <v-spacer></v-spacer>
          <v-btn @click="closeDialog()" color="red" icon outlined small dense>
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-divider></v-divider>
        <v-card-subtitle> </v-card-subtitle>
        <v-card-text>
          <label for="">Enter Code Verification</label>
          <div>
            <div>
              <v-text-field dense outlined label="Input Code"></v-text-field>
            </div>
          </div>
          <v-card-actions>
            <v-btn small dense @click="previousStep()">Back</v-btn>
            <v-spacer></v-spacer>
            <v-btn small dense @click="verifyRegistration()">Done</v-btn>
          </v-card-actions>
        </v-card-text>
      </v-card>
    </v-form>
  </v-dialog>
</template>

<script>
import { mapGetters } from "vuex";
import swal from "sweetalert2";
export default {
  data() {
    return {
      dialogWidth: "50%",
      datedialogWidth: "40%",
      // Date Validation
      date: new Date(Date.now() - new Date().getTimezoneOffset() * 60000)
        .toISOString()
        .substring(0, 10),
      dateDialog: false,
      dateError: null,
      //Password Data
      registerpassword: null,
      confirmregisterpassword: null,
      showPassword: false,
      password: "Password",
      //Genders
      genders: ["Male", "Female", "Others"],
      // Registration Fields
      registration: {
        firstname: null,
        middlename: null,
        lastname: null,
        suffix: null,
        email: null,
        contact_number: null,
        selectedDate: null,
        streetaddress: null,
        cityaddress: null,
        username: null,
        registerpassword: null,
        confirmregisterpassword: null,
        selectedwork: [],
      },
      // Rules Validation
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
        date: [
          (v) => !!v || "Date is required",
          (v) => {
            // Validate if the user is 18 years or older
            if (v) {
              const currentDate = new Date();
              const userDate = new Date(v);
              const ageDifference =
                currentDate.getFullYear() - userDate.getFullYear();
              if (ageDifference < 18) {
                this.dateError = "You must be 18 years or older";
                swal.fire({
                  text: this.dateError,
                  icon: "error",
                });
                this.registration.selectedDate = null;
                return false;
              }
            }
            this.dateError = "";
            return true;
          },
        ],
      },
    };
  },
  methods: {
    selectedWork(val) {
      this.registration.selectedwork = val;
    },
    backtoRegister() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Register");
    },
    datepicker() {
      this.dateDialog = true;
    },
    save() {
      this.dateDialog = false;
      this.registration.selectedDate = this.date.toString().substring(0, 10);
    },
    proceedStep() {
      if (this.$refs.registrationForm.validate()) {
        this.$store.commit("SET_NEXT_BTN_VALUE", 2);
      } else {
        swal.fire({
          text: "Cannot Proceed",
          icon: "error",
        });
      }
    },
    previousStep() {
      if (this.GET_NEXT_BTN_VALUE == 3) {
        this.$store.commit("SET_NEXT_BTN_VALUE", 2);
      } else if (this.GET_NEXT_BTN_VALUE == 2) {
        this.$store.commit("SET_NEXT_BTN_VALUE", 1);
      } else {
        this.backtoRegister();
      }
    },
    confirmRegistration() {
      let payload = {
        firstname: this.registration.firstname,
        middlename: this.registration.middlename,
        lastname: this.registration.lastname,
        suffix: this.registration.suffix,
        email: this.registration.email,
        contact_number: this.registration.contact_number,
        selectedDate: this.registration.selectedDate,
        streetaddress: this.registration.streetaddress,
        cityaddress: this.registration.cityaddress,
        username: this.registration.username,
        confirmregisterpassword: this.registration.confirmregisterpassword,
        gender: this.registration.gender,
        work: this.registration.selectedwork,
      };
      if (this.$refs.registrationForm.validate()) {
        if (
          this.registration.registerpassword !=
          this.registration.confirmregisterpassword
        ) {
          swal.fire({
            text: "Passwords did not Matched",
            icon: "error",
          });
        } else {
          // this.$store.commit('SET_NEXT_BTN_VALUE', 3);
          this.$store.dispatch("registerWorker", payload);
        }
      }
    },
    closeDialog() {
      this.$store.commit("SET_MODAL_STATE_VALUE", false);
      this.$store.commit("SET_MODAL_STATE_MODE", null);
    },
    verifyRegistration() {
      this.closeDialog();
      swal.fire({
        text: "Success",
        icon: "success",
      });
    },
  },
  computed: {
    ...mapGetters([
      "GET_MODAL_STATE_VALUE",
      "GET_MODAL_STATE_MODE",
      "GET_NEXT_BTN_VALUE",
      "GET_ALL_WORK",
    ]),
  },
  watch: {
    "$vuetify.breakpoint.width"(newWidth) {
      if (newWidth < 600) {
        this.dialogWidth = "90%";
        this.datedialogWidth = "90%";
      } else {
        this.dialogWidth = "50%";
        this.datedialogWidth = "40%";
      }
    },
  },

  mounted() {
    this.$store.dispatch("getAllWork");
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

@media (min-width: 1024px) {
  .v-dialog__content {
    padding: 5rem 20rem 5rem 20rem;
  }
}
</style>
