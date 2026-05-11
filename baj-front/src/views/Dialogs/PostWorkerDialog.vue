<template>
  <v-dialog persistent v-model="GET_PW_DIALOG" width="100%">
    <v-card flat elevation="0">
      <v-card-title>
        {{ GET_PW_MODE }} Profile
        <v-spacer></v-spacer>
        <v-btn icon outlined small dense color="red" @click="closeDialog()">
          <v-icon>mdi-close-circle</v-icon>
        </v-btn>
      </v-card-title>
      <v-divider></v-divider>
      <v-card-subtitle></v-card-subtitle>
      <v-card-text>
        <div>
          <v-container>
            <v-carousel hide-delimiters>
              <v-carousel-item
                v-for="(image, index) in imagePreviews"
                :key="index">
                <v-img :src="image" contain></v-img>
                <v-btn
                  class="remove-btn"
                  icon
                  @click="removeImage(index)"
                  outlined
                  color="red">
                  <v-icon>mdi-close-circle</v-icon>
                </v-btn>
              </v-carousel-item>
            </v-carousel>
          </v-container>
          <v-file-input
            accept="image/png, image/jpeg, image/bmp"
            dense
            outlined
            type="file"
            label="Insert your samples here"
            multiple
            chips
            @change="previewImage"
            v-model="images"
            prepend-icon="mdi-camera">
          </v-file-input>
          <v-autocomplete
            dense
            outlined
            label="Your Especializations"
            :items="GET_FETCHED_ESP || []"
            item-text="work_category"
            item-value="id"
            @change="fetchSkills"
            v-model="fowid"></v-autocomplete>
          <v-card-title>
            <v-row> Skills: </v-row>
            <v-row>
              <v-chip
                class="mb-5"
                v-for="(skills, index) in this.GET_SKILLS.data"
                :key="index"
                :color="getRandomColor()"
                v-model="skills[index]"
                >{{ skills.skills }}</v-chip
              >
            </v-row>
          </v-card-title>
        </div>

        <v-divider></v-divider>
        <v-card-actions>
          <v-btn @click="logitems" small color="primary" tile block
            >Post Me</v-btn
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
      cards: [],
      images: [],
      imagePreviews: [],
      skills: [],
      fowid: null,
    };
  },

  methods: {
    closeDialog() {
      this.$store.commit("SET_PW_MODE", null);
      this.$store.commit("SET_PW_DIALOG", false);
      this.$store.commit("SET_SKILLS", []);
      this.skills = [];
      this.description = [];
    },

    previewImage(event) {
      const files = event;
      if (files.length > 3) {
        this.images = [];
        Swal.fire({
          title: "Quota Limit",
          text: "'You can upload only up to 3 files.'",
          icon: "warning",
        });
        return;
      } else {
        for (let i = 0; i < files.length; i++) {
          const reader = new FileReader();
          reader.onload = () => {
            const dataURL = reader.result;
            this.imagePreviews.push(dataURL);
          };
          reader.readAsDataURL(files[i]);
        }
      }
    },

    logitems() {
      if (
        this.images.length > 0 &&
        this.images.length <= 3 &&
        this.fowid !== null
      ) {
        const formData = new FormData();
        formData.append("fow_id", this.fowid);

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

        this.$store.dispatch("createprofile", payload).then((response) => {
          if (response.status == 200) {
            Swal.fire({
              text: response.data.message,
              title: "Success",
              icon: "success",
            });

            this.closeDialog();
          }
        });
      } else {
        Swal.fire({
          title: "Invalid Input",
          text: "Please complete the input fields and select 1 to 3 images.",
          icon: "warning",
        });
      }
    },

    removeImage(index) {
      this.imagePreviews.splice(index, 1);
      this.images.splice(index, 1);
    },

    fetchedEsp() {
      this.$store.dispatch("getEspecialization").then((response) => {
        this.$store.commit("SET_SKILLS", []);
      });
    },

    fetchSkills(item) {
      const payload = {
        fow_id: item,
      };
      this.$store.dispatch("getSkills", payload).then((response) => {});
    },

    getRandomColor() {
      const colors = ["red", "green", "blue", "yellow", "purple", "orange"]; // Add more colors as needed
      const randomIndex = Math.floor(Math.random() * colors.length);
      return colors[randomIndex];
    },
  },

  computed: {
    ...mapGetters([
      "GET_PW_DIALOG",
      "GET_PW_MODE",
      "GET_SKILLS",
      "GET_FETCHED_ESP",
    ]),
  },

  mounted() {
    this.fetchedEsp();
  },

  watch: {
    images: {
      handler(val) {
        if (val.length <= 0) {
          this.imagePreviews = [];
        }
      },
      deep: true,
    },
  },
};
</script>

<style>
.remove-btn {
  position: absolute;
  top: 10px;
  right: 10px;
  z-index: 1000;
}
@media (min-width: 1024px) {
  .v-dialog__content {
    padding: 5rem 20rem 5rem 20rem;
  }
}
</style>
