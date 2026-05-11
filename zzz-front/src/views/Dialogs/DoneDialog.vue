<template>
  <v-dialog v-model="this.GET_DONE_DIALOG" persistent width="100%" transition="dialog-top-transition">
    <v-card>
      <v-card-title>
        Release Service
        <v-spacer></v-spacer>
        <v-btn small icon outlined @click="closeDialog">
          <v-icon color="red">mdi-close-circle</v-icon>
        </v-btn>
      </v-card-title>
      <v-divider></v-divider>
      <v-card-subtitle></v-card-subtitle>
      <v-card-text>
        <v-form ref="form" @submit.prevent="doneBooking">
          <v-autocomplete placeholder="Rate Title" dense outlined :items="this.GET_RATINGS.data || []"
            item-text="rating_category" item-value="id" :rules="rules.required" v-model="rateId">
          </v-autocomplete>
          <v-textarea no-resize rows="4" :rules="rules.required" placeholder="Share your Experience with us!" dense
            outlined v-model="comment">
          </v-textarea>
          <label for="">Rate your Experience!</label>
          <v-rating color="warning" length="5" size="25" :rules="rules.required" v-model="ratePoints"></v-rating>
          <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn small tile color="blue" type="submit">Done</v-btn>
            <v-spacer></v-spacer>
          </v-card-actions>
        </v-form>
      </v-card-text>
    </v-card>
  </v-dialog>
</template>

<script>
import Swal from "sweetalert2";
import { mapGetters } from "vuex";
export default {
  data() {
    return {
      ratePoints: 0,
      dialogWidth: "50%",
      rules: {
        required: [(value) => !!value || "Field is required"],
      },
      comment: null,
      rateId: null,
    };
  },
  methods: {
    closeDialog() {
      this.$store.commit("SET_DONE_DIALOG", false);
      this.$store.commit("SET_DONE_ID", null);
      this.$store.commit("SET_HSTRY", {});
      this.comment = null;
      this.ratePoints = 0;
      this.rateId = null;
    },
    doneBooking() {
      if (this.$refs.form.validate()) {
        const payload = {
          brid: this.GET_HSTRY.br_id, //booking Id
          ratings: this.ratePoints,
          comment: this.comment,
          rating_category_id: this.rateId,
        };
        console.log(payload)
        if (!this.ratePoints == 0) {
          this.$store.dispatch("rateWorker", payload).then((response) => {
            Swal.fire({
              text: response.data.message,
              icon: response.data.icon
            });
            this.$store.commit('SET_BOOKER_BOOKING', {});
            this.$store.commit('SET_BOOKING_STATUS', null);
            this.closeDialog();
          });
        } else {
          Swal.fire({
            text: "Please Rate the Worker",
            icon: "warning",
          });
        }
      } else {
        Swal.fire({
          text: "Please Leave a Comment",
          icon: "warning",
        });
      }
    },
    async fetchRatings() {
      this.$store.dispatch("getAllRatingTemplate").then((response) => { });
    },
  },
  computed: {
    ...mapGetters(["GET_DONE_DIALOG", "GET_DONE_ID", "GET_RATINGS", 'GET_HSTRY']),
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

  mounted() {
    this.fetchRatings();
  },
};
</script>

<style scoped>
@media (min-width: 1024px) {
  .v-dialog__content {
    padding: 5rem 20rem 5rem 20rem;
  }
}
</style>
