<template>
    <BaseLayout>
        <div class="container">
            <div class="row">
                <div class="col-4 text-end pt-5 px-2">
                    <h1>Get a phone</h1>
                    <p>Some text that will later be added blablablaatihihgihviehgohborehboenbenbeinbpkenhprenh</p>
                    <button type="button" class="login-btn-black">Go to the store</button>
                </div>
                <div class="col-4 text-center py-5"><img src="../assets/images/transparent.webp" alt="transparent" srcset="" height="500px" width="300px"></div>
                <div class="col-4 text-start pt-5 px-1">
                    <h1>Repair a phone</h1>
                    <p>Some text that will later be added blablablaatihihgihviehgohborehboenbenbeinbpkenhprenh</p>
                    <button type="button" class="login-btn-white">Go to the store</button>
                </div>
            </div>
        </div>
        
    </BaseLayout>
    <BaseFooter />
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue';
import BaseFooter from '@components/BaseFooter.vue'

export default {
    components:{
        BaseLayout,
        BaseFooter
    }
}
</script>