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
                                    data-bs-target="#staticBackdrop" @click="editableService = service">Edit <i class="bi bi-pencil"></i></button>
                                &nbsp;
                                <button class="btn btn-exit" type="button" @click="deleteService(service.id)">Delete <i
                                        class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button class="btn btn-save" type="button" data-bs-toggle="modal" data-bs-target="#upload"><i class="bi bi-plus-circle-dotted"></i> New Service</button>
            <div class="modal fade" id="upload" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">New Service</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Name:</label>
                                <input type="text" class="form-control" v-model="NewName">
                            </div>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Description:</label>
                                <input type="text" class="form-control" v-model="NewDescription">
                            </div>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Price:</label>
                                <input type="text" class="form-control" v-model="NewPrice">
                            </div>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Estimated time:</label>
                                <input type="text" class="form-control" v-model="NewTime">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-save" @click="uploadService()">Upload</button>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Change</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Old name: {{ editableService.name }}</label>
                                <input type="text" class="form-control" id="new-name" placeholder="New name" v-model="name">
                            </div>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Description </label>
                                <input type="text" class="form-control" id="description" :placeholder=" editableService.description" v-model="description" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Old price: {{ editableService.price }} $USD</label>
                                <input type="text" class="form-control" id="new-price" placeholder="New price" v-model="price">
                            </div>
                            <div class="mb-3">
                                <label for="recipient-name" class="col-form-label">Old estimated time: {{ editableService.estimated_time }}</label>
                                <input type="text" class="form-control" id="new-time" placeholder="New estimated time" v-model="time">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-save" @click="sendForm()">Save changes</button>
                    </div>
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
import { useUser } from '@stores/UserStore.js'

export default {
    data(){
        return{
            editableService: { id: null },
            name: '',
            price: 0,
            time: 0,
            description: '',
            NewName: '',
            NewDescription: '',
            NewPrice: 0,
            NewTime: 0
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
        async sendForm() {
            const ServicerStore = useServiceStore();
            await ServicerStore.editService(this.editableService.id, {
                name: this.name,
                description: this.editableService.description,
                price: this.price,
                estimated_time: this.time
            });
            this.successToast = true;
        },
        async deleteService(id) {
            const serviceStore = useServiceStore();
            await serviceStore.deleteService(id)
        },
        async uploadService(){
            const ServicerStore = useServiceStore();
            await ServicerStore.createService({
                name: this.NewName,
                description: this.NewDescription,
                price: this.NewPrice,
                estimated_time: this.NewTime
            })
        }
    }
}
</script>