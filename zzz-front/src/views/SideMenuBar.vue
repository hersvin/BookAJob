<template>
  <div style="">
    <v-bottom-navigation
      v-model="selectedItem"
      absolute
      class="ma-0 pa-0 w-100 main-container"
      style="
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background-color: #8ac5ff;
      ">
      <div
        v-for="general in generals"
        :key="general.router_link_name"
        v-if="userRole !== '0'">
        <div class="ma-0 pa-0">
          <div class="text-caption text-wrap" v-if="userRole !== '0'">
            <v-list-item
              :to="{ name: general.router_link_name, id: general.id }"
              link>
              <div class="menu-icon">
                <v-icon>{{ general.icon }}</v-icon>
              </div>
              <div class="label-menu">{{ general.menu_bar_desc }}</div>
            </v-list-item>
          </div>
        </div>
      </div>

      <div v-for="(admin, i) in admins" :key="i">
        <div class="ma-0 pa-0">
          <div class="text-caption text-wrap" v-if="userRole === '0'">
            <v-list-item
              :to="{ name: admin.router_link_name, id: admin.id }"
              link>
              <div class="menu-icon">
                <v-icon>{{ admin.icon }}</v-icon>
              </div>
              <div class="label-menu">{{ admin.menu_bar_desc }}</div>
            </v-list-item>
          </div>
        </div>
      </div>
    </v-bottom-navigation>
    <v-app-bar color="primary lighten-3" app outlined class="ma-0 pa-0 w-100">
      <v-img class="image-header" :src="require('@/assets/bookajob.png')">
      </v-img>
      <div class="ml-auto p-2">
        <v-menu offset-y>
          <template v-slot:activator="{ on, attrs }">
            <v-list-item class="pa-0 ma-0 py-1">
              <v-avatar size="45" color="yellow lighten-1">
                <v-img v-if="GET_IMG_PATH !== null" :src="GET_IMG_PATH"></v-img>
                <v-img v-else :src="nonimg"></v-img>
              </v-avatar>
              <span class="text-caption ma-1 pa-1"> </span>
              <v-btn class="ma-0 pa-0" icon v-bind="attrs" v-on="on">
                <v-icon color="black">mdi-chevron-down</v-icon>
              </v-btn>
            </v-list-item>
          </template>
          <v-list dense>
            <v-list-item @click="submitLogout()">
              <v-icon size="16">mdi-logout</v-icon>
              <v-list-item-title> Logout </v-list-item-title>
            </v-list-item>
          </v-list>
        </v-menu>
      </div>
    </v-app-bar>
  </div>
</template>

<script>
import api from "@/api/credentials.js";
import { mapGetters } from "vuex";
import echo from "@/broadcasting/echo-config.js";
export default {
  data() {
    return {
      nonimg:
        "https://images.unsplash.com/photo-1609693117459-886fbe8443ff?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1472&q=80",
      selectedItem: 1,
      generals: [],
      admins: [],
      imagePath: null,
      bookingId: null,
    };
  },

  methods: {
    submitLogout() {
      this.clearGetters();
      this.stopChannel();
      localStorage.removeItem("generals");
      localStorage.removeItem("admins");
      localStorage.removeItem("User Role");
      localStorage.removeItem("Status");
      localStorage.removeItem("token");
      this.$router.push({ name: "home" });
      api
        .logout()
        .then(() => {})
        .catch((error) => {
          console.error(error);
        });
    },
    getSideNav() {
      api.getsidenav().then((response) => {
        this.generals = response.data[0].general;
        localStorage.setItem("generals", JSON.stringify(this.generals));
        this.admins = response.data[0].admin;
        localStorage.setItem("admins", JSON.stringify(this.admins));
      });
    },
    checkRoles() {
      let userRole = localStorage.getItem("User Role");

      if (userRole == 1) {
        this.$store.dispatch("getWorkerRecord");
        this.bookingId = this.GET_WORKER_BOOKING.booking_id;
        echo.channel(`book-a-job.` + this.bookingId);
      } else if (userRole == 2) {
        this.$store.dispatch("getBookerRecord");
        this.bookingId = this.GET_BOOKER_BOOKING.booking_id;
        echo.channel(`book-a-job.` + this.bookingId);
      } else {
        this.stopChannel();
      }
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
      this.$store.commit("SET_WRKR_RTNG", []);
    },
  },

  computed: {
    ...mapGetters(["GET_IMG_PATH", "GET_BOOKER_BOOKING", "GET_WORKER_BOOKING"]),

    userRole() {
      return localStorage.getItem("User Role");
    },
  },

  mounted() {
    this.getSideNav();
    this.checkRoles();
    this.$store.dispatch("getWorkerImage");
  },
};
</script>
<style scoped>
.btn-container {
  width: 100%;
  display: flex;
  justify-content: center;
}

.main-container {
  position: fixed;
  height: 100%;
}

.image-header {
  max-width: 80px;
  max-height: 80px;
}

@media (max-width: 320px) {
  .menu-icon {
    margin-right: 1rem;
  }

  .label-menu {
    display: none;
  }
}

@media (max-width: 600px) and (min-width: 321px) {
  .label-menu {
    display: none;
  }

  .menu-icon {
    margin-right: 2rem;
  }
}

@media (min-width: 1024px) {
}
</style>
