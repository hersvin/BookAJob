import history from "@/api/Modules/history";

export default {
  state: {
    workerhistory: [],
    bookerhistory: [],
    statusfilter: null,
  },

  getters: {
    GET_WORKER_HSTRY: (state) => state.workerhistory,
    GET_BOOKER_HSTRY: (state) => state.bookerhistory,
    GET_STATUS_FILTER: (state) => state.statusfilter,
  },

  mutations: {
    SET_WORKER_HSTRY: (state, data) => {
      state.workerhistory = data;
    },
    SET_BOOKER_HSTRY: (state, data) => {
      state.bookerhistory = data;
    },
    SET_STATUS_FILTER: (state, data) => {
      state.statusfilter = data;
    },
  },

  actions: {
    workerHistory({ commit }, payload) {
      return new Promise((resolve, reject) => {
        history
          .workerHistory(payload)
          .then((response) => {
            commit("SET_WORKER_HSTRY", response.data);
            resolve(response);
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    bookerHistory({ commit }, payload) {
      return new Promise((resolve, reject) => {
        history
          .bookerHistory(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_BOOKER_HSTRY", response.data);
              resolve(response);
            } else {
              return;
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },
  },
};
