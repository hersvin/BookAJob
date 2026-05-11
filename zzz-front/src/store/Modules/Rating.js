import rating from "@/api/Modules/rating";
import Swal from "sweetalert2";

export default {
  state: {
    windowcount: 1,
    rateDialog: {
      mode: null,
      value: false,
    },
    ratingslist: [],
    singlerating: {},
    ratingrecords: [],
    ratingdetails: [],
  },

  getters: {
    GET_RATE_WINDOW: (state) => state.windowcount,
    GET_RATE_DIALOG_MODE: (state) => state.rateDialog.mode,
    GET_RATE_DIALOG_VAL: (state) => state.rateDialog.value,
    GET_RATINGS: (state) => state.ratingslist,
    GET_RATE: (state) => state.singlerating,
    GET_RATING_RECORDS: (state) => state.ratingrecords,
    GET_WRKR_RTNG: (state) => state.ratingdetails,
  },

  mutations: {
    SET_RATE_WINDOW: (state, data) => {
      state.windowcount = data;
    },
    SET_RATE_DIALOG_MODE: (state, data) => {
      state.rateDialog.mode = data;
    },
    SET_RATE_DIALOG_VAL: (state, data) => {
      state.rateDialog.value = data;
    },
    SET_RATINGS: (state, data) => {
      state.ratingslist = data;
    },
    SET_RATE: (state, data) => {
      state.singlerating = data;
    },
    SET_RATING_RECORDS: (state, data) => {
      state.ratingrecords = data;
    },
    SET_WRKR_RTNG: (state, data) => {
      state.ratingdetails = data;
    },
  },

  actions: {
    addRating({ commit }, payload) {
      return new Promise((resolve, reject) => {
        rating
          .addRating(payload)
          .then((response) => {
            if (response.status == 200 || 201) {
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    getAllRatingTemplate({ commit }, payload) {
      return new Promise((resolve, reject) => {
        rating
          .getAllRatingTemplate(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_RATINGS", response.data.data);
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    updateRating({ commit }, payload) {
      return new Promise((resolve, reject) => {
        rating
          .updateRating(payload)
          .then((response) => {
            if (response.status == 200) {
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    deleteRating({ commit }, payload) {
      return new Promise((resolve, reject) => {
        rating
          .deleteRating(payload)
          .then((response) => {
            if (response.status == 200) {
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    getRatingsAdmin({ commit }, payload) {
      return new Promise((resolve, reject) => {
        rating
          .getRatingsAdmin(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_RATING_RECORDS", response.data.data);
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    searchbyRN({ commit }, payload) {
      return new Promise((resolve, reject) => {
        rating
          .searchbyRN(payload)
          .then((response) => {
            if (response.status == 200) {
              resolve(response.data);
              if (response.data.message == "Record not found") {
                Swal.fire({
                  text: response.data.message,
                  icon: "error",
                });
              }
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    rateWorker({ commit }, payload) {
      return new Promise((resolve, reject) => {
        rating
          .rateWorker(payload)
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

    getworkerRating({ commit }, payload) {
      return new Promise((resolve, reject) => {
        rating
          .getworkerRating(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_WRKR_RTNG", response.data);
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
