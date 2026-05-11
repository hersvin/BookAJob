<template>
  <!-- Select if what type of User to be created -->
  <v-dialog
    v-model="GET_MODAL_STATE_MODE"
    width="100%"
    persistent
    class="register-container"
    transition="dialog-top-transition">
    <v-card>
      <v-card-title class="LeagueSpartanFont">
        Register
        <v-spacer></v-spacer>
        <v-btn @click="backtoLogin()" color="red" icon outlined small dense>
          <v-icon>mdi-arrow-left</v-icon>
        </v-btn>
      </v-card-title>
      <v-divider></v-divider>
      <v-card-subtitle> </v-card-subtitle>
      <v-card-text>
        <div class="register">
          <div class="worker-register">
            <v-card :width="imgWidth">
              <v-card-actions class="blue lighten-1">
                <v-btn block class="" @click="workerRegistration()">
                  For Workers &nbsp;
                  <v-icon>mdi-card-account-details</v-icon>
                </v-btn>
              </v-card-actions>
            </v-card>
          </div>
          &nbsp; &nbsp; &nbsp;
          <div class="booker-register">
            <v-card :width="imgWidth">
              <v-card-actions class="yellow darken-1">
                <v-btn block @click="bookerRegistration()" class="btn">
                  For Bookers &nbsp;
                  <v-icon>mdi-map-marker</v-icon>
                </v-btn>
              </v-card-actions>
            </v-card>
          </div>
        </div>
      </v-card-text>
    </v-card>
  </v-dialog>
</template>

<script>
import { mapGetters } from "vuex";
export default {
  data() {
    return {
      dialogWidth: "50%",
      imgWidth: "100%",
    };
  },
  methods: {
    backtoLogin() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Login");
    },
    workerRegistration() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Worker");
      this.$store.commit("SET_NEXT_BTN_VALUE", 1);
    },
    bookerRegistration() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Booker");
    },
  },
  computed: {
    ...mapGetters([
      "GET_MODAL_STATE_VALUE",
      "GET_MODAL_STATE_MODE",
      "GET_NEXT_BTN_VALUE",
    ]),
  },
  watch: {
    "$vuetify.breakpoint.width"(newWidth) {
      if (newWidth < 600) {
        this.dialogWidth = "90%";
        this.imgWidth = "350";
      } else {
        this.dialogWidth = "50%";
        this.imgWidth = "300";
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

@media (max-width: 600px) {
  button {
    width: 100px;
    padding: 1rem;
  }
}
@media (min-width: 1024px) {
  .register-container {
    width: 500px;
  }
  .register {
    display: flex;
    flex-direction: row;
    justify-content: space-around;
  }
  .v-dialog__content {
    padding: 5rem 10rem 5rem 10rem;
  }
}
</style>
