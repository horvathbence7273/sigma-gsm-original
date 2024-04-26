<template>
    <BaseLayout>
        <div class="row mt-3 mx-3">
            <div class="col-md-3 col-sm-5 filter mb-2">
                    <input id="range1" type="range" max="1500" min="0"  v-model="priceFilter"/>
                    <p>Max Price: ${{ priceFilter }}</p>
            </div>
            <div class="col-md-5 col-sm-2"></div>
            <div class="col-md-4 col-sm-5">
                    <div class="input-group" >
                <label class="input-group-text" for="inputGroupSelect01">Sorting</label>
                <select class="form-select"  v-model="sortOption">
                    <option value="Default">Default</option>
                    <option value="Price ascending">Price ascending</option>
                    <option value="Price descending">Price descending</option>
                    <option value="Name ascending">Name ascending</option>
                    <option value="Name descending">Name descending</option>
                </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div v-for="phone in filteredAndSortedPhones" :key="phone.id" class="col-lg-4 col-md-4 col-sm-12">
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
            priceFilter: 1500,
            sortOption: 'Default'
        }
    },
    computed:{
        ...mapState(usePhoneStore, ["phones"]),
        filteredAndSortedPhones() {
            let filtered = this.phones.filter(phone => phone.price <= this.priceFilter);
        switch(this.sortOption) {
            case 'Price ascending':
                return filtered.sort((a, b) => a.price - b.price);
            case 'Price descending':
                return filtered.sort((a, b) => b.price - a.price);
            case 'Name ascending':
                return filtered.sort((a, b) => a.name.localeCompare(b.name));
            case 'Name descending':
                return filtered.sort((a, b) => b.name.localeCompare(a.name));
            default:
                return filtered;
        }
        }
    },
    components:{
        BaseLayout,
        BaseCard
    }
}
</script>