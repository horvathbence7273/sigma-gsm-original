<template>
<div v-if="phone" class="bg-white shopcard m-3">
    <img class="img img-fluid" :src="`/shop/${phone.name}.jpg`" :alt="phone.name">
    <h3>{{ phone.name }}</h3>
    <h4>{{ phone.price }} $</h4>
    <RouterLink :to="{name: 'phone', params: {id: phone.id}}"><button class="detail-btn">Details</button></RouterLink>
</div>
</template>
<script>
export default{
    props:{
        phone: Object
    },
    methods:{
        async getImagePath(name) {
            console.log(name)
            const imagePath = await import(`@assets/images/shop/${name}.jpg`);
            console.log(imagePath.default)
            return imagePath.default;
        }
    }
}
</script>