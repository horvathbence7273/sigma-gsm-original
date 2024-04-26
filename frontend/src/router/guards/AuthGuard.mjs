import { useUser } from "../../stores/UserStore"

export function AuthGuard(to, from, next){
    if(to.meta.requiresAuth){
        if(useUser().isLoggedIn){
            next()
        }else{
            next({name: 'login'})
        }
    }
    else
    {
        next()
    }
}
