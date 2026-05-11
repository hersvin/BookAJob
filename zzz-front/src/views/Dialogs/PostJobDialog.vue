<template>
  <v-dialog v-model="GET_PJ_DIALOG" persistent width="100%">
    <v-card>
      <v-card-title>
        Post A Job
        <v-spacer></v-spacer>
        <v-btn color="red" small dense icon outlined @click="closeDialog()"
          ><v-icon>mdi-close</v-icon></v-btn
        >
      </v-card-title>
      <v-divider></v-divider>
      <v-card-subtitle></v-card-subtitle>
      <v-card-text>
        <v-form ref="postform" class="pl-3 pr-3">
          <v-row>
            <v-col>
              <v-autocomplete
                outlined
                :rules="rules.required"
                dense
                label="Work Industry"
                :items="GET_ALL_WORK?.data || []"
                item-text="work_category"
                item-value="id"
                v-model="posting.fow_id"></v-autocomplete>
            </v-col>
          </v-row>
          <v-row>
            <v-col>
              <v-text-field
                :rules="rules.validPrice"
                outlined
                dense
                label="Price"
                v-model="posting.price"
                maxlength="5"></v-text-field>
              <v-textarea
                :rules="rules.required"
                outlined
                dense
                rows="4"
                no-resize
                label="Scope of Works"
                v-model="posting.scope_of_works"></v-textarea>
              <v-file-input
                accept="image/png, image/jpeg, image/bmp"
                v-model="posting.image"
                placeholder="Optional"
                prepend-icon="mdi-camera"
                label="Work Image Sample"
                dense
                outlined></v-file-input>
            </v-col>
            <v-col>
              <v-date-picker
                :rules="rules.required"
                :min="minimumDate"
                v-model="posting.work_duration"
                width="100%"></v-date-picker>
            </v-col>
          </v-row>
          <v-row>
            <label>Target Due Date</label>
            <v-date-picker
              :rules="rules.required"
              :min="minimumDate"
              v-model="posting.work_duration"></v-date-picker>
          </v-row>

          <v-card-actions>
            <v-btn small tile elevation="0" color="primary" @click="postjob()"
              >Post</v-btn
            >
          </v-card-actions>
        </v-form>
      </v-card-text>
    </v-card>
  </v-dialog>
</template>

<script>
import { mapGetters } from "vuex";
import Swal from "sweetalert2";
export default {
  data() {
    return {
      posting: {
        fow_id: null,
        image: null,
        scope_of_works: null,
        price: null,
        work_duration: null,
      },
      rules: {
        validPrice: [
          (value) => {
            return (
              /^(?!0\d)(?:\d{1,3}(?:,\d{3})*|\d+)(?:\.\d{2})?$/.test(value) ||
              "Invalid Input."
            );
          },
        ],
        required: [
          (value) => {
            return !!value || "Field is required";
          },
        ],
      },
    };
  },
  methods: {
    postjob() {
      if (this.$refs.postform.validate()) {
        const formData = new FormData();
        formData.append("image", this.posting.image);
        formData.append("fow_id", this.posting.fow_id);
        formData.append("scope_of_works", this.posting.scope_of_works);
        formData.append("price", this.posting.price);
        formData.append("work_duration", this.posting.work_duration);

        const config = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };

        const payload = {
          params: formData,
          config: config,
        };

        this.$store
          .dispatch("postAjob", payload)
          .then((response) => {
            if (response.request.status == 200) {
              Swal.fire({
                text: response.data.message,
                icon: "success",
                title: "Posted",
              });
              this.closeDialog();
              this.$store.dispatch("getpostedJobs");
            }
          })
          .catch((error) => {
            Swal.fire({
              text: "Something Went Wrong. Try Again.",
              icon: "warning",
              title: "Sorry for the inconvenience.",
            });
          });
      } else {
        Swal.fire({
          text: "Please follow the rules.",
          icon: "warning",
        });
      }
    },
    closeDialog() {
      this.$store.commit("SET_PJ_DIALOG", false);
      this.posting = {};
    },
    submitImage() {
      if (this.posting.image) {
        if (this.posting.image.size <= 2 * 1024 * 1024) {
        } else {
          this.$refs.imageInput.reset();
          Swal.fire({
            text: "File size exceeds the limit of 2MB.",
            icon: "error",
          });
          this.posting.image = null;
        }
      }
    },
    async getworks() {
      this.$store.dispatch("getAllWork");
    },
  },
  computed: {
    ...mapGetters(["GET_PJ_DIALOG", "GET_ALL_WORK"]),
    minimumDate() {
      const currentDate = new Date();
      return currentDate.toISOString().substr(0, 10);
    },
  },
  mounted() {
    this.getworks();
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
