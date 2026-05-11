import swal from "sweetalert2";
import credentials from "@/api/credentials";

export default {
  state: {
    nextButtonRegistration: 1,
    workerRegistrationForm: [],
    bookerRegistrationForm: [],
  },

  getters: {
    GET_NEXT_BTN_VALUE: (state) => state.nextButtonRegistration,
    ADD_NEW_WORKER: (state) => state.workerRegistrationForm,
    ADD_NEW_BOOKER: (state) => state.bookerRegistrationForm,
  },

  mutations: {
    SET_NEXT_BTN_VALUE: (state, data) => {
      state.nextButtonRegistration = data;
    },
    SET_NEW_WORKER: (state, data) => {
      state.workerRegistrationForm = data;
    },
    SET_NEW_BOOKER: (state, data) => {
      state.bookerRegistrationForm = data;
    },
  },

  actions: {
    // Adding of Worker
    registerWorker({ commit }, payload) {
      return new Promise((resolve, reject) => {
        credentials
          .registerWorker(payload)
          .then((response) => {
            if (response.status == 200 || 201) {
              commit("SET_NEW_WORKER", response.data);
              commit("SET_NEXT_BTN_VALUE", 3);
              resolve(response.data);
            }
          })
          .catch((error) => {
            if (error) {
              swal.fire({
                text: "Worker with that username already exists ",
                icon: "error",
              });
            }
          });
      });
    },
    // Adding of Booker
    registerBooker({ commit }, payload) {
      return new Promise((resolve, reject) => {
        credentials
          .registerBooker(payload)
          .then((response) => {
            if (response.status == 200 || 201) {
              commit("SET_NEW_BOOKER", response.data);
              resolve(response.data);
              swal.fire({
                text: "Registration Success!",
                icon: "success",
              });
              commit("SET_MODAL_STATE_VALUE", true);
              commit("SET_MODAL_STATE_MODE", "Login");
            }
          })
          .catch((error) => {
            if (error) {
              swal.fire({
                text: "Booker with that email already exists",
                icon: "error",
              });
            }
          });
      });
    },
  },
};
