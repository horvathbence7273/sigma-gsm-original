<template>
<div v-if="phone" class="bg-white shopcard m-3">
    <img class="img img-fluid" src="../assets/images/placeholder.png" alt="">
    <h3>{{ phone.name }}</h3>
    <h4>{{ phone.price }} $USD</h4>
    <button class="detail-btn"><RouterLink :to="{name: 'phone', params: {id: phone.id}}">Details</RouterLink></button>
</div>
</template>
<script>
export default{
    props:{
        phone: Object
    }
}
</script>