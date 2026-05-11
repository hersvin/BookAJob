<template class="modal">
  <v-dialog
    persistent
    v-model="GET_MODAL_STATE_MODE"
    width="100%"
    transition="dialog-top-transition">
    <v-card>
      <v-card-title class="LeagueSpartanFont">
        Login
        <v-spacer></v-spacer>
        <v-btn
          color="red"
          small
          dense
          icon
          outlined
          @click="closeloginDialog"
          @key.esc="closeloginDialog"
          ><v-icon>mdi-close</v-icon></v-btn
        >
      </v-card-title>
      <v-divider></v-divider>
      <v-card-subtitle></v-card-subtitle>
      <v-card-text>
        <!-- <v-form @submit="submitLogin()" ref="loginForm" v-model="valid" lazy-validation> -->
        <v-text-field
          dense
          outlined
          label="Username"
          v-model="loginForm.username">
        </v-text-field>
        <v-text-field
          dense
          outlined
          label="Password"
          v-model="loginForm.password"
          :append-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'"
          :type="showPassword ? 'text' : 'password'"
          @click:append="showPassword = !showPassword">
        </v-text-field>
        <v-card-actions>
          <label class="font-weight-light" for=""
            >Don't have an account?
            <br />
            <v-btn
              color="primary"
              x-small
              text
              @click="openRegistrationForm"
              for=""
              >Register Here</v-btn
            >
          </label>
          <v-spacer></v-spacer>
          <v-btn
            class="LeagueSpartanFont"
            @click="submitLogin()"
            :loading="loader"
            color="yellow darken-1"
            dense
            small
            >Login</v-btn
          >
        </v-card-actions>
        <!-- </v-form> -->
      </v-card-text>
    </v-card>
  </v-dialog>
</template>

<script>
import swal from "sweetalert2";
import { mapGetters } from "vuex";
export default {
  data() {
    return {
      dialogWidth: "30%",
      loginForm: {
        username: null,
        password: null,
      },
      showPassword: false,
      password: "Password",
      valid: true,
      loader: false,
    };
  },

  methods: {
    closeloginDialog() {
      this.loginForm.username = null;
      this.loginForm.password = null;
      this.$store.commit("SET_MODAL_STATE_VALUE", false);
      this.$store.commit("SET_MODAL_STATE_MODE", null);
      this.$store.commit("SET_LOADER_STATE", true);
    },

    submitLogin() {
      var payload = {
        username: this.loginForm.username,
        password: this.loginForm.password,
      };
      // this.$refs.loginForm.validate();
      this.loader = true;
      if (this.loginForm.username == null && this.loginForm.password == null) {
        this.loader = false;
        swal.fire({
          text: "Fields Cannot be Empty",
          icon: "error",
        });
      } else {
        this.$store.dispatch("login", payload);
        this.loader = this.GET_LOADER_STATE;
      }
    },

    openRegistrationForm() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Register");
    },
  },

  watch: {
    "$vuetify.breakpoint.width"(newWidth) {
      if (newWidth < 600) {
        this.dialogWidth = "90%";
      } else {
        this.dialogWidth = "30%";
      }
    },

    GET_LOADER_STATE: {
      handler(val) {
        this.loader = val;
      },
    },
  },

  computed: {
    ...mapGetters([
      "GET_MODAL_STATE_VALUE",
      "GET_MODAL_STATE_MODE",
      "GET_LOADER_STATE",
    ]),
  },
};
</script>

<style scoped>
@font-face {
  font-family: "league-spartan";
  src: url("../../assets/fonts/LeagueSpartan-Bold.otf");
  font-weight: normal;
  font-style: normal;
}

.LeagueSpartanFont {
  font-family: "league-spartan", sans-serif;
}

@media (max-width: 600px) {
  .v-card {
    width: 400px;
  }
  .v-input {
    width: 400px;
  }
}
@media (min-width: 1024px) {
  .v-dialog__content {
    padding: 5rem 20rem 5rem 20rem;
  }
}
</style>
