import {defineStore} from 'pinia'
import {http} from "@utils/http"

export const usePhoneStore = defineStore('PhoneStore', {
    state(){
        return{ phones: []
        }
    },
    actions:{
        async getPhones(){
            const response = await http.get("phones")
            this.phones = response.data.data
        },
        async getPhone(id){
            const response = await http.get(`phones/${id}`)
            return response.data.data
        },
        async createPhone(phoneData){
            const response = await http.post(`phones`, phoneData)
            this.phones.push(response.data.data)
        },
        async editPhone(id, phoneData){
            const response = await http.put(`phones/${id}`,phoneData)
            const idx = this.phones.findIndex(x => x.id === id)
            this.phones.splice(idx,1,response.data.data)
        },
        async deletePhone(id){
            await http.delete(`phones/${id}`)
            const idx = this.phones.findIndex(x => x.id === id)
            this.phones.splice(idx,1)
        }
    }
})