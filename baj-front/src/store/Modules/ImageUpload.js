import imgupload from "@/api/Modules/workerspace.js";

export default {
  state: {
    workerImg: [],
    workerImgpath: {},
  },

  getters: {
    GET_WORKERS_IMG: (state) => state.workerImg,
    GET_IMG_PATH: (state) => state.workerImgpath,
  },

  mutations: {
    SET_WORKERS_IMG: (state, data) => {
      state.workerImg = data;
    },
    SET_WORKERS_IMG_PATH: (state, data) => {
      state.workerImgpath = data;
    },
  },

  actions: {
    uploadWorkerImage({ commit }, payload) {
      return new Promise((resolve, reject) => {
        imgupload
          .uploadWorkerImage(payload.params, payload.config)
          .then((response) => {
            commit("SET_WORKERS_IMG", response.data);
            resolve(response.data);
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    uploadBookerImage({ commit }, payload) {
      return new Promise((resolve, reject) => {
        imgupload
          .uploadBookerImage(payload.params, payload.config)
          .then((response) => {
            commit("SET_WORKERS_IMG", response.data);
            resolve(response.data);
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    getWorkerImage({ commit }) {
      return new Promise((resolve, reject) => {
        imgupload
          .getWorkerImage()
          .then((response) => {
            if (response.status == 200) {
              commit("SET_WORKERS_IMG_PATH", response.data[0].url);
              resolve(response.data);
            } else if (response.status == 500) {
            }
          })
          .catch((error) => {
            commit("SET_WORKERS_IMG_PATH", null);
            // reject(error);
          });
      });
    },

    editWorkerImage({ commit }, payload) {
      return new Promise((resolve, reject) => {
        imgupload
          .editWorkerImage(payload.params, payload.config)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_WORKERS_IMG_PATH", response.data);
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
