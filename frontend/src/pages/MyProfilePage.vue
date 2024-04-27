<template>
    <BaseLayout>
        <div class="container-fluid bg-white mt-5 px-5 rounded">
            <div class="row px-3 py-2">
                <h1 class="text-center border-bottom border-black border-3 py-3">My profile at Sigma</h1>
            </div>
            <div class="row">
                <div class="col-md-6 col-sm-12 py-2">
                    <h2 class="pb-3">Personal details</h2>
                    <div class="row">
                        <h4>Full name:</h4>
                        <div class="input-group flex-nowrap">
                            <input type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping">
                        </div>
                    </div>
                    <div class="row py-4">
                        <h4>Email address:</h4>
                        <div class="input-group flex-nowrap">
                            <input type="text" class="form-control" placeholder="Email" aria-label="Email" aria-describedby="addon-wrapping">
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12 py-2">
                    <h2 class="pb-3">Active repairs</h2>
                    <div class="row">
                        <h4>List of active services</h4>
                        <div class="input-group flex-nowrap">
                            <input type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="addon-wrapping">
                        </div>
                    </div>
                    <div class="row py-4">
                        <h4>Est. time:</h4>
                        <div class="input-group flex-nowrap">
                            <input type="text" class="form-control" placeholder="60 minutes" aria-label="Email" aria-describedby="addon-wrapping">
                        </div>
                    </div>
                </div>
            </div>           
        </div>
    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'

export default {
    components:{
        BaseLayout
    }
}
</script>