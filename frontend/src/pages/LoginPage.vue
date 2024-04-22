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
                    <form>
                        <h2>Hello there!</h2>
                        <p>We're glad to see you back.</p>
                        <div class="mb-3">
                            <input type="email" class="form-input" id="email" placeholder="Email Address">
                        </div>
                        <div class="mb-3">
                            <input type="password" class="form-input" id="password" placeholder="Password">
                        </div>
                        <button type="submit" class="login-btn-black">Submit</button>
                        <span><p>Not a member yet? <RouterLink :to="{name: 'register'}">Register</RouterLink></p></span>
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