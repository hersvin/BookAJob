<template>
  <div class="worker-profile-container">
    <!-- Profile Info -->
    <div class="profile-title">
      <span for="" class="title-profile">Profile</span>
    </div>
    <v-card class="profile-card mt-2">
      <v-card-title class="profile-image">
        <v-img v-if="this.GET_IMG_PATH == null" :src="nonimg" @click="imageDialog()" class="profile-image"></v-img>
        <v-img class="profile-image" @click="imageDialog()" v-else="this.GET_IMG_PATH != null"
          :src="this.GET_IMG_PATH"></v-img>
      </v-card-title>
      <v-card-text class="profile-info">
        <div class="name">{{ GET_PERSONAL_INFO.name }}</div>
        <div class="email">
          {{ GET_PERSONAL_INFO.email }}
        </div>
        <div class="rating">
          <v-rating :value="GET_WRKR_RTNG.average_rating" size="15" readonly half-increments color="warning"></v-rating>
          {{ GET_WRKR_RTNG.average_rating }}/5
        </div>
      </v-card-text>
      <div>
        <v-icon class="icon" @click="imageDialog()">mdi-chevron-right</v-icon>
      </div>
    </v-card>

    <!-- Settings -->
    <div class="settings-title">
      <span for="" class="title-settings">Settings</span>
    </div>

    <v-card class="specialization-card mt-1">
      <v-card-text>
        <span for="" class="title-specialization">Specialization</span>
      </v-card-text>
      <div class="buttons">
        <v-icon class="icon" @click="openSkillsDialog()">mdi-eye</v-icon>
        <v-icon class="icon" @click="openESPSheet()">mdi-plus</v-icon>
      </div>
    </v-card>
    <v-card class="logout-card mt-2">
      <v-card-text>
        <span for="" class="title-logout">Logout</span>
      </v-card-text>
      <div class="buttons">
        <v-icon class="icon" @click="confirmLogout()" color="red">mdi-logout</v-icon>
      </div>
    </v-card>

    <!-- Alert Dialog Logout -->
    <v-dialog v-model="logoutDialog" max-width="600">
      <v-card>
        <v-card-title class="headline">Confirm Logout</v-card-title>
        <v-card-text>Are you sure you want to logout?</v-card-text>
        <v-card-actions class="buttons-dialog">
          <div class="">
            <v-btn color="red darken-1" text @click="submitLogout()">Yes</v-btn>
          </div>
          <div class="">
            <v-btn color="blue darken-1" text @click="cancelLogout()">No</v-btn>
          </div>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <!-- Skills Dialog -->
    <div class="dialog-skills">
      <v-dialog v-model="skillsDialog" max-width="600">
        <v-card>
          <v-card-title class="headline">Edit Categories</v-card-title>
          <v-card-text>
            <div v-for="(item, index) in GET_FETCHED_ESP" :key="index" cols="6">
              <v-card dense>
                <v-card-title>
                  <label class="label-category">{{ item.work_category }}</label>
                  <v-spacer></v-spacer>
                  <v-btn class="ma-2" x-small dense color="primary" icon @click="addSkills(item)">
                    <v-icon>mdi-pencil</v-icon>
                  </v-btn>
                  <v-btn class="ma-2" x-small dense color="red" icon outlined @click="removeEsp(item.id)">
                    <v-icon>mdi-close-circle</v-icon>
                  </v-btn>
                </v-card-title>
              </v-card>
            </div>
          </v-card-text>
          <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="blue darken-1" @click="closeSkillsDialog()">Close</v-btn>
          </v-card-actions>
          <v-card-actions v-if="GET_CHANGE_ALERT || false">
            <v-alert v-if="GET_CHANGE_ALERT || false" outlined text type="info">Changes are automatically
              saved.</v-alert>
          </v-card-actions>
        </v-card>
      </v-dialog>
    </div>

    <!-- Image Upload Dialog -->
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

    <!-- Specialization And Skills -->
    <SkillsDialog v-if="GET_SKILLS_DIALOG == true" />
    <BottomSheet />
  </div>
</template>

