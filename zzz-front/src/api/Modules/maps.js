import api from "@/api/index.js";

export default {
  updateLongLat(params) {
    return api.post("api/updateLongLat", params);
  },
};
