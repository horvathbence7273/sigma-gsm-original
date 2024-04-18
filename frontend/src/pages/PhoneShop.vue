<template>
    <BaseLayout>
        <h1>Shop*</h1>
        <div class="row">
            <BaseCard />
        </div>
    </BaseLayout>
</template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue';
import BaseCard from '@components/BaseCard.vue'

export default {
    components:{
        BaseLayout,
        BaseCard
    }
}
</script>