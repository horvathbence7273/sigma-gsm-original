<template>
    <BaseLayout>
            <div class="row d-flex flex-row-reverse">
                <div class="col-md-10 d-flex flex-row-reverse mt-4 mx-4">
                    <div class="input-group" style="width: 300px;">
                <label class="input-group-text" for="inputGroupSelect01">Filtering</label>
                <select class="form-select" id="inputGroupSelect01">
                    <option selected>Default</option>
                    <option value="1">Price ascending</option>
                    <option value="2">Price descending</option>
                    <option value="3">Name ascending</option>
                    <option value="4">Name descending</option>
                    <option value="5">Newest</option>
                    <option value="6">Oldest</option>
                </select>
                </div>
                </div>
            </div>
            <div class="row d-flex flex-row-reverse mt-3 mx-3">
                <div class="col-md-3 col-lg-2 col-sm-6 col-xs-6">
                    <input id="range1" type="range" max="1500" min="0" v-model="priceFilter" />
                    <p>Max Price: ${{ priceFilter }}</p>
                </div>
            </div>
        <div class="row">
            <div v-for="phone in filteredPhones" :key="phone.id" class="col-lg-4 col-md-4 col-sm-12">
                <BaseCard :phone="phone" />
            </div>
        </div>
    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue';
import BaseCard from '@components/BaseCard.vue'
import { usePhoneStore } from '@stores/PhoneStore.js'
import { mapState } from "pinia"

export default {
    data(){
        return{
            priceFilter: 1500
        }
    },
    computed:{
        ...mapState(usePhoneStore, ["phones"]),
        filteredPhones() {
            return this.phones.filter(phone => phone.price <= this.priceFilter);
        }
    },
    components:{
        BaseLayout,
        BaseCard
    }
}
</script>