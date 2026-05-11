import Vue from "vue";
import VueRouter from "vue-router";
import repository from "@/api/credentials.js";
import LandingView from "../views/LandingView.vue";
import Monitoring from "../views/Components/MonitoringComponent.vue";
import Login from "../views/Dialogs/LoginDialog.vue";
import UserHomeView from "../views/HomeView.vue";
import Booking from "../views/SideNav/Booking.vue";
import BookerSpace from "../views/SideNav/BookerProfile.vue";
import Ratings from "../views/SideNav/Ratings.vue";
import WorkerLists from "../views/SideNav/WorkerLists.vue";
import WorkerSpace from "../views/SideNav/WorkerProfile.vue";
import Report from "../views/SideNav/Report.vue";
import Verification from "../views/SideNav/Verification.vue";
import History from "../views/SideNav/BookingHistory.vue";

Vue.use(VueRouter);

const routes = [
  {
    path: "/home",
    name: "home",
    component: LandingView,
    meta: {
      requiresAuth: false,
    },
  },
  {
    path: "/",
    name: "homeview",
    component: UserHomeView, // means that every logged in user's home view
    meta: {
      requiresAuth: true,
    },
    beforeEach: (to, from, next) => {
      // Check if the user is already on the login page
      if (from.path !== "/home") {
        repository
          .authenticated()
          .then(() => {
            next("/");
          })
          .catch((err) => {
            localStorage.removeItem("token");
            next("/home"); // Redirect to the login page if authentication fails in /login route.
          });
      } else {
        // User is already on the login page, no need to check authentication again.
        next();
      }
    },
    children: [
      {
        path: "/monitoring",
        name: "monitoring",
        component: Monitoring,
        meta: {
          requiresAuth: true,
        },
      },
      {
        path: "/booking",
        name: "booking",
        component: Booking,
        meta: {
          requiresAuth: true,
        },
      },
      {
        path: "/bookerstorage",
        name: "bookerstorage",
        component: BookerSpace,
        meta: {
          requiresAuth: true,
        },
      },
      {
        path: "/workerspace",
        name: "workerspace",
        component: WorkerSpace,
        meta: {
          requiresAuth: true,
        },
      },
      {
        path: "/rating",
        name: "rating",
        component: Ratings,
        meta: {
          requiresAuth: true,
        },
      },
      {
        path: "/workerlist",
        name: "workerlist",
        component: WorkerLists,
        meta: {
          requiresAuth: true,
        },
      },
      {
        path: "/reports",
        name: "reports",
        component: Report,
        meta: {
          requiresAuth: true,
        },
      },
      {
        path: "/verification",
        name: "verification",
        component: Verification,
        meta: {
          requiresAuth: true,
        },
      },
      {
        path: "/history",
        name: "history",
        component: History,
        meta: {
          requiresAuth: true,
        },
      },
    ],
  },

  {
    path: "*",
    redirect: "/",
  },
];

const router = new VueRouter({
  mode: "history",
  base: process.env.BASE_URL,
  routes,
});

router.beforeEach((to, from, next) => {
  const isAuthenticated = !!localStorage.getItem("token");
  const adminsidenavs = !!localStorage.getItem("admins");
  const generalsidenavs = !!localStorage.getItem("generals");

  if (to.meta.requiresAuth && !isAuthenticated) {
    // Redirect to the home page if authentication is required and not authenticated.
    next("/home");
  } else if (!adminsidenavs || !generalsidenavs) {
    next();
  } else {
    // Continue with the navigation.
    next();
    const generalSideNav = JSON.parse(localStorage.getItem("generals"));
    const adminSideNav = JSON.parse(localStorage.getItem("admins"));

    const generalRouterLinkNames = generalSideNav.map(
      (item) => item.router_link_name
    );
    const adminRouterLinkNames = adminSideNav.map(
      (item) => item.router_link_name
    );

    const combinedArray = [].concat(
      generalRouterLinkNames,
      adminRouterLinkNames
    );

    if (!combinedArray.includes(to.name)) {
      next({ name: combinedArray[0] });
      return false;
    } else {
      next();
    }
  }
});

export default router;
