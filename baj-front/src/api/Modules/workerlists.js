import api from "@/api/index.js";

export default {
  getallwork(params) {
    return api.get("api/getallwork", { params });
  },

  getworkbyid(params) {
    return api.get("api/getworkbyid", { params });
  },

  addfieldofwork(params) {
    return api.post("api/addfieldofwork", params);
  },

  deletework(params) {
    return api.delete("api/deletework", { params });
  },

  updatework(params) {
    return api.put("api/updatework", params);
  },
};
