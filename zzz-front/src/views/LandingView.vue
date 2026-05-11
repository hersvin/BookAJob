<template>
  <div class="login-container">
    <!-- HEADER -->
    <div class="header-container">
      <div class="header-title">
        <v-toolbar-title>
          <v-img src="@/assets/bookajob.png" width="90"></v-img>
        </v-toolbar-title>
      </div>
      <div class="header-login-btn">
        <div class="register">
          <v-btn
            outlined
            color="primary"
            dense
            small
            class="LeagueSpartanFont"
            style="border-radius: 20px"
            @click="openRegistrationForm">
            Sign In &nbsp; <v-icon>mdi-account-arrow-right</v-icon>
          </v-btn>
        </div>
        <div class="login">
          <v-btn
            color="primary"
            dense
            small
            class="LeagueSpartanFont"
            style="border-radius: 20px"
            @click="openloginDialog">
            Log In &nbsp; <v-icon>mdi-login</v-icon>
          </v-btn>
        </div>
      </div>
      <LoginDialog v-if="GET_MODAL_STATE_MODE == 'Login'"></LoginDialog>
      <RegisterDialog
        v-if="GET_MODAL_STATE_MODE == 'Register'"></RegisterDialog>
      <BookerDialog v-else-if="GET_MODAL_STATE_MODE == 'Booker'"></BookerDialog>
      <WorkerDialog v-else-if="GET_MODAL_STATE_MODE == 'Worker'"></WorkerDialog>
    </div>
    <!-- BODY -->
    <div class="body-container">
      <div class="carousel-container" id="#carousel">
        <div class="carousel-title">
          <h1>"Book short-term freelance or employee tasks on our website."</h1>
        </div>
        <div class="carousel">
          <v-carousel hide-delimiters show-arrows-on-hover>
            <v-carousel-item class="carousel-card-sheet">
              <v-col>
                <v-card class="card">
                  <v-img
                    src="@/assets/businessman.png"
                    height="100"
                    contain></v-img>
                  <v-card-text class="description">
                    "Effortlessly schedule and confirm your next job with our
                    convenient online booking platform."
                  </v-card-text>
                </v-card>
              </v-col>
            </v-carousel-item>

            <v-carousel-item class="carousel-card-sheet">
              <v-col>
                <v-card class="card">
                  <v-img src="@/assets/seo.png" height="100" contain></v-img>
                  <v-card-text class="description">
                    "Easily find and book your ideal job opportunity with our
                    intuitive search functionality in Book a Job."
                  </v-card-text>
                </v-card>
              </v-col>
            </v-carousel-item>

            <v-carousel-item class="carousel-card-sheet">
              <v-col>
                <v-card class="card">
                  <v-img src="@/assets/blog.png" height="100" contain></v-img>
                  <v-card-text class="description">
                    "Empower yourself by seamlessly posting job opportunities
                    and connecting with potential candidates through Book a
                    Job."
                  </v-card-text>
                </v-card>
              </v-col>
            </v-carousel-item>

            <v-carousel-item class="carousel-card-sheet">
              <v-col>
                <v-card class="card">
                  <v-img src="@/assets/safe.png" height="100" contain></v-img>
                  <v-card-text class="description">
                    "Rest assured with our comprehensive safety measures,
                    ensuring a secure environment for all transactions within
                    Book a Job."
                  </v-card-text>
                </v-card>
              </v-col>
            </v-carousel-item>
          </v-carousel>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <h1 class="card-title">About Us</h1>
          <p class="card-text">
            Welcome to Book A Job! At Book A Job, we understand the importance
            of seamless transactions and trust in the freelance world. Our
            platform is dedicated to providing a safe and convenient space for
            freelancers and clients alike to connect and collaborate on
            short-term tasks. Our mission is simple: to make the process of
            booking freelance work easier and safer for everyone involved.
            Whether you're a skilled freelancer looking for short-term gigs or a
            client in need of quick assistance, Book A Job is here to streamline
            the process for you.
          </p>
        </div>
      </div>
      <div class="two">
        <div class="image">
          <v-img src="@/assets/bajbanner.jpg" width="750" height="420"></v-img>
        </div>
      </div>
      <div class="contact-details">
        <div class="title">Website Contact</div>
        <div class="contact-information">
          <div class="user">
            <div class="icon-gmail">
              <v-icon>mdi-gmail</v-icon>
            </div>
            &nbsp; &nbsp;
            <div class="email-gmail">
              <h5>bookajob@info.com.ph</h5>
            </div>
          </div>
          <div class="user">
            <div class="icon-facebook">
              <v-icon>mdi-facebook</v-icon>
            </div>
            &nbsp; &nbsp;
            <div class="email-facebook">
              <h5>Book A Job PH</h5>
            </div>
          </div>
          <div class="user">
            <div class="icon-youtube">
              <v-icon>mdi-youtube</v-icon>
            </div>
            &nbsp; &nbsp;
            <div class="email-youtube">
              <h5>Book A Job PH</h5>
            </div>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="card">
          <div class="image">
            <v-img
              src="@/assets/jiro.jpg"
              height="100%"
              width="auto"
              contain></v-img>
          </div>
          <div class="description">
            <div class="name">Jiro Allen Ibia</div>
            <div class="icons">
              <div class="icon-gmail">
                <i class="mdi mdi-gmail" style="color: red"></i>
              </div>
              <div class="icon-facebook">
                <i class="mdi mdi-facebook" style="color: blue"></i>
              </div>
              <div class="icon-instagram">
                <i class="mdi mdi-instagram" style="color: pink"></i>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="image">
            <v-img
              src="@/assets/hersvin.jpg"
              height="100%"
              width="auto"
              contain></v-img>
          </div>
          <div class="description">
            <div class="name">Hersvin Fred Labastida</div>
            <div class="icons">
              <div class="icon-gmail">
                <i class="mdi mdi-gmail" style="color: red"></i>
              </div>
              <div class="icon-facebook">
                <i class="mdi mdi-facebook" style="color: blue"></i>
              </div>
              <div class="icon-instagram">
                <i class="mdi mdi-instagram" style="color: pink"></i>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="image">
            <v-img
              src="@/assets/kenneth.jpg"
              height="100%"
              width="auto"
              contain></v-img>
          </div>
          <div class="description">
            <div class="name">John Kenneth Aniceto</div>
            <div class="icons">
              <div class="icon-gmail">
                <i class="mdi mdi-gmail" style="color: red"></i>
              </div>
              <div class="icon-facebook">
                <i class="mdi mdi-facebook" style="color: blue"></i>
              </div>
              <div class="icon-instagram">
                <i class="mdi mdi-instagram" style="color: pink"></i>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="image">
            <v-img
              src="@/assets/lyndale.jpg"
              height="100%"
              width="auto"
              contain></v-img>
          </div>
          <div class="description">
            <div class="name">Lyndale Kyle Santos</div>
            <div class="icons">
              <div class="icon-gmail">
                <i class="mdi mdi-gmail" style="color: red"></i>
              </div>
              <div class="icon-facebook">
                <i class="mdi mdi-facebook" style="color: blue"></i>
              </div>
              <div class="icon-instagram">
                <i class="mdi mdi-instagram" style="color: pink"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- FOOTER -->
    <div class="footer-container">
      <Footer />
    </div>
  </div>
