import jobs from "@/api/Modules/jobs";
import Swal from "sweetalert2";

export default {
  state: {
    windowstate: 1,
    postjobdialog: false,
    postedjobs: [],
    postworkerdialog: {
      value: false,
      mode: null,
    },
    viewJobdialog: false,
    job: {},
    interestedlistdialog: false,
    interestedworkers: [],
    // PW = Pick Worker
    pickworker: {},
    pwdialog: false,
    // assigned works/workers
    assignedjobs: [],
    // payment
    paydialog: false,
    pricetopay: null,
  },

  getters: {
    GET_JOB_WINDOW: (state) => state.windowstate,
    GET_PJ_DIALOG: (state) => state.postjobdialog,
    GET_PJs: (state) => state.postedjobs,
    GET_PW_DIALOG: (state) => state.postworkerdialog.value,
    GET_PW_MODE: (state) => state.postworkerdialog.mode,
    GET_JOB_DIALOG: (state) => state.viewJobdialog,
    GET_JOB: (state) => state.job,
    GET_INT_DIALOG: (state) => state.interestedlistdialog,
    GET_INT_DATA: (state) => state.interestedworkers,
    GET_WORKER: (state) => state.pickworker,
    GET_PW: (state) => state.pwdialog,
    GET_AJ: (state) => state.assignedjobs, // AJ = Assigned Jobs
    GET_PP_DIALOG: (state) => state.paydialog,
    GET_TO_PAY: (state) => state.pricetopay,
  },

  mutations: {
    SET_JOB_WINDOW: (state, data) => {
      state.windowstate = data;
    },
    SET_PJ_DIALOG: (state, data) => {
      state.postjobdialog = data;
    },
    SET_PJs: (state, data) => {
      state.postedjobs = data;
    },
    SET_PW_DIALOG: (state, data) => {
      state.postworkerdialog.value = data;
    },
    SET_PW_MODE: (state, data) => {
      state.postworkerdialog.mode = data;
    },
    SET_JOB_DIALOG: (state, data) => {
      state.viewJobdialog = data;
    },
    SET_JOB: (state, data) => {
      state.job = data;
    },
    SET_INT_DIALOG: (state, data) => {
      state.interestedlistdialog = data;
    },
    SET_INT_DATA: (state, data) => {
      state.interestedworkers = data;
    },
    SET_WORKER: (state, data) => {
      state.pickworker = data;
    },
    SET_PW: (state, data) => {
      state.pwdialog = data;
    },
    SET_AJ: (state, data) => {
      state.assignedjobs = data;
    },
    SET_PP_DIALOG: (state, data) => {
      state.paydialog = data;
    },
    SET_TO_PAY: (state, data) => {
      state.pricetopay = data;
    },
  },

  actions: {
    postAjob({ commit }, payload) {
      return new Promise((resolve, reject) => {
        jobs
          .postAjob(payload.params, payload.config)
          .then((response) => {
            if (response.status == 200) {
              resolve(response);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    getpostedJobs({ commit }, payload) {
      return new Promise((resolve, reject) => {
        jobs
          .getpostedJobs(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_PJs", response.data);
              resolve(response.data);
            } else if (response.status == 204) {
              commit("SET_PJs", []);
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    deletepostedjob({ commit }, payload) {
      return new Promise((resolve, reject) => {
        jobs
          .deletepostedjob(payload)
          .then((response) => {
            if (response.status == 200) {
              resolve(response);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    interested({ commit }, payload) {
      return new Promise((resolve, reject) => {
        jobs
          .interested(payload)
          .then((response) => {
            if (response.status == 200) {
              resolve(response.data);
            } else if (response.status == 204) {
              Swal.fire({
                text: "You already sent your request here",
                title: "Oops!",
                icon: "warning",
              });
              commit("SET_JOB_DIALOG", false);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    getInterested({ commit }, payload) {
      return new Promise((resolve, reject) => {
        jobs
          .getInterested(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_INT_DATA", response.data);
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    assignWorker({ commit }, payload) {
      return new Promise((resolve, reject) => {
        jobs
          .assignWorker(payload)
          .then((response) => {
            if (response.status == 200) {
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    getAssignedWorks({ commit }, payload) {
      return new Promise((resolve, reject) => {
        jobs
          .getAssignedWorks(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_AJ", response.data);
              resolve(response);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    removeAssigned({ commit }, payload) {
      return new Promise((resolve, reject) => {
        jobs
          .removeAssigned(payload)
          .then((response) => {
            if (response) {
              resolve(response);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },
  },
};
