<template>
  <v-dialog persistent v-model="GET_SKILLS_DIALOG" width="100%" height="100%">
    <v-card>
      <v-card-title>
        Customize your Especialization
        <v-spacer></v-spacer>
        <v-btn icon outlined small dense color="red" @click="closeDialog()">
          <v-icon>mdi-close-circle</v-icon></v-btn
        >
      </v-card-title>
      <v-divider></v-divider>
      <v-card-subtitle>
        <v-card-title>Images</v-card-title>
        <v-row class="ma-3">
          <v-slide-group>
            <v-slide-item v-for="(pic, index) in GET_PROFILE.data" :key="index">
              <v-img
                :src="getFullImagePath(pic.file_path)"
                class="image-item mr-3"
                height="150"
                width="150"
                style="position: relative">
                <!-- Button Icon -->
                <v-btn
                  icon
                  outlined
                  class="button-icon"
                  color="red"
                  small
                  style="position: absolute; top: 5px; right: 5px"
                  @click="deletePic(pic.id)">
                  <v-icon>mdi-delete</v-icon>
                </v-btn>
              </v-img>
            </v-slide-item>
          </v-slide-group>
        </v-row>
        <v-file-input
          dense
          v-model="images"
          filled
          prepend-icon="mdi-camera"
          accept=".png, .jpeg, .jpg"
          multiple
          @change="uploadImages"></v-file-input>
      </v-card-subtitle>
      <v-card-text>
        <v-card-title>
          <v-row justify="center">
            <v-col> Average Rating </v-col>
            <v-col>
              <v-rating
                :value="GET_WRKR_RTNG.average_rating"
                size="35"
                readonly
                half-increments
                color="warning"></v-rating>
              {{ GET_WRKR_RTNG.average_rating }}/5
            </v-col>
          </v-row>
        </v-card-title>
        <v-card-title>Skills</v-card-title>
        <v-sheet color="white" elevation="2">
          <v-chip
            class="ma-3"
            v-for="(skills, index) in this.GET_SKILLS.data"
            close
            :key="index"
            v-if="GET_SKILLS.data"
            :color="getRandomColor()"
            @click:close="removeSkill(skills.id)"
            >{{ skills.skills }}</v-chip
          >
          <v-text-field
            v-model="inputChip"
            dense
            hide-details
            @keydown.enter="submitSkills()"
            append-icon="mdi-send-circle"
            @click:append="submitSkills"></v-text-field>
        </v-sheet>
        <v-divider></v-divider>
      </v-card-text>
      <v-card-text>
        <v-card-title> Job Rate </v-card-title>
        <v-text-field
          label="Standard Rate"
          type="number"
          :readonly="readMode"
          @click="offReadMode"
          v-model="GET_RATE_PRICE"
          @keydown.enter="submitRate()"
          dense
          outlined></v-text-field>
      </v-card-text>
    </v-card>
  </v-dialog>
</template>

<script>
import { mapGetters } from "vuex";
import swal from "sweetalert2";

export default {
  data() {
    return {
      readMode: true,
      inputChip: null,
      images: [],
      fetchedSkills: [],
      rules: {
        required: [(value) => !!value || "Field is required"],
      },
    };
  },

  methods: {
    fetchRating() {
      this.$store.dispatch("getworkerRating");
    },
    offReadMode() {
      this.readMode = false;
    },
    submitRate() {
      if (this.GET_RATE_PRICE == null) {
        swal.fire({
          text: "Invalid value inputted.",
          title: "Invalid Input",
          icon: "warning",
        });
      } else {
        const payload = {
          fow_id: this.GET_WID,
          rateprice: this.GET_RATE_PRICE,
        };
        this.$store.dispatch("insertRatePrice", payload).then(() => {
          this.readMode = true;
        });
      }
    },
    editRate() {},

    closeDialog() {
      this.$store.commit("SET_SKILLS_DIALOG", false);
      this.$store.commit("SET_WID", null);
      this.$store.commit("SET_SKILLS", []);
      this.$store.commit("SET_PROFILE", []);
      this.$store.commit("SET_RATE_PRICE", null);
      this.inputChip = null;
    },
    submitSkills() {
      if (this.inputChip == null) {
        return;
      }

      let payload = {
        fow_id: this.GET_WID,
        skills: this.inputChip,
      };
      this.$store.dispatch("addSkills", payload).then((response) => {
        if ((response.message = "Skills Added Successfully")) {
          this.inputChip = null;
          this.showSkills();
        }
      });
    },
    showSkills() {
      let payload = {
        fow_id: this.GET_WID,
      };
      this.$store.dispatch("getSkills", payload);
    },
    getRandomColor() {
      const colors = ["red", "green", "blue", "yellow", "purple", "orange"]; // Add more colors as needed
      const randomIndex = Math.floor(Math.random() * colors.length);
      return colors[randomIndex];
    },
    async removeSkill(val) {
      const { isConfirmed } = await swal.fire({
        text: "Are you sure to remove this skill?",
        title: "Remove this Skill",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, remove it!",
        cancelButtonText: "No, keep it",
      });
      if (isConfirmed) {
        let payload = {
          id: val,
        };
        this.$store.dispatch("deleteSkill", payload).then((response) => {
          if (response.status == 200) {
            swal.fire({
              text: "Skill successfully removed.",
              title: "Remove Success",
              icon: "success",
            });
            this.showSkills();
          }
        });
      }
    },
    getFullImagePath(filePath) {
      const BASE_URL = "http://127.0.0.1:8000/";
      // const BASE_URL = 'https://baj.ucc-bscs.com/storage/app/';
      return BASE_URL + filePath;
    },
    deletePic(val) {
      this.$store.commit("SET_PROFILE", []);
      let id = val;
      const payload = {
        id: id,
      };

      const payload2 = {
        fow_id: this.GET_WID,
      };

      this.$store.dispatch("deleteimage", payload).then((response) => {
        if (response.status == 200) {
          this.$store.dispatch("getprofiles", payload2);
          this.images = [];
        }
      });
    },
    uploadImages() {
      const formData = new FormData();

      formData.append("fow_id", this.GET_WID);

      for (let i = 0; i < this.images.length; i++) {
        formData.append("image[]", this.images[i]);
      }

      const config = {
        headers: {
          "content-type": "multipart/form-data",
        },
      };

      const payload = {
        params: formData,
        config: config,
      };

      const payload2 = {
        fow_id: this.GET_WID,
      };

      if (this.images.length > 0) {
        this.$store.dispatch("createprofile", payload).then((response) => {
          if (response.status == 200) {
            // swal.fire({
            //   text: response.data.message,
            //   title: "Success",
            //   icon: "success",
            // });
            this.images = [];

            this.$store.dispatch("getprofiles", payload2);
          }
        });
      } else {
        return;
      }
    },
  },

  computed: {
    ...mapGetters([
      "GET_SKILLS_DIALOG",
      "GET_WID",
      "GET_SKILLS",
      "GET_PROFILE",
      "GET_RATE_PRICE",
      "GET_WRKR_RTNG",
    ]),

    GET_RATE_PRICE: {
      get() {
        return this.$store.getters.GET_RATE_PRICE;
      },
      set(value) {
        this.$store.commit("SET_RATE_PRICE", value);
      },
    },
  },

  mounted() {
    this.showSkills();
    this.fetchRating();
  },
};
</script>
