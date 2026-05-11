<template>
    <v-dialog v-model="GET_CANCEL_DIALOG" :width="dialogWidth" persistent transition="dialog-top-transition">
        <v-card>
            <v-card-title>
                Cancel this Ongoing Booking
                <v-spacer></v-spacer>
                <v-btn small icon outlined @click="closeDialog"><v-icon color="red">mdi-close-circle</v-icon></v-btn>
            </v-card-title>
            <v-divider></v-divider>
            <v-card-subtitle></v-card-subtitle>
            <v-card-text>
                <v-form ref="form" @submit.prevent="submitCancellation">
                    <v-textarea no-resize rows="4" :rules="rules.required" dense outlined label="Reason for Cancellation"
                        v-model="reason"></v-textarea>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn small tile color="blue" type="submit">Submit</v-btn>
                    </v-card-actions>
                </v-form>
            </v-card-text>

        </v-card>
    </v-dialog>
</template>

<script>
import Swal from "sweetalert2";
import { mapGetters } from "vuex";
export default {
    data() {
        return {
            dialogWidth: '50%',
            rules: {
                required: [
                    value => !!value || 'Field is required',
                ],
            },
            reason: null,
        }
    },
    methods: {
        submitCancellation() {
            const id = this.GET_CANCEL_ID;
            const payload = {
                id: id,
                reason: this.reason
            }
            if (this.$refs.form.validate()) {
                this.$store.dispatch('cancelBookingWorker', payload).then(() => {
                    Swal.fire({
                        text: "Cancellation of Booking Success",
                        icon: "success"
                    })
                    this.closeDialog();
                });
            } else {
                Swal.fire({
                    text: "Please follow the rules.",
                    icon: "warning"
                })
            }
        },
        closeDialog() {
            this.$store.commit('SET_CANCEL_DIALOG', false);
            this.$store.commit('SET_CANCEL_ID', null);
            this.reason = null;
        },
    },
    watch: {
        '$vuetify.breakpoint.width'(newWidth) {
            if (newWidth < 600) {
                this.dialogWidth = '90%';
            } else {
                this.dialogWidth = '50%';
            }
        },
    },
    computed: {
        ...mapGetters([
            'GET_CANCEL_DIALOG',
            'GET_CANCEL_ID',
        ])
    }

}
</script>