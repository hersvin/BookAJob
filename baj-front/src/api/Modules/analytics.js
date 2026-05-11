import api from "@/api/index.js";

export default {
  getTotalBookingsStatus() {
    return api.get("api/getTotalBookingsStatus");
  },
  getTotalEarnings() {
    return api.get("api/getTotalEarnings");
  },
};
