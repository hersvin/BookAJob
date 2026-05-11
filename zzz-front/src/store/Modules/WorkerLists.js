import workerlists from "@/api/Modules/workerlists";

export default {
  state: {
    dialogBtn: {
      mode: null,
      status: false,
    },
    allWork: [],
    singleWork: {},
    addWork: {},
    deleteWork: {},
  },

  getters: {
    GET_DIALOG_STATE_MODE: (state) => state.dialogBtn.mode,
    GET_DIALOG_STATUS: (state) => state.dialogBtn.status,
    GET_ALL_WORK: (state) => state.allWork,
    GET_SINGLE_WORK: (state) => state.singleWork,
    GET_ADDED_WORK: (state) => state.addWork,
    DELETE_WORK: (state) => state.deleteWork,
  },

  mutations: {
    SET_DIALOG_STATE_MODE: (state, data) => {
      state.dialogBtn.mode = data;
    },

    SET_DIALOG_STATUS: (state, data) => {
      state.dialogBtn.status = data;
    },

    SET_ALL_WORK: (state, data) => {
      state.allWork = data;
    },

    SET_SINGLE_WORK: (state, data) => {
      state.singleWork = data;
    },

    SET_ADD_WORK: (state, data) => {
      state.addWork = data;
    },

    DELETE_SELECTED_WORK: (state, data) => {
      state.deleteWork = data;
    },
  },

  actions: {
    getAllWork({ commit }, payload) {
      return new Promise((resolve, reject) => {
        workerlists
          .getallwork(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_ALL_WORK", response.data);
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },
    getSingleWork({ commit }, payload) {
      return new Promise((resolve, reject) => {
        workerlists
          .getworkbyid(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_SINGLE_WORK", response.data[0]);
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },
    addfieldofwork({ commit }, payload) {
      return new Promise((resolve, reject) => {
        workerlists
          .addfieldofwork(payload)
          .then((response) => {
            if (response.status == 200 || 201) {
              commit("SET_ADD_WORK", response.data);
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },
    deletework({ commit }, payload) {
      return new Promise((resolve, reject) => {
        workerlists
          .deletework(payload)
          .then((response) => {
            commit("DELETE_SELECTED_WORK", payload);
            resolve(response.data);
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    updatework({ commit }, payload) {
      return new Promise((resolve, reject) => {
        workerlists
          .updatework(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_SINGLE_WORK", payload);
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },
  },
};
