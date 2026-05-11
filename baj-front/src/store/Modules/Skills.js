import skills from "@/api/Modules/skills";

export default {
  state: {
    dialog: false,
    workid: null,
    skills: [],
    rate: null,
    workindustry: null,
  },

  getters: {
    GET_SKILLS_DIALOG: (state) => state.dialog,
    GET_WID: (state) => state.workid,
    GET_SKILLS: (state) => state.skills,
    GET_RATE_PRICE: (state) => state.rate,
    GET_WINDSTRY: (state) => state.workindustry,
  },

  mutations: {
    SET_SKILLS_DIALOG: (state, data) => {
      state.dialog = data;
    },
    SET_WID: (state, data) => {
      state.workid = data;
    },
    SET_SKILLS: (state, data) => {
      state.skills = data;
    },
    SET_RATE_PRICE: (state, data) => {
      state.rate = data;
    },
    SET_WINDSTRY: (state, data) => {
      state.workindustry = data;
    }
  },

  actions: {
    addSkills({ commit }, payload) {
      return new Promise((resolve, reject) => {
        skills
          .addSkills(payload)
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

    getSkills({ commit }, payload) {
      return new Promise((resolve, reject) => {
        skills
          .getSkills(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_SKILLS", response.data);
              resolve(response);
            } else if (response.status == 204) {
              commit("SET_SKILLS", []);
            }
          })
          .catch((error) => {
            reject(error);
          });
      });
    },

    deleteSkill({ commit }, payload) {
      return new Promise((resolve, reject) => {
        skills
          .deleteSkill(payload)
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

    insertRatePrice({ commit }, payload) {
      return new Promise((resolve, reject) => {
        skills
          .insertRatePrice(payload)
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

    getRatePrice({ commit }, payload) {
      return new Promise((resolve, reject) => {
        skills
          .getRatePrice(payload)
          .then((response) => {
            if (response.status == 200) {
              commit("SET_RATE_PRICE", response.data.data.price);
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
