import api from "@/api/index.js";

export default {
  addSkills(params) {
    return api.post("api/addSkills", params);
  },
  getSkills(params) {
    return api.get("api/getSkills", { params });
  },
  deleteSkill(params) {
    return api.delete("api/deleteSkill", { params });
  },
  insertRatePrice(params) {
    return api.post("api/insertRatePrice", params);
  },
  getRatePrice(params) {
    return api.get("api/getRatePrice", { params });
  },
};
