<template>
    <div>
        <v-btn @click="submitLogout">
        </v-btn>
    </div>
</template>

<script>
export default {
    methods: {
        submitLogout() {
            this.$store.dispatch("logout");
        }
    },
}
</script>