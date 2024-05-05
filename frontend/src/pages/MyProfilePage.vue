<template>
    <BaseLayout>
        <div class="container-fluid bg-grey mt-5 px-5 rounded">
            <div class="modal fade" id="staticBackdrop" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Change your name</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="mb-3">
                                    <label for="recipient-name" class="col-form-label">Old name: <b>{{ user.name
                                            }}</b></label>
                                    <input type="text" class="form-control" id="new-name" placeholder="New name"
                                        v-model="newName">
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-save" @click="updateName()"
                                data-bs-dismiss="modal">Save changes</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row px-3 py-2">
                <h1 class="text-center border-bottom border-black border-3 py-3">My Sigma Profile</h1>
            </div>
            <div class="row pb-5">
                <div class="col-md-6 col-sm-12 py-2">
                    <h2 class="pb-3">Personal details</h2>
                    <div class="row">
                        <h4>Full name:</h4>
                        <div class="input-group flex-nowrap">
                            <input type="text" class="form-control" :placeholder="user.name" aria-label="Username"
                                aria-describedby="addon-wrapping" disabled>
                        </div>
                    </div>
                    <div class="row py-4">
                        <h4>Email address:</h4>
                        <div class="input-group flex-nowrap">
                            <input type="text" class="form-control" :placeholder="user.email" aria-label="Email"
                                aria-describedby="addon-wrapping" disabled>
                        </div>
                    </div>
                    <div class="button-row">
                        <div v-if="user.role === 'admin' && user" class="button-start">
                            <RouterLink :to="{ name: 'admin' }">
                                <button class="btn btn-edit" type="button">Edit data <i
                                        class="bi bi-pencil"></i></button>
                            </RouterLink>
                        </div>
                        <div class="button-end">
                            <button class="btn btn-edit" type="button" data-bs-target="#staticBackdrop"
                                data-bs-toggle="modal">Edit name <i class="bi bi-pencil"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12 py-2">
                    <h2 class="pb-3">Active repairs</h2>
                    <div class="row">
                        <h4>List of active services</h4>
                        <div class="px-3">
                            <select class="form-select" v-if="filteredServices.length > 0">
                                <option v-for="item in filteredServices" :key="item.id" :value="item.id">
                                    {{ item.service.name }}
                                </option>
                            </select>
                            <div v-else>
                                <h4 class="errormsg text-center">No services available.</h4>
                            </div>
                        </div>
                    </div>
                    <div class="row py-4 ">
                        <h4>Estimated time:</h4>
                        <div class="input-group flex-nowrap">
                            <input type="text" class="form-control" :placeholder="estimateTime" disabled>
                        </div>
                    </div>
                    <div v-if="filteredOrders.length == 0" class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button class="btn btn-exit" type="button" v-on:click="logout()">Logout <i
                                class="bi bi-box-arrow-right"></i></button>
                    </div>
                </div>
            </div>
            <div v-if="filteredOrders.length > 0">
                <h2 class="text-center pb-3">My purchases</h2>
                <div class="row pb-4" v-for="order in filteredOrders" :key="order.id">
                    <div class="col-md-6 col-sm-12 py-2">
                        <div class="row">
                            <h4>Phone name:</h4>
                            <div class="input-group flex-nowrap">
                                <input type="text" class="form-control" :placeholder="order.phone.name" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12 py-2">
                        <div class="row">
                            <h4>Price of the phone:</h4>
                            <div class="input-group flex-nowrap">
                                <input type="text" class="form-control" :placeholder="order.phone.price + '$'" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="filteredOrders.length > 0" class="d-grid gap-2 d-md-flex justify-content-md-end mb-3 pb-3">
                <button class="btn btn-exit" type="button" v-on:click="logout()">Logout <i
                        class="bi bi-box-arrow-right"></i></button>
            </div>
        </div>
        <div class="toast-container position-fixed bottom-0 end-0 p-3">
            <div class="toast" role="alert" aria-live="assertive" aria-atomic="true" :class="{ 'show': successToast }">
                <div class="toast-header">
                    <span class="me-auto">Success!</span>
                    <button type="button" class="btn-close" aria-label="Close" @click="successToast = false"></button>
                </div>
                <div class="toast-body bg-success text-white d-flex justify-content-center align-items-center">
                    You have changed your name.
                </div>
            </div>
        </div>
        
    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { useUser } from '@stores/UserStore.js'
import { useServiceStore } from '@stores/ServiceStore.js'
import { usePhoneStore } from '@stores/PhoneStore.js'

export default {
    components: {
        BaseLayout
    },
    data() {
        return {
            loading: true,
            successToast: false,
            requestedServices: [],
            orderedPhones: [],
            user: {},
            newName: ''
        }
    },
    async mounted() {
        this.getRequestedServices();
        this.getOrderedPhones();
        this.user = await useUser().getUser()
    },
    methods: {
        async logout() {
            await useUser().logout();
            this.$router.push({ name: 'home' });
        },
        async getRequestedServices() {
            const store = useServiceStore();
            await store.getRequestedService();
            this.requestedServices = store.requestedServices;
        },
        async getOrderedPhones() {
            const store = usePhoneStore();
            await store.getOrderedPhones();
            this.orderedPhones = store.orderedPhones;
        },
        async updateName() {
            const store = useUser();
            await store.updateUser(this.user.id, {
                name: this.newName
            });
            this.successToast = true;
        }
    },
    computed: {
        filteredServices() {
            return this.requestedServices.filter((service) => service.user.id === this.user.id);
        },
        filteredOrders() {
            return this.orderedPhones.filter((phone) => phone.user.id === this.user.id);
        },
        estimateTime() {
            return this.filteredServices.reduce((totalTime, service) => {
                return totalTime + service.service.estimated_time;
            }, 0);
        }
    }
}
</script>