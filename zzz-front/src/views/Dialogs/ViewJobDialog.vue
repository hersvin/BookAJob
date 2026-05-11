<template>
<<<<<<< Updated upstream
    <v-dialog persistent v-model="GET_JOB_DIALOG" transition="dialog-bottom-transition">
        <v-card>
            <v-card-title>
                Job Description
                <v-spacer></v-spacer>
                <v-btn icon outlined small color="red" @click="closeDialog"><v-icon>mdi-close-circle</v-icon></v-btn>
            </v-card-title>
            <v-divider></v-divider>
            <v-card-subtitle class="mt-10">
                <v-row>
                    <v-img height="250" width="500" :src="getFullImagePath(GET_JOB.file_path) || null"></v-img>
                </v-row>
            </v-card-subtitle>
            <v-card-text>
                <v-row class="mb=15 mt-3" justify="center">
                    <div>
                        <strong>Booker's Name:</strong> <br>
                        <label for="">{{ GET_JOB.booker_name }}</label><br>
                        <strong>Price and Deadline</strong> <br>
                        <label for="">₱ {{ GET_JOB.price }}.00 | {{ formatDate(GET_JOB.work_duration) }}</label>
                    </div>
                </v-row>
                <v-row justify="center">
                    <div>
                        <strong>Scope of Works: </strong> <br>
                        <label>
                            {{ GET_JOB.scope_of_works }}
                        </label>
                    </div>
                </v-row>
                <v-row justify="center">
                    <v-card-actions>
                        <div>
                            <i><b>For more details contact me here: </b></i> <br>
                            <p>{{ GET_JOB.email + ' | ' + GET_JOB.contact_number }}</p>
                        </div>
                    </v-card-actions>
                </v-row>
            </v-card-text>
            <v-divider></v-divider>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn small tile elevation="0" color="primary" @click="interested">
                    Interested
                    <v-icon>mdi-hand-okay</v-icon>
                </v-btn>
                <v-spacer></v-spacer>
            </v-card-actions>
        </v-card>
    </v-dialog>
=======
  <v-dialog
    persistent
    v-model="GET_JOB_DIALOG"
    transition="dialog-bottom-transition">
    <v-card>
      <v-card-title>
        Job Description
        <v-spacer></v-spacer>
        <v-btn icon outlined small color="red" @click="closeDialog"
          ><v-icon>mdi-close-circle</v-icon></v-btn
        >
      </v-card-title>
      <v-divider></v-divider>
      <v-card-subtitle class="mt-10">
        <v-row>
          <v-img
            height="250"
            width="500"
            :src="getFullImagePath(GET_JOB.file_path) || null"></v-img>
        </v-row>
      </v-card-subtitle>
      <v-card-text>
        <v-row class="mb=15 mt-3" justify="center">
          <div v-if="GET_ROLE == 1">
            <strong>Booker's Name:</strong> <br />
            <label for="">{{ GET_JOB.booker_name || GET_JOB.name }}</label
            ><br />
            <strong>Price and Deadline</strong> <br />
            <label for=""
              >₱ {{ GET_JOB.price }}.00 |
              {{ formatDate(GET_JOB.work_duration) }}</label
            >
          </div>
          <div v-else>
            <strong>Worker's Name:</strong> <br />
            <label for="">{{ GET_JOB.name }}</label
            ><br />
            <strong>Price and Deadline</strong> <br />
            <label for=""
              >₱ {{ GET_JOB.price }}.00 |
              {{ formatDate(GET_JOB.work_duration) }}</label
            >
          </div>
        </v-row>
        <v-row justify="center">
          <div>
            <strong>Scope of Works: </strong> <br />
            <label>
              {{ GET_JOB.scope_of_works }}
            </label>
          </div>
        </v-row>
        <v-row justify="center">
          <div>
            <strong>Address: </strong> <br />
            <label>
              {{ GET_JOB.city_address }}
            </label>
            <label>
              {{ GET_JOB.street_address }}
            </label>
          </div>
        </v-row>
        <v-row justify="center">
          <div>
            <strong>Email: </strong> <br />
            <label>
              {{ GET_JOB.email }}
            </label>
          </div>
        </v-row>
        <v-row justify="center">
          <div>
            <strong>Contact Number: </strong> <br />
            <label>
              {{ GET_JOB.contact_number }}
            </label>
          </div>
        </v-row>
        <v-row justify="center">
          <div>
            <strong>Gender: </strong> <br />
            <label>
              {{ GET_JOB.gender }}
            </label>
          </div>
        </v-row>
        <v-row justify="center">
          <v-card-actions
            v-if="GET_ROLE == 1 && !GET_JOB.hasOwnProperty('status')">
            <div>
              <i><b>For more details contact me here: </b></i> <br />
              <p>{{ GET_JOB.email + " | " + GET_JOB.contact_number }}</p>
            </div>
          </v-card-actions>
        </v-row>
      </v-card-text>
      <v-divider></v-divider>
      <v-card-actions v-if="GET_ROLE == 1 && !GET_JOB.hasOwnProperty('status')">
        <v-spacer></v-spacer>
        <v-btn small tile elevation="0" color="primary" @click="interested">
          Interested
          <v-icon>mdi-hand-okay</v-icon>
        </v-btn>
        <v-spacer></v-spacer>
      </v-card-actions>
    </v-card>
  </v-dialog>
