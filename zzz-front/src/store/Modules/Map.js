import maps from "@/api/Modules/maps.js";

export default {
  state: {
    latlong: [14.599512, 120.984222],
    zoom: 13,
    center: [14.599512, 120.984222],
    syncWorkerLoc: {
      longitude: null,
      latitude: null,
    },
    togolocation: [0, 0],
  },

  getters: {
    GET_MARKER_POSITION: (state) => state.latlong,
    GET_ZOOM: (state) => state.zoom,
    GET_CENTER: (state) => state.center,
    GET_WORKER_LOC: (state) => state.syncWorkerLoc,
    GET_TO_GO_LOCATION: (state) => state.togolocation,
  },

  mutations: {
    SET_MARKER_POSITION: (state, data) => {
      state.latlong = data;
    },
    SET_ZOOM: (state, data) => {
      state.zoom = data;
    },
    SET_CENTER: (state, data) => {
      state.center = data;
    },
    SET_WORKER_LOC: (state, data) => {
      state.syncWorkerLoc = data;
    },
    SET_TO_GO_LOCATION: (state, data) => {
      state.togolocation = data;
    },
  },

  actions: {
    updateLongLat({ commit }, payload) {
      return new Promise((resolve, reject) => {
        maps
          .updateLongLat(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_WORKER_LOC", response);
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
