import api from "@/api/index";

export default {
  storeEspecialization(params) {
    return api.post("api/storeEspecialization", params);
  },
  getEspecialization() {
    return api.get("api/getEspecialization");
  },
  updateEspecialization(params) {
    return api.post("api/updateEspecialization", params);
  },
  removeEspecialization(params) {
    return api.delete("api/removeEspecialization", { params });
  },
};
