<template>
  <v-container class="booking">
    <PostJobTable />
  </v-container>
</template>

<script>
import { mapGetters } from "vuex";
import Swal from "sweetalert2";
import PostJobTable from "../Tables/PostJobTable.vue";
export default {
  data() {
    return {};
  },
  methods: {},
  computed: {},
  watch: {},
  components: {
    PostJobTable,
  },
};
</script>
<style scoped>
.booking {
  height: 100%;
  width: 100%;
}
@media (max-width: 600px) and (min-width: 300px) {
  .booking {
    position: fixed;
  }
}
</style>
