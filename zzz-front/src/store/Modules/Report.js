import reports from "@/api/Modules/report";

export default {
  state: {
    windowState: 1,
    reporttemp: {
      value: false,
      mode: null,
    },
    reportdetails: {},
    reporttemplatelist: [],
    rtemplate: {},
    reportDialog: false,
    bookingtoreport: {},
    reportedlist: [],
    viewreported: false,
    viewsinglereport: {},
  },

  getters: {
    // R = Reports | RT - Report Template
    GET_RWINDOW: (state) => state.windowState,
    GET_RT_VAL: (state) => state.reporttemp.value,
    GET_RT_MODE: (state) => state.reporttemp.mode,
    GET_RDETAILS: (state) => state.reportdetails,
    GET_RTLIST: (state) => state.reporttemplatelist,
    GET_RT: (state) => state.rtemplate,
    GET_RD: (state) => state.reportDialog,
    GET_HSTRY: (state) => state.bookingtoreport,
    GET_RPRTD: (state) => state.reportedlist,
    GET_RDIALOG: (state) => state.viewreported,
    GET_1REPORT: (state) => state.viewsinglereport,
  },

  mutations: {
    SET_RWINDOW: (state, data) => {
      state.windowState = data;
    },
    SET_RT_VAL: (state, data) => {
      state.reporttemp.value = data;
    },
    SET_RT_MODE: (state, data) => {
      state.reporttemp.mode = data;
    },
    SET_RDETAILS: (state, data) => {
      state.reportdetails = data;
    },
    SET_RTLIST: (state, data) => {
      state.reporttemplatelist = data;
    },
    SET_RT: (state, data) => {
      state.rtemplate = data;
    },
    SET_RD: (state, data) => {
      state.reportDialog = data;
    },
    SET_HSTRY: (state, data) => {
      state.bookingtoreport = data;
    },
    SET_RPRTD: (state, data) => {
      state.reportedlist = data;
    },
    SET_RDIALOG: (state, data) => {
      state.viewreported = data;
    },
    SET_1REPORT: (state, data) => {
      state.viewsinglereport = data
    }
  },

  actions: {
    addReport({ commit }, payload) {
      return new Promise((resolve, reject) => {
        reports
          .addReport(payload)
          .then((response) => {
            if (response.status == 200 || 201) {
              commit("SET_RDETAILS", response.data);
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    getAllReportTemplate({ commit }, payload) {
      return new Promise((resolve, reject) => {
        reports
          .getAllReportTemplate(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_RTLIST", response.data.data);
              resolve(response.data);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    updateReport({ commit }, payload) {
      return new Promise((resolve, reject) => {
        reports
          .updateReport(payload)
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

    deleteReport({ commit }, payload) {
      return new Promise((resolve, reject) => {
        reports
          .deleteReport(payload)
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

    fileReport({ commit }, payload) {
      return new Promise((resolve, reject) => {
        reports
          .fileReport(payload.params, payload.config)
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

    getAllReports({ commit }, payload) {
      return new Promise((resolve, reject) => {
        reports
          .getAllReports(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_RPRTD", response.data.data.data);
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
