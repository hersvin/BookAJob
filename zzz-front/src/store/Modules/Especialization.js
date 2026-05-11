import especialization from "@/api/Modules/especialization.js";

export default {
  state: {
    sheetBtn: {
      mode: null,
      state: false,
    },
    selectedEsp: [],
    fetchedEsp: [],
    deleteEsp: null,
  },

  getters: {
    GET_SHEET_MODE: (state) => state.sheetBtn.mode,
    GET_SHEET_STATE: (state) => state.sheetBtn.state,
    GET_SELECTED_ESP: (state) => state.selectedEsp,
    GET_FETCHED_ESP: (state) => state.fetchedEsp,
    GET_TO_DELETE_ESP: (state) => state.deleteEsp,
  },

  mutations: {
    SET_SHEET_MODE: (state, data) => {
      state.sheetBtn.mode = data;
    },
    SET_SHEET_STATE: (state, data) => {
      state.sheetBtn.state = data;
    },
    SET_SELECTED_ESP: (state, data) => {
      state.selectedEsp = data;
    },
    SET_FETCHED_ESP: (state, data) => {
      state.fetchedEsp = data;
    },
    SET_TO_DELETE_ESP: (state, data) => {
      state.deleteEsp = data;
    },
  },

  actions: {
    storeEspecialization({ commit }, payload) {
      return new Promise((resolve, reject) => {
        especialization
          .storeEspecialization(payload)
          .then((response) => {
            if (response.status == 200 || 201) {
              commit("SET_SELECTED_ESP", response.data);
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    getEspecialization({ commit }) {
      return new Promise((resolve, reject) => {
        especialization
          .getEspecialization()
          .then((response) => {
            if (response.status == 200) {
              commit("SET_FETCHED_ESP", response.data);
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    updateEspecialization({ commit }, payload) {
      return new Promise((resolve, reject) => {
        especialization
          .updateEspecialization(payload)
          .then((response) => {
            if (response.status == 200 || 201) {
              commit("SET_SELECTED_ESP", response.data);
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    removeEspecialization({ commit }, payload) {
      return new Promise((resolve, reject) => {
        especialization
          .removeEspecialization(payload)
          .then((response) => {
            commit("SET_TO_DELETE_ESP", payload);
            resolve(response.data);
          })
          .catch((error) => {
            reject(error);
          });
      });
    },
  },
};
