<template>
    <BaseLayout>
        <div class="my-4 px-5 product">
            <h1><RouterLink :to="{name: 'shop'}"><i class="bi bi-arrow-left "></i></RouterLink> {{ phone.name }}</h1>
            <div class="container bg-white px-5 py-5">
                <div class="row">
                    <div class="col-lg-4 col-md-12 col-sm-12">
                    <img src="../assets/images/placeholder.png" width="100%">
                </div>
                <div class="col-lg-8 col-md-12 col-sm-12 py-3 bg-grey">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <h2>{{ phone.price }} $USD</h2>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 border1">
                            <h5><span>Brand:</span></h5>
                            <h3><span :class="phone.manufacturer" class="badge mb-2">{{ phone?.manufacturer?.name }}</span></h3>
                            <h5><span>Operating system:</span></h5>
                            <h3><span v-if="phone.operatingSystem === 'Android' " :class="phone.manufacturer" class="Android badge mb-4">{{ phone.operatingSystem }} <i class="bi bi-android2"></i></span></h3>
                            <h3><span v-if="phone.operatingSystem === 'iOS' " :class="phone.manufacturer" class="Apple badge mb-4">{{ phone.operatingSystem }} <i class="bi bi-apple"></i></span></h3>
                            <div class="pb-3">
                                <button class="detail-btn"><i class="bi bi-cart"></i> Add to cart</button>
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
        </div>      
    </BaseLayout>
</template>
<script>
import BaseLayout from "@layouts/BaseLayout.vue"
import { usePhoneStore } from '@stores/PhoneStore.js'

export default{
    components:{
        BaseLayout
    },
    data(){
        return{
            loading : true,
            phone: {}
        }
    },
    async mounted(){
        this.phone = await usePhoneStore().getPhone(this.$route.params.id)
        this.loading = false
    }
}
</script>