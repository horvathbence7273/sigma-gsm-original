import {defineStore} from 'pinia'
import {http} from "@utils/http"
import { useUser } from '@stores/UserStore.js'

export const usePhoneStore = defineStore('PhoneStore', {
    state(){
        return{ 
            phones: [],
            orderedPhones: []
        }
    },
    actions:{
        async getPhones(url, filter){
            const response = await http.get(url + filter)
            this.phones = response.data
        },
        async getPhone(id){
            const response = await http.get(`phones/${id}`)
            return response.data.data
        },
        async getOrderedPhones(){
            const response = await http.get("phone_user", null, useUser().getAuthData())
            this.orderedPhones = response.data.data
        },
        async createPhone(phoneData){
            const response = await http.post(`phones`, phoneData, useUser().getAuthData())
            this.phones.push(response.data.data)
        },
        async editPhone(id, phoneData){
            const response = await http.put(`phones/${id}`,phoneData, useUser().getAuthData())
            const idx = this.phones.findIndex(x => x.id === id)
            this.phones.splice(idx,1,response.data.data)
        },
        async deletePhone(id){
            await http.delete(`phones/${id}`, useUser().getAuthData())
            const idx = this.phones.findIndex(x => x.id === id)
            this.phones.splice(idx,1)
        }
    }
})