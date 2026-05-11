<template>
  <v-header>
    <div class="header-container">
      <div class="header-title">
        <v-toolbar-title>
          <v-img src="@/assets/bookajob.png" width="90"></v-img>
        </v-toolbar-title>
      </div>
      <div class="header-login-btn">
        <div class="register">
          <v-btn
            outlined
            color="primary"
            dense
            small
            class="LeagueSpartanFont"
            style="border-radius: 20px"
            @click="openRegistrationForm">
            Sign In &nbsp; <v-icon>mdi-account-arrow-right</v-icon>
          </v-btn>
        </div>
        <div class="login">
          <v-btn
            color="primary"
            dense
            small
            class="LeagueSpartanFont"
            style="border-radius: 20px"
            @click="openloginDialog">
            Log In &nbsp; <v-icon>mdi-login</v-icon>
          </v-btn>
        </div>
      </div>
      <LoginDialog v-if="GET_MODAL_STATE_MODE == 'Login'"></LoginDialog>
      <RegisterDialog
        v-if="GET_MODAL_STATE_MODE == 'Register'"></RegisterDialog>
      <BookerDialog v-else-if="GET_MODAL_STATE_MODE == 'Booker'"></BookerDialog>
      <WorkerDialog v-else-if="GET_MODAL_STATE_MODE == 'Worker'"></WorkerDialog>
    </div>
  </v-header>
</template>

<script>
import LoginDialog from "../views/Dialogs/LoginDialog.vue";
import RegisterDialog from "../views/Dialogs/RegisterDialog.vue";
import BookerDialog from "../views/Dialogs/BookerRegistrationDialog.vue";
import WorkerDialog from "../views/Dialogs/WorkerRegistrationDialog.vue";
import Footer from "../views/Footer.vue";

import { mapGetters } from "vuex";

export default {
  data() {
    return {};
  },
  methods: {
    openloginDialog() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Login");
    },
    openRegistrationForm() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Register");
    },
    openBookerReg() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Booker");
    },
    openWorkerReg() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Worker");
    },
  },
  components: {
    LoginDialog,
    RegisterDialog,
    BookerDialog,
    WorkerDialog,
    Footer,
  },
  computed: {
    ...mapGetters(["GET_MODAL_STATE_VALUE", "GET_MODAL_STATE_MODE"]),
  },
};
</script>