>>>>>>> Stashed changes
</template>

<script>
import Swal from "sweetalert2";
import { mapGetters } from "vuex";

export default {
  data() {
    return {};
  },

  methods: {
    async interested() {
      const payload = {
        pr_id: this.GET_JOB.id,
        fow_id: this.GET_JOB.fow_id,
      };
      await this.$store.dispatch("interested", payload);
      Swal.fire({
        title: "Added",
        text: "Please wait for the booker to contact you.",
        icon: "success",
      });
      this.closeDialog();
    },

<<<<<<< Updated upstream
    methods: {
        async interested() {
            const payload = {
                pr_id: this.GET_JOB.id,
                fow_id: this.GET_JOB.fow_id
            }
            await this.$store.dispatch('interested', payload);
            Swal.fire({
                title: "Added",
                text: "Please wait for the booker to contact you.",
                icon: "success"
            });
            this.closeDialog();
        },

        closeDialog() {
            this.$store.commit('SET_JOB_DIALOG', false);
        },

        getFullImagePath(filePath) {
            if (filePath) {
                // const BASE_URL = 'http://127.0.0.1:8000/';
                const BASE_URL = 'https://baj.ucc-bscs.com/storage/app/';
                return BASE_URL + filePath;
            } else {
                return "https://media.istockphoto.com/vectors/no-image-available-sign-vector-id1138179183?k=6&m=1138179183&s=612x612&w=0&h=prMYPP9mLRNpTp3XIykjeJJ8oCZRhb2iez6vKs8a8eE=";
            }
        },

        formatDate(date) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(date).toLocaleDateString('en-US', options);
        }
    },

    computed: {
        ...mapGetters([
            'GET_JOB_DIALOG',
            'GET_JOB'
        ])
    }
}
</script>
=======
    closeDialog() {
      this.$store.commit("SET_JOB_DIALOG", false);
      this.$store.commit("SET_JOB", {});
    },

    getFullImagePath(filePath) {
      if (filePath) {
        const BASE_URL = "http://127.0.0.1:8000/";
        // const BASE_URL = "https://baj.ucc-bscs.com/storage/app/";
        return BASE_URL + filePath;
      } else {
        return "https://media.istockphoto.com/vectors/no-image-available-sign-vector-id1138179183?k=6&m=1138179183&s=612x612&w=0&h=prMYPP9mLRNpTp3XIykjeJJ8oCZRhb2iez6vKs8a8eE=";
      }
    },

    formatDate(date) {
      const options = { year: "numeric", month: "long", day: "numeric" };
      return new Date(date).toLocaleDateString("en-US", options);
    },
  },

  computed: {
    ...mapGetters([
      "GET_JOB_DIALOG",
      "GET_JOB",
      "GET_ROLE",
      "GET_PERSONAL_INFO",
    ]),
  },
};
</script>
>>>>>>> Stashed changes