</template>

<script>
import LoginDialog from "../views/Dialogs/LoginDialog.vue";
import RegisterDialog from "../views/Dialogs/RegisterDialog.vue";
import BookerDialog from "../views/Dialogs/BookerRegistrationDialog.vue";
import WorkerDialog from "../views/Dialogs/WorkerRegistrationDialog.vue";
import Footer from "../views/Footer.vue";

import { mapGetters } from "vuex";

export default {
  data() {
    return {};
  },
  methods: {
    openloginDialog() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Login");
    },
    openRegistrationForm() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Register");
    },
    openBookerReg() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Booker");
    },
    openWorkerReg() {
      this.$store.commit("SET_MODAL_STATE_VALUE", true);
      this.$store.commit("SET_MODAL_STATE_MODE", "Worker");
    },
  },
  components: {
    LoginDialog,
    RegisterDialog,
    BookerDialog,
    WorkerDialog,
    Footer,
  },
  computed: {
    ...mapGetters(["GET_MODAL_STATE_VALUE", "GET_MODAL_STATE_MODE"]),
  },
};
</script>

<style scoped>
@font-face {
  font-family: "league-spartan";
  src: url("../assets/fonts/LeagueSpartan-Bold.otf");
  font-weight: normal;
  font-style: normal;
}
.LeagueSpartanFont {
  font-family: "league-spartan", sans-serif;
}

div a {
  cursor: pointer;
}

body {
  width: auto;
  height: auto;
}
.login-container {
  height: 100vh;
  width: 100%;
  display: flex;
  flex-direction: column;
}

