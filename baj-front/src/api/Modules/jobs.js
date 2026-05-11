import api from "@/api/index.js";

export default {
  postAjob(params, config) {
    return api.post("api/postAjob", params, config.headers);
  },

  getpostedJobs(params) {
    return api.get("api/getpostedJobs", { params });
  },

  deletepostedjob(params) {
    return api.delete("api/deletepostedjob", { params });
  },

  interested(params) {
    return api.post("api/interested", params);
  },

  getInterested(params) {
    return api.get("api/getInterested", { params });
  },

  assignWorker(params) {
    return api.post("api/assignWorker", params);
  },

  getAssignedWorks(params) {
    return api.get("api/getAssignedWorks", { params });
  },

  removeAssigned(params) {
    return api.delete('api/removeAssigned', {params});
  }
};
