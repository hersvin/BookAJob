import wrkrprfl from "@/api/Modules/workerprofile.js";
import Swal from "sweetalert2";

export default {
  state: {
    myprofile: [],
    workerdetails: [],
    changealert: false,
  },

  getters: {
    GET_PROFILE: (state) => state.myprofile,
    GET_WORKER_DETAILS: (state) => state.workerdetails,
    GET_CHANGE_ALERT: (state) => state.changealert,
  },

  mutations: {
    SET_PROFILE: (state, data) => {
      state.myprofile = data;
    },
    SET_WORKER_DETAILS: (state, data) => {
      state.workerdetails = data;
    },
    SET_CHANGE_ALERT: (state, data) => {
      state.changealert = data;
    },
  },

  actions: {
    createprofile({ commit }, payload) {
      return new Promise((resolve, reject) => {
        wrkrprfl
          .createprofile(payload.params, payload.config)
          .then((response) => {
            if (response.status == 200) {
              resolve(response);
            }
          })
          .catch((error) => {
            if (error.response && error.response.status === 400) {
              // Handle 400 error
              Swal.fire({
                icon: "error",
                title: "Error",
                text: "Bad request. Please try again.",
              });
            }
            reject(error);
          });
      });
    },

    getprofiles({ commit }, payload) {
      return new Promise((resolve, reject) => {
        wrkrprfl
          .getprofiles(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_PROFILE", response.data);
              resolve(response);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    deleteimage({ commit }, payload) {
      return new Promise((resolve, reject) => {
        wrkrprfl
          .deleteimage(payload)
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

    getWorkersProfile({ commit }, payload) {
      return new Promise((resolve, reject) => {
        wrkrprfl
          .getWorkersProfile(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_WORKER_DETAILS", response.data);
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
