<template>
    <BaseLayout>
        <div class="container">
            <div v-if="!loading" class="row justify-content-center repairbase">
                <div class="col-7 col-md-9 col-sm-12 bg-light bg-opacity-50 p-1 m-4 repairform">
                    <FormKit type="form" :actions="false" @submit = "sendForm">
                        <div class="m-2">
                        <FormKit
                            type="select"
                            name="brand"
                            label="Brand:"
                            placeholder="Select a brand"
                            :options="manufacturers"
                            validation="required"
                            :validation-messages="{
                                required: 'Please choose a brand.'
                            }"
                            :classes="{
                                message:{
                                    'errormsg':true
                                },
                            }"
                            v-model="brand"
                        />
                    </div>
                        <div class="pt-2 m-2">
                        <FormKit
                            type="select"
                            name="model"
                            label="Model:"
                            placeholder="Select a model"
                            :options="brandPhones"
                            validation="required"
                            :validation-messages="{
                                required: 'Please choose a model.'
                            }"
                            :classes="{
                                message:{
                                    'errormsg':true
                                },
                            }"
                            v-model="phoneId"
                            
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
                </div>
            </div>
        </div>
    </BaseLayout>
  </template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import { useServiceStore } from '@stores/ServiceStore'
import { usePhoneStore } from '@stores/PhoneStore.js'

export default {
    data() {
        return {
            loading: true,
            phones: [],
            manufacturers: [],
            brand: 0,
            brandPhones: [],
            phoneId: 0,
            services: [],
            serviceList: [],
            selectedServices: [],
            estPrice: 0
        }
    },
    components:{
        BaseLayout
    },
    methods: {
        async sendForm(){
            if (this.selectedServices.length > 0) {
                const serviceStore = useServiceStore();
                this.selectedServices.forEach(async serviceId => {
                    const send = await serviceStore.sendUserService({
                        user_id: 1, //TODO: Get user's actual id
                        phone_id: parseInt(this.phoneId),
                        service_id: serviceId,
                    });

                    console.log(send);
                });
            }
        },
        async updateManufacturers(){
            const uids = new Set();
            this.phones.map(phone => phone.manufacturer).forEach(m => {
                if (!uids.has(m.id)) {
                    uids.add(m.id);
                    this.manufacturers.push({
                        label: m.name,
                        value: `${m.id}`
                    });
                }
            });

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
    async mounted() {
        const store = usePhoneStore();
        await store.getPhones();
        this.phones = store.phones;

        this.updateManufacturers();
        this.getServices();
    },
    watch: {
        brand: function(val){
            this.brandPhones = this.phones.filter(phone => phone.manufacturer.id == val).map(phone => {
                return {
                    label: phone.name,
                    value: `${phone.id}`
                }
            });
        },
        selectedServices: function(val){
            const prices = this.services.filter(service => val.includes(service.id)).map(service => service.price);
            this.estPrice = prices.map(price => parseFloat(price)).reduce((a, b) => a + b, 0).toFixed(2);
        }
    }
}
</script>