<template>
    <nav class="navbar navbar-expand-lg navbar-dark bg-black">
        <div class="container-fluid">
            <RouterLink class="navbar-brand " :to="{name: 'home'}"><span><img src="../assets/images/Logo.png" alt="Logo" width="35px"></span></RouterLink>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse " id="navbarNavDropdown">
                <div class="mx-auto">
                    <ul class="navbar-nav me-auto order-0 ">
                        <li class="nav-item">
                            <RouterLink class="nav-link active" aria-current="page" :to="{name: 'home'}">Home</RouterLink>
                        </li>
                        <li class="nav-item">
                            <RouterLink class="nav-link" :to="{name: 'shop'}">Shop</RouterLink>
                        </li>
                        <li class="nav-item">
                            <RouterLink class="nav-link" :to="{name: 'repair'}">Repair</RouterLink>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" >FAQ</a>
                        </li>
                    </ul>
                </div>
                <RouterLink class="nav-link" :to="{name: 'login'}">Login</RouterLink>
            </div>
        </div>
    </nav>
</template>

<script>
import { RouterLink } from 'vue-router';
export default {
    components:{
        RouterLink
    }
}
</script>
