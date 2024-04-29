<template>
    <BaseLayout>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-12 text-center px-2 buy">
                    <h1>Buy a phone</h1>
                    <p>In need of a better phone than your current one,<br>or as a gift for someone?<br>Have a look at the store!</p>
                    <RouterLink class="nav-link" :to="{name: 'shop'}"><button type="button" class="login-btn-white">Go to the store</button></RouterLink>
                </div>
                <div class="col-lg-4 col-md-6 text-center py-5 hpimg">
                    <div id="phone_time" class="container">
                        <h1 class="ido">{{ currentTime }}</h1>       
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 text-center px-1 repair mb-4">
                    <h1>Repair a phone</h1>
                    <p>Do you have a broken phone?<br>Send it to us, and <br>our professionals will fix it for you!</p>
                    <RouterLink class="nav-link" :to="{name: 'repair'}"><button type="button" class="login-btn-black">Fill out the form</button></RouterLink>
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
  data() {
    return {
      currentTime: this.getCurrentTime()
    }
    },
    components:{
        BaseLayout,
        BaseFooter
    },
    methods: {
    updateClock() {
      this.currentTime = this.getCurrentTime();
    },
    getCurrentTime() {
      const now = new Date();
      if (now.getMinutes() < 10) {
        return now.getHours() + ':0' + now.getMinutes();
      }
      return now.getHours() + ':' + now.getMinutes();
    }
    },
    mounted() {
        this.interval = setInterval(this.updateClock, 1000);
    },
    beforeDestroy() {
        clearInterval(this.interval);
    }
}
</script>