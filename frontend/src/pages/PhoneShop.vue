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
                    <select v-model="selectedSortOption" @change="fetchSortedPhones" class="form-select" id="selectsort">
                        <option value="" selected>Default</option>
                        <option value="price_asc">Price (Low to High)</option>
                        <option value="price_desc">Price (High to Low)</option>
                        <option value="name_asc">Name (A to Z)</option>
                        <option value="name_desc">Name (Z to A)</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div v-for="phone in Phones" :key="phone.id" class="col-lg-4 col-md-4 col-sm-12">
                <BaseCard :phone="phone" />
            </div>
        </div>
        <div class="kozep">
            <ul v-if="phones && phones.meta && phones.meta.links" class="pagination">
                <li v-for="link in phones.meta.links" class="page-item">
                    <a role="button" @click="getPhones(link.url,this.filter)" :class="{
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
            loading: true,
            selectedSortOption: '',
            filter: ''
        }
    },
    computed: {
        ...mapState(usePhoneStore, ["phones", "getPhones"]),
        Phones() {
            return this.phones.data
        },
    },
    methods: {
        fetchSortedPhones() {

            let activePage="";
            var links = document.querySelectorAll('a.page-link.activ');

            links.forEach(function(link) {
                var span = link.querySelector('span');
                if (span) {
                    var text = span.textContent;
                    activePage = text;
                }
            });
            


            const option = document.getElementById("selectsort")
                switch (option.value) {
                    case "price_asc": this.filter="&price_sort=asc";
                    break;
                    case "price_desc": this.filter="&price_sort=desc";
                    break;
                    case "name_asc": this.filter="&name_sort=asc";
                    break;
                    case "name_desc": this.filter="&name_sort=desc";
                    break;
                    default: // For 'Default' option
                    this.filter = ""; // Reset filter to default value
                    break;
                };
            this.getPhones("phones?page=", this.filter)
        },
        
    },
    components: {
        BaseLayout,
        BaseCard,
        BaseFooter
    }
}
</script>