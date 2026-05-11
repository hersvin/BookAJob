<template>
    <v-dialog v-model="GET_RT_VAL" persistent :width="dialogWidth">
        <v-card flat tile>
            <v-card-title> {{ this.GET_RT_MODE }} Report Template
                <v-spacer></v-spacer>
                <v-btn icon outlined small dense color="red" @click="closeDialog()">
                    <v-icon>mdi-close-circle</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider></v-divider>
            <v-card-subtitle></v-card-subtitle>
            <v-card-text>
                <v-form ref="form">
                    <v-text-field dense outlined label="Report Category" v-model="report.report_category"
                        :rules="rules.required"></v-text-field>
                    <v-textarea dense outlined label="Report Description" :rules="rules.required"
                        v-model="report.report_description" auto-grow rows="4"></v-textarea>
                </v-form>

                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn block small dense color="green" @click="btnAction == 'Create' ? saveReport() : updateReport()">{{
                        this.GET_RT_MODE }}</v-btn>
                </v-card-actions>
            </v-card-text>

        </v-card>
    </v-dialog>
</template>

<script>
import { mapGetters } from 'vuex';
import Swal from 'sweetalert2';
export default {
    data() {
        return {
            dialogWidth: '50%',
            report: {
                report_id: null,
                report_category: null,
                report_description: null,
            },
            rules: {
                required: [
                    value => !!value || 'Field is required',
                ],
            },
        }
    },
    methods: {
        updateReport() {
            const payload = this.report;
            if (this.$refs.form.validate()) {
                Swal.fire({
                    text: "Are you sure to update this report?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes",
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.$store.dispatch('updateReport', payload)
                            .then((response) => {
                                Swal.fire("Success", response.message, "success");
                                this.closeDialog()
                            })
                    }
                })
            } else {
                Swal.fire({
                    text: "Please complete the fields.",
                    icon: "error"
                })
            }
        },
        showReports() {
            if (this.GET_RT) {
                this.report.report_id = this.GET_RT.id
                this.report.report_category = this.GET_RT.report_category
                this.report.report_description = this.GET_RT.report_description
            }
        },
        clearfields() {
            this.report.report_category = null;
            this.report.report_description = null;
        },
        saveReport() {
            const payload = this.report;
            if (this.$refs.form.validate()) {
                Swal.fire({
                    text: "Are you sure to save this report? ",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes",
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.$store.dispatch('addReport', payload)
                            .then((response) => {
                                Swal.fire("Success", response.message, "success");
                                this.closeDialog();

                                const payload = {
                                    itemsPerPage: 10,
                                    page: 1,
                                };

                                this.$store.dispatch('getAllReportTemplate', payload);
                            })
                    }
                })
            } else {
                Swal.fire({
                    text: "Check the fields requirement.",
                    icon: 'warning',
                });
            }
        },



        closeDialog() {
            this.$store.commit("SET_RT_MODE", null);
            this.$store.commit("SET_RT_VAL", false);
            this.$store.commit("SET_RT", {});
        },
    },
    computed: {
        ...mapGetters([
            'GET_RT_MODE',
            'GET_RT_VAL',
            'GET_RT',
        ]),

        btnAction() {
            if (this.GET_RT_MODE == 'Update') {
                this.showReports();
                return 'Update';
            } else {
                return 'Create';
            }
        }
    },
    mounted() {
    },

    watch: {
        '$vuetify.breakpoint.width'(newWidth) {
            if (newWidth < 600) {
                this.dialogWidth = '90%';
            } else {
                this.dialogWidth = '50%';
            }
        },

        GET_RT: {
            immediate: true,
            handler(newVal) {
                if (newVal) {
                    this.showReports();
                }
            },
        },
    },

}
</script>