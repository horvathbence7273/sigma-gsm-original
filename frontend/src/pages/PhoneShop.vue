<template>
    <BaseLayout>
        <div class="row mt-3 mx-3">
            <div class="col-md-3 col-sm-5 filter mb-2">
                <input id="range1" type="range" max="1500" min="0" v-model="priceFilter" />
                <p>Max Price: ${{ priceFilter }}</p>
            </div>
            <div class="col-md-5 col-sm-2"></div>
            <div class="col-md-4 col-sm-5">
                <div class="input-group">
                    <label class="input-group-text" for="inputGroupSelect01">Sorting</label>
                    <select class="form-select" v-model="sortOption">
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
            <div v-for="phone in Phones()" :key="phone.id" class="col-lg-4 col-md-4 col-sm-12">
                <BaseCard :phone="phone" />
            </div>
        </div>
        <div class="kozep">
            <ul v-if="phones && phones.meta && phones.meta.links" class="pagination">
                <li v-for="link in phones.meta.links" class="page-item">
                    <a role="button" @click="getPhones(link.url)" :class="{
                    'page-link': true,
                    'disabled': link.url === null,
                    'activ': link.active
                }">
                        <span v-if="link.label.includes('Next')"><i class="bi bi-chevron-double-right"></i></span>
                        <span v-else-if="link.label.includes('Previous')"><i class="bi bi-chevron-double-left"></i></span>
                        <span v-else>{{ link.label }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </BaseLayout>
    <BaseFooter />
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue';
import BaseCard from '@components/BaseCard.vue'
import BaseFooter from '@components/BaseFooter.vue'
import { usePhoneStore } from '@stores/PhoneStore.js'
import { mapState } from "pinia"

export default {
    data() {
        return {
            priceFilter: 1500,
            sortOption: 'Default',
            loading: true
        }
    },
    computed: {
        ...mapState(usePhoneStore, ["phones", "getPhones"]),
    },
    methods: {
        Phones() {
            return this.phones.data
        }
    },
    components: {
        BaseLayout,
        BaseCard,
        BaseFooter
    }
}
</script>