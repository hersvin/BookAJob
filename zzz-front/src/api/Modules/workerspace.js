import api from "@/api/index.js";

export default {
  uploadWorkerImage(params, config) {
    return api.post("api/uploadWorkerImage", params, config.headers);
  },

  uploadBookerImage(params, config) {
    return api.post("api/uploadBookerImage", params, config.headers);
  },

  getWorkerImage() {
    return api.get("api/getWorkerImage");
  },

  editWorkerImage(params, config) {
    return api.post("api/editWorkerImage", params, config.headers);
  },
};
