<template>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-sm-6 col-md-6 col-lg-6 full-height registerlogobig">
                <div class="d-flex align-items-center justify-content-center">
                    <span><img src="../assets/images/Logo_fekete.png" alt="Logo"></span><RouterLink class="logo" :to="{name: 'home'}"><h1 style="color:black;">Sigma</h1></RouterLink>
                </div> 
            </div>
            <div class="col-sm-12 col-md-6 col-lg-6 full-height registerform">
                <div class="d-flex align-items-center justify-content-center">
                    <div class="registerlogosmall d-flex">
                        <img src="../assets/images/Logo.png" alt="Logo" height="65px" width="45px"><RouterLink class="logo" :to="{name: 'home'}"><h2 class="smalllogotext">Sigma</h2></RouterLink>
                    </div>
                    <FormKit type="form" :actions="false" @submit = "register" submit-label="Register">
                        <h2>Hello there!</h2>
                        <p>Sign up to become a member.</p>
                        <FormKit
                            type="text"
                            name="name"
                            placeholder="Full Name"
                            validation="required"
                            :validation-messages="{
                                required: 'Enter your full name.'
                            }"
                            :classes="{
                                input:{
                                    'form-input':true
                                },
                                message:{
                                    'errormsg':true
                                },
                            }"
                        /><div class="pt-3 ">
                        <FormKit
                            type="email"
                            name="email"
                            placeholder="Email address"
                            validation="required|email"
                            :validation-messages="{
                                email: 'Not a valid email address.'
                            }"
                            :classes="{
                                input:{
                                    'form-input':true
                                },
                                message:{
                                    'errormsg':true
                                },
                            }"
                        /></div>
                        <div class="pt-3 ">
                        <FormKit
                            type="password"
                            name="password"
                            placeholder="Password"
                            validation="required|length:10"
                            :validation-messages="{
                                length: 'Password must be atleast 10 characters.'
                            }"
                            :classes="{
                                input:{
                                    'form-input':true
                                },
                                message:{
                                    'errormsg':true
                                },
                            }"
                        /></div>
                        <div class="pt-3">
                        <FormKit
                            type="password"
                            name="password_confirmation"
                            placeholder="Confirm Password"
                            validation="required|confirmation"
                            :validation-messages="{
                                required: 'Password confirmation is required.',
                                confirmation: 'Must match with Password.'
                            }"
                            :classes="{
                                input:{
                                    'form-input':true
                                },
                                message:{
                                    'errormsg':true
                                },
                            }"
                        /></div>
                        <FormKit
                            type="submit"
                            :classes="{
                                message:{
                                    'errormsg':true
                                },
                                input:{
                                    'login-btn-black':true
                                }
                            }"
                        >
                        Register
                        </FormKit>
                        <span><p>Already a member? <RouterLink :to="{name: 'login'}" class="loginlink">Login</RouterLink></p></span>
                    </FormKit>
                    <div class="toast position-fixed top-50 start-50 translate-middle" role="alert" aria-live="assertive" aria-atomic="true" :class="{ 'show': successToast }" :style="{ zIndex: successToast ? '1051' : '0', width: '300px' }">
                        <div class="toast-header">
                            <span class="me-auto"></span>
                            <button type="button" class="btn-close" @click="successToast = false" aria-label="Close"></button>
                        </div>
                        <div class="toast-body bg-success text-white d-flex justify-content-center align-items-center" style="height: 150px;">
                            <span>You have succesfully registered an account! You will be redirected to login in 3 seconds, or click <RouterLink :to="{name: 'login'}" class="loginlink">here </RouterLink>to go now.</span>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</template>
<script>
import { RouterLink } from 'vue-router';
import { useUser } from "@stores/UserStore.js";
export default {
    data(){
        return{
            successToast: false
        }
    },
    components:{
        RouterLink
    },
    methods:{
    async register(credentials){
      await useUser().register(credentials)
      this.successToast = true;
      await new Promise(r => setTimeout(r, 3000));
      this.$router.push({name: 'login'})
    }
  }
}
</script>