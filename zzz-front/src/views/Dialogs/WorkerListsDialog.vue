<template>
    <v-dialog v-model="GET_DIALOG_STATUS" persistent :width="dialogWidth">
        <v-card>
            <v-card-title>{{ this.GET_DIALOG_STATE_MODE }} Worker's Category
                <v-spacer></v-spacer>
                <v-btn icon outlined small dense color="red" @click="closeDialog()">
                    <v-icon>mdi-close-circle</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider></v-divider>
            <v-card-subtitle></v-card-subtitle>
            <v-card-text>
                <v-form ref="form">
                    <v-row>
                        <v-col>
                            <v-text-field dense outlined v-model="workform.title" :rules="rules.required"
                                label="Work Category Title"></v-text-field>
                            <v-textarea dense outlined label="Define Work Category" :rules="rules.required" auto-grow
                                rows="4" v-model="workform.description"></v-textarea>
                        </v-col>
                    </v-row>
                </v-form>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn v-if="buttonAction != null" color="success" dense small
                        @click="buttonAction == 'ADD' ? saveWork() : updateWork()">{{ this.GET_DIALOG_STATE_MODE }}</v-btn>
                </v-card-actions>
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
            dialogWidth: '40%',
            workform: {
                id: null,
                title: null,
                description: null,
            },
            rules: {
                required: [
                    value => !!value || 'Field is required',
                ],
            },
            options: {},
            itemsPerPageOptions: [10, 20, 30, 40, 50, -1],
        }
    },
    methods: {
        closeDialog() {
            this.$store.commit("SET_DIALOG_STATE_MODE", null)
            this.$store.commit("SET_DIALOG_STATUS", false)
            this.clearFields()
        },
        showData() {
            this.workform.id = this.GET_SINGLE_WORK.id
            this.workform.title = this.GET_SINGLE_WORK.work_category
            this.workform.description = this.GET_SINGLE_WORK.work_description
        },
        clearFields() {
            this.workform.id = null
            this.workform.title = null
            this.workform.description = null
        },
        saveWork() {
            const payload = {
                title: this.workform.title,
                description: this.workform.description
            }
            if (this.$refs.form.validate()) {
                Swal.fire({
                    text: "Are you sure to add this?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, add it!",
                })
                    .then((result) => {
                        if (result.isConfirmed) {
                            this.$store.dispatch('addfieldofwork', payload)
                                .then(() => {
                                    const toGet = {
                                        page: this.options.page,
                                        itemsPerPage: this.options.itemsPerPage,
                                    }
                                    Swal.fire("Success", "Added Successfully!", "success");
                                    this.closeDialog()
                                    this.$store.dispatch('getAllWork', toGet);
                                })
                        }
                    })
            }
        },

        updateWork() {
            if (this.$refs.form.validate()) {
                Swal.fire({
                    text: "Are you sure to update this?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, update it!",
                })
                    .then((result) => {
                        if (result.isConfirmed) {
                            this.$store.dispatch('updatework', this.workform)
                                .then(() => {
                                    Swal.fire("Success", "Updated Successfully!", "success");
                                    this.closeDialog();
                                    const toGet = {
                                        page: this.options.page,
                                        itemsPerPage: this.options.itemsPerPage,
                                    }
                                    this.$store.dispatch('getAllWork', toGet);
                                })
                        }
                    })
            }
        }

    },
    computed: {
        ...mapGetters([
            'GET_DIALOG_STATE_MODE',
            'GET_DIALOG_STATUS',
            'GET_SINGLE_WORK',
            'GET_DESCRIPTION',
        ]),


        buttonAction() {
            if (this.GET_DIALOG_STATE_MODE == 'Update') {
                this.showData();
                return 'Update';
            } else {
                return 'ADD';
            }
        }
    },
    watch: {
        '$vuetify.breakpoint.width'(newWidth) {
            if (newWidth < 600) {
                this.dialogWidth = '90%';
            } else {
                this.dialogWidth = '40%';
            }
        },
    }
}
</script>