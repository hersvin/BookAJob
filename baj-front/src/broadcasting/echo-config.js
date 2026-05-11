// src/echo-config.js
import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;
// Pusher.logToConsole = true;

const echo = new Echo({
  broadcaster: "pusher",
  key: process.env.VUE_APP_PUSHER_APP_KEY,
  cluster: process.env.VUE_APP_PUSHER_APP_CLUSTER,
  secret: process.env.VUE_APP_PUSHER_APP_SECRET,
  app_id: "1706160",
  // authEndpoint: "/pusher/auth",
  // bearerToken: localStorage.getItem("token"),
  auth: {
    headers: {
      Authorization: localStorage.getItem("token"),
    },
  },
});

export default echo;
