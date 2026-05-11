import analytics from "@/api/Modules/analytics";

export default {
  state: {
    bookingstats: {},
    earningstats: {},
  },

  getters: {
    GET_BKNG_STATS: (state) => state.bookingstats,
    GET_EARNINGS: (state) => state.earningstats,
  },

  mutations: {
    SET_BKNG_STATS: (state, data) => {
      state.bookingstats = data;
    },
    SET_EARNINGS: (state, data) => {
      state.earningstats = data;
    },
  },

  actions: {
    getTotalBookingsStatus({ commit }) {
      return new Promise((resolve, reject) => {
        analytics
          .getTotalBookingsStatus()
          .then((response) => {
            commit("SET_BKNG_STATS", response.data);
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    getTotalEarnings({ commit }) {
      return new Promise((resolve, reject) => {
        analytics
          .getTotalEarnings()
          .then((response) => {
            commit("SET_EARNINGS", response.data);
          })
          .catch((error) => {
            reject(error);
          });
      });
    },
  },
};
