<template>
    <BaseLayout>
        <div class="container">
            <div class="row justify-content-center repairbase">
        <div class="col-lg-7 col-md-7 col-sm-7 bg-light bg-opacity-50 p-1 m-5 py-3 repairform">
            <h1>Our Services</h1>
            <p>At SigmaGSM, we offer a wide range of services to meet your needs. Whether you're looking to purchase a new smartphone, repair your current device, or accessorize with the latest gadgets, we've got you covered.</p>
            <h2>Product Sales</h2>
            <p>We specialize in selling the latest smartphones, tablets, and accessories from top brands. Whether you prefer Apple or Android, we have a variety of options to choose from to suit your style and budget.</p>
            <h2>Device Repairs</h2>
            <p>Accidents happen, but that doesn't mean you have to live with a cracked screen or malfunctioning device. Our skilled technicians can diagnose and repair a wide range of issues to get your device back up and running in no time.</p>
            <h2>Trade-Ins and Upgrades</h2>
            <p>Ready to upgrade to the latest model? We make it easy to trade in your old device and put its value toward a new purchase. Plus, with our upgrade programs, you can stay ahead of the curve with the latest technology.</p>
            <h2>Accessories and Add-Ons</h2>
            <p>Complete your device experience with our selection of accessories and add-ons. From cases and screen protectors to chargers and headphones, we have everything you need to enhance and protect your devices.</p>
            <h2>Technical Support</h2>
            <p>Have questions or need assistance with your device? Our knowledgeable customer support team is here to help. Whether you need help setting up your new device or troubleshooting a problem, we're just a call or click away.</p>
            <p>Whatever your technology needs may be, SigmaGSM is here to help. Explore our services today and experience the difference!</p>
        </div>
    </div>
</div>
    </BaseLayout>
    <BaseFooter />
</template>

<script>
import BaseLayout from '@layouts/BaseLayout.vue';
import BaseFooter from '@components/BaseFooter.vue';

export default {
    components:{
        BaseLayout,
        BaseFooter
    }
}
</script>