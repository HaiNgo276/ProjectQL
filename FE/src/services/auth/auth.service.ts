import { privateApi, publicApi } from "@/config/axios";
import type { IApi, IApiMessage, IApiOk } from "@/interfaces/base.interface";
import type { TAuthRequest } from "@/components/login-form";
import type { IAuthResponse } from "@/interfaces/auth.interface";
import { store } from "@/stores";
import { isSuccessResponse } from "@/utils/helper";
import { setAuth } from "@/stores/slices/auth.slice";
import { logout } from "@/stores/slices/auth.slice";

const ENDPOINT = '/v1/auth'

let isRefreshing = false
let refreshPromise: Promise<string | null> | null = null
let lastRefreshTime = 0;
const MIN_REFRESH_INTERVAL = 2000

export const authService = {
    login: async (payload: TAuthRequest): Promise<IApiOk<IAuthResponse>> => {
        const response = await publicApi.post(`${ENDPOINT}/login`, payload)
        if('data' in response.data){
            return response.data as unknown as IApiOk<IAuthResponse>
        }
        throw response
    },

    refreshToken: async (): Promise<string | null> => {
        const now = Date.now()
        if(now - lastRefreshTime < MIN_REFRESH_INTERVAL){
            console.log('Đang tiến hành Refresh Token trước đó, bỏ qua lần gọi này')
            return store.getState().auth.accessToken || null
        }

        if(isRefreshing && refreshPromise){
            console.log('Đang tiến hành Refresh, Chờ kết quả từ Promise...')
            return refreshPromise
        }

        isRefreshing = true
        lastRefreshTime = Date.now()
        refreshPromise = new Promise<string | null>((resolve) => {
            const performRefresh = async () => {
                try {
                    console.log('Bắt đầu tiến trình Refresh Token ...')
                    const response = await authService.refresh()
                    if(isSuccessResponse(response)){
                        console.log('Refresh Token Thành công...')
                        store.dispatch(setAuth(response.data))
                        resolve(response.data.accessToken)
                    }
                } catch (error) {
                    console.log('Refresh Token không thành công: ', error)
                    store.dispatch(logout())
                    // authService.logout()
                    resolve(null)
                } finally {
                    setTimeout(() => {
                        isRefreshing = false
                        refreshPromise = null
                    }, 100)
                }
            }
            performRefresh()
        })
        return refreshPromise
    },

    refresh: async (): Promise<IApi<IAuthResponse, IApiMessage>>  => {
        const response = await publicApi.post(`${ENDPOINT}/refresh`)
        return response.data 
    },

    logout: async (): Promise<IApiMessage> => {
        const response = await privateApi.post(`${ENDPOINT}/logout`)
        return response.data
    },

    isRefreshing: (): boolean => {
        return isRefreshing
    }
}

