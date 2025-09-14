import axios, {AxiosError} from "axios";
import { store } from "@/stores";
import { authService } from "@/services/auth/auth.service";

declare module 'axios' {
    export interface InternalAxiosRequestConfig {
        _retry?: boolean
    }
}

export const publicApi = axios.create({
    baseURL: '/api',
    timeout: 10000,
    headers: {
        'Content-Type' : 'application/json'
    },
    withCredentials: true
})

export const privateApi = axios.create({
    baseURL: '/api',
    timeout: 10000,
    headers: {
        'Content-Type' : 'application/json'
    },
    withCredentials: true
})

privateApi.interceptors.request.use(
    (config) => {
        const state = store.getState()
        const accessToken = state.auth.accessToken
        if(!accessToken) {
            return Promise.reject(new Error('Không tìm thấy AccessToken phù hợp'))
        }
        config.headers.Authorization = `Bearer ${accessToken}`
        if(config.data instanceof FormData){
            config.headers['Content-Type'] = 'multipart/form-data'
        }
        return config
    },
    (error) => {
        return Promise.reject(error)
    }
)

let failedQueue: Array<{
    resolve: (value: string | null) => void,
    reject: (reason?: unknown) => void
}> = []

const proccessQueue = (error: unknown, token: string | null) => {
    failedQueue.forEach((prom) => {
        if(error){
            prom.reject(error)
        }else{
            prom.resolve(token)
        }
    })
    failedQueue = [] 
}

privateApi.interceptors.response.use(
    (response) => response,
    async (error: AxiosError) => {
        // const queryClient = useQueryClient()

        if(!error.config) return Promise.reject(error)
        const originalRequest = error.config
        if(!originalRequest) return Promise.reject(error)
            
       
        if(error.response?.status === 401 && !originalRequest._retry && !originalRequest.url?.includes('/v1/auth/refresh')){
            originalRequest._retry = true
            const isRefreshing = authService.isRefreshing()
            if(isRefreshing){
                return new Promise((resolve, reject) => {
                    failedQueue.push({resolve, reject})
                }).then((token) => {
                    
                    originalRequest.headers.Authorization = `Bearer ${token}`
                    // queryClient.invalidateQueries()
                    return privateApi(originalRequest)
                })
            }

            try {
                const newToken = authService.refreshToken()
                if(newToken){
                    originalRequest.headers.Authorization = `Bearer ${newToken}`
                    proccessQueue(null, newToken.toString())
                    // queryClient.invalidateQueries()
                    return privateApi(originalRequest)
                }

                throw new Error('Refresh Token thất bại')
                
            } catch (refreshError) {
                proccessQueue(refreshError, null)
                return Promise.reject(refreshError)
            } 
        }   
        return Promise.reject(error)
    }
)