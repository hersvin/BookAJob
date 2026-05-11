import api from "@/api/index";

export default {
  login(params) {
    return api.post("api/login", params);
  },
  logout() {
    return api.post("api/logout");
  },
  authenticated() {
    return api.get("api/authenticated");
  },
  registerWorker(params) {
    return api.post("api/registerWorker", params);
  },
  registerBooker(params) {
    return api.post("api/registerBooker", params);
  },
  getsidenav() {
    return api.get("api/getsidenav");
  },
  auth(params) {
    return api.post("pusher/auth", params);
  },
  getpersonalinfo() {
    return api.get("api/getpersonalinfo");
  },
};
