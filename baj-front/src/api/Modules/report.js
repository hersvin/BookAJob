import api from "@/api/index.js";

export default {
  addReport(params) {
    return api.post("api/addReport", params);
  },
  getAllReportTemplate(params) {
    return api.get("api/getAllReportTemplate", { params });
  },
  updateReport(params) {
    return api.put("api/updateReport", params);
  },
  deleteReport(params) {
    return api.delete("api/deleteReport", { params });
  },
  fileReport(params, config) {
    return api.post("api/fileReport", params, config.headers);
  },
  getAllReports(params) {
    return api.get("api/getAllReports", {params});
  }
};
