<template>
<div class="bg-white shopcard m-3">
    <img class="img img-fluid" src="../assets/images/placeholder.png" alt="">
    <h2>{{ name }}</h2>
    <h4>{{ price}} $USD</h4>
    <button class="detail-btn">Details</button>
</div>
</template>
<script>
export default{
    props:{
        name: String,
        price: Number
    }
}
</script>