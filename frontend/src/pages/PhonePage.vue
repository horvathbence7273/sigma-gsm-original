<template>
    <BaseLayout>
        <div class="my-4 px-5 product">
            <h1><RouterLink :to="{name: 'shop'}"><i class="bi bi-arrow-left backinblack"></i></RouterLink> {{ phone.name }}</h1>
            <div class="container bg-white px-5 py-5">
                <div class="row">
                    <div class="col-lg-4 col-md-12 col-sm-12">
                    <img :src="`/shop/${phone.name}.jpg`" :alt="phone.name" width="100%">
                </div>
                <div class="col-lg-8 col-md-12 col-sm-12 py-3 bg-grey">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <h2>{{ phone.price }} $</h2>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 border1">
                            <h5><span>Brand:</span></h5>
                            <h3><span :class="phone?.manufacturer?.name" class="badge mb-2">{{ phone?.manufacturer?.name }}</span></h3>
                            <h5><span>Operating system:</span></h5>
                            <h3><span v-if="phone.operatingSystem === 'Android' " class="Android badge mb-4">{{ phone.operatingSystem }} <i class="bi bi-android2"></i></span></h3>
                            <h3><span v-if="phone.operatingSystem === 'iOS' " class="Apfel badge mb-4">{{ phone.operatingSystem }} <i class="bi bi-apple"></i></span></h3>
                            <div class="pb-3">
                                <button class="detail-btn" @click="sendOrder()"><i class="bi bi-cart"></i> Order</button>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <h3><b>Details:</b></h3>
                            <p>Experience optimal performance and durability with our latest smartphone, available in stunning {{ phone.colorOptions }}</p>
                            <p>This device boasts a powerful {{ phone.batteryCapacity }}mAh battery, ensuring long-lasting use on a single charge, perfect for extended browsing, gaming, and streaming.</p>
                            <p> Complemented by {{ phone.RAM }}GB of RAM, it delivers smooth multitasking and efficient operation.</p>
                        </div>
                    </div>
                </div>
                </div>
            </div>
                <div class="toast position-fixed top-50 start-50 translate-middle" role="alert" aria-live="assertive" aria-atomic="true" :class="{ 'show': successToast }" :style="{ zIndex: successToast ? '1051' : '0', width: '300px' }">
                    <div class="toast-header">
                        <span class="me-auto"></span>
                        <button type="button" class="btn-close" @click="successToast = false" aria-label="Close"></button>
                    </div>
                <div class="toast-body bg-success text-white d-flex justify-content-center align-items-center" style="height: 150px;">
                    You have successfully ordered a phone!<br>You may visit our shop and collect it anytime!
                </div>
            </div>

            <div class="toast position-fixed top-50 start-50 translate-middle" role="alert" aria-live="assertive" aria-atomic="true" :class="{ 'show': failureToast }" :style="{ zIndex: failureToast ? '1051' : '0', width: '300px' }">
                <div class="toast-header">
                    <span class="me-auto"></span>
                    <button type="button" class="btn-close" @click="failureToast = false" aria-label="Close"></button>
                </div>
                <div class="toast-body bg-danger text-white d-flex justify-content-center align-items-center" style="height: 150px;">
                    To order a phone, you must be logged in.
                </div>
            </div>
        </div>      
    </BaseLayout>
</template>
<script>
import BaseLayout from "@layouts/BaseLayout.vue"
import { usePhoneStore } from '@stores/PhoneStore.js'
import { useUser } from '@stores/UserStore.js'

export default{
    components:{
        BaseLayout
    },
    async mounted(){
        this.phone = await usePhoneStore().getPhone(this.$route.params.id)
        this.loading = false
        this.user = await useUser().getUser()
    },
    data(){
        return{
            loading : true,
            phone: {},
            user: {},
            successToast: false,
            failureToast: false
        }
    },
    methods: {
        async sendOrder(){
            if (this.user.id == null){
                this.failureToast = true;
            }
            else{
              await useUser().sendUserPhone({
                user_id: this.user.id,
                phone_id: this.phone.id
            })
            this.successToast = true;
            }
        },
    }
}
</script>