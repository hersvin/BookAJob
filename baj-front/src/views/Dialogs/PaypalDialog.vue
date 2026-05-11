<template>
    <v-dialog v-model="GET_PP_DIALOG" persistent>
        <v-card>
            <v-card-title @click="closePayment">
                <!-- <v-btn small color="primary" elevation="0">Pay Now</v-btn> -->
                <v-spacer></v-spacer>
                <v-btn small outlined icon color="red" @click="closePayment()"><v-icon>mdi-close-circle</v-icon></v-btn>
            </v-card-title>
            <v-divider></v-divider>
            <v-card-subtitle>
            </v-card-subtitle>
            <v-card-text>
                <div id="paypal-button-container"></div>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>


<script>
import { mapGetters } from "vuex";
import Swal from "sweetalert2";
import { loadScript } from "@paypal/paypal-js";

export default {
    data() {
        return {
            clientId: "AXP51QQY2oVSpfsFvtY1O20BUbllnMgni3Jr9I9_ibPwkbBz-MaWxjKtWwd0r0oTld8Wkr-Q4WpdeGiZ",
            currency: 'USD',
            paypalLoaded: false,
        };
    },
    computed: {
        ...mapGetters([
            'GET_PP_DIALOG',
            'GET_TO_PAY',
        ]),
    },
    methods: {
        closePayment() {
            this.$store.commit('SET_PP_DIALOG', false);
            this.$store.commit('SET_TO_PAY', null);
        },
        async payWorker() {

            let status = parseInt(this.GET_TO_PAY.status) + 1

            const payload = {
                brid: this.GET_TO_PAY.br_id,
                status: status
            }

            const payload1 = {
                status: status
            }

            let price = this.GET_TO_PAY.price

            try {
                const paypal = await loadScript({
                    "client-id": this.clientId,
                    currency: this.currency,
                    "intent": "capture",
                });

                paypal.Buttons({
                    createOrder: (data, actions) => {
                        return actions.order.create({
                            purchase_units: [{
                                amount: {
                                    value: price,
                                },
                            }],
                        });
                    },
                    onApprove: async (data, actions) => {
                        const details = await actions.order.capture();
                        this.$store.dispatch('changeStatus', payload);
                        this.$store.dispatch("bookerHistory", payload1);
                        Swal.fire({
                            title: "Payment Success",
                            text: "Thanks for booking with us.",
                            icon: "success",
                        });
                    },
                }).render('#paypal-button-container');

                this.paypalLoaded = true;
            } catch (error) {
                console.error("Failed to load the PayPal JavaScript SDK script", error);
            }
        },
    },

    mounted() {
        this.payWorker()
    },
};
</script>
