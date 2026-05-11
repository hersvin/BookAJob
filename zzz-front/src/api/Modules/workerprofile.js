import api from "@/api/index.js";

export default {
  createprofile(params, config) {
    return api.post("api/createprofile", params, config.headers);
  },

  getprofiles(params) {
    return api.get("api/getprofiles", { params });
  },

  deleteimage(params) {
    return api.delete("api/deleteimage", { params });
  },

  getWorkersProfile(params) {
    return api.get("api/getWorkersProfile", { params });
  },
};
