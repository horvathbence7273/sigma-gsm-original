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
                    <form>
                        <h2>Hello there!</h2>
                        <p>Sign up to become a member.</p>
                        <div class="mb-3">
                            <input type="text" class="form-input" id="name" placeholder="Full name">
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-input" id="email" placeholder="Email Address">
                        </div>
                        <div class="mb-3">
                            <input type="password" class="form-input" id="password" placeholder="Password">
                        </div>
                        <div class="mb-3">
                            <input type="password" class="form-input" id="confirmpassword" placeholder="Confirm password">
                        </div>
                        <button type="submit" class="login-btn-white">Submit</button>
                        <span><p>Already a member? <RouterLink :to="{name: 'login'}">Login</RouterLink></p></span>
                    </form>
                </div> 
            </div>
        </div>
    </div>
</template>
<script>
import { RouterLink } from 'vue-router';
export default {
    components:{
        RouterLink
    }
}
</script>