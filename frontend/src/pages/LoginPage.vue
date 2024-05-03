<template>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-sm-6 col-md-6 col-lg-6 full-height loginlogobig">
                <div class="d-flex align-items-center justify-content-center">
                    <span><img src="../assets/images/Logo.png" alt="Logo"></span><RouterLink class="logo" :to="{name: 'home'}"><h1>Sigma</h1></RouterLink>
                </div> 
            </div>
            <div class="col-sm-12 col-md-6 col-lg-6 full-height loginform">
                <div class="d-flex align-items-center justify-content-center">
                    <div class="loginlogosmall d-flex">
                        <img src="../assets/images/Logo_fekete.png" alt="Logo" height="65px" width="45px"><RouterLink class="logo" :to="{name: 'home'}"><h2 class="smalllogotext">Sigma</h2></RouterLink>
                    </div>
                    <FormKit type="form" :actions="false" @submit = "login" submit-label="Login">
                        <h2>Hello there!</h2>
                    <p>We're glad to see you back.</p>
                        <FormKit
                            name="email"
                            type="email"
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
                        />
                        <div class="pt-3 ">
                        <FormKit
                            type="password"
                            name="password"
                            placeholder="Password"
                            validation="required|length:10"
                            :validation-messages="{
                                length: 'Password must be atleast 10 characters.',
                                required: 'Password is required.'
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
                                    'login-btn-white':true
                                }
                            }"
                        >
                        Login
                        </FormKit>
                        <span><p>Not a member yet? <RouterLink :to="{name: 'register'}" class="registerlink">Register</RouterLink></p></span>
                    </FormKit>
                    <div class="toast position-fixed top-50 start-50 translate-middle" role="alert" aria-live="assertive" aria-atomic="true" :class="{ 'show': successToast }" :style="{ zIndex: successToast ? '1051' : '0', width: '300px' }">
                        <div class="toast-header">
                            <span class="me-auto"></span>
                            <button type="button" class="btn-close" @click="successToast = false" aria-label="Close"></button>
                        </div>
                        <div class="toast-body bg-success text-white d-flex justify-content-center align-items-center" style="height: 150px;">
                            <span>You have logged in! You will be redirected to the homepage in 5 seconds, or click <RouterLink :to="{name: 'home'}" class="loginlink d-inline">here </RouterLink>to go now.</span>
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
    async login(credentials){
      await useUser().login(credentials)
      this.successToast = true;
      await new Promise(r => setTimeout(r, 5000));
      this.$router.push({name: 'home'})
    }
  }
}
</script>