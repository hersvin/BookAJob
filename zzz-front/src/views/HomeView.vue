<template>
  <v-app>
    <navbar></navbar>
    <router-view></router-view>
  </v-app>
</template>

<script>
import { mapGetters } from "vuex";
import navbar from "@/views/SideMenuBar.vue";
export default {
  methods: {
    async getinfo() {
      await this.$store.dispatch('getpersonalinfo');
    }
  },
  components: {
    navbar,
  },
  computed: {
    ...mapGetters(["GET_STATUS", "GET_ROLE"]),
  },
  mounted() {
    const userrole = localStorage.getItem("User Role");
    const onlinestatus = localStorage.getItem("Status");
    this.$store.commit("SET_ROLE", userrole);
    this.$store.commit("SET_STATUS", onlinestatus);
    this.getinfo();
  },
};
</script>

<style>
#app {
  font-family: Avenir, Helvetica, Arial, sans-serif;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  text-align: center;
  color: #2c3e50;
}

nav {
  padding: 30px;
}

nav a {
  font-weight: bold;
  color: #2c3e50;
}

nav a.router-link-exact-active {
  color: #42b983;
}

@import "~leaflet/dist/leaflet.css";
</style>
