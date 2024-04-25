<template>
    <BaseLayout>
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-7 col-md-9 col-sm-12 bg-light bg-opacity-50 p-3 m-4 repairform">
                    <FormKit type="form" :actions="false" @submit = "sendRepair">
                        <div class="m-2">
                        <FormKit
                            type="select"
                            name="brand"
                            label="Brand:"
                            placeholder="Select a brand"
                            :options="['IPhone', 'Samsung', 'Huawei', 'Xiaomi']"
                            validation="required"
                            :validation-messages="{
                                required: 'Please choose a brand.'
                            }"
                            :classes="{
                                message:{
                                    'errormsg':true
                                },
                            }"
                        />
                    </div>
                        <div class="pt-2 m-2">
                        <FormKit
                            type="select"
                            name="model"
                            label="Model:"
                            placeholder="Select a model"
                            :options="['a', 'b', 'c', 'd']"
                            validation="required"
                            :validation-messages="{
                                required: 'Please choose a model.'
                            }"
                            :classes="{
                                message:{
                                    'errormsg':true
                                },
                            }"
                            
                        />
                        </div>
                        <div class="pt-4 m-2">
                        <FormKit
                            type="checkbox"
                            label="Select services:"
                            :options="['General Maintenance','Screen Protector (re)application','Charger Port Repair & Replacement','Screen Repair & Replacement','Backplate Repair & Replacement']"
                            validation="required|min:1"
                            :validation-messages="{
                                required: 'Atleast one service must be chosen.'
                            }"
                            :classes="{
                                message:{
                                    'errormsg':true
                                },
                                input:{
                                    'form-control': false
                                },
                            }"
                        />
                        <FormKit
                            type="submit"
                            :classes="{
                                message:{
                                    'errormsg':true
                                },
                            }"
                        >
                        Send
                        </FormKit>
                    </div>
                    </FormKit>
                </div>
            </div>
        </div>
    </BaseLayout>
  </template>
<script>
import BaseLayout from '@layouts/BaseLayout.vue'
import {http} from "@utils/http"

export default {
    components:{
        BaseLayout
    },
    methods: {
        async sendRepair(data){
            const response = await http.post("repairs",data)
            this.$router.push({name: 'home'});
        }
    }
}
</script>