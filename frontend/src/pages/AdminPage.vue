<template>
    <BaseLayout>
        <div class="container-fluid bg-grey mt-5 px-5 rounded p-4">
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
                            <td>Edit <button class="btn btn-exit" type="button">Delete <i class="bi bi-trash"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Phones Table -->
            <div>
                <h2 class="text-center pb-2">Phones</h2>
                <table class="table">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Phone Name</th>
                            <th scope="col">Price</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="phone in Phones" :key="phone.id">
                            <td>{{ phone.name }}</td>
                            <td>{{ phone.price }} $USD</td>
                            <td>Edit <button class="btn btn-exit" type="button">Delete <i class="bi bi-trash"></i></button></td>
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
        }
    }
}
</script>