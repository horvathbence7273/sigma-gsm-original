<template>
    <BaseLayout>
        <div class="d-flex flex-row-reverse">
            <div class="">
                <div class="input-group m-2 pe-4" style="width: 300px;">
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
        <div class="row">
            <div v-for="phone in phones" :key="phone.id" class="col-lg-4 col-md-4 col-sm-12">
                <BaseCard :name="phone.name" :price="phone.price" />
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <BaseCard />
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <BaseCard />
            </div>
            <div class="col-lg-4 col-md-4 col-sm-12">
                <BaseCard />
            </div>
        </div>
    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue';
import BaseCard from '@components/BaseCard.vue'
import { usePhoneStore } from '@stores/PhoneStore.js'
import {mapState} from "pinia"

export default {
    computed:{
        ...mapState(usePhoneStore, ["phones"])
    },
    components:{
        BaseLayout,
        BaseCard
    }
}
</script>