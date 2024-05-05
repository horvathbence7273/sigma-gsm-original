<template>
    <BaseLayout>
        <div class="container-fluid bg-grey my-4 px-5 rounded p-3">
            <div class="mb-5">
                <h2 class="text-center pb-2">Services</h2>
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Service Name</th>
                            <th scope="col">Price</th>
                            <th scope="col">Estimated Time</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="service in Services" :key="service.id">
                            <td>{{ service.name }}</td>
                            <td>{{ service.price }} $USD</td>
                            <td>{{ service.estimated_time }} minutes</td>
                            <td>
                                <button class="btn btn-edit" type="button" data-bs-toggle="modal"
                                    data-bs-target="#staticBackdrop" @click="editableService = service">Edit <i
                                        class="bi bi-pencil"></i></button>
                                &nbsp;
                                <button class="btn btn-exit" type="button" @click="deleteService(service.id)">Delete <i
                                        class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button class="btn btn-save" type="button" data-bs-toggle="modal" data-bs-target="#upload"><i
                    class="bi bi-plus-circle-dotted"></i> New Service</button>
            <div class="modal fade" id="upload" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">New Service</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <FormKit type="form" :actions="false" @submit="uploadService()">
                                <FormKit type="text" label="Name:" id="new-name" v-model="NewName"
                                    :validation="'required'" />
                                <FormKit type="text" label="Description:" id="new-description" v-model="NewDescription"
                                    :validation="'required'" />
                                <FormKit type="text" label="Price:" id="new-price" v-model="NewPrice"
                                    :validation="'required|number'" />
                                <FormKit type="text" label="Estimated time:" id="new-time" v-model="NewTime"
                                    :validation="'required|number'" />
                            </FormKit>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-save" @click="uploadService()"
                                data-bs-dismiss="modal">Upload</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="staticBackdrop" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Change</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Old name: {{ editableService.name
                                    }}</label>
                                <input type="text" class="form-control" id="new-name" placeholder="New name"
                                    v-model="name">
                            </div>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Description </label>
                                <input type="text" class="form-control" id="description"
                                    :placeholder="editableService.description" v-model="description" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Old price: {{ editableService.price
                                    }} $USD</label>
                                <input type="text" class="form-control" id="new-price" placeholder="New price"
                                    v-model="price">
                            </div>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Old estimated time: {{
                            editableService.estimated_time }}</label>
                                <input type="text" class="form-control" id="new-time" placeholder="New estimated time"
                                    v-model="time">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-save" @click="updateService()" data-bs-dismiss="modal">Save
                            changes</button>
                    </div>
                </div>
            </div>
        </div>
            <div class="toast-container position-fixed bottom-0 end-0 p-3">
                <div class="toast" role="alert" aria-live="assertive" aria-atomic="true"
                    :class="{ 'show': successToast }">
                    <div class="toast-header">
                        <span class="me-auto">Success!</span>
                        <button type="button" class="btn-close" aria-label="Close"
                            @click="successToast = false"></button>
                    </div>
                    <div class="toast-body bg-success text-white d-flex justify-content-center align-items-center">
                        {{ toastMsg }}
                    </div>
                </div>
            </div>
    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { useServiceStore } from '@stores/ServiceStore.js'
import { usePhoneStore } from '@stores/PhoneStore.js'
import { mapState } from "pinia"

export default {
    data() {
        return {
            editableService: { id: null },
            name: '',
            price: 0,
            time: 0,
            description: '',
            NewName: '',
            NewDescription: '',
            NewPrice: 0,
            NewTime: 0,
            successToast: false,
            toastMsg: ''
        }
    },
    components: {
        BaseLayout
    },
    async mounted() {
        this.getServices();
    },
    computed: {
        ...mapState(usePhoneStore, ["phones", "getPhones"]),
        Phones() {
            return this.phones.data
        },
        ...mapState(useServiceStore, ["services", "getServices"]),
        Services() {
            return this.services
        }
    },
    methods: {
        async updateService() {
            const ServicerStore = useServiceStore();
            await ServicerStore.editService(this.editableService.id, {
                name: this.name,
                description: this.editableService.description,
                price: this.price,
                estimated_time: this.time
            });
            this.successToast = true;
            this.toastMsg = "You have updated a service"
        },
        async deleteService(id) {
            const serviceStore = useServiceStore();
            await serviceStore.deleteService(id)
            this.successToast = true;
            this.toastMsg = "You have deleted a service"
        },
        async uploadService() {
            const ServicerStore = useServiceStore();
            await ServicerStore.createService({
                name: this.NewName,
                description: this.NewDescription,
                price: this.NewPrice,
                estimated_time: this.NewTime
            })
            this.successToast = true;
            this.toastMsg = "You have uploaded a new service"
        }
    }
}
</script>