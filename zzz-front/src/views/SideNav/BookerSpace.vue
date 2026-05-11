<template>
  <div class="booker-space-container">
    <div class="profile-header-container">
      <div class="profile">
        <div class="img-container">
          <v-avatar color="yellow lighten-1" width="150px" height="150px">
            <v-img v-if="this.GET_IMG_PATH == null" :src="nonimg"></v-img>
            <v-img v-else="this.GET_IMG_PATH != null" :src="this.GET_IMG_PATH"></v-img>
          </v-avatar>
        </div>
        <div class="edit-btn">
          <v-btn block @click="imageDialog()"
            ><v-icon>mdi-pencil</v-icon></v-btn
          >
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
            <v-file-input v-if="this.GET_IMG_PATH == null" ref="imageInput" v-model="bookerImage" label="Choose a File"
              accept=".png, .jpeg, .jpg" dense outlined @change="submitImage()"></v-file-input>
            <!-- File Input for Editing User's Image -->
            <v-file-input v-if="this.GET_IMG_PATH != null" ref="newimageInput" v-model="editbookerImage" dense
              label="Choose a File" accept=".png, .jpeg, .jpg" outlined @change="submitImage()"></v-file-input>
            <v-btn block @click="GET_IMG_PATH == null ? uploadImage() : newImage()">
              Upload
              <v-icon>mdi-upload</v-icon>
            </v-btn>
          </v-card-text>
        </v-card>
      </v-dialog>
    </div>
    <!-- <div @click="submitLogout()" class="logout">
      <div class="info-row">
        <div class="data">Logout</div>
        &nbsp;
        <div class="label">
          <v-icon size="22" color="black" class="logout-icon"
            >mdi-logout</v-icon
          >
        </div>
      </div>
    </div> -->
  </div>
</template>

<script>
import Swal from "sweetalert2";
import { mapGetters } from "vuex";
export default {
  data() {
    return {
      nonimg:
        "https://images.unsplash.com/photo-1609693117459-886fbe8443ff?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1472&q=80",
      bookerImage: null,
      editbookerImage: null,

      editImageDialog: false,
    };
  },

  methods: {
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
.booker-space-container {
  margin-top: 40px;
  height: 100%;
  width: 100%;
}

@media (max-width: 320px) {
  .booker-space-container {
    padding: 2rem 2rem 0rem 2rem;
    position: fixed;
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
    padding: 0 16px;
    border-radius: 50px;
    background-color: #8ac5ff;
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
    flex-direction: column;
  }

  .info-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    margin-top: 10px;
  }

  .esp-container .add-btn .v-btn {
    border-radius: 30px;
    background-color: #8ac5ff;
    height: 50px;
    width: auto;
  }
}

@media (max-width: 600px) and (min-width: 321px) {
  .booker-space-container {
    padding: 1rem 2rem 0rem 2rem;
  }
}

@media (min-width: 1024px) {
  .v-dialog__content {
    padding: 0rem 20rem 0rem 20rem;
  }

  .booker-space-container {
    padding: 5rem 20rem 0rem 20rem;
  }
}
</style>
