<script>
import { RouterView } from 'vue-router'
import { usePhoneStore } from '@stores/PhoneStore.js'
import { useServiceStore } from '@stores/ServiceStore.js'

export default{
  components:{
    RouterView
  },
  mounted(){
    usePhoneStore().getPhones("phones")
    useServiceStore().getServices()
  }
}
</script>

<template>
  <RouterView />
</template>
