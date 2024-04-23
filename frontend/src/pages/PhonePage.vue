<template>
    <BaseLayout>
        <h1>Siker ha latod: {{ phone.name }}</h1>      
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