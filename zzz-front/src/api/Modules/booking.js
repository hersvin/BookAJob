import api from "@/api/index.js";

export default {
  getOnlineWorkers(params) {
    return api.get("api/getOnlineWorkers", { params });
  },
  initiateBooking(params) {
    return api.post("api/initialBooking", params);
  },
  getBookerRecord() {
    return api.get("api/getBookerRecord");
  },
  getWorkerRecord() {
    return api.get("api/getWorkerRecord");
  },
  updatePrice(params) {
    return api.put("api/updatePrice", params);
  },
  cancelBooking(params) {
    return api.delete("api/cancelBooking", { params });
  },
  acceptBooking(params) {
    return api.put("api/acceptBooking", params);
  },
  cancelBookingWorker(params) {
    return api.put("api/cancelBookingWorker", params);
  },
  doneBooking(params) {
    return api.put("api/doneBooking", params);
  },
  getBookerDetails() {
    return api.get("api/getBookerDetails");
  },
  changeStatus(params) {
    return api.post("api/changeStatus", params);
  },
};
