<script>
import { RouterView } from 'vue-router'
import { usePhoneStore } from '@stores/PhoneStore.js'
import { useServiceStore } from '@stores/ServiceStore.js'
import { useUser } from "@stores/UserStore.js"

export default{
  components:{
    RouterView
  },
  mounted(){
    usePhoneStore().getPhones()
    useServiceStore().getServices()
    useUser().register();
    useUser().login()
  }
}
</script>

<template>
  <RouterView />
</template>
