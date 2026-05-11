import api from "@/api/index.js";

export default {
  workerHistory(params) {
    return api.get("api/workerHistory", { params });
  },
  bookerHistory(params) {
    return api.get("api/bookerHistory", {params});
  }
};
