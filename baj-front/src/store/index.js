import Vue from "vue";
import Vuex from "vuex";
import Login from "@/store/Modules/Login";
import Register from "@/store/Modules/Register";
import WorkerLists from "@/store/Modules/WorkerLists";
import ImageUpload from "@/store/Modules/ImageUpload";
import Map from "@/store/Modules/Map";
import Especialization from "./Modules/Especialization";
import Booking from "./Modules/Booking";
import Report from "./Modules/Report";
import Rating from "./Modules/Rating";
import History from "./Modules/History";
import Jobs from "./Modules/Jobs";
import Skills from "./Modules/Skills";
import WorkerProfile from "./Modules/WorkerProfile";
import Analytics from "./Modules/Analytics";

Vue.use(Vuex);

export default new Vuex.Store({
  strict: false,
  modules: {
    Login,
    Register,
    WorkerLists,
    ImageUpload,
    Map,
    Especialization,
    Booking,
    Report,
    Rating,
    History,
    Jobs,
    Skills,
    WorkerProfile,
    Analytics,
  },
});
