<template>
  <v-container>
    <v-card flat tile elevation="2">
      <v-card-title>
        <v-spacer></v-spacer>
        <v-btn-toggle mandatory>
          <!-- Window One Button -->
          <v-btn
            tile
            small
            elevation="0"
            color="yellow"
            v-if="userRole == 1"
            @click="toWindowOne()">
            <v-icon>mdi-account-search-outline</v-icon>Find</v-btn
          >
          <!-- <v-btn
            tile
            small
            elevation="0"
            color="yellow"
            v-else
            @click="toWindowOne()">
            <v-icon>mdi-account-search-outline</v-icon>Find</v-btn
          > -->

          <!-- Window Two Button -->
          <v-btn
            tile
            small
            elevation="0"
            color="yellow"
            v-if="userRole == 2"
            @click="toWindowTwo()">
            <v-icon>mdi-post-outline</v-icon>Post</v-btn
          >

          <!-- Window Three Button -->
          <v-btn
            tile
            small
            elevation="0"
            color="yellow"
            @click="toWindowThree()">
            <v-icon>mdi-history</v-icon>History</v-btn
          >
        </v-btn-toggle>
        <v-spacer></v-spacer>
      </v-card-title>
      <v-divider></v-divider>
      <v-card-subtitle></v-card-subtitle>
      <v-card-text>
        <v-window>
          <!-- Tables for Searching Jobs -->
          <v-window-item v-if="this.GET_JOB_WINDOW == 1">
            <v-col>
              <PostAJob v-if="userRole == 1" />
              <!-- Data Table for Booker Here -->
              <!-- <FIndWorkerTable v-else/> -->
            </v-col>
          </v-window-item>
          <!-- Posting or CRUD of Jobs -->
          <v-window-item v-else-if="this.GET_JOB_WINDOW == 2">
            <v-col>
              <PostAJob v-if="userRole == 2" />
            </v-col>
          </v-window-item>
          <!-- History Table of Services -->
          <v-window-item v-else-if="this.GET_JOB_WINDOW == 3">
            <v-col>
              <HistoryTable/>
            </v-col>
          </v-window-item>
        </v-window>
      </v-card-text>
    </v-card>
  </v-container>
</template>

<script>
import { mapGetters } from "vuex";
import PostAJob from "../Tables/PostJobTable";
import PostWorkerTable from "../Tables/PostWorkerTable.vue";
import FIndWorkerTable from "../Tables/FIndWorkerTable.vue";
import HistoryTable from "../Tables/PostedJobsHistoryTable.vue";

export default {
  methods: {
    toWindowOne() {
      this.$store.commit("SET_JOB_WINDOW", 1);
    },
    toWindowTwo() {
      this.$store.commit("SET_JOB_WINDOW", 2);
    },
    toWindowThree() {
      this.$store.commit("SET_JOB_WINDOW", 3);
    },
  },

  computed: {
    ...mapGetters(["GET_JOB_WINDOW", "GET_ROLE"]),
    userRole() {
      return localStorage.getItem("User Role");
    },
  },

  components: {
    PostAJob,
    PostWorkerTable,
    FIndWorkerTable,
    HistoryTable,
  },

  mounted() {
    if (this.GET_ROLE == 1) {
      this.toWindowOne();
    } else {
      this.toWindowTwo();
    }
  },
};
</script>

<style>
.v-card__title {
  /* width: 150px; */
  padding: 0.5rem;
  display: flex;
}
.v-btn_content {
  width: 50px;
}
</style>
