import axios from "axios";

const URL = "http://127.0.0.1:8000/";
// const URL = "https://baj.ucc-bscs.com/";
// const URL = "http://192.168.1.12:8000/"

const instance = axios.create({
  baseURL: URL,
  withCredentials: false,
});

instance.interceptors.request.use(
  function (request) {
    request.headers["Content-Type"] = "application/json, text/html";
    request.headers["Accept"] = "application/json";
    const token = localStorage.getItem("token");
    if (token) {
      request.headers["Authorization"] = `Bearer ${token}`;
    }
    return request;
  },
  function (error) {
    return Promise.reject(error);
  }
);

instance.interceptors.response.use(
  function (response) {
    return response;
  },
  function (error) {
    return Promise.reject(error);
  }
);
export default instance;