.header-container {
  width: 100%;
  height: 100px;
  position: fixed;
  top: 0;
  display: flex;
  justify-content: space-between;
  padding: 0rem 2rem 0rem 2rem;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.header-container .header-login-btn {
  margin-top: 2rem;
  justify-content: space-between;
  display: flex;
}
.header-container .header-login-btn .register {
  margin-right: 1rem;
}

.body-container {
  margin-top: 6.5rem;
  display: flex;
  height: 2000px;
  flex-direction: column;
  align-items: center;
  padding: 5rem 2rem 0rem 2rem;
  overflow-y: scroll;
  justify-content: space-between;
}

.body-container::-webkit-scrollbar {
  width: 5px;
}

.body-container::-webkit-scrollbar-track {
  background: transparent;
}

.body-container::-webkit-scrollbar-thumb {
  background: gray;
  border-radius: 5px;
}

.body-container .about {
  box-shadow: 2px 4px 8px rgba(0, 0, 0, 0.1);
  border-radius: 10px;
  display: flex;
  padding: 5rem;
  justify-content: space-between;
  margin: 12rem 3rem 12rem 3rem;
}

.contact .contact-details .title {
  padding: 3rem 0rem 0rem 3rem;
  display: flex;
  font-weight: bolder;
}
.contact-details .contact-information .user {
  display: flex;
  padding: 1rem 3rem 0rem 3rem;
  align-content: center;
  align-items: center;
  font-size: 20px;
}
.contact-forms .contact-information .user {
  display: flex;
  padding: 1rem 3rem 0rem 3rem;
  align-content: center;
  align-items: center;
  font-size: 20px;
}

.contact-forms .title {
  display: flex;
  padding: 1rem;
}
.contact-details {
  border-radius: 10px;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  padding: 5rem;
  margin: 12rem 3rem 12rem 3rem;
  width: 100%;
  border-radius: 10px;
}
.contact-forms {
  border-radius: 10px;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  padding: 5rem;
  margin: 12rem 3rem 12rem 3rem;
  width: 100%;
  border-radius: 10px;
}
.one {
  width: 45%;
  box-shadow: 2px 2px 4px 2px rgba(0, 0, 0, 0.1);
  border-radius: 10px;
  background-color: white;
  display: flex;
  flex-direction: column;
  align-content: flex-start;
  align-items: flex-start;
  justify-content: start;
  border-radius: 10px;
  display: flex;
  padding: 2rem;
  justify-content: space-between;
}

.two {
  box-shadow: 2px 4px 8px rgba(0, 0, 0, 0.1);
  border-radius: 10px;
  display: flex;
  justify-content: space-between;
  margin: 12rem 3rem 12rem 3rem;
}
.body-container .carousel-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  height: 100%;
  margin-bottom: 12rem;
}

.carousel-title {
  font-style: italic;
}

.body-container .card {
  padding: 1rem;
  border-radius: 20px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.body-container .card .description {
  display: flex;
  font-family: "league-spartan", sans-serif;
}

.footer-container {
  position: fixed;
  bottom: 0;
  right: 0;
  left: 0;
}
.image[data-v-06060f12] {
  height: 200px;
  border-top-left-radius: 8px;
  border-top-right-radius: 8px;
  background-color: white;
}
@media (max-width: 600px) {
  .one {
    width: fit-content;
    height: fit-content;
    padding: 2rem;
  }
  .two {
    display: none;
  }
  .contact-details,
  .contact-forms {
    display: flex;
    flex-direction: column;
    width: fit-content;
    justify-content: center;
  }
  .body-container {
    max-width: 100%;
    overflow-x: hidden;
  }
  .contact-forms,
  .contact-details {
    padding: 0rem 2rem 0rem 2rem;
  }
  .contact-forms .title {
    padding-left: 3rem;
  }
  .contact-details .title {
    padding-left: 3rem;
  }
  .v-carousel-item {
    max-width: 100%;
  }
}
@media (max-width: 320px) {
  .header-container .v-image {
    max-width: 20;
  }

  .header-login-btn .v-icon {
    display: none;
  }
  .header-login-btn .login,
  .header-login-btn .register {
    max-width: 80px;
  }
  .one {
    width: fit-content;
    height: fit-content;
    padding: 1rem;
  }
  .carousel-card-sheet {
    width: 250px;
  }
}
@media (min-width: 1024px) {
  .carousel {
    width: 700px;
  }
  .card {
    height: 450px;
  }
  .one {
    padding: 2rem;
    margin: 12rem 3rem 12rem 3rem;
  }
}

.container {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  margin: 50px 0 50px 0;
}

.card {
  flex: 1 1 45%;
  max-width: 320px;
  margin-bottom: 20px;
  border: 1px solid #ccc;
  border-radius: 8px;
  background-color: #f9f9f9;
}

.image {
  height: 200px;
  background-color: #ddd;
  border-top-left-radius: 8px;
  border-top-right-radius: 8px;
}

.description {
  padding: 20px;
  display: flex;
  flex-direction: column;
}

.name {
  margin-bottom: 10px;
  font-weight: bold;
}

.icons {
  display: flex;
  justify-content: center;
}

.icons > div {
  margin-right: 10px;
}

.icons > div:last-child {
  margin-right: 0;
}

.icons i {
  font-size: 24px;
  color: #333;
}

@media (min-width: 600px) {
  .container {
    max-width: 600px;
  }

  .card {
    flex-basis: calc(50% - 20px);
    margin-right: 20px;
  }

  .card:nth-child(even) {
    margin-right: 0;
  }
}

@media (min-width: 1024px) {
  .container {
    max-width: 1024px;
  }

  .card {
    flex-basis: calc(25% - 20px);
  }
}
</style>
