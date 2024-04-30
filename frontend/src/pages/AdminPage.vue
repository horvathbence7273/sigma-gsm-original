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
                            <td><button class="btn btn-edit" type="button">Edit <i class="bi bi-pencil"></i></button> <button class="btn btn-exit" type="button" @click="deleteService(service.id)">Delete <i class="bi bi-trash"></i></button></td>
                        </tr>
                    </tbody>
                </table>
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
            const userStore = useUser();
            await userStore.sendUserService();
            this.successToast = true;
        },
        async deleteService(id){
            const serviceStore = useServiceStore();
            await serviceStore.deleteService(id)
        }
    }
}
</script>