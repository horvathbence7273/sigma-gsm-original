import { defineStore } from "pinia";
import {http} from '@utils/http'

export const useUser = defineStore('user', {
    state(){
        return {
            token: null,
        }
    },
    actions:{
        async login(credentials){
            const response = await http.post('login', credentials)
            this.token = response.data.data.token
        },
        async register(credentials){
            await http.post('register', credentials)
        },
        logout(){
            this.token = null
        }
    },
    getters:{
        isLoggedIn(){
            return this.token !== null;
        }
    },
    persist: {
        storage: sessionStorage
    }
})
