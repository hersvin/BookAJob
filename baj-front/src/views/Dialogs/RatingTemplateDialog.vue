<template>
  <v-dialog v-model="this.GET_RATE_DIALOG_VAL" persistent width="100%">
    <v-card flat tile>
      <v-card-title
        >{{ GET_RATE_DIALOG_MODE }} Rating Template
        <v-spacer></v-spacer>
        <v-btn icon outlined small dense color="red" @click="closeDialog()">
          <v-icon>mdi-close-circle</v-icon>
        </v-btn>
      </v-card-title>
      <v-divider></v-divider>
      <v-card-subtitle></v-card-subtitle>
      <v-card-text>
        <v-form ref="form">
          <v-text-field
            dense
            outlined
            label="Rating Category"
            :rules="rules.required"
            v-model="rating.category">
          </v-text-field>
          <v-textarea
            dense
            outlined
            label="Rating Description"
            :rules="rules.required"
            v-model="rating.description"
            auto-grow
            rows="4"></v-textarea>
        </v-form>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn
            block
            small
            dense
            color="green"
            @click="btnAction == 'Create' ? addRating() : updateRating()"
            >{{ GET_RATE_DIALOG_MODE }}</v-btn
          >
        </v-card-actions>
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
      dialogWidth: "50%",
      rating: {
        id: null,
        category: null,
        description: null,
      },
      rules: {
        required: [(value) => !!value || "Field is required"],
      },
    };
  },
  methods: {
    refreshTable() {
      const payload = {
        itemsPerPage: 10,
        page: 1,
      };

      this.$store.dispatch("getAllRatingTemplate", payload);
    },
    showRate() {
      this.rating.id = this.GET_RATE.id;
      this.rating.category = this.GET_RATE.rating_category;
      this.rating.description = this.GET_RATE.rating_description;
    },
    updateRating() {
      const payload = this.rating;
      if (this.$refs.form.validate()) {
        Swal.fire({
          text: "Are you sure to update this rating template?",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "Yes",
        }).then((result) => {
          if (result.isConfirmed) {
            this.$store.dispatch("updateRating", payload).then((response) => {
              Swal.fire("Success", response.message, "success");
              this.closeDialog();
              this.refreshTable();
            });
          }
        });
      } else {
        Swal.fire({
          text: "Please complete the fields.",
          icon: "warning",
        });
      }
    },
    addRating() {
      const payload = this.rating;
      if (this.$refs.form.validate()) {
        Swal.fire({
          text: "Are you sure to add this rating template?",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "Yes",
        }).then((result) => {
          if (result.isConfirmed) {
            this.$store.dispatch("addRating", payload).then((response) => {
              Swal.fire("Success", response.message, "success");
              this.closeDialog();
              this.refreshTable();
            });
          }
        });
      } else {
        Swal.fire({
          text: "Please complete the fields.",
          icon: "warning",
        });
      }
    },
    closeDialog() {
      this.$store.commit("SET_RATE_DIALOG_VAL", false);
      this.$store.commit("SET_RATE_DIALOG_MODE", null);
      this.$store.commit("SET_RATE", null);
      this.clearFields();
    },
    clearFields() {
      this.rating.id = null;
      this.rating.category = null;
      this.rating.description = null;
    },
  },
  computed: {
    ...mapGetters(["GET_RATE_DIALOG_MODE", "GET_RATE_DIALOG_VAL", "GET_RATE"]),

    btnAction() {
      if (this.GET_RATE_DIALOG_MODE == "Update") {
        return "Update";
      } else {
        return "Create";
      }
    },
  },
  watch: {
    "$vuetify.breakpoint.width"(newWidth) {
      if (newWidth < 600) {
        this.dialogWidth = "90%";
      } else {
        this.dialogWidth = "50%";
      }
    },

    GET_RATE: {
      immediate: true,
      handler(newVal) {
        if (newVal) {
          this.showRate();
        }
      },
    },
  },
};
</script>
