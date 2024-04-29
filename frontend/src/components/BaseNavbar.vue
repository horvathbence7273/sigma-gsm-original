<template>
    <nav class="navbar navbar-expand-lg bg-black">
        <div class="container-fluid">
            <span><img src="../assets/images/Logo.png" alt="Logo" width="35px"></span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse " id="navbarNavDropdown">
                <div class="mx-auto">
                    <ul class="navbar-nav me-auto order-0">
                        <li class="nav-item">
                            <RouterLink class="nav-link" :to="{name: 'home'}">Home</RouterLink>
                        </li>
                        <li class="nav-item">
                            <RouterLink class="nav-link" :to="{name: 'shop'}">Shop</RouterLink>
                        </li>
                        <li class="nav-item">
                            <RouterLink class="nav-link" :to="{name: 'repair'}">Repair</RouterLink>
                        </li>
                    </ul>
                </div>
                    <RouterLink v-if="isLoggedIn == true" class="nav-link" :to="{name: 'profile'}"><span v-if="user.role === 'admin'" class="red">Admin</span><span v-if="user.role !== 'admin'">My profile</span></RouterLink>
                    <RouterLink v-if="isLoggedIn == false" class="nav-link" :to="{name: 'login'}">Login</RouterLink>
            </div>
        </div>
    </nav>
</template>

<script>
import { RouterLink } from 'vue-router';
import { useUser } from '@stores/UserStore.js'
export default {
    data(){
        return{
            loading : true,
            user: {}
        }
    },
    components:{
        RouterLink
    },
    computed:{
        isLoggedIn() {
            const userStore = useUser();
            return userStore.isLoggedIn;
        }
    },
    async mounted(){
        this.user = await useUser().getUser()
    }
}
</script>
