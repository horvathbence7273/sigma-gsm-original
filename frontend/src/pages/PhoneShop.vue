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
                        <option value="price_asc">Price (Low to High)</option>
                        <option value="price_desc">Price (High to Low)</option>
                        <option value="name_asc">Name (A to Z)</option>
                        <option value="name_desc">Name (Z to A)</option>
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
import {http} from '@utils/http'

export default {
    data() {
        return {
            priceFilter: 1500,
            sortOption: 'Default',
            loading: true,
            selectedSortOption: '',
        }
    },
    computed: {
        ...mapState(usePhoneStore, ["phones", "getPhones"]),
    },
    methods: {
        Phones() {
            return this.phones.data
        },
        fetchSortedPhones() {
            let filter = "";
            console.log("asd");
            const option = document.getElementById("selectsort")
                switch (option.value) {
                    case "price_asc": filter="&price_sort=asc";
                    break;
                    case "price_desc": filter="&price_sort=desc";
                    break;
                    case "name_asc": filter="&name_sort=asc";
                    break;
                    case "name_desc": filter="&name_sort=desc";
                    break;
            };
            console.log(filter)
            this.getPhones("phones?page=1", filter)
        },
            /*if (this.selectedSortOption) {
                const sortOptions = {
                    price_asc: { sortBy: 'price', order: 'asc' },
                    price_desc: { sortBy: 'price', order: 'desc' },
                    name_asc: { sortBy: 'name', order: 'asc' },
                    name_desc: { sortBy: 'name', order: 'desc' },
                };
        
                const { sortBy, order } = sortOptions[this.selectedSortOption];

                http.get(`/api/phones?price_sort=${sortBy}&name_sort=${sortBy}&order=${order}`)
                    .then(response => {
                        this.phones = response.data.data; // Assuming API response has a 'data' property
                    })
                    .catch(error => {
                        console.error('Error fetching sorted phones:', error);
                    });
            }*/
        
    },
    components: {
        BaseLayout,
        BaseCard,
        BaseFooter
    }
}
</script>