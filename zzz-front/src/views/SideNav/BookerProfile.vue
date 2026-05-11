<template>
  <div class="booker-profile-container">
    <!-- Profile Info -->
    <div class="profile-title">
      <span for="" class="title-profile">Profile</span>
    </div>
    <v-card class="profile-card mt-2">
      <v-card-media class="profile-image">
        <v-img
          v-if="this.GET_IMG_PATH == null"
          :src="nonimg"
          @click="imageDialog()"
          class="profile-image"></v-img>
        <v-img
          class="profile-image"
          @click="imageDialog()"
          v-else="this.GET_IMG_PATH != null"
          :src="this.GET_IMG_PATH"></v-img>
      </v-card-media>
      <v-card-text class="profile-info">
        <div class="name">{{ GET_PERSONAL_INFO.name }}</div>
        <div class="email">
          {{ GET_PERSONAL_INFO.email }}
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

    <v-card class="logout-card mt-2">
      <v-card-text>
        <span for="" class="title-logout">Logout</span>
      </v-card-text>
      <div class="buttons">
        <v-icon class="icon" @click="confirmLogout()" color="red"
          >mdi-logout</v-icon
        >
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
            <v-file-input
              v-if="this.GET_IMG_PATH == null"
              ref="imageInput"
              v-model="bookerImage"
              label="Choose a File"
              accept=".png, .jpeg, .jpg"
              dense
              outlined
              @change="submitImage()"></v-file-input>
            <!-- File Input for Editing User's Image -->
            <v-file-input
              v-if="this.GET_IMG_PATH != null"
              ref="newimageInput"
              v-model="editbookerImage"
              dense
              label="Choose a File"
              accept=".png, .jpeg, .jpg"
              outlined
              @change="submitImage()"></v-file-input>
            <v-btn
              block
              @click="GET_IMG_PATH == null ? uploadImage() : newImage()">
              Upload
              <v-icon>mdi-upload</v-icon>
            </v-btn>
          </v-card-text>
        </v-card>
      </v-dialog>
    </div>
  </div>
</template>

<script>
import api from "@/api/credentials.js";
import echo from "@/broadcasting/echo-config.js";
import Swal from "sweetalert2";
import { mapGetters } from "vuex";
export default {
  data() {
    return {
      nonimg:
        "https://images.unsplash.com/photo-1609693117459-886fbe8443ff?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1472&q=80",
      bookerImage: null,
      editbookerImage: null,
      generals: [],
      admins: [],
      logoutDialog: false,
      bookingId: null,
      editImageDialog: false,
    };
  },

  methods: {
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
    imageDialog() {
      this.editImageDialog = true;
    },

    closeDialog() {
      this.editImageDialog = false;
    },

    submitImage() {
      // Check if a file is selected
      if (this.bookerImage) {
        // Check file size (2MB limit)
        if (this.bookerImage.size <= 2 * 1024 * 1024) {
        } else {
          // File exceeds the size limit, show an error message
          this.$refs.imageInput.reset(); // Reset the file input
          Swal.fire({
            text: "File size exceeds the limit of 2MB.",
            icon: "error",
          });
          this.bookerImage = null; // Clear the selected file
        }
      }
    },

    uploadImage() {
      if (this.bookerImage) {
        const formData = new FormData();
        formData.append("image", this.bookerImage);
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
          .dispatch("uploadBookerImage", payload)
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
      if (this.editbookerImage) {
        const formDatanew = new FormData();
        formDatanew.append("image", this.editbookerImage);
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
  },

  computed: {
    ...mapGetters(["GET_IMG_PATH", "GET_PERSONAL_INFO"]),
  },

  watch: {
    "$vuetify.breakpoint.width"(newWidth) {
      if (newWidth < 600) {
        this.dialogWidth = "90%";
      } else {
        this.dialogWidth = "40%";
      }
    },
  },
};
</script>

<style scoped>
.booker-profile-container {
  position: fixed;
  height: 70%;
  width: 100%;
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
}
</style>
