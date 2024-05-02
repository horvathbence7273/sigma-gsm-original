import {defineStore} from 'pinia'
import {http} from "@utils/http"
import { useUser } from '@stores/UserStore.js'

export const useServiceStore = defineStore('serviceStore', {
    state(){
        return{ 
            services: [],
            requestedServices: [],
            token: null
        }
    },
    actions:{
        async getServices(){
            const response = await http.get("services")
            this.services = response.data.data
        },
        async getRequestedService(){
            const response = await http.get("service_user", null, useUser().getAuthData())
            this.requestedServices = response.data.data
        },
        async getService(id){
            const response = await http.get(`services/${id}`)
            return response.data.data
        },
        async createService(serviceData){
            const response = await http.post(`services`, serviceData, useUser().getAuthData())
            this.services.push(response.data.data)
        },
        async editService(id, serviceData){
            const response = await http.put(`services/${id}`,serviceData, useUser().getAuthData())
            const idx = this.services.findIndex(x => x.id === id)
            this.services.splice(idx,1,response.data.data)
        },
        async deleteService(id){
            await http.delete(`services/${id}`, null, useUser().getAuthData())
            const idx = this.services.findIndex(x => x.id === id)
            this.services.splice(idx,1)
        }    
    },
    getters:{
        isLoggedIn(){
            return this.token !== null;
        }
    }
})