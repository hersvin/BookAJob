import booking from "@/api/Modules/booking";
import Swal from "sweetalert2";

export default {
  state: {
    searchBookerDialog: false,
    onlineWorkers: {},
    onlinepayload: null,
    onlinetotal: 0,
    chosen: false,
    chosenWorker: {},
    map: false,
    bookingDetails: {},
    windowValue: 1,
    getBookerBooking: {},
    getWorkerBooking: {},
    bookingStatus: null,
    cancelDialog: {
      value: false,
      id: null,
    },
    doneDialog: {
      value: false,
      id: null,
    },
    bookerdetails: {},
  },

  getters: {
    GET_SEARCH_BOOKER: (state) => state.searchBookerDialog,
    GET_ONLINE_WORKERS: (state) => state.onlineWorkers,
    GET_PAYLOAD: (state) => state.onlinepayload,
    GET_TOTAL: (state) => state.onlinetotal,
    GET_CHOSEN_VAL: (state) => state.chosen,
    GET_CHOSEN_INFO: (state) => state.chosenWorker,
    GET_MAP_VAL: (state) => state.map,
    GET_BOOKING_DETAILS: (state) => state.bookingDetails,
    GET_WINDOW_VALUE: (state) => state.windowValue,
    GET_BOOKER_BOOKING: (state) => state.getBookerBooking,
    GET_WORKER_BOOKING: (state) => state.getWorkerBooking,
    GET_BOOKING_STATUS: (state) => state.bookingStatus,
    GET_CANCEL_DIALOG: (state) => state.cancelDialog.value,
    GET_CANCEL_ID: (state) => state.cancelDialog.id,
    GET_DONE_DIALOG: (state) => state.doneDialog.value,
    GET_DONE_ID: (state) => state.doneDialog.id,
    GET_BOOKER_DETAILS: (state) => state.bookerdetails,
  },

  mutations: {
    SET_SEARCH_BOOKER: (state, data) => {
      state.searchBookerDialog = data;
    },
    SET_ONLINE_WORKERS: (state, data) => {
      state.onlineWorkers = data;
    },
    SET_PAYLOAD: (state, data) => {
      state.onlinepayload = data;
    },
    SET_TOTAL: (state, data) => {
      state.onlinetotal = data;
    },
    SET_CHOSEN_VAL: (state, data) => {
      state.chosen = data;
    },
    SET_CHOSEN_INFO: (state, data) => {
      state.chosenWorker = data;
    },
    SET_MAP_VAL: (state, data) => {
      state.map = data;
    },
    SET_BOOKING_DETAILS: (state, data) => {
      state.bookingDetails = data;
    },
    SET_WINDOW_VALUE: (state, data) => {
      state.windowValue = data;
    },
    SET_BOOKER_BOOKING: (state, data) => {
      state.getBookerBooking = data;
    },
    SET_WORKER_BOOKING: (state, data) => {
      state.getWorkerBooking = data;
    },
    SET_BOOKING_STATUS: (state, data) => {
      state.bookingStatus = data;
    },
    SET_CANCEL_DIALOG: (state, data) => {
      state.cancelDialog.value = data;
    },
    SET_CANCEL_ID: (state, data) => {
      state.cancelDialog.id = data;
    },
    SET_DONE_DIALOG: (state, data) => {
      state.doneDialog.value = data;
    },
    SET_DONE_ID: (state, data) => {
      state.doneDialog.id = data;
    },
    SET_BOOKER_DETAILS: (state, data) => {
      state.bookerdetails = data;
    },
  },

  actions: {
    getOnlineWorkers({ commit }, payload) {
      return new Promise((resolve, reject) => {
        booking
          .getOnlineWorkers(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_ONLINE_WORKERS", response.data.data.data);
              resolve(response);
            } else if (response.status == 204) {
              Swal.fire({
                text: "No Workers Found!",
                icon: "warning",
              });
              commit("SET_ONLINE_WORKERS", null);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    initiateBooking({ commit }, payload) {
      return new Promise((resolve, reject) => {
        booking
          .initiateBooking(payload)
          .then((response) => {
            if (response.status == 200 || 201) {
              commit("SET_BOOKING_DETAILS", payload);
              commit("SET_BOOKING_STATUS", response.data.status);
              resolve(response);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    getBookerRecord({ commit }) {
      return new Promise((resolve, reject) => {
        booking
          .getBookerRecord()
          .then((response) => {
            if (response.status == 200) {
              commit("SET_BOOKER_BOOKING", response.data);
              commit("SET_BOOKING_STATUS", response.data.status);
              resolve(response);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    getWorkerRecord({ commit }) {
      return new Promise((resolve, reject) => {
        booking
          .getWorkerRecord()
          .then((response) => {
            if (response.status == 200) {
              commit("SET_WORKER_BOOKING", response.data);
              commit("SET_BOOKING_STATUS", response.data.status);
              resolve(response);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    updatePrice({ commit }, payload) {
      return new Promise((resolve, reject) => {
        booking
          .updatePrice(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_BOOKER_BOOKING", response.data);
              resolve(response);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    cancelBooking({ commit }, payload) {
      return new Promise((resolve, reject) => {
        booking
          .cancelBooking(payload)
          .then((response) => {
            resolve(response);
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    acceptBooking({ commit }, payload) {
      return new Promise((resolve, reject) => {
        booking
          .acceptBooking(payload)
          .then((response) => {
            // commit("SET_BOOKING_STATUS", response.data.data.status);
            resolve(response);
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    cancelBookingWorker({ commit }, payload) {
      return new Promise((resolve, reject) => {
        booking
          .cancelBookingWorker(payload)
          .then((response) => {
            if (response.status == 200) {
              resolve(response);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    doneBooking({ commit }, payload) {
      return new Promise((resolve, reject) => {
        booking
          .doneBooking(payload)
          .then((response) => {
            if (response.status == 200) {
              resolve(response);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    getBookerDetails({ commit }) {
      return new Promise((resolve, reject) => {
        booking
          .getBookerDetails()
          .then((response) => {
            if (response.status == 200) {
              commit("SET_BOOKER_DETAILS", response.data);
              resolve(response);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    changeStatus({ commit }, payload) {
      return new Promise((resolve, reject) => {
        booking
          .changeStatus(payload)
          .then((response) => {
            if (response.status == 200) {
              resolve(response);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },
  },
};
