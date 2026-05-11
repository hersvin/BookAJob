<template>
  <v-footer elevation="5">
    <div class="footer-container">
      <div class="rights">
        <div class="icon">
          <v-img src="@/assets/bookajob.png" width="30"></v-img>
        </div>
        &nbsp; &nbsp;
        <div class="tag">
          <h5>All Rights Reserved. Book A Job - 2023</h5>
        </div>
      </div>
      <div class="follow">
        <!-- <h3>Follow Us</h3> -->
        <div class="folus"><h5>Follow Us</h5></div>
        &nbsp; &nbsp;
        <div class="social-icons">
          <v-icon size="30" color="primary">mdi-facebook</v-icon>
          <v-icon size="30" color="primary">mdi-instagram</v-icon>
          <v-icon size="30" color="primary">mdi-tiktok</v-icon>
          <v-icon size="37" color="primary">mdi-youtube</v-icon>
        </div>
      </div>
    </div>
  </v-footer>
</template>

<style scoped>
.footer-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0rem 2rem 0rem 2rem;
  width: 100%;
}
.rights,
.follow {
  display: flex;
  align-items: center;
  justify-content: space-between;
}
@media (max-width: 600px) {
  .tag,
  .folus {
    display: none;
  }
}
</style>
