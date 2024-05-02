<template>
    <BaseLayout>
        <div class="container-fluid bg-grey mt-5 px-5 rounded">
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
                    <div v-if="user.role === 'admin' && user" class="d-grid gap-2 d-md-flex justify-content-md-start">
                        <button class="btn btn-edit" type="button"><RouterLink :to="{name: 'admin'}"> Edit data </RouterLink><i class="bi bi-box-arrow-right"></i></button>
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
                    <div class="row py-4">
                        <h4>Estimated time:</h4>
                        <div class="input-group flex-nowrap">
                            <input type="text" class="form-control" :placeholder="estimateTime" disabled>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button class="btn btn-exit" type="button" v-on:click="logout()">Logout <i class="bi bi-box-arrow-right"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { useUser } from '@stores/UserStore.js'
import { useServiceStore } from '@stores/ServiceStore.js'

export default {
    components: {
        BaseLayout
    },
    data() {
        return {
            loading: true,
            requestedServices: [],
            user: {}
        }
    },
    async mounted() {
        this.getRequestedServices();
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
        }
    },
    computed: {
        filteredServices() {
            return this.requestedServices.filter((service) => service.user.id === this.user.id);
        },
        estimateTime() {
            return this.filteredServices.reduce((totalTime, service) => {
                return totalTime + service.service.estimated_time;
            }, 0);
        }
    }
}
</script>