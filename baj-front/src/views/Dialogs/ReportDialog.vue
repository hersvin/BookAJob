<template>
  <v-dialog persistent v-model="GET_RD" transition="dialog-top-transition" width="100%">
    <v-card>
      <v-card-title>
        Report this Booking
        <v-spacer></v-spacer>
        <v-btn color="red" small dense icon outlined @click="closeDialog">
          <v-icon>mdi-close</v-icon></v-btn>
      </v-card-title>
      <v-divider></v-divider>
      <v-card-subtitle></v-card-subtitle>
      <v-card-text>
        <v-row>
          <v-col>
            <v-autocomplete dense outlined :rules="rules.required" label="Report Category"
              :items="GET_RTLIST.data || []" item-text="report_category" item-value="id"
              v-model="report.id"></v-autocomplete>
            <v-textarea :rules="rules.required" dense outlined no-resize rows="4" label="Explain the report briefly..."
              v-model="report.comments"></v-textarea>
            <v-file-input :rules="rules.required" label="File input" outlined dense accept=".jpg,.jpeg,.png"
              v-model="report.image"></v-file-input>
          </v-col>
        </v-row>
        <v-divider></v-divider>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn small tile color="error" @click="submitReport">Submit Report</v-btn>
          <v-spacer></v-spacer>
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
      dialogWidth: "60%",
      report: {
        id: null,
        comments: null,
        image: null,
      },
      rules: {
        required: [(value) => !!value || "Field is required"],
      },
    };
  },
  methods: {
    closeDialog() {
      this.$store.commit("SET_RD", false);
      this.$store.commit("SET_HSTRY", {});
      this.report = { id: null, comments: null, image: null };
    },
    async loadReports() {
      this.$store.dispatch("getAllReportTemplate").then((response) => { });
    },
    submitReport() {
      if (this.report.image) {
        this.submitImage();
        if (!this.report.id || this.report.comments == null) {
          Swal.fire({
            text: "Please complete the fields.",
            icon: "warning",
          });
        } else {
          const formData = new FormData();
          formData.append("image", this.report.image);
          formData.append("report_id", this.report.id);
          formData.append("booking_id", this.GET_HSTRY.br_id);
          formData.append("comments", this.report.comments);
          const config = {
            headers: {
              "content-type": "multipart/form-data",
            },
          };
          const payload = {
            params: formData,
            config: config,
          };
          this.$store.dispatch("fileReport", payload).then((response) => {
            if ((response.status = 200)) {
              Swal.fire({
                text: response.data.message,
                icon: response.data.icon,
              });
              this.closeDialog();
            }
          });
        }
      } else {
        Swal.fire({
          text: "Please upload a proof or image of the complain.",
          icon: "warning",
        });
      }
    },

    submitImage() {
      // Check if a file is selected
      if (this.report.image) {
        // Check file size (2MB limit)
        if (this.report.image.size <= 2 * 1024 * 1024) {

        } else {
          // File exceeds the size limit, show an error message
          this.$refs.imageInput.reset(); // Reset the file input
          Swal.fire({
            text: "File size exceeds the limit of 2MB.",
            icon: "error",
          });
          this.report.image = null; // Clear the selected file
        }
      }
    },
  },
  computed: {
    ...mapGetters(["GET_RD", "GET_RTLIST", "GET_HSTRY"]),
  },
  mounted() {
    this.loadReports();
  },
};
</script>

<style scoped>
@media (min-width: 1024px) {
  .v-dialog__content {
    padding: 5rem 40rem 5rem 40rem;
  }
}
</style>
