import swal from "sweetalert2";
import credentials from "@/api/credentials";
import router from "@/router/index";

export default {
  state: {
    modalState: {
      value: false,
      mode: null,
    },
    loaderState: true,
    userinfo: {
      user_role: null,
      status: null,
    },
    personalinfo: {},
  },

  getters: {
    GET_MODAL_STATE_VALUE: (state) => state.modalState.value,
    GET_MODAL_STATE_MODE: (state) => state.modalState.mode,
    GET_LOADER_STATE: (state) => state.loaderState,
    // To determine user's Role and Status
    GET_ROLE: (state) => state.userinfo.user_role,
    GET_STATUS: (state) => state.userinfo.status,
    GET_PERSONAL_INFO: (state) => state.personalinfo,
  },

  mutations: {
    SET_MODAL_STATE_VALUE: (state, data) => {
      state.modalState.value = data;
    },
    SET_MODAL_STATE_MODE: (state, data) => {
      state.modalState.mode = data;
    },
    SET_LOADER_STATE: (state, data) => {
      state.loaderState = data;
    },
    SET_ROLE: (state, data) => {
      state.userinfo.user_role = data;
    },
    SET_STATUS: (state, data) => {
      state.userinfo.status = data;
    },
    SET_PERSONAL_INFO: (state, data) => {
      state.personalinfo = data;
    },
  },

  actions: {
    login({ commit }, payload) {
      return new Promise((resolve, reject) => {
        credentials
          .login(payload)
          .then((response) => {
            if (response.status == 200) {
              // Hash user Role and Status -> Future Purposes
              localStorage.setItem("token", response.data.access_token);
              localStorage.setItem("User Role", response.data.user_role);
              localStorage.setItem("Status", 1);
              router.push({ name: "homeview" });
              commit("SET_LOADER_STATE", false);
              commit("SET_ROLE", 1);
              commit("SET_STATUS", response.data.status);
              resolve(response);
            } else {
              router.push({ path: "/auth/login" }).catch((err) => {
                if (err) {
                  commit("SET_MODAL_STATE_VALUE", false);
                  commit("SET_MODAL_STATE_MODE", null);
                  commit("SET_LOADER_STATE", false);
                }
              });
            }
          })
          .catch((error) => {
            if (error.response) {
              swal.fire({
                text: error.response.data.message,
                icon: "error",
              });
              if (
                error.response.data.message ==
                'Attempt to read property "user_role" on null'
              ) {
                swal.fire({
                  text: "Something Went Wrong. Please Try Again Later.",
                  icon: "error",
                });
              }
              commit("SET_LOADER_STATE", false);
            } else {
              reject(error);
            }
          });
      });
    },

    logout({ commit }) {
      return new Promise((resolve, reject) => {
        credentials
          .logout()
          .then((response) => {
            localStorage.removeItem("token");
            localStorage.removeItem("User Role");
            localStorage.removeItem("Status");
            localStorage.removeItem("generals");
            localStorage.removeItem("admins");
            router.push({ name: "LandingView" });
            resolve(response);
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    listen({ commit }, payload) {
      return new Promise((resolve, reject) => {
        credentials
          .auth(payload)
          .then((response) => {
            resolve(response);
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    getpersonalinfo({ commit }) {
      return new Promise((resolve, reject) => {
        credentials
          .getpersonalinfo()
          .then((response) => {
            if (response.status == 200) {
              commit('SET_PERSONAL_INFO', response.data.data)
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
