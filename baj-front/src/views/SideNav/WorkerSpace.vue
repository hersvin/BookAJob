<template>
  <div class="worker-space-container">
    <div class="profile-header-container">
      <div class="mb-5 profile">
        <div class="img-container">
          <v-avatar color="yellow lighten-1" width="150px" height="150px">
            <v-img v-if="this.GET_IMG_PATH == null" :src="nonimg"></v-img>
            <v-img v-else="this.GET_IMG_PATH != null" :src="this.GET_IMG_PATH"></v-img>
          </v-avatar>
        </div>
        <div class="edit-btn">
          <v-btn block @click="imageDialog()"><v-icon>mdi-pencil</v-icon></v-btn>
        </div>
      </div>
      <div class="name-container">
        <strong>
          <label for="">{{ GET_PERSONAL_INFO.name }}</label> </br>
        </strong>
        <i>
          <label for="">{{ GET_PERSONAL_INFO.email + " | " + GET_PERSONAL_INFO.contact_number }}
          </label></i> </br>
        <label for="">{{ GET_PERSONAL_INFO.address }}</label>
      </div>
    </div>

    <v-divider class="mt-10 mb-10"></v-divider>

    <div class="esp-container">
      <label for="" class="esp-label">Especialization/s</label>
      <div v-for="(item, index) in GET_FETCHED_ESP" :key="index" cols="6">
        <v-card dense>
          <v-card-title>
            <label class="label-category">{{ item.work_category }}</label>
            <v-spacer></v-spacer>
            <v-btn class="ma-2" x-small dense color="primary" icon
              @click="addSkills(item)"><v-icon>mdi-pencil</v-icon></v-btn>
            <v-btn class="ma-2" x-small dense color="red" icon outlined @click="removeEsp(item.id)">
              <v-icon>mdi-close-circle</v-icon>
            </v-btn>
          </v-card-title>
        </v-card>
      </div>
      <div class="add-btn">
        <v-btn block small @click="openESPSheet()"><v-icon>mdi-plus </v-icon></v-btn>
      </div>
    </div>

    <div class="dialog-upload-img">
      <v-dialog v-model="editImageDialog" persistent width="100%">
        <v-card>
          <v-card-title>
            Upload New Image
            <v-spacer></v-spacer>
            <v-btn icon small outlined color="red" @click="closeDialog()">
              <v-icon>mdi-close-circle</v-icon>
            </v-btn>
          </v-card-title>
          <v-divider></v-divider>
          <v-card-subtitle></v-card-subtitle>
          <v-card-text>
            <!-- File Input for New User's or No Image Yet Users -->
            <v-file-input v-if="this.GET_IMG_PATH == null" ref="imageInput" v-model="workerImage" label="Choose a File"
              accept=".png, .jpeg, .jpg" dense outlined @change="submitImage()"></v-file-input>
            <!-- File Input for Editing User's Image -->
            <v-file-input v-if="this.GET_IMG_PATH != null" ref="newimageInput" v-model="editworkerImage" dense
              label="Choose a File" accept=".png, .jpeg, .jpg" outlined @change="submitImage()"></v-file-input>
            <v-btn block @click="GET_IMG_PATH == null ? uploadImage() : newImage()">
              Upload
              <v-icon>mdi-upload</v-icon>
            </v-btn>
          </v-card-text>
        </v-card>
      </v-dialog>
    </div>

    <SkillsDialog v-if="GET_SKILLS_DIALOG == true" />
    <BottomSheet />
  </div>
</template>

