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
        async logout(){
            const authData = this.getAuthData()
            await http.post('logout', null, authData)
            this.token = null
        },
        async getUser(){
            const response = await http.get('/users', this.getAuthData())
            return response.data.data
        },
        async updateUser(id, userData){
            const response = await http.put(`/users/${id}`,userData, this.getAuthData())
            return response.data.data
        },
        async sendUserService(serviceData){
            const response = await http.post("service_user", serviceData, this.getAuthData());
            return response;
        },
        async sendUserPhone(phoneData){
            const response = await http.post("phone_user", phoneData, this.getAuthData());
            return response;
        },
        getAuthData() {
            if (this.isLoggedIn) {
                return {
                    headers: {
                        'Authorization': `Bearer ${this.token}`
                    }
                }
            } else {
                return {}
            }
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
