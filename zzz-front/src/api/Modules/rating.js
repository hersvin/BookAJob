import api from "@/api/index.js";

export default {
  addRating(params) {
    return api.post("api/addRating", params);
  },

  getAllRatingTemplate(params) {
    return api.get("api/getAllRatingTemplate", { params });
  },

  updateRating(params) {
    return api.put("api/updateRating", params);
  },

  deleteRating(params) {
    return api.delete("api/deleteRating", { params });
  },

  getRatingsAdmin(params) {
    return api.get("api/getRatingsAdmin", { params });
  },

  searchbyRN(params) {
    return api.post("api/searchbyRN", params);
  },

  rateWorker(params) {
    return api.post("api/rateWorker", params);
  },

  getworkerRating(params) {
    return api.get("api/getworkerRating", { params });
  },
};