<script>
import BottomSheet from "@/views/BottomSheets/EspecializationBS.vue";
import SkillsDialog from "/src/views/Dialogs/SkillsDialog";
import { mapGetters } from "vuex";
import Swal from "sweetalert2";
export default {
  data() {
    return {
      nonimg:
        "https://images.unsplash.com/photo-1609693117459-886fbe8443ff?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1472&q=80",
      workerImage: null,
      editworkerImage: null,
      editImageDialog: false,

      listEsp: [],
    };
  },
  methods: {
    addSkills(item) {
      let workid = item.id;
      const payload = {
        fow_id: workid,
      };
      this.$store.commit("SET_SKILLS_DIALOG", true);
      this.$store.commit("SET_WID", workid);
      this.$store.dispatch("getprofiles", payload);
      this.$store.dispatch('getRatePrice', payload);
    },
    submitImage() {
      // Check if a file is selected
      if (this.workerImage) {
        // Check file size (2MB limit)
        if (this.workerImage.size <= 2 * 1024 * 1024) {
        } else {
          // File exceeds the size limit, show an error message
          this.$refs.imageInput.reset(); // Reset the file input
          Swal.fire({
            text: "File size exceeds the limit of 2MB.",
            icon: "error",
          });
          this.workerImage = null; // Clear the selected file
        }
      }
    },

    uploadImage() {
      if (this.workerImage) {
        this.submitImage();
        const formData = new FormData();
        formData.append("image", this.workerImage);
        const config = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };
        let payload = {
          params: formData,
          config: config,
        };
        this.$store
          .dispatch("uploadWorkerImage", payload)
          .then((response) => {
            if (response.status == 200 || 201) {
              Swal.fire({
                text: "Uploaded Successfully!",
                icon: "success",
              });
            }
            this.editImageDialog = false;
          })
          .catch((error) => {
            console.error(error);
          });
      } else {
        // Show an error message because no file is selected
        Swal.fire({
          text: "Please select a file before uploading.",
          icon: "error",
        });
      }
    },

    newImage() {
      if (this.editworkerImage) {
        const formDatanew = new FormData();
        formDatanew.append("image", this.editworkerImage);
        const config1 = {
          headers: {
            "content-type": "multipart/form-data",
          },
        };
        let payload = {
          params: formDatanew,
          config: config1,
        };
        this.$store
          .dispatch("editWorkerImage", payload)
          .then((response) => {
            if (response.status == 200 || 201) {
              Swal.fire({
                text: "Uploaded Successfully!",
                icon: "success",
              });
            }
            this.editImageDialog = false;
          })
          .catch((error) => {
            console.error(error);
          });
      } else {
        // Show an error message because no file is selected
        Swal.fire({
          text: "Please select a file before uploading.",
          icon: "error",
        });
      }
    },

    imageDialog() {
      this.editImageDialog = true;
    },

    closeDialog() {
      this.editImageDialog = false;
    },

    openESPSheet() {
      this.$store.commit("SET_SHEET_STATE", true);
      this.$store.commit("SET_SHEET_MODE", "ADD");
    },

    removeEsp(data) {
      this.$store.commit("SET_TO_DELETE_ESP", data);
      Swal.fire({
        text: "Are you sure to delete this?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, remove it",
      }).then((result) => {
        if (result.isConfirmed) {
          this.$store.dispatch("removeEspecialization", data).then(() => {
            Swal.fire("Success", "Removed Successfully!", "success");
            this.fetchEsp();
          });
        } else {
          this.$store.commit("SET_TO_DELETE_ESP", null);
        }
      });
    },

    fetchEsp() {
      this.$store.dispatch("getEspecialization");
    }
  },

  computed: {
    ...mapGetters([
      "GET_IMG_PATH",
      "GET_SHEET_MODE",
      "GET_SHEET_STATE",
      "GET_FETCHED_ESP",
      "GET_SKILLS_DIALOG",
      "GET_WID",
      "GET_PERSONAL_INFO",
    ]),

    avatarSize() {
      if (window.innerWidth >= 1024) {
        return "200px";
      } else if (window.innerWidth >= 768) {
        return "150px";
      } else {
        return "100px";
      }
    },
  },

  mounted() {
    this.$store.dispatch("getWorkerImage");
  },

  watch: {
    watch: {
      "$vuetify.breakpoint.width"(newWidth) {
        if (newWidth < 600) {
          this.dialogWidth = "90%";
        } else {
          this.dialogWidth = "40%";
        }
      },
    },
  },

  components: {
    BottomSheet,
    SkillsDialog,
  },
};
</script>

<style scoped>
@media (max-width: 320px) {
  .worker-space-container {
    margin-top: 40px;
    height: 100%;
  }

  .profile-header-container {
    padding: 0rem 2rem 0rem 2rem;
  }

  .profile-header-container .profile {
    display: flex;
    justify-content: space-between;
    align-items: end;
  }

  .profile-header-container .img-container .user-image {
    width: 150px;
    height: 150px;
  }

  .profile-header-container .edit-btn {
    width: 50px;
    display: flex;
    position: absolute;
    right: 10%;
    margin-top: 20px;
  }

  .profile-header-container .edit-btn .v-btn {
    border-radius: 30px;
    background-color: #8ac5ff;
    height: 50px;
    width: auto;
  }

  .esp-container {
    position: relative;
    padding: 0rem 2.5rem 0rem 2.5rem;
  }

  .esp-container label {
    font-size: 15px;
  }

  .esp-container .esp-label {
    display: flex;
    justify-content: flex-start;
    margin-bottom: 20px;
  }

  .esp-container .add-btn {
    width: 50px;
    display: flex;
    position: absolute;
    right: 10%;
    margin-top: 20px;
  }

  .esp-container .add-btn .v-btn {
    border-radius: 30px;
    background-color: #8ac5ff;
    height: 50px;
    width: auto;
  }

  .address-container {
    display: flex;
  }
}

@media (max-width: 600px) and (min-width: 321px) {
  .worker-space-container {
    padding: 1rem 2rem 0rem 2rem;
  }
}

@media (min-width: 1024px) {
  .v-dialog__content {
    padding: 0rem 20rem 0rem 20rem;
  }

  .worker-space-container {
    padding: 5rem 20rem 0rem 20rem;
  }
}
</style>
