<template>
    <BaseLayout>
        <div class="container">
            <div v-if="!loading" class="row justify-content-center repairbase">
                <div class="col-7 col-md-9 col-sm-12 bg-light bg-opacity-50 p-1 m-4 repairform">
                    <FormKit type="form" :actions="false" @submit = "sendForm()">
                        <div class="pt-2 m-2">
                        <FormKit
                            type="text"
                            name="model"
                            label="Your phone's model:"
                            placeholder="Like 'Apple Iphone 11 pro max'"
                            validation="required"
                            :validation-messages="{
                                required: 'You must not leave this empty!'
                            }"
                            :classes="{
                                message:{
                                    'errormsg':true
                                },
                            }"
                            v-model="name"
                        />
                        </div>
                        <div class="pt-4 m-2">
                        <FormKit
                            type="checkbox"
                            label="Select services:"
                            :options="serviceList"
                            validation="required|min:1"
                            :validation-messages="{
                                required: 'Atleast one service must be chosen.'
                            }"
                            :classes="{
                                message:{
                                    'errormsg':true
                                },
                                input:{
                                    'form-control': false
                                },
                            }"
                            v-model="selectedServices"
                        />
                        <h2>Estimated price: {{estPrice}}€</h2>
                        <FormKit
                            type="submit"
                            :classes="{
                                message:{
                                    'errormsg':true
                                },
                            }"
                        >
                        Send
                        </FormKit>
                    </div>
                    </FormKit>
                    <div class="toast position-fixed top-50 start-50 translate-middle" role="alert" aria-live="assertive" aria-atomic="true" :class="{ 'show': successToast }" :style="{ zIndex: successToast ? '1051' : '0', width: '300px' }">
                        <div class="toast-header">
                            <span class="me-auto"></span>
                            <button type="button" class="btn-close" @click="successToast = false" aria-label="Close"></button>
                        </div>
                        <div class="toast-body bg-success text-white d-flex justify-content-center align-items-center" style="height: 150px;">
                            You have succesfully applied for a repair!
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </BaseLayout>
  </template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { useServiceStore } from '@stores/ServiceStore'
import { useUser } from '@stores/UserStore.js'

export default {
    data() {
        return {
            loading: true,
            name: '',
            services: [],
            serviceList: [],
            selectedServices: [],
            estPrice: 0,
            user: {},
            successToast: false
        }
    },
    components:{
        BaseLayout
    },
    async mounted() {
        this.getServices();
        this.user = await useUser().getUser()
    },
    methods: {
        async sendForm(){
            if (this.selectedServices.length > 0) {
                const userStore = useUser();
                this.selectedServices.forEach(async serviceId => {
                     await userStore.sendUserService({
                        user_id: this.user.id,
                        service_id: serviceId,
                        phone_name: this.name
                    });
                });
            }
            this.successToast = true;
        },
        async getServices(){
            const store = useServiceStore();
            await store.getServices();
            this.services = store.services;
            this.serviceList = this.services.map(service => {
                return {
                    label: `${service.name} - ${service.price}€`,
                    value: service.id,
                    help: `${service.description} - ${service.estimated_time} mins.`
                }
            });

            this.loading = false;
        }
    },
    watch: {
        selectedServices: function(val){
            const prices = this.services.filter(service => val.includes(service.id)).map(service => service.price);
            this.estPrice = prices.map(price => parseFloat(price)).reduce((a, b) => a + b, 0).toFixed(2);
        }
    }
}
</script>