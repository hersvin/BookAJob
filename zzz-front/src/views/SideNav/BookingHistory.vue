<template>
  <div class="booking-history">
    <div class="booking-title">
      <span for="" class="title-booking">Booking History</span>
    </div>
    <v-container>
      <v-card flat tile elevation="2">
        <div v-if="this.GET_ROLE == 1">
          <WorkerHistoryTable />
        </div>
        <div v-else>
          <BookerHistoryTable />
        </div>
      </v-card>
    </v-container>
  </div>
</template>

<script>
import { mapGetters } from "vuex";
import WorkerHistoryTable from "../Tables/WorkerHistoryTable.vue";
import BookerHistoryTable from "../Tables/BookerHistoryTable.vue";
import PostJobTable from "../Tables/PostJobTable.vue";

export default {
  components: {
    WorkerHistoryTable,
    BookerHistoryTable,
    PostJobTable,
  },

  computed: {
    ...mapGetters(["GET_ROLE"]),
  },
};
</script>

<style scoped>
.booking-history {
  height: 100%;
  width: 100%;
  position: fixed;
}
.title-booking {
  font-size: 25px;
  font-weight: 700;
  width: 100%;
  display: flex;
  justify-content: start;
  margin: 1rem 0rem 0rem 2rem;
  font-family: "Poppins", sans-serif;
}
</style>
