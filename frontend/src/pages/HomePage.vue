<template>
    <BaseLayout>
        <h1>Home*</h1>
        <div class="container">
            <div class="row">
                <div class="col-5">
                    <h1>Get a phone</h1>
                    <p>Some text that will later be added blablablaatihihgihviehgohborehboenbenbeinbpkenhprenh</p>
                    <button type="button" class="login-btn-black">Go to the store</button>
                </div>
                <div class="col-2"><img src="../assets/images/placeholder.png" alt="example phone" srcset="" height="500px" width="300px"></div>
                <div class="col-5">
                    <h1>Get a phone</h1>
                    <p>Some text that will later be added blablablaatihihgihviehgohborehboenbenbeinbpkenhprenh</p>
                    <button type="button" class="login-btn-black">Go to the store</button>
                </div>
            </div>
        </div>
        <BaseFooter />
    </BaseLayout>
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