<script>
import api from "@/api/credentials.js";
import echo from "@/broadcasting/echo-config.js";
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
      skillsDialog: false,
      generals: [],
      admins: [],
      listEsp: [],
      logoutDialog: false,
      bookingId: null,
    };
  },
  methods: {
    fetchRating() {
      this.$store.dispatch("getworkerRating");
    },
    confirmLogout() {
      this.logoutDialog = true;
    },
    cancelLogout() {
      this.logoutDialog = false;
    },
    submitLogout() {
      this.clearGetters();
      this.stopChannel();
      localStorage.removeItem("generals");
      localStorage.removeItem("admins");
      localStorage.removeItem("User Role");
      localStorage.removeItem("Status");
      api
        .logout()
        .then(() => {
          localStorage.removeItem("token");
          this.$router.push({ name: "home" });
        })
        .catch((error) => {
          console.error(error);
        });
    },
    stopChannel() {
      const channel = echo.leaveChannel(`book-a-job.` + this.bookingId);
      return channel;
    },
    clearGetters() {
      this.$store.commit("SET_ALL_WORK", []);
      this.$store.commit("SET_BOOKER_HSTRY", []);
      this.$store.commit("SET_WORKER_HSTRY", []);
      this.$store.commit("SET_PERSONAL_INFO", {});
      this.$store.commit("SET_WORKER_DETAILS", []);
      this.$store.commit("SET_PJs", []);
      this.$store.commit("SET_AJ", []);
    },
    addSkills(item) {
      let workid = item.id;
      let work = item.work_category;
      const payload = {
        fow_id: workid,
      };
      this.$store.commit('SET_WINDSTRY', work);
      this.$store.commit("SET_SKILLS_DIALOG", true);
      this.$store.commit("SET_WID", workid);
      this.$store.dispatch("getprofiles", payload);
      this.$store.dispatch('getRatePrice', payload);
    },
    openSkillsDialog() {
      this.skillsDialog = true;
    },
    closeSkillsDialog() {
      this.skillsDialog = false;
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
      "GET_WRKR_RTNG",
      "GET_CHANGE_ALERT",
      'GET_CHANGE_ALERT',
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
    this.fetchRating();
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

    GET_CHANGE_ALERT(newValue, oldValue) {
      if (newValue) {
        setTimeout(() => {
          this.$store.commit('SET_CHANGE_ALERT', false);
        }, 1000);
      }
    }
  },

  components: {
    BottomSheet,
    SkillsDialog,
  },
};
</script>

<style scoped>
.worker-profile-container {
  position: fixed;
  height: 70%;
  font-family: "Poppins", sans-serif;
}

.title-profile {
  font-size: 25px;
  font-weight: 700;
  width: 100%;
  display: flex;
  justify-content: start;
  margin: 1rem 0rem 0rem 2rem;
}

.profile-card {
  position: relative;
  display: flex;
  padding: 1rem 2rem 1rem 2rem;
  align-items: center;
}

.profile-image {
  width: 100px;
  height: 100px;
  border-radius: 100px;
  position: relative;
}

.profile-info {
  display: flex;
  flex-direction: column;
  justify-content: start;
}

.profile-add {
  border-radius: 50px;
  width: 40px;
}

.name {
  font-size: 14px;
  font-weight: 600;
  justify-content: start;
}

.email {
  font-size: 11px;
  font-style: italic;
  display: flex;
  justify-content: start;
}

.title-settings {
  font-size: 20px;
  font-weight: 600;
  width: 100%;
  display: flex;
  justify-content: start;
  margin: 4rem 0rem 0rem 2rem;
}

.logout-card,
.specialization-card {
  display: flex;
  align-items: center;
  padding: 0rem 1rem 0rem 1rem;
  width: 100%;
}

.title-logout,
.title-specialization {
  font-size: 14px;
  font-weight: 600;
  display: flex;
  justify-content: start;
  width: 70%;
}

.buttons {
  display: flex;
  width: 30%;
  justify-content: flex-end;
}

@media (max-width: 400px) and (min-width: 300px) {
  .worker-profile-container {
    width: 100%;
    overflow: hidden;
    font-family: "Poppins", sans-serif;
    position: absolute;
  }

  .profile-card {
    position: relative;
    display: flex;
    width: 100%;
    padding: 1rem 2rem 1rem 2rem;
    align-items: center;
  }

  .profile-add {
    border-radius: 50px;
    width: 40px;
  }

  .profile-image {
    width: 60px;
    height: 60px;
    border-radius: 100px;
    position: relative;
  }

  .name {
    font-size: 11px;
    font-weight: 600;
    display: flex;
    justify-content: start;
  }

  .email {
    font-size: 10px;
    font-style: italic;
    display: flex;
    justify-content: start;
  }

  .rating {
    font-size: 10px;
    display: flex;
    justify-content: start;
  }
}
</style>